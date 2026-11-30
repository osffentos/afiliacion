<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileSSSDesempleoAfiliado extends Model
{
    protected $table = 'file_sss_desempleo_afiliado';
    use SoftDeletes;

    public function file_sss_desempleo_afiliado()
    {
        return $this->hasOne(FileSSSDesempleoAfiliado::class,'file_id','id');
    }
}
