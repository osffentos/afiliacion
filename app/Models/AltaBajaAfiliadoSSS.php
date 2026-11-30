<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AltaBajaAfiliadoSSS extends Model
{
    protected $table = 'alta_baja_afiliado_sss';
    use SoftDeletes;
}
