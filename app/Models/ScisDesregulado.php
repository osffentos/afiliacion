<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScisDesregulado extends Model
{
    protected $table = 'scis_desregulados';
    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(ScisDesreguladoItem::class, 'scis_desregulado_id');
    }
}