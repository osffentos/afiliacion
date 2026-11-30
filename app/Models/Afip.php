<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Afip extends Model
{
    protected $table = 'afip';
    use SoftDeletes;
}
