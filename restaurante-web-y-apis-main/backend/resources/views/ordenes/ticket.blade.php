<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Orden #{{ $orden->id_comanda }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
        }
        .container {
            width: 300px; 
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            font-size: 16px;
            margin-bottom: 5px;
        }
        p {
            margin: 3px 0;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border-bottom: 1px dashed #000;
            padding: 5px 0;
        }
        .total {
            font-weight: bold;
            font-size: 14px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>RESTAURANTE DON CAMARÓN</h1>
        <p class="text-center">¡Gracias por su preferencia!</p>
        <p class="text-center">--------------------------------</p>

        <p><strong>Ticket ID:</strong> {{ $orden->id_comanda }}</p>
        <p><strong>Fecha:</strong> {{ $orden->created_at->format('d-m-Y H:i') }}</p>
        <p><strong>Mesa:</strong> {{ $orden->mesa }}</p>
        <p><strong>Método de Pago:</strong> {{ $orden->metodo_pago }}</p>
        
        <p class="text-center">--------------------------------</p>
        
        <table>
            <thead>
                <tr>
                    <th>Cant.</th>
                    <th>Platillo</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orden->detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->cantidad }}x</td>
                        <td>{{ $detalle->platillo->nombre_platillo }}</td>
                        <td class="text-right">${{ $detalle->platillo->precio_platillo * $detalle->cantidad }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="text-center">--------------------------------</p>

        <p class="total text-right">
            TOTAL: ${{ $orden->total }}
        </p>

        <p class="text-center" style="margin-top: 20px;">
            ¡Vuelva pronto!
        </p>
    </div>
</body>
</html>