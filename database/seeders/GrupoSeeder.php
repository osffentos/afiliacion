<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GrupoSeeder extends Seeder
{
    public function run()
    {
        DB::table('grupo')->insert([
            ['codigo' => '01', 'descripcion' => 'ENCUADRE', 'porcentaje' => 0, 'created_at' => date('Y-m-d')],
            ['codigo' => '02', 'descripcion' => 'PREVENCION', 'porcentaje' => 0, 'created_at' => date('Y-m-d')],
            ['codigo' => '03', 'descripcion' => 'OSDE', 'porcentaje' => 0, 'created_at' => date('Y-m-d')],
            ['codigo' => '04', 'descripcion' => 'PLENIMEDICAL', 'porcentaje' => 0, 'created_at' => date('Y-m-d')],
            ['codigo' => '05', 'descripcion' => 'PRONTOSALUD', 'porcentaje' => 0, 'created_at' => date('Y-m-d')],
            ['codigo' => '06', 'descripcion' => 'JUNTA NACIONAL DE GRANOS', 'porcentaje' => 0, 'created_at' => date('Y-m-d')],
            ['codigo' => '07', 'descripcion' => 'MEMED', 'porcentaje' => 0, 'created_at' => date('Y-m-d')],
            ['codigo' => 'D', 'descripcion' => '20 DE OCTUBRE', 'porcentaje' => 0, 'created_at' => date('Y-m-d')],
            ['codigo' => 'S', 'descripcion' => 'DESREGULADOS SCIS', 'porcentaje' => 0, 'created_at' => date('Y-m-d')],
            ['codigo' => '99', 'descripcion' => 'SIN ESPECIFICAR', 'porcentaje' => 0, 'created_at' => date('Y-m-d')],
        ]);
    }
}
