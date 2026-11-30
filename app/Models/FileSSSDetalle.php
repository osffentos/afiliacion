<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSSSDetalle extends Model
{
    protected $table = 'file_sss_detalle';
    use SoftDeletes;
}
