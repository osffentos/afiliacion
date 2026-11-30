<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrdenPago extends Model
{
    protected $table = 'orden_pago';
    use SoftDeletes;
}
