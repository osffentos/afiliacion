<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSSSDetalleAceptadoRechazado extends Model
{
    protected $table = 'file_sss_detalle_aceptado_rechazado';
    use SoftDeletes;
}
