<x-app-layout>
    @push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #0ea5e9; 
            --bg-app: #f8fafc;
            --text-main: #1e293b;
            --text-light: #64748b;
        }

        body { background-color: var(--bg-app); background-image: none; }

        .main-container { max-width: 1400px; margin: 40px auto; padding: 0 20px; }

        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            padding: 30px;
            overflow: hidden;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .page-title {
            font-size: 1.8em;
            font-weight: 800;
            color: var(--text-main);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-new {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
        }
        .btn-new:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(14, 165, 233, 0.4); }

        .btn-back {
            color: var(--text-light); text-decoration: none; font-weight: 500;
            display: inline-flex; align-items: center; gap: 5px; transition: color 0.2s;
        }
        .btn-back:hover { color: var(--primary); }

       
        .table-container { overflow-x: auto; border-radius: 10px; border: 1px solid #e2e8f0; }
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.95em; }
        thead th {
            background-color: #f8fafc;
            color: var(--text-light);
            font-weight: 600;
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            text-transform: uppercase;
            font-size: 0.85em;
        }
        tbody td { padding: 15px 20px; border-bottom: 1px solid #e2e8f0; color: var(--text-main); vertical-align: top; }
        tbody tr:hover { background-color: #f1f5f9; }

      
        .order-details { list-style: none; padding: 0; margin: 0; }
        .order-details li { margin-bottom: 4px; font-size: 0.9em; color: var(--text-light); }
        .item-qty { font-weight: 700; color: var(--primary); margin-right: 5px; }

       
        .badge-pay { padding: 5px 10px; border-radius: 20px; font-size: 0.8em; font-weight: 700; display: inline-block; }
        .pay-cash { background: #ecfccb; color: #4d7c0f; }
        .pay-card { background: #dbeafe; color: #1d4ed8; }

        .badge-total { font-size: 1.1em; font-weight: 800; color: #0f172a; }

       
        .btn-action {
            padding: 6px 12px; border-radius: 8px; font-size: 0.85em; font-weight: 600;
            text-decoration: none; display: inline-flex; align-items: center; gap: 5px;
            border: none; cursor: pointer; transition: all 0.2s;
        }
        .btn-ticket { background: #e0f2fe; color: #0284c7; } .btn-ticket:hover { background: #bae6fd; }
        .btn-delete { background: #fee2e2; color: #dc2626; } .btn-delete:hover { background: #fecaca; }

    </style>
    @endpush

    <div class="main-container">
        
        <div style="margin-bottom: 20px;">
            <a href="{{ route('dashboard') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Volver al Menú</a>
        </div>

        {{-- (Las alertas de éxito normales ahora las maneja SweetAlert globalmente, pero dejamos esto por si acaso) --}}
        {{-- @if (session('success')) ... @endif --}}

        <div class="card">
            <div class="page-header">
                <h1 class="page-title"><i class="fas fa-receipt" style="color: var(--primary);"></i> Historial de Órdenes</h1>
                <a href="{{ route('ordenes.crear') }}" class="btn-new"><i class="fas fa-plus"></i> Nueva Comanda</a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID / Fecha</th>
                            <th>Mesa</th>
                            <th>Detalles del Pedido</th>
                            <th>Pago</th>
                            <th>Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ordenes as $orden)
                            <tr>
                                <td>
                                    <div style="font-weight: 700;">#{{ $orden->id_comanda }}</div>
                                    <div style="font-size: 0.85em; color: #94a3b8;">
                                        {{ $orden->created_at->format('d M Y, h:i A') }}
                                    </div>
                                </td>
                                <td style="font-size: 1.2em; font-weight: 700; color: #64748b;">
                                    {{ $orden->mesa }}
                                </td>
                                <td>
                                    <ul class="order-details">
                                        @foreach ($orden->detalles as $detalle)
                                            @if ($detalle->platillo)
                                                <li>
                                                    <span class="item-qty">{{ $detalle->cantidad }}x</span>
                                                    {{ $detalle->platillo->nombre_platillo }}
                                                </li>
                                            @else
                                                <li style="color: #ef4444;">[Platillo Eliminado] (x{{ $detalle->cantidad }})</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </td>
                                <td>
                                    @if($orden->metodo_pago == 'Efectivo')
                                        <span class="badge-pay pay-cash"><i class="fas fa-money-bill-wave"></i> Efectivo</span>
                                    @else
                                        <span class="badge-pay pay-card"><i class="fab fa-paypal"></i> Tarjeta</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-total">${{ number_format($orden->total, 2) }}</span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="{{ route('ordenes.ticket', $orden->id_comanda) }}" class="btn-action btn-ticket" target="_blank" title="Imprimir Ticket">
                                            <i class="fas fa-print"></i> Ticket
                                        </a>

                                        <form id="delete-form-{{ $orden->id_comanda }}" 
                                              action="{{ route('ordenes.destroy', $orden->id_comanda) }}" 
                                              method="POST" 
                                              style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            
                                            <button type="button" class="btn-action btn-delete" 
                                                    onclick="confirmarEliminacion(event, 'delete-form-{{ $orden->id_comanda }}')" 
                                                    title="Eliminar">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        @if($ordenes->isEmpty())
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8;">
                                    <i class="fas fa-clipboard-list" style="font-size: 3em; margin-bottom: 10px;"></i>
                                    <p>No hay órdenes registradas todavía.</p>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    
    {{-- Lógica para mostrar la Notificación de MongoDB con SweetAlert --}}
    @if(isset($mensajeMongo) && isset($notificacionId))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: '¡Notificación de Pago!',
                text: '{{ $mensajeMongo }}', 
                icon: 'info',
                showCancelButton: false,
                confirmButtonColor: '#10b981', 
                confirmButtonText: 'Entendido',
                backdrop: true,
                allowOutsideClick: false 
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('{{ route('notificaciones.marcarLeida') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            notificacion_id: '{{ $notificacionId }}'
                        })
                    })
                    .then(response => {
                        if (response.ok) {
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000
                            });
                            Toast.fire({
                                icon: 'success',
                                title: 'Notificación marcada como leída'
                            });
                        }
                    })
                    .catch(error => console.error('Error:', error));
                }
            });
        });
    </script>
    @endif

    @endpush

</x-app-layout>