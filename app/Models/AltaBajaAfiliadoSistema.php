<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AltaBajaAfiliadoSistema extends Model
{
    protected $table = 'alta_baja_afiliado_sistema';
    use SoftDeletes;

    protected $fillable = [
        // ...
        'id_usuario',
    ];
}
