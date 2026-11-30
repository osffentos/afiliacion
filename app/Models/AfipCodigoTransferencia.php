<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AfipCodigoTransferencia extends Model
{
    protected $table = 'afip_codigo_transferencia';
    use SoftDeletes;
}
