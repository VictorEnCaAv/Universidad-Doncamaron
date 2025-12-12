<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleOrden extends Model
{
    use HasFactory;

    protected $table = 'detalles_orden';

    protected $primaryKey = 'id_detalle';

    protected $fillable = [
        'orden_id',
        'plato_id',
        'cantidad'
    ];

    public function platillo()
    {
        return $this->belongsTo(Platillo::class, 'plato_id', 'id_platillo');
    }
}