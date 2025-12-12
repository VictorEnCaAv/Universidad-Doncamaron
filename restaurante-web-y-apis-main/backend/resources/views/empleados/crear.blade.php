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
        .form-control:focus { border-color: #7c3aed; outline: none; box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1); }
        .btn-submit { width: 100%; background: #7c3aed; color: white; padding: 14px; border: none; border-radius: 10px; font-size: 1.1em; font-weight: 600; cursor: pointer; transition: background 0.3s; margin-top: 10px; }
        .btn-submit:hover { background: #6d28d9; }
        .btn-cancel { display: block; text-align: center; margin-top: 20px; color: #64748b; text-decoration: none; font-weight: 500; }
        .error-msg { color: #ef4444; font-size: 0.85em; margin-top: 5px; }
    </style>
    @endpush

    <div class="form-wrapper">
        <div class="form-card">
            <div class="form-header">
                <div style="font-size: 3em; color: #7c3aed; margin-bottom: 10px;"><i class="fas fa-user-plus"></i></div>
                <h1>Registrar Empleado</h1>
                <p>Crear una nueva cuenta de acceso al sistema</p>
            </div>

            <form method="post" action="{{ route('empleados.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Nombre Completo</label>
                        <input type="text" name="nombre_empleado" class="form-control" value="{{ old('nombre_empleado') }}" required>
                        @error('nombre_empleado') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Correo Electrónico</label>
                        <input type="email" name="correo_empleado" class="form-control" value="{{ old('correo_empleado') }}" required>
                        @error('correo_empleado') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Rol de Acceso</label>
                        <select name="role" class="form-control" required>
                            <option value="">-- Seleccionar --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                        @error('role') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>RFC</label>
                        <input type="text" name="rfc_empleado" class="form-control" value="{{ old('rfc_empleado') }}" required>
                        @error('rfc_empleado') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Celular</label>
                        <input type="tel" name="celular_empleado" class="form-control" value="{{ old('celular_empleado') }}" required>
                        @error('celular_empleado') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group full-width">
                        <label>Contraseña</label>
                        <input type="password" name="contraseña_empleado" class="form-control" required>
                        @error('contraseña_empleado') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                <button type="submit" class="btn-submit">Registrar Empleado</button>
                <a href="{{ route('empleados.index') }}" class="btn-cancel">Cancelar</a>
            </form>
        </div>
    </div>
</x-app-layout>