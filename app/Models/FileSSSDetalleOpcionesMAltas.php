<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSSSDetalleOpcionesMAltas extends Model
{
    protected $table = 'file_sss_detalle_opciones_m_altas';
    use SoftDeletes;
}
