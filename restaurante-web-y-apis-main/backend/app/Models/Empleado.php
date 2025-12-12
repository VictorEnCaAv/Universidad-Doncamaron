<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Empleado extends Authenticatable
{
    use HasFactory;

    protected $primaryKey = 'Id_empleado';
    
    protected $fillable = [
        'nombre_empleado',
        'correo_empleado',
        'rfc_empleado',
        'contraseña_empleado',
        'celular_empleado'
    ];

    public function getAuthPassword()
    {
        return $this->contraseña_empleado;
    }
}