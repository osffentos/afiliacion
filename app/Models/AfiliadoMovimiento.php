<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AfiliadoMovimiento extends Model
{
    protected $table = 'afiliado_movimiento';
    use SoftDeletes;
}
