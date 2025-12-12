<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orden extends Model
{
    use HasFactory;
    
    protected $table = 'ordenes'; 

    protected $primaryKey = 'id_comanda';

    protected $fillable = [
        'mesa',
        'metodo_pago'
    ];


    public function detalles()
    {
        return $this->hasMany(DetalleOrden::class, 'orden_id', 'id_comanda');
    }
}