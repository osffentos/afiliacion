<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScisEncuadre extends Model
{
    protected $table = 'scis_encuadre';
    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(ScisEncuadreItem::class, 'scis_encuadre_id');
    }
}