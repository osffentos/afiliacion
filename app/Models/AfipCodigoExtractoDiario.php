<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AfipCodigoExtractoDiario extends Model
{
    protected $table = 'afip_codigo_extracto_diario';
    use SoftDeletes;
}
