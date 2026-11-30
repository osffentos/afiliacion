<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSSSMovimiento extends Model
{
    protected $table = 'file_sss_movimiento';
    use SoftDeletes;
}
