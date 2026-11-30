<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EntidadContacto extends Model
{
    protected $table = 'entidad_contacto';
    use SoftDeletes;
}
