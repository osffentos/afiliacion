<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IngresosEspecialesSumarteDetalle extends Model
{
    protected $table = 'ingresos_especiales_sumarte_detalle';
    use SoftDeletes;
}
