<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AportesJustoDaractDetalle extends Model
{
    protected $table = 'aportes_justo_daract_detalle';
    use SoftDeletes;
}
