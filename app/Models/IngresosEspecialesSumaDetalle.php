<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IngresosEspecialesSumaDetalle extends Model
{
    protected $table = 'ingresos_especiales_suma_detalle';
    use SoftDeletes;
}
