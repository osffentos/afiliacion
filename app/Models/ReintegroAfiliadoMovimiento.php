<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReintegroAfiliadoMovimiento extends Model
{
    protected $table = 'reintegro_afiliado_movimiento';
    use SoftDeletes;
}
