<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

use App\Models\ScisSemanalItem;

class ScisSemanal extends Model
{
    protected $table = 'scis_semanal';
    use SoftDeletes;

    protected $fillable = [
        'path',
        'desde',
        'hasta'
    ];

    public function items()
    {
        return $this->hasMany(
            ScisSemanalItem::class,
            'scis_semanal_id'
        );
    }
}
