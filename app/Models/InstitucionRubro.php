<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InstitucionRubro extends Model
{
    protected $table = 'institucion_rubro';
    use SoftDeletes;
}
