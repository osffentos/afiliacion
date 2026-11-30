<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExtractoDiarioNeto extends Model
{
    protected $table = 'extracto_diario_neto';
    use SoftDeletes;
}
