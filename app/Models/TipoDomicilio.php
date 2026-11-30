<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoDomicilio extends Model
{
    protected $table = 'tipo_domicilio';
    use SoftDeletes;
}
