<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AfiliadoSeguimiento extends Model
{
    protected $table = 'afiliado_seguimiento';
    use SoftDeletes;
}
