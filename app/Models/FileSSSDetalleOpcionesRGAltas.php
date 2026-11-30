<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSSSDetalleOpcionesRGAltas extends Model
{
    protected $table = 'file_sss_detalle_opciones_rg_altas';
    use SoftDeletes;
}
