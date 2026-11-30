<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Afiliado extends Model
{
    protected $table = 'afiliado';
    use SoftDeletes;

    function AltaBajaAfiliadoSistema() {
        return $this->hasMany(AltaBajaAfiliadoSistema::class, 'afiliado_id', 'id');
    }
    function AltaBajaAfiliadoSSS() {
        return $this->hasMany(AltaBajaAfiliadoSSS::class, 'afiliado_id', 'id');
    }
    function AltaBajaAfiliadoSSSRecive() {
        return $this->hasMany(AltaBajaAfiliadoSSSRecive::class, 'afiliado_id', 'id');
    }
    function AfipDetalleTransDiarias() {
        return $this->hasMany(AfipDetalleTransDiarias::class,'CUITAPO', 'cuil_titular');
    }
}
