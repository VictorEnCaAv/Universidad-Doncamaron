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
                
                background-image: url("{{ asset('images/fondoo.jpg') }}");
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }
            
            .form-card {
                width: 100%;
                max-width: 400px; 
                margin-top: 1.5rem;
                padding: 1.5rem;                    
               
                background-color: rgba(255, 255, 255, 0.95); 
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2); 
                overflow: hidden;
                border-radius: 0.5rem; 
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        {{-- Contenedor principsal de Breeze, modificado --}}
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            
            {{-- Logo --}}
            <div>
                <a href="/">
                    {{-- Cambia el logo por defecto por el de Don Camarón --}}
                    <img src="{{ asset('images/doncamaro.jpg') }}" alt="Logo Don Camarón" style="width: 100px; height: auto; border-radius: 50%;">
                </a>
            </div>

            {{-- La "tarjeta" que contendrá el formulario (login o registro) --}}
            <div class="form-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
