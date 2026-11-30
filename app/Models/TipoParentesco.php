<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoParentesco extends Model
{
    protected $table = 'tipo_parentesco';
    use SoftDeletes;
}
