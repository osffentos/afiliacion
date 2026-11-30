<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AportesVillaMercedes extends Model
{
    protected $table = 'aportes_villa_mercedes';
    use SoftDeletes;
}
