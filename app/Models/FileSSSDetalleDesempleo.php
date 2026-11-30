<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSSSDetalleDesempleo extends Model
{
    protected $table = 'file_sss_detalle_desempleo';
    use SoftDeletes;
}
