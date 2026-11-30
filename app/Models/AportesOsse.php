<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AportesOsse extends Model
{
    protected $table = 'aportes_osse';
    use SoftDeletes;
}
