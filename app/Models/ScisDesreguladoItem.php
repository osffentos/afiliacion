<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScisDesreguladoItem extends Model
{
    protected $table = 'scis_desregulados_items';
    protected $guarded = [];
    protected $casts = ['datos' => 'array', 'encontrado' => 'boolean'];

    public function scisDesregulado()
    {
        return $this->belongsTo(ScisDesregulado::class, 'scis_desregulado_id');
    }
}