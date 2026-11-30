<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FacturaHospitalArchivos extends Model
{
    protected $table = 'factura_hospital_archivos';
    use SoftDeletes;
}
