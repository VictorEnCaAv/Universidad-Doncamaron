<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Resetear roles y permisos cacheados
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // --- Crear Permisos ---
        // (Nombra permisos como "ver", "crear", "editar", "eliminar")

        // Permisos para Platillos
        Permission::updateOrCreate(['name' => 'ver platillos']);
        Permission::updateOrCreate(['name' => 'crear platillos']);
        Permission::updateOrCreate(['name' => 'editar platillos']);
        Permission::updateOrCreate(['name' => 'eliminar platillos']);

        // Permisos para Empleados
        Permission::updateOrCreate(['name' => 'ver empleados']);
        Permission::updateOrCreate(['name' => 'crear empleados']);
        Permission::updateOrCreate(['name' => 'editar empleados']);
        Permission::updateOrCreate(['name' => 'eliminar empleados']);

        // Permisos para Órdenes
        Permission::updateOrCreate(['name' => 'ver ordenes']);
        Permission::updateOrCreate(['name' => 'crear ordenes']);
        Permission::updateOrCreate(['name' => 'eliminar ordenes']);
        Permission::updateOrCreate(['name' => 'generar ticket']);


        // --- Crear Roles y Asignar Permisos ---

        // Rol de Administrador (puede hacerlo todo)
        $adminRole = Role::updateOrCreate(['name' => 'Administrador']);
        $adminRole->givePermissionTo(Permission::all()); // Darle todos los permisos

        // Rol de Cajero/Mesero
        $cajeroRole = Role::updateOrCreate(['name' => 'Cajero']);
        $cajeroRole->givePermissionTo([
            'ver platillos',
            'ver ordenes',
            'crear ordenes',
            'generar ticket'
        ]);

        // (Puedes crear más roles si lo necesitas, ej. "Cocinero")
    }
}