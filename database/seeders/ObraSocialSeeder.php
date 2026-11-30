<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ObraSocialSeeder extends Seeder
{
    public function run()
    {
        DB::table('obra_social')->insert([
            [
                'codigo' => '125301',
                'descripcion' => 'O.S FEDERAL DE LA FEDERACION NACIONAL DE TRABAJADORES DE O.SANITARIAS',
                'domicilio' => '',
                'localidad' => '',
                'telefono' => '',
                'created_at' => date('Y-m-d')
            ]
        ]);
    }
}
