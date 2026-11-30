<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSSS extends Model
{
    protected $table = 'file_sss';
    use SoftDeletes;
}
