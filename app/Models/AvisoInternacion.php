<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AvisoInternacion extends Model
{
    protected $table = 'aviso_internacion';
    use SoftDeletes;
}
