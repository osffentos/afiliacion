<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConsultaUser extends Model
{
    protected $table = 'consulta_user';
    use SoftDeletes;
}
