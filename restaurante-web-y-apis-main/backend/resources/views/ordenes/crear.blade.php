<x-app-layout>
    @push('styles')
    <style>
        :root {
            --primary: #2563eb; 
            --secondary: #64748b;
            --success: #22c55e;
            --danger: #ef4444;
            --bg-app: #f1f5f9;
            --card-bg: #ffffff;
        }

        body {
            background-color: var(--bg-app);
            background-image: none; 
        }

        
        .pos-container {
            display: flex;
            gap: 20px;
            height: calc(100vh - 100px); 
            padding: 20px;
            max-width: 1600px;
            margin: 0 auto;
        }

        
        .menu-section {
            flex: 2;
            display: flex;
            flex-direction: column;
            gap: 20px;
            overflow-y: auto; 
            padding-right: 10px;
        }

        .search-bar {
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .search-bar input {
            width: 100%;
            padding: 15px 20px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            font-size: 1.1em;
            outline: none;
            transition: all 0.3s;
        }
        .search-bar input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.2);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            padding-bottom: 20px;
        }

        .platillo-card {
            background: var(--card-bg);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 2px solid transparent;
            position: relative;
        }

        .platillo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }

        .card-img {
            height: 120px;
            background-color: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 2em;
            
            background-image: url('{{ asset("images/doncamaro.jpg") }}'); 
            background-size: cover;
            background-position: center;
        }

        .card-info {
            padding: 15px;
        }

        .card-title {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
            font-size: 1em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card-price {
            color: var(--primary);
            font-weight: 800;
            font-size: 1.2em;
        }

        
        .ticket-section {
            flex: 1;
            background: var(--card-bg);
            border-radius: 15px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            min-width: 350px;
            max-width: 450px;
        }

        .ticket-header {
            padding: 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            border-radius: 15px 15px 0 0;
        }

        .ticket-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 10px;
        }

        .form-group label {
            font-size: 0.85em;
            font-weight: 600;
            color: #64748b;
            display: block;
            margin-bottom: 5px;
        }

        .form-control {
            width: 100%;
            padding: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
        }

        .ticket-items {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px dashed #e2e8f0;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .item-name {
            font-weight: 600;
            color: #334155;
            font-size: 0.95em;
            flex: 1;
        }

        .item-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 8px;
            margin: 0 10px;
        }

        .qty-btn {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            border: none;
            background: #fff;
            color: #334155;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .qty-btn:hover { background: var(--primary); color: white; }
        .btn-trash:hover { background: var(--danger); color: white; }

        .item-price {
            font-weight: 700;
            color: #334155;
            min-width: 60px;
            text-align: right;
        }

        .ticket-footer {
            padding: 20px;
            background: #fff;
            border-top: 1px solid #e2e8f0;
            border-radius: 0 0 15px 15px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 1.5em;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 20px;
        }

        .btn-pay {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: white;
            font-size: 1.1em;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.1s, box-shadow 0.3s;
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-pay:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(34, 197, 94, 0.4); }
        .btn-pay:active { transform: translateY(0); }

        .empty-cart {
            text-align: center;
            color: #94a3b8;
            margin-top: 50px;
        }
        .empty-cart i { font-size: 3em; margin-bottom: 10px; display: block; }

        @media (max-width: 1024px) {
            .pos-container { flex-direction: column; height: auto; }
            .ticket-section { width: 100%; max-width: none; }
        }
    </style>
    {{-- FontAwesome para iconos bonitos --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @endpush

    <div class="pos-container">
        
        <div class="menu-section">
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="🔍 Buscar platillo por nombre..." onkeyup="filtrarMenu()">
            </div>

            <div class="menu-grid" id="menuGrid">
                @foreach ($platillos as $platillo)
                <div class="platillo-card" 
                     onclick="agregarAlCarrito({{ $platillo->id_platillo }}, '{{ $platillo->nombre_platillo }}', {{ $platillo->precio_platillo }})"
                     data-nombre="{{ strtolower($platillo->nombre_platillo) }}">
                    
                    <div class="card-img">
                        {{-- Si tuvieras fotos reales: <img src="{{ asset('storage/'.$platillo->imagen) }}"> --}}
                        <i class="fas fa-utensils"></i>
                    </div>
                    
                    <div class="card-info">
                        <div class="card-title">{{ $platillo->nombre_platillo }}</div>
                        <div class="card-price">${{ number_format($platillo->precio_platillo, 2) }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="ticket-section">
            <form action="{{ route('ordenes.store') }}" method="POST" id="orderForm">
                @csrf
                
                <div class="ticket-header">
                    <h2 style="margin-bottom: 15px; font-weight: 800; color: #334155;">📝 Nueva Comanda</h2>
                    
                    <div class="ticket-options">
                        <div class="form-group">
                            <label>Mesa #</label>
                            <input type="number" name="mesa" class="form-control" required min="1" value="{{ old('mesa') }}" placeholder="Ej. 5">
                        </div>
                        <div class="form-group">
                            <label>Pago</label>
                            <select name="metodo_pago" class="form-control" required>
                                <option value="Efectivo">💵 Efectivo</option>
                                <option value="Tarjeta">💳 Tarjeta (PayPal)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div id="hidden-inputs"></div>
                </div>

                <div class="ticket-items" id="ticketItems">
                    <div class="empty-cart">
                        <i class="fas fa-shopping-basket"></i>
                        <p>La orden está vacía</p>
                        <small>Selecciona platillos del menú</small>
                    </div>
                </div>

                <div class="ticket-footer">
                    <div class="total-row">
                        <span>Total:</span>
                        <span id="totalAmount">$0.00</span>
                    </div>
                    
                    <button type="submit" class="btn-pay" id="btnPay" disabled>
                        <span id="btnText">Cobrar Orden</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                    <div style="text-align: center; margin-top: 10px;">
                        <a href="{{ route('dashboard') }}" style="color: #64748b; text-decoration: none; font-size: 0.9em;">
                            ← Cancelar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
       
        let carrito = {}; 

        
        function agregarAlCarrito(id, nombre, precio) {
            if (carrito[id]) {
                carrito[id].cantidad++;
            } else {
                carrito[id] = {
                    nombre: nombre,
                    precio: parseFloat(precio),
                    cantidad: 1
                };
            }
            renderizarCarrito();
        }

        function cambiarCantidad(id, cambio) {
            if (carrito[id]) {
                carrito[id].cantidad += cambio;
                if (carrito[id].cantidad <= 0) {
                    delete carrito[id];
                }
            }
            renderizarCarrito();
        }

        
        function renderizarCarrito() {
            const container = document.getElementById('ticketItems');
            const hiddenContainer = document.getElementById('hidden-inputs');
            const totalEl = document.getElementById('totalAmount');
            const btnPay = document.getElementById('btnPay');
            
            container.innerHTML = '';
            hiddenContainer.innerHTML = '';
            
            let total = 0;
            let index = 0;
            let hayItems = false;

            for (const [id, item] of Object.entries(carrito)) {
                hayItems = true;
                const subtotal = item.precio * item.cantidad;
                total += subtotal;

                
                const itemDiv = document.createElement('div');
                itemDiv.className = 'cart-item';
                itemDiv.innerHTML = `
                    <div class="item-name">
                        ${item.nombre}
                        <div style="font-size: 0.8em; color: #94a3b8;">$${item.precio.toFixed(2)} c/u</div>
                    </div>
                    <div class="item-controls">
                        <button type="button" class="qty-btn btn-trash" onclick="cambiarCantidad(${id}, -1)">
                            ${item.cantidad === 1 ? '<i class="fas fa-trash-alt" style="font-size: 0.8em;"></i>' : '-'}
                        </button>
                        <span style="font-weight: bold; min-width: 20px; text-align: center;">${item.cantidad}</span>
                        <button type="button" class="qty-btn" onclick="cambiarCantidad(${id}, 1)">+</button>
                    </div>
                    <div class="item-price">$${subtotal.toFixed(2)}</div>
                `;
                container.appendChild(itemDiv);

                
                hiddenContainer.innerHTML += `
                    <input type="hidden" name="platillos[${index}][id]" value="${id}">
                    <input type="hidden" name="platillos[${index}][cantidad]" value="${item.cantidad}">
                `;
                index++;
            }

            
            if (!hayItems) {
                container.innerHTML = `
                    <div class="empty-cart">
                        <i class="fas fa-shopping-basket"></i>
                        <p>La orden está vacía</p>
                        <small>Selecciona platillos del menú</small>
                    </div>
                `;
                btnPay.disabled = true;
                btnPay.style.background = '#cbd5e1';
                btnPay.style.cursor = 'not-allowed';
            } else {
                btnPay.disabled = false;
                btnPay.style.background = 'linear-gradient(135deg, #22c55e 0%, #16a34a 100%)';
                btnPay.style.cursor = 'pointer';
            }

            totalEl.innerText = '$' + total.toFixed(2);
        }

        
        function filtrarMenu() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            const cards = document.querySelectorAll('.platillo-card');

            cards.forEach(card => {
                const nombre = card.getAttribute('data-nombre');
                if (nombre.includes(query)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        
        document.getElementById('orderForm').addEventListener('submit', function() {
            const btn = document.getElementById('btnPay');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
        });
    </script>
    @endpush
</x-app-layout>