<?php

namespace App\Http\Controllers;

use App\Models\Orden;
use App\Models\Platillo;
use App\Models\DetalleOrden;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;
use Illuminate\Support\Facades\Log;
use App\Models\Notificacion;
use Exception;

use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\ProductionEnvironment;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;


function getPayPalClient()
{
    $clientId = env('PAYPAL_SANDBOX_CLIENT_ID');
    $clientSecret = env('PAYPAL_SANDBOX_SECRET');
    $mode = env('PAYPAL_MODE', 'sandbox');

    if ($mode === 'live') {
        $environment = new ProductionEnvironment(
            env('PAYPAL_LIVE_CLIENT_ID'),
            env('PAYPAL_LIVE_SECRET')
        );
    } else {
        $environment = new SandboxEnvironment($clientId, $clientSecret);
    }

    return new PayPalHttpClient($environment);
}

class OrdenController extends Controller
{
    public function index()
    {
        $ordenes = Orden::with('detalles.platillo')->latest()->get();

        foreach ($ordenes as $orden) {
            $total = 0;
            foreach ($orden->detalles as $detalle) {
                if ($detalle->platillo) {
                    $total += $detalle->platillo->precio_platillo * $detalle->cantidad;
                }
            }
            $orden->total = $total;
        }

        $notificacionId = session()->pull('notificacion_id_flash'); 
        $notificacion = $notificacionId ? Notificacion::find($notificacionId) : null;
        $mensajeMongo = $notificacion ? $notificacion->mensaje : null;


        return view('ordenes.index', [
            'ordenes' => $ordenes,
            'mensajeMongo' => $mensajeMongo,
            'notificacionId' => $notificacionId, 
        ]);
    }

   
    public function create()
    {
        $platillos = Platillo::all();
        return view('ordenes.crear', compact('platillos'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'mesa' => 'required|integer|min:1',
            'metodo_pago' => 'required|string',
            'platillos' => 'required|array|min:1',
            'platillos.*.id' => 'required|integer|exists:platillos,id_platillo',
            'platillos.*.cantidad' => 'required|integer|min:1',
        ]);

        if ($request->metodo_pago === 'Efectivo') {
            try {
                DB::beginTransaction();

                $orden = Orden::create([
                    'mesa' => $request->mesa,
                    'metodo_pago' => 'Efectivo',
                ]);

                foreach ($request->platillos as $platilloData) {
                    DetalleOrden::create([
                        'orden_id' => $orden->id_comanda,
                        'plato_id' => $platilloData['id'],
                        'cantidad' => $platilloData['cantidad'],
                    ]);
                }

                DB::commit();

                $total = $this->calculateTotal($request->platillos);

                $notif = Notificacion::create([
                    'orden_id' => $orden->id_comanda,
                    'mensaje' => "¡PAGO EN EFECTIVO EXITOSO! Mesa {$orden->mesa} pagó \${$total}. Limpiar mesa.",
                    'tipo' => 'PAGO_EFECTIVO',
                    'leida' => false,
                ]);

                
                session()->flash('notificacion_id_flash', $notif->_id);

                return redirect()->route('ordenes.index')
                    ->with('success', 'Comanda pagada en efectivo.');

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error efectivo: ' . $e->getMessage());
                return back()->withErrors(['db_error' => 'Error al guardar la orden.']);
            }
        }

        
        if ($request->metodo_pago === 'Tarjeta') {
            $request->session()->put('order_data', [
                'mesa' => $request->mesa,
                'metodo_pago' => 'Tarjeta',
                'platillos' => $request->platillos,
            ]);

            return $this->processPayPalPayment($request);
        }
    }

    
    private function calculateTotal(array $platillosData)
    {
        $total = 0;
        foreach ($platillosData as $data) {
            $platillo = Platillo::find($data['id']); 
            if ($platillo) {
                $total += $platillo->precio_platillo * $data['cantidad'];
            }
        }
        return round($total, 2);
    }

    
    public function processPayPalPayment(Request $request)
    {
        $orderData = $request->session()->get('order_data');
        $total = $this->calculateTotal($orderData['platillos']);

        $client = getPayPalClient();
        $req = new OrdersCreateRequest();

        $req->prefer('return=representation');
        $req->body = [
            "intent" => "CAPTURE",
            "purchase_units" => [[
                "reference_id" => uniqid('ORD-'),
                "description" => "Comanda Mesa {$orderData['mesa']}",
                "amount" => [
                    "currency_code" => "MXN",
                    "value" => (string)$total
                ]
            ]],
            "application_context" => [
                "return_url" => route('ordenes.paypal.success'), 
                "cancel_url" => route('ordenes.paypal.cancel')
            ]
        ];

        try {
            $response = $client->execute($req);
            $approve = collect($response->result->links)->firstWhere('rel', 'approve');

            if ($approve) {
                $request->session()->put('paypal_order_id', $response->result->id);
                return redirect($approve->href);
            }

            return back()->withErrors(['paypal_error' => 'Error obteniendo link PayPal.']);

        } catch (Exception $e) {
            Log::error("PayPal Error: " . $e->getMessage());
            return back()->withErrors(['paypal_error' => 'Error PayPal.']);
        }
    }

    public function successPayPal(Request $request)
    {
        $paypalOrderId = $request->session()->pull('paypal_order_id');

        if (!$paypalOrderId) {
            return redirect()->route('ordenes.crear')
                ->withErrors(['paypal_error' => 'Sesión expirada.']);
        }

        $client = getPayPalClient();
        $captureReq = new OrdersCaptureRequest($paypalOrderId);

        try {
            $response = $client->execute($captureReq);

            if ($response->result->status === 'COMPLETED') {

                $orderData = $request->session()->pull('order_data');

                DB::beginTransaction();

                $orden = Orden::create([
                    'mesa' => $orderData['mesa'],
                    'metodo_pago' => 'Tarjeta',
                    'estado' => 'pagada',
                ]);

                foreach ($orderData['platillos'] as $platilloData) {
                    DetalleOrden::create([
                        'orden_id' => $orden->id_comanda,
                        'plato_id' => $platilloData['id'],
                        'cantidad' => $platilloData['cantidad'],
                    ]);
                }

                DB::commit();

                $total = $this->calculateTotal($orderData['platillos']);

                $notif = Notificacion::create([
                    'orden_id' => $orden->id_comanda,
                    'mensaje' => "¡PAGO CON TARJETA EXITOSO! Mesa {$orden->mesa} pagó \${$total}. Limpiar mesa.",
                    'tipo' => 'PAGO_TARJETA',
                    'leida' => false,
                ]);

                session()->flash('notificacion_id_flash', $notif->_id);

                return redirect()->route('ordenes.index')
                    ->with('success', 'Pago con tarjeta exitoso.');
            }

            return redirect()->route('ordenes.crear')
                ->withErrors(['paypal_error' => 'Pago no completado.']);

        } catch (Exception $e) {
            return redirect()->route('ordenes.crear')
                ->withErrors(['paypal_error' => 'Error al capturar pago.']);
        }
    }

  
    public function cancelPayPal()
    {
        session()->forget('order_data');
        session()->forget('paypal_order_id');

        return redirect()->route('ordenes.crear')
            ->withErrors(['paypal_error' => 'Pago cancelado.']);
    }

    public function destroy(Orden $orden)
    {
        $orden->detalles()->delete();
        $orden->delete();

        return redirect()->route('ordenes.index')
            ->with('success', 'Orden eliminada.');
    }

    
    public function generarTicket(Orden $orden)
    {
        $orden->load('detalles.platillo');

        $total = 0;
        foreach ($orden->detalles as $detalle) {
            if ($detalle->platillo) {
                $total += $detalle->platillo->precio_platillo * $detalle->cantidad;
            }
        }
        $orden->total = $total;

        $pdf = PDF::loadView('ordenes.ticket', ['orden' => $orden]);
        return $pdf->download("ticket_orden_{$orden->id_comanda}.pdf");
    }

    public function notificaciones()
    {
        $notificaciones = Notificacion::orderBy('_id', 'desc')->get();
        return view('notificaciones.index', compact('notificaciones'));
    }
    

    public function marcarLeida(Request $request)
    {
        $request->validate([
            'notificacion_id' => 'required|string',
        ]);

        try {
            $notificacion = Notificacion::find($request->notificacion_id);

            if ($notificacion) {
                $notificacion->leida = true;
                $notificacion->save();
                return response()->json(['success' => true]);
            }

            return response()->json(['success' => false, 'message' => 'Notificación no encontrada'], 404);

        } catch (\Exception $e) {
            Log::error('Error al marcar notificación como leída: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error de servidor'], 500);
        }
    }
}