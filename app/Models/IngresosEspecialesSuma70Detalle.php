<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IngresosEspecialesSuma70Detalle extends Model
{
    protected $table = 'ingresos_especiales_suma_70_detalle';
    use SoftDeletes;
}
