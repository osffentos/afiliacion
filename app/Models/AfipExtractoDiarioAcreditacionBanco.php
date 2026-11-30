<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AfipExtractoDiarioAcreditacionBanco extends Model
{
    protected $table = 'afip_extracto_diario_acreditacion_banco';
    use SoftDeletes;
}
