<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubGrupo extends Model
{
    protected $table = 'sub_grupo';
    use SoftDeletes;
}
