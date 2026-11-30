<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EntidadBanco extends Model
{
    protected $table = 'entidad_banco';
    use SoftDeletes;
}
