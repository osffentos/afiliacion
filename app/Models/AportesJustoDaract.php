<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AportesJustoDaract extends Model
{
    protected $table = 'aportes_justo_daract';
    use SoftDeletes;
}
