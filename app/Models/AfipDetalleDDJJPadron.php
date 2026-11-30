<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AfipDetalleDDJJPadron extends Model
{
    protected $table = 'afip_detalle_ddjj_padron';
    use SoftDeletes;
}
