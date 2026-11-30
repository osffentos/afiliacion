<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NovedadUser extends Model
{
    protected $table = 'novedad_user';
    use SoftDeletes;
}
