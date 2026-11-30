<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoIncapacidad extends Model
{
    protected $table = 'tipo_incapacidad';
    use SoftDeletes;
}
