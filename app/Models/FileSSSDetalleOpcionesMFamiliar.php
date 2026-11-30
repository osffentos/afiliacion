<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSSSDetalleOpcionesMFamiliar extends Model
{
    protected $table = 'file_sss_detalle_opciones_m_familiar';
    use SoftDeletes;
}
