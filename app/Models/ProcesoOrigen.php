<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcesoOrigen extends Model
{
    protected $table = 'proceso_origen';
    use SoftDeletes;
}
