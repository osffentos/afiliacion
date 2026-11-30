<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoParentescoSeeder extends Seeder
{
    public function run()
    {
        DB::table('tipo_parentesco')->insert([
            ['codigo'=>'00','descripcion'=>'TITULAR'],
            ['codigo'=>'01','descripcion'=>'CONYUGE'],
            ['codigo'=>'02','descripcion'=>'CONCUBINA/O'],
            ['codigo'=>'03','descripcion'=>'HIJO SOLTERO MENOR DE 21'],
            ['codigo'=>'04','descripcion'=>'HIJO SOLTERO DE 21 A 25 CURSANDO ESTUDIOS REGULARES'],
            ['codigo'=>'05','descripcion'=>'HIJO DE CONYUGE SOLTERO MENOR 21'],
            ['codigo'=>'06','descripcion'=>'HIJO DE CONYUGE SOLTERO DE 21 A 25 AÑOS CURSANDO ESTU REGULARES'],
            ['codigo'=>'07','descripcion'=>'MENOR BAJO GUARDA O TUTELA'],
            ['codigo'=>'08','descripcion'=>'FAMILIAR A CARGO'],
            ['codigo'=>'09','descripcion'=>'MAYOR DE 25 AÑOS DISCAPACITADO'],
        ]);
    }
}
