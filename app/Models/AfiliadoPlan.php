<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AfiliadoPlan extends Model
{
    protected $table = 'afiliado_plan';
    use SoftDeletes;

    protected $fillable = [
        'id_afiliado',
        'id_plan_superador',
        'path',
        'fecha_inicio',
        'fecha_fina',
    ];
}
