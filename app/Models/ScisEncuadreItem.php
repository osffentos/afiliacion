<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScisEncuadreItem extends Model
{
    protected $table = 'scis_encuadre_items';
    //protected $guarded = [];
    //protected $casts = ['datos' => 'array', 'encontrado' => 'boolean'];

    public function scisEncuadre()
    {
        return $this->belongsTo(ScisEncuadre::class, 'scis_encuadre_id');
    }
}