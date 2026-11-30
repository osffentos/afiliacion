<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IngresosEspecialesArchivos extends Model
{
    protected $table = 'ingresos_especiales_archivos';
    use SoftDeletes;
}
