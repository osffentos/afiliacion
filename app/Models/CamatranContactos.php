<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CamatranContactos extends Model
{
    protected $table = 'camatran_contactos';
    use SoftDeletes;
}
