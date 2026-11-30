<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AportesRio4EmosDetalle extends Model
{
    protected $table = 'aportes_rio_4_emos_detalle';
    use SoftDeletes;
}
