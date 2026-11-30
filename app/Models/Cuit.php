<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cuit extends Model
{
    protected $table = 'cuit';
    use SoftDeletes;

    protected $fillable = [
        'id_plan_superador',
        'cuit',
        'razon_social',
        'fecha_inicio',
        'fecha_baja',
        'plan_superador'
    ];
}
