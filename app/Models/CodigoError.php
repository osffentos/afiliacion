<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CodigoError extends Model
{
    protected $table = 'codigo_error';
    use SoftDeletes;
}
