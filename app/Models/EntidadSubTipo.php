<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EntidadSubTipo extends Model
{
    protected $table = 'entidad_sub_tipo';
    use SoftDeletes;
}
