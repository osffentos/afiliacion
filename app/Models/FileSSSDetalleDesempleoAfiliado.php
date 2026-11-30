<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSSSDetalleDesempleoAfiliado extends Model
{
    protected $table = 'file_sss_detalle_desempleo_afiliado';
    use SoftDeletes;
    
}
