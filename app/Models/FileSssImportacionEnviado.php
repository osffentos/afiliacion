<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSssImportacionEnviado extends Model
{
    protected $table = 'file_sss_importacion_enviado';
    use SoftDeletes;
}
