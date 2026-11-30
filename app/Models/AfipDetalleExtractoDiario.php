<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AfipDetalleExtractoDiario extends Model
{
    protected $table = 'afip_detalle_extracto_diario';
    use SoftDeletes;
}
