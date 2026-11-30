<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FacturaHospital extends Model
{
    protected $table = 'factura_hospital';
    use SoftDeletes;

    function facturaHospitalItems() {
        return $this->hasMany(FacturaHospitalItem::class, 'factura_hospital_id');
    }

    function institucion() {
        return $this->hasOne(Institucion::class, 'id', 'institucion_id');
    }

    function hospital() {
        return $this->hasOne(Hospital::class, 'id', 'hospital_id');
    }

    function facturaHospitalArchivos() {
        return $this->hasMany(FacturaHospitalArchivos::class, 'factura_hospital_id');

    }
}
