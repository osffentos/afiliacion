<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoDomicilioSeeder extends Seeder
{
    public function run()
    {
        DB::table('tipo_domicilio')->insert([
            ['codigo'=>'01','descripcion'=>'DOMICILIO COMPLETO','created_at'=>date('Y-m-d')],
            ['codigo'=>'02','descripcion'=>'DOMICILIO RURAL','created_at'=>date('Y-m-d')],
            ['codigo'=>'99','descripcion'=>'SIN ESPECIFICAR','created_at'=>date('Y-m-d')],
        ]);
    }
}
