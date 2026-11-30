<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArchivosOsde extends Model
{
    protected $table = 'archivos_osde';
    use SoftDeletes;
}
