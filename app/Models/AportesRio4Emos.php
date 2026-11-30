<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AportesRio4Emos extends Model
{
    protected $table = 'aportes_rio_4_emos';
    use SoftDeletes;
}
