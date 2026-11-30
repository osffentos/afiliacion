<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProvinciaAfip extends Model
{
    protected $table = 'provincia_afip';
    use SoftDeletes;
}
