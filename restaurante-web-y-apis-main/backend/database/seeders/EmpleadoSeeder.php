<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Empleado; 

class EmpleadoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Empleado::updateOrCreate(
            ['correo_empleado' => 'eduardo@gmail.com'], 
            [ 
                'nombre_empleado' => 'eduardo',
                'rfc_empleado' => '123123',
                'contraseña_empleado' => Hash::make('123'),
                'celular_empleado' => '6671903911'
            ]
        );

       
        $admin->assignRole('Administrador');
    }
}