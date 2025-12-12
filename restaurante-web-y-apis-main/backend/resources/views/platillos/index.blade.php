<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Platillos</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f2f2f2; background-image: url("{{ asset('images/fondo_platillo.jpg') }}"); background-size: cover; background-position: center; margin: 0; padding: 20px; }
        h1 { background-color: rgba(51, 51, 51, 0.8); color: #fff; text-align: center; padding: 10px 0; margin: 0 0 20px 0; border-radius: 5px; }
        table { border-collapse: collapse; width: 80%; margin: 20px auto; background-color: #fff; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        th, td { border: 1px solid #ddd; text-align: left; padding: 8px; }
        th { background-color: #333; color: #fff; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .action-button { cursor: pointer; width: 20px; height: 20px; margin-right: 5px; vertical-align: middle; }
        .btn-crear { display: inline-block; padding: 10px 15px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .alert-success { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 0 auto 15px auto; width: 80%; }
        .action-cell { display: flex; align-items: center; border: none; }
        tr:nth-child(even) .action-cell { background-color: transparent; }
        .delete-form { margin: 0; padding: 0; display: inline-block; vertical-align: middle; }
        .delete-button { background: none; border: none; cursor: pointer; padding: 0; margin: 0; display: inline; }
        .btn-container { width: 80%; margin: 0 auto 15px auto; display: flex; justify-content: space-between; align-items: center; } /* Contenedor para botones */
        .btn-volver { padding: 8px 15px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-volver:hover { background-color: #5a6268; }
        .btn-crear:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <h1>Consulta de Platillos</h1>

    <div class="btn-container">
        <a href="{{ route('dashboard') }}" class="btn-volver">
            ← Volver al Menú
        </a>
        <a href="{{ route('platillos.create') }}" class="btn-crear">
            + Crear Nuevo Platillo
        </a>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th> <th>Nombre</th> <th>Precio</th> <th>Descripción</th> <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($platillos as $platillo)
                <tr>
                    <td>{{ $platillo->id_platillo }}</td>
                    <td>{{ $platillo->nombre_platillo }}</td>
                    <td>${{ $platillo->precio_platillo }}</td>
                    <td>{{ $platillo->descripcion_platillo }}</td>
                    <td class="action-cell">
                        <a href="{{ route('platillos.edit', $platillo->id_platillo) }}">
                            <img src="{{ asset('images/modificar.png') }}" alt="Modificar" class="action-button">
                        </a>
                        <form action="{{ route('platillos.destroy', $platillo->id_platillo) }}" method="POST" class="delete-form">
                            @csrf @method('DELETE')
                            <button type="submit" class="delete-button" onclick="return confirm('¿Eliminar platillo?')">
                                <img src="{{ asset('images/eliminar.png') }}" alt="Eliminar" class="action-button">
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>