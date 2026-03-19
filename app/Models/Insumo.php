<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Insumo extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'Insumos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'unidad_medida',
        'cantidad',
        'cantidad_minima',
    ];

    public $timestamps = false;
}
