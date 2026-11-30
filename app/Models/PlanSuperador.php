<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanSuperador extends Model
{
    protected $table = 'plan_superador';
    use SoftDeletes;

    protected $fillable = [
        'descripcion'
    ];
}
