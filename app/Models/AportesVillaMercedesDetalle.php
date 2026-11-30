<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AportesVillaMercedesDetalle extends Model
{
    protected $table = 'aportes_villa_mercedes_detalle';
    use SoftDeletes;
}
