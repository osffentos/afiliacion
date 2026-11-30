<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArchivosAportes extends Model
{
    protected $table = 'archivos_aportes';
    use SoftDeletes;
}
