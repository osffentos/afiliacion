<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSssDetalleImportacionEnviado extends Model
{
    protected $table = 'file_sss_detalle_importacion_enviado';
    use SoftDeletes;
}
