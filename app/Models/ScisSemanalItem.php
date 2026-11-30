<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

use App\Models\ScisSemanal;

class ScisSemanalItem extends Model
{
    protected $table = 'scis_semanal_items';
    use SoftDeletes;

    protected $fillable = [
        'scis_semanal_id',
        'afiliado_id',
        'cuil',
        'parentesco_codigo',
        'tipo_parentesco_descripcion',
        'numero_documento',
        'numero_socio',
        'apellido_nombre_afiliado',
        'fecha_nacimiento',
        'incapacidad',
        'localidad',
        'provincia',
        'filial',
        'grupo',
        'fecha_alta',
    ];

    protected $dates = [
        'fecha_nacimiento',
        'fecha_alta',
    ];

    public function scisSemanal()
    {
        return $this->belongsTo(
            ScisSemanal::class,
            'scis_semanal_id'
        );
    }
}