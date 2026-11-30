<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmpresaDdjjArchivo extends Model
{
    protected $table = 'empresa_ddjj_archivo';
    use SoftDeletes;
}
