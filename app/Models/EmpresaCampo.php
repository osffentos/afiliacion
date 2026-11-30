<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmpresaCampo extends Model
{
    protected $table = 'empresa_campo';
    use SoftDeletes;
}
