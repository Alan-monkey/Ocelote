<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class CargaRepartidor extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'cargas_repartidor';

    protected $fillable = [
        'repartidor_id',
        'repartidor_nombre',
        'productos',        // array: [{producto_id, nombre, precio, cantidad}]
        'estado',           // 'cargado' | 'en_ruta' | 'completado'
        'fecha_carga',
        'creado_por',
    ];

    public $timestamps = false;
}
