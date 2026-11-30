<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AportesNomenclatura extends Model
{
    protected $table = 'aportes_nomenclatura';
    use SoftDeletes;
}
