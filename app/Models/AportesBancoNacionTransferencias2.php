<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AportesBancoNacionTransferencias2 extends Model
{
    protected $table = 'aportes_banco_nacion_transferencias_2';
    use SoftDeletes;
}
