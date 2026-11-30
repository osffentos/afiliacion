<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileAvisoInternacion extends Model
{
    protected $table = 'file_aviso_internacion';
    use SoftDeletes;
}
