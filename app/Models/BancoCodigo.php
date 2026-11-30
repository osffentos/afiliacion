<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BancoCodigo extends Model
{
    protected $table = 'banco_codigo';
    use SoftDeletes;
}
