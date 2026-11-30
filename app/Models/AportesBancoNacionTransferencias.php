<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AportesBancoNacionTransferencias extends Model
{
    protected $table = 'aportes_banco_nacion_transferencias';
    use SoftDeletes;
}
