<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoSexo extends Model
{
    protected $table = 'tipo_sexo';
    use SoftDeletes;
}
