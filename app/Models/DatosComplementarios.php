<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DatosComplementarios extends Model
{
    protected $table = 'datos_complementarios';
    use SoftDeletes;
}
