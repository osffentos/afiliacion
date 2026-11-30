<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoSexoSeeder extends Seeder
{
    public function run()
    {
        DB::table('tipo_sexo')->insert([
            ['codigo' => 'F','descripcion'=>'Femenino','created_at'=>date('Y-m-d')],
            ['codigo' => 'M','descripcion'=>'Masculino','created_at'=>date('Y-m-d')],
            ['codigo' => 'N','descripcion'=>'Sin Identificar','created_at'=>date('Y-m-d')]
        ]);
    }
}
