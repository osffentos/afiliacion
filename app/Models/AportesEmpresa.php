<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AportesEmpresa extends Model
{
    protected $table = 'aportes_empresa';
    use SoftDeletes;
}
