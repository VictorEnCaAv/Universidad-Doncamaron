<x-app-layout>
    @push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #7c3aed; /* Morado para Empleados */
            --primary-dark: #6d28d9;
            --bg-app: #f8fafc;
            --text-main: #1e293b;
            --text-light: #64748b;
        }

        body { background-color: var(--bg-app); background-image: none; }

        .main-container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }

        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .header-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; gap: 20px; }

        .page-title { font-size: 1.8em; font-weight: 800; color: var(--text-main); margin: 0; display: flex; align-items: center; gap: 10px; }

        .btn-create {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white; padding: 12px 24px; border-radius: 10px; font-weight: 600;
            text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
            transition: all 0.3s; box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
        }
        .btn-create:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(124, 58, 237, 0.4); }

        .btn-back { color: var(--text-light); text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; gap: 5px; transition: color 0.2s; }
        .btn-back:hover { color: var(--primary); }

        .search-box { position: relative; width: 100%; max-width: 400px; }
        .search-input { width: 100%; padding: 12px 15px 12px 45px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; transition: border-color 0.3s; }
        .search-input:focus { border-color: var(--primary); }
        .search-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; }

        .table-container { overflow-x: auto; border-radius: 10px; border: 1px solid #e2e8f0; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        thead th { background-color: #f8fafc; color: var(--text-light); font-weight: 600; padding: 15px 20px; border-bottom: 1px solid #e2e8f0; text-transform: uppercase; font-size: 0.85em; }
        tbody td { padding: 15px 20px; border-bottom: 1px solid #e2e8f0; color: var(--text-main); vertical-align: middle; }
        tbody tr:hover { background-color: #f1f5f9; }

        /* Badges de Rol */
        .role-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.85em; font-weight: 600; }
        .role-admin { background-color: #f3e8ff; color: #7c3aed; }
        .role-cajero { background-color: #dcfce7; color: #16a34a; }
        .role-user { background-color: #f1f5f9; color: #64748b; }

        .action-btn { width: 35px; height: 35px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: white; border: none; cursor: pointer; transition: transform 0.2s; margin-right: 5px; text-decoration: none; }
        .action-btn:hover { transform: scale(1.1); }
        .btn-edit { background-color: #f59e0b; }
        .btn-delete { background-color: #ef4444; }
    </style>
    @endpush

    <div class="main-container">
        <div style="margin-bottom: 20px;">
            <a href="{{ route('dashboard') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Volver al Menú</a>
        </div>

        @if (session('success'))
            <div style="background-color: #d1fae5; color: #065f46; padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #a7f3d0;">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="header-actions">
                <h1 class="page-title"><i class="fas fa-users-cog" style="color: var(--primary);"></i> Gestión de Empleados</h1>
                <a href="{{ route('empleados.create') }}" class="btn-create"><i class="fas fa-user-plus"></i> Registrar Empleado</a>
            </div>

            <div style="margin-bottom: 20px;">
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="search-input" placeholder="Buscar por nombre, correo o RFC...">
                </div>
            </div>

            <div class="table-container">
                <table id="empleadosTable">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Rol</th>
                            <th>Contacto</th>
                            <th>RFC</th>
                            <th style="text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($empleados as $empleado)
                            <tr>
                                <td>
                                    <div style="font-weight: 700;">{{ $empleado->nombre_empleado }}</div>
                                    <div style="font-size: 0.9em; color: #64748b;">ID: {{ $empleado->Id_empleado }}</div>
                                </td>
                                <td>
                                    @if($empleado->hasRole('Administrador'))
                                        <span class="role-badge role-admin"><i class="fas fa-shield-alt"></i> Admin</span>
                                    @elseif($empleado->hasRole('Cajero'))
                                        <span class="role-badge role-cajero"><i class="fas fa-cash-register"></i> Cajero</span>
                                    @else
                                        <span class="role-badge role-user">Sin Rol</span>
                                    @endif
                                </td>
                                <td>
                                    <div><i class="fas fa-envelope" style="color: #94a3b8; width: 20px;"></i> {{ $empleado->correo_empleado }}</div>
                                    <div style="margin-top: 4px;"><i class="fas fa-phone" style="color: #94a3b8; width: 20px;"></i> {{ $empleado->celular_empleado }}</div>
                                </td>
                                <td style="font-family: monospace;">{{ $empleado->rfc_empleado }}</td>
                                <td style="text-align: center;">
                                    <div style="display: flex; justify-content: center; gap: 5px;">
                                        <a href="{{ route('empleados.edit', $empleado->Id_empleado) }}" class="action-btn btn-edit" title="Editar">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <form id="delete-form-{{ $empleado->Id_empleado }}" 
      action="{{ route('empleados.destroy', $empleado->Id_empleado) }}" 
      method="POST" 
      style="display:inline;">
    @csrf
    @method('DELETE')
    
    <button type="button" class="action-btn btn-delete" 
            onclick="confirmarEliminacion(event, 'delete-form-{{ $empleado->Id_empleado }}')" 
            title="Eliminar">
        <i class="fas fa-trash"></i>
    </button>
</form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#empleadosTable tbody tr');
            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    </script>
    @endpush
</x-app-layout>