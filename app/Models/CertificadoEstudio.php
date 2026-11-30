<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CertificadoEstudio extends Model
{
    protected $table = 'certificado_estudio';
    use SoftDeletes;
}
