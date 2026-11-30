<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmpresaAfip extends Model
{
    protected $table = 'empresa_afip';
    use SoftDeletes;
}
