<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Don Camarón') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                background-color: #f2f2f2; 
                line-height: 1.6;
            }
            
            .main-header {
                background-color: #000;
                color: #fff;
                text-align: center;
                padding: 15px 0;
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            }
            .main-header .logo img {
                width: 80px;
                height: auto;
                margin-right: 15px;
            }
            .main-header h1 {
                font-family: 'Arial Black', sans-serif;
                font-size: 36px;
                font-style: italic;
                margin: 0;
            }
            .main-header .logout-form {
                position: absolute;
                top: 50%;
                right: 20px;
                transform: translateY(-50%);
            }
            .main-header .logout-button {
                background-color: #dc3545; color: white; padding: 8px 15px;
                border: none; border-radius: 5px; cursor: pointer; font-weight: bold;
            }
            .main-header .logout-button:hover { background-color: #c82333; }

            
            .main-content {
                 min-height: calc(100vh - 150px); 
                 padding-bottom: 20px;
            }

           
            .main-footer {
                text-align: center;
                margin-top: auto;
                padding: 15px;
                background-color: #333;
                color: #aaa;
                font-size: 0.9em;
            }
        </style>
        {{-- Espacio para que las vistas hijas añadan sus propios <style> --}}
        @stack('styles')
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100" style="background-color: transparent;">

            <header class="main-header">
                <div class="logo">
                    <img src="{{ asset('images/doncamaro.jpg') }}" alt="Logo Don Camarón">
                </div>
                <h1>Don Camarón</h1>

                @auth
                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-button">
                        Cerrar Sesión
                    </button>
                </form>
                @endauth
            </header>

            <main class="main-content">
                {{-- $slot es donde se inyecta el contenido de la vista hija --}}
                {{ $slot }}
            </main>

            <footer class="main-footer">
                <p>© {{ date('Y') }} Don Camarón. Todos los derechos reservados.</p>
            </footer>
        </div>
        {{-- Espacio para que las vistas hijas añadan sus propios <script> --}}
        @stack('scripts')
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Verificar si hay mensajes de ÉXITO desde el controlador
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: '¡Excelente!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000,
                background: '#fff',
                iconColor: '#22c55e'
            });
        @endif

        // Verificar si hay mensajes de ERROR
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: '¡Oops!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#2563eb'
            });
        @endif

        // Verificar si hay ERRORES DE VALIDACIÓN (Lista de errores)
        @if ($errors->any())
            Swal.fire({
                icon: 'warning',
                title: 'Verifica los campos',
                html: `
                    <ul style="text-align: left; list-style: none; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li style="margin-bottom: 5px;">• {{ $error }}</li>
                        @endforeach
                    </ul>
                `,
                confirmButtonColor: '#2563eb'
            });
        @endif

        // 3. Función Global para Confirmar Eliminación
        // Esta función se usará en TODOS tus botones de borrar
        function confirmarEliminacion(event, formId) {
            event.preventDefault(); // Detiene el envío automático

            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                background: '#fff',
                customClass: {
                    popup: 'rounded-xl' // Bordes redondeados
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            })s
        }
    </script>

    @stack('scripts')
</body>
</html>