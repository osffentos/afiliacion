<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoBeneficiario extends Model
{
    protected $table = 'tipo_beneficiario';
    use SoftDeletes;
}
