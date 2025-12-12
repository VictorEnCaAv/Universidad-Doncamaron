<x-app-layout>
    @push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8fafc; background-image: none; }
        .form-wrapper { min-height: calc(100vh - 100px); display: flex; justify-content: center; align-items: center; padding: 20px; }
        .form-card { background: white; width: 100%; max-width: 600px; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
        .form-header { text-align: center; margin-bottom: 30px; }
        .form-header h1 { font-size: 1.8em; font-weight: 800; color: #1e293b; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 20px; }
        .full-width { grid-column: span 2; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #334155; font-size: 0.9em; }
        .form-control { width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 1em; transition: all 0.3s; box-sizing: border-box; }
        .form-control:focus { border-color: #f59e0b; outline: none; box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1); } /* Naranja para editar */
        .btn-submit { width: 100%; background: #f59e0b; color: white; padding: 14px; border: none; border-radius: 10px; font-size: 1.1em; font-weight: 600; cursor: pointer; transition: background 0.3s; margin-top: 10px; }
        .btn-submit:hover { background: #d97706; }
        .btn-cancel { display: block; text-align: center; margin-top: 20px; color: #64748b; text-decoration: none; font-weight: 500; }
        .error-msg { color: #ef4444; font-size: 0.85em; margin-top: 5px; }
        .hint { font-size: 0.85em; color: #94a3b8; margin-top: 5px; display: block; }
    </style>
    @endpush

    <div class="form-wrapper">
        <div class="form-card">
            <div class="form-header">
                <div style="font-size: 3em; color: #f59e0b; margin-bottom: 10px;"><i class="fas fa-user-edit"></i></div>
                <h1>Modificar Empleado</h1>
            </div>

            <form method="post" action="{{ route('empleados.update', $empleado->Id_empleado) }}">
                @csrf @method('PUT')
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Nombre Completo</label>
                        <input type="text" name="nombre_empleado" class="form-control" value="{{ old('nombre_empleado', $empleado->nombre_empleado) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Correo Electrónico</label>
                        <input type="email" name="correo_empleado" class="form-control" value="{{ old('correo_empleado', $empleado->correo_empleado) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Rol de Acceso</label>
                        <select name="role" class="form-control" required>
                            <option value="">-- Seleccionar --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}" @if($empleado->hasRole($role->name)) selected @endif>{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>RFC</label>
                        <input type="text" name="rfc_empleado" class="form-control" value="{{ old('rfc_empleado', $empleado->rfc_empleado) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Celular</label>
                        <input type="tel" name="celular_empleado" class="form-control" value="{{ old('celular_empleado', $empleado->celular_empleado) }}" required>
                    </div>

                    <div class="form-group full-width">
                        <label>Nueva Contraseña</label>
                        <input type="password" name="contraseña_empleado" class="form-control" placeholder="********">
                        <span class="hint">Déjalo vacío si no quieres cambiar la contraseña.</span>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Guardar Cambios</button>
                <a href="{{ route('empleados.index') }}" class="btn-cancel">Cancelar</a>
            </form>
        </div>
    </div>
</x-app-layout>