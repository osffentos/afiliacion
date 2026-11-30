<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AfipDetalleTransExternas extends Model
{
    protected $table = 'afip_detalle_trans_externas';
    use SoftDeletes;
}
