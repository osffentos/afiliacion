<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoIncapacidadSeeder extends Seeder
{
    public function run()
    {
        DB::table('tipo_incapacidad')->insert([
            ['codigo'=>'00','descripcion'=>'NO DISCAPACIDAD','created_at'=>date('Y-m-d')],
            ['codigo'=>'01','descripcion'=>'DISCAPACIDAD','created_at'=>date('Y-m-d')],
            ['codigo'=>'99','descripcion'=>'SIN ESPECIFICAR','created_at'=>date('Y-m-d')],
        ]);
    }
}
