<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoDocumentoSeeder extends Seeder
{
    public function run()
    {
        DB::table('tipo_documento')->insert([
            ['codigo'=>'DU','descripcion'=>'DOCUMENTO UNICO','created_at'=>date('Y-m-d')],
            ['codigo'=>'LE','descripcion'=>'LIBRETA DE ENROLAMIENTO','created_at'=>date('Y-m-d')],
            ['codigo'=>'LC','descripcion'=>'LIBRETA CIVICA','created_at'=>date('Y-m-d')],
            ['codigo'=>'PA','descripcion'=>'PASAPORTE','created_at'=>date('Y-m-d')],
            ['codigo'=>'CM','descripcion'=>'CERTIFICADO MIGRATORIO','created_at'=>date('Y-m-d')],
            ['codigo'=>'ET','descripcion'=>'EN TRAMITE','created_at'=>date('Y-m-d')],
            ['codigo'=>'','descripcion'=>'SIN IDENTIFICAR','created_at'=>date('Y-m-d')],
        ]);
    }
}
