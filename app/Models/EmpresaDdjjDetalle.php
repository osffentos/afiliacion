<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmpresaDdjjDetalle extends Model
{
    protected $table = 'empresa_ddjj_detalle';
    use SoftDeletes;
}
