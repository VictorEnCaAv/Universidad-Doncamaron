<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Platillo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; display: flex; justify-content: center; align-items: center; height: 100vh; background-image: url("{{ asset('images/fondomodificarempleado.jpg') }}"); background-size: cover; }
        form { background-color: #fff; padding: 30px; border-radius: 5px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); text-align: center; width: 400px; max-width: 80%; }
        h1 { color: #333; font-size: 24px; margin-bottom: 20px; }
        label { display: block; margin-top: 10px; font-weight: bold; font-size: 18px; text-align: left; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ccc; border-radius: 3px; box-sizing: border-box; font-size: 16px; }
        textarea { resize: vertical; min-height: 80px; }
        .btn { padding: 12px 20px; border: none; border-radius: 3px; cursor: pointer; font-size: 18px; text-decoration: none; color: #fff; transition: background-color 0.3s ease-in-out; display: inline-block; width: 100%; box-sizing: border-box; }
        .btn-success { background-color: #28a745; margin-top: 20px; }
        .btn-success:hover { background-color: #218838; }
        .btn-secondary { background-color: #6c757d; margin-top: 10px; }
        .btn-secondary:hover { background-color: #5a6268; }
        /* (Estilos para errores como antes) */
        .alert-danger { background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #f5c6cb; text-align: left; }
        .error-message { color: #721c24; font-size: 14px; margin-top: 5px; display: block; text-align: left; }
    </style>
</head>
<body>
    <form action="{{ route('platillos.update', $platillo->id_platillo) }}" method="POST">
        @csrf @method('PUT')
        <h1>Editando Platillo: {{ $platillo->nombre_platillo }}</h1>

        @if ($errors->any())
            <div class="alert-danger">
                <strong>¡Ups! Hubo un problema:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label for="nombre_platillo">Nombre del Platillo:</label>
            <input type="text" id="nombre_platillo" name="nombre_platillo" value="{{ old('nombre_platillo', $platillo->nombre_platillo) }}" required>
            @error('nombre_platillo') <span class="error-message">{{ $message }}</span> @enderror
        </div>
        <div>
            <label for="precio_platillo">Precio:</label>
            <input type="number" id="precio_platillo" name="precio_platillo" step="0.01" value="{{ old('precio_platillo', $platillo->precio_platillo) }}" required>
            @error('precio_platillo') <span class="error-message">{{ $message }}</span> @enderror
        </div>
        <div>
            <label for="descripcion_platillo">Descripción:</label>
            <textarea id="descripcion_platillo" name="descripcion_platillo" rows="3" required>{{ old('descripcion_platillo', $platillo->descripcion_platillo) }}</textarea>
            @error('descripcion_platillo') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-success">Guardar Cambios</button>

        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
             ← Volver al Menú Principal
        </a>
    </form>
</body>
</html>