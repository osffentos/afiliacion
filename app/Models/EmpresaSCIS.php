<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmpresaSCIS extends Model
{
    protected $table = 'empresa_scis';
    use SoftDeletes;
}
