<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSSSDesempleo extends Model
{
    protected $table = 'file_sss_desempleo';
    use SoftDeletes;

    public function file_sss_detalle_desempleo()
    {
        return $this->hasMany(FileSSSDetalleDesempleo::class,'file_id','id');
    }

    public function file_sss_desempleo_afiliado()
    {
        return $this->hasOne(FileSSSDesempleoAfiliado::class,'file_id','id');
    }

    public function file_sss_detalle_desempleo_afiliado()
    {
        return $this->hasManyThrough(FileSSSDetalleDesempleoAfiliado::class, FileSSSDesempleoAfiliado::class,'file_id','file_id','id','id');
    }
}
