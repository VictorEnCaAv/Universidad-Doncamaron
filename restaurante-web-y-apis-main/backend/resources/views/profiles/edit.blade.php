<x-app-layout>
    @push('styles')
    <style>
        body {
            background-color: #f8fafc;
            background-image: none; 
        }

        .profile-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            padding: 60px 20px 100px 20px; 
            text-align: center;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: #3b82f6;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3em;
            margin: 0 auto 20px auto;
            border: 4px solid rgba(255,255,255,0.2);
        }

        .profile-content {
            max-width: 800px;
            margin: -60px auto 40px auto;
            padding: 0 20px;
        }

        .profile-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }

        .card-title {
            font-size: 1.2em;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        
        .profile-card input[type="text"], 
        .profile-card input[type="email"], 
        .profile-card input[type="password"] {
            border-radius: 8px;
            border-color: #cbd5e1;
        }
        .profile-card input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .profile-card button {
            border-radius: 8px;
            text-transform: none; 
            font-size: 1em;
            font-weight: 600;
        }
        
        .btn-back {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            background: rgba(255,255,255,0.1);
            padding: 8px 16px;
            border-radius: 20px;
            backdrop-filter: blur(5px);
        }
        .btn-back:hover { background: rgba(255,255,255,0.2); }
    </style>
    @endpush

    <div class="profile-header">
        <a href="{{ route('dashboard') }}" class="btn-back">← Volver al Menú</a>
        
        <div class="profile-avatar">
            {{ strtoupper(substr($user->nombre_empleado, 0, 1)) }} </div>
        <h1 style="font-size: 2em; font-weight: 700;">{{ $user->nombre_empleado }}</h1>
        <p style="opacity: 0.8;">{{ $user->correo_empleado }}</p>
    </div>

    <div class="profile-content">
        
        <div class="profile-card">
            <h2 class="card-title">Información Personal</h2>
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="profile-card">
            <h2 class="card-title">Seguridad</h2>
            @include('profile.partials.update-password-form')
        </div>

        <div class="profile-card" style="border-left: 5px solid #ef4444;">
            <h2 class="card-title" style="color: #ef4444;">Zona de Peligro</h2>
            @include('profile.partials.delete-user-form')
        </div>

    </div>

</x-app-layout>