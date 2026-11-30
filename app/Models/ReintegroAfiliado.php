<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReintegroAfiliado extends Model
{
    protected $table = 'reintegro_afiliado';
    use SoftDeletes;
}
