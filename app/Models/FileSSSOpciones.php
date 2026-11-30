<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSSSOpciones extends Model
{
    protected $table = 'file_sss_opciones';
    use SoftDeletes;
}
