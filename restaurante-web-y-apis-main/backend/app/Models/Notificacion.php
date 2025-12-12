<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;


class Notificacion extends Model
{
    protected $connection = 'mongodb'; 
       

    protected $collection = 'notificaciones'; 

    protected $fillable = [
        'orden_id',     
        'mensaje',
        'tipo',
        'leida',
    ];

    protected $primaryKey = '_id'; 
}
