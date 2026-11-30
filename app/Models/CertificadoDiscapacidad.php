<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CertificadoDiscapacidad extends Model
{
    protected $table = 'certificado_discapacidad';
    use SoftDeletes;
}
