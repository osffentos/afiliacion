<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Institucion extends Model
{
    protected $table = 'institucion';
    use SoftDeletes;

    public function hospitales() {
        return $this->hasMany(Hospital::class, 'institucion_id');
    }
}
