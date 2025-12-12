<x-app-layout>
    @push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #475569;
            --accent: #0ea5e9;
            --bg-app: #f8fafc;
            --card-bg: #ffffff;
            --shadow-hover: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-card: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        body {
            background-color: var(--bg-app);
            background-image: none;
        }

        /* Contenedor Principal */
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* Header de Bienvenida */
        .welcome-banner {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-card);
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .welcome-banner h1 {
            font-size: 2.5em;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .welcome-banner p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .welcome-icon {
            position: absolute;
            right: 20px;
            bottom: -20px;
            font-size: 10em;
            opacity: 0.1;
            transform: rotate(-15deg);
        }

        /* Grid de Navegación (Tarjetas) */
        .nav-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .nav-card {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 16px;
            text-decoration: none;
            color: var(--secondary);
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .nav-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
            border-color: transparent;
        }

        .nav-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8em;
            margin-bottom: 20px;
            transition: transform 0.3s;
        }

        .nav-card:hover .nav-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .nav-title {
            font-size: 1.4em;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .nav-desc {
            font-size: 0.9em;
            color: #64748b;
        }

        /* Colores específicos para tarjetas */
        .card-pos .nav-icon { background-color: #dcfce7; color: #16a34a; }
        .card-pos:hover { border-bottom: 5px solid #16a34a; }

        .card-ordenes .nav-icon { background-color: #dbeafe; color: #2563eb; }
        .card-ordenes:hover { border-bottom: 5px solid #2563eb; }

        .card-platillos .nav-icon { background-color: #ffedd5; color: #ea580c; }
        .card-platillos:hover { border-bottom: 5px solid #ea580c; }

        .card-empleados .nav-icon { background-color: #f3e8ff; color: #9333ea; }
        .card-empleados:hover { border-bottom: 5px solid #9333ea; }

        .card-info .nav-icon { background-color: #f1f5f9; color: #475569; }

        /* Sección de Destacados */
        .section-title {
            font-size: 1.8em;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title i { color: #f59e0b; }

        .featured-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .dish-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-card);
            transition: transform 0.3s;
        }
        
        .dish-card:hover {
            transform: scale(1.02);
        }

        .dish-img {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }

        .dish-content {
            padding: 20px;
        }

        .dish-title {
            font-size: 1.2em;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .dish-price {
            color: #16a34a;
            font-weight: 800;
            font-size: 1.1em;
        }

        .dish-desc {
            font-size: 0.9em;
            color: #64748b;
            margin-top: 10px;
            line-height: 1.5;
        }

        /* Mapa */
        .map-container {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-card);
            border: 5px solid white;
        }
        .map-container iframe {
            width: 100%;
            height: 450px;
            display: block;
        }

    </style>
    @endpush

    <div class="dashboard-container">
        
        <div class="welcome-banner">
            <div class="welcome-content">
                <h1>¡Hola, {{ Auth::user()->nombre_empleado ?? 'Usuario' }}! 👋</h1>
                <p>Bienvenido al panel de control de <strong>Don Camarón</strong>. ¿Qué deseas hacer hoy?</p>
            </div>
            <i class="fas fa-shrimp welcome-icon"></i>
        </div>

        <div class="nav-grid">
            
            @can('crear ordenes')
            <a href="{{ route('ordenes.crear') }}" class="nav-card card-pos">
                <div>
                    <div class="nav-icon"><i class="fas fa-cash-register"></i></div>
                    <div class="nav-title">Punto de Venta</div>
                    <div class="nav-desc">Registrar una nueva comanda, cobrar y generar ticket.</div>
                </div>
            </a>
            @endcan

            @can('ver ordenes')
            <a href="{{ route('ordenes.index') }}" class="nav-card card-ordenes">
                <div>
                    <div class="nav-icon"><i class="fas fa-receipt"></i></div>
                    <div class="nav-title">Historial de Órdenes</div>
                    <div class="nav-desc">Revisar ventas, reimprimir tickets y gestionar mesas.</div>
                </div>
            </a>
            @endcan

            @can('ver platillos')
            <a href="{{ route('platillos.index') }}" class="nav-card card-platillos">
                <div>
                    <div class="nav-icon"><i class="fas fa-utensils"></i></div>
                    <div class="nav-title">Menú y Precios</div>
                    <div class="nav-desc">Agregar, editar o eliminar platillos del catálogo.</div>
                </div>
            </a>
            @endcan

            @role('Administrador')
            <a href="{{ route('empleados.index') }}" class="nav-card card-empleados">
                <div>
                    <div class="nav-icon"><i class="fas fa-users-cog"></i></div>
                    <div class="nav-title">Equipo de Trabajo</div>
                    <div class="nav-desc">Gestionar empleados, roles y accesos al sistema.</div>
                </div>
            </a>
            @endrole

            <a href="{{ route('quienes.somos') }}" class="nav-card card-info">
                <div>
                    <div class="nav-icon"><i class="fas fa-info-circle"></i></div>
                    <div class="nav-title">Quiénes Somos</div>
                    <div class="nav-desc">Información sobre nuestra historia y misión.</div>
                </div>
            </a>

            <a href="{{ route('profile.edit') }}" class="nav-card card-info">
                <div>
                    <div class="nav-icon"><i class="fas fa-id-card"></i></div>
                    <div class="nav-title">Mi Perfil</div>
                    <div class="nav-desc">Actualizar contraseña y datos personales.</div>
                </div>
            </a>
        </div>

        <h2 class="section-title"><i class="fas fa-star"></i> Favoritos de la Casa</h2>
        <div class="featured-grid">
            <div class="dish-card">
                <img src="{{ asset('images/aguachile.jpg') }}" class="dish-img" alt="Aguachile">
                <div class="dish-content">
                    <div class="dish-title">Aguachile Especial</div>
                    <div class="dish-price">$180.00</div>
                    <div class="dish-desc">Camarones frescos marinados en limón con nuestra salsa secreta de chiltepín.</div>
                </div>
            </div>

            <div class="dish-card">
                <img src="{{ asset('images/camarones-roca.jpg') }}" class="dish-img" alt="Camarones Roca">
                <div class="dish-content">
                    <div class="dish-title">Camarones Roca</div>
                    <div class="dish-price">$190.00</div>
                    <div class="dish-desc">Crujientes camarones tempura bañados en aderezo spicy cremoso.</div>
                </div>
            </div>

            <div class="dish-card">
                <img src="{{ asset('images/ceviche-de-camaron.jpg') }}" class="dish-img" alt="Ceviche">
                <div class="dish-content">
                    <div class="dish-title">Ceviche Clásico</div>
                    <div class="dish-price">$160.00</div>
                    <div class="dish-desc">Fresco, ácido y delicioso. Acompañado de tostadas recién hechas.</div>
                </div>
            </div>
        </div>

        <h2 class="section-title"><i class="fas fa-map-marker-alt"></i> Encuéntranos</h2>
        
        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7242.858333988407!2d-107.47625537216663!3d24.814992897141835!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x86bcdb20a5a76409%3A0x8e6f7e1572055ddf!2sDon%20Camar%C3%B3n!5e0!3m2!1ses!2smx!4v1763534739287!5m2!1ses!2smx" 
                width="600" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

    </div>
</x-app-layout>