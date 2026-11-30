<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LiquidacionItem extends Model
{
    protected $table = 'liquidacion_item';
    use SoftDeletes;
}
