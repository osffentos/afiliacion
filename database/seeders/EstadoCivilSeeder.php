<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstadoCivilSeeder extends Seeder
{
    public function run()
    {
        DB::table('estado_civil')->insert([
            [
                'codigo' => '00',
                'descripcion' => 'SIN IDENTIFICAR',
                'created_at' => date('Y-m-d'),
            ],
            [
                'codigo' => '01',
                'descripcion' => 'SOLTERO',
                'created_at' => date('Y-m-d'),
            ],
            [
                'codigo' => '02',
                'descripcion' => 'CASADO',
                'created_at' => date('Y-m-d'),
            ],
            [
                'codigo' => '03',
                'descripcion' => 'VIUDO',
                'created_at' => date('Y-m-d'),
            ],
            [
                'codigo' => '04',
                'descripcion' => 'SEPARADO LEGAL',
                'created_at' => date('Y-m-d'),
            ],
            [
                'codigo' => '05',
                'descripcion' => 'SEPARADO DE HECHO',
                'created_at' => date('Y-m-d'),
            ],
            [
                'codigo' => '06',
                'descripcion' => 'DIVORCIADO',
                'created_at' => date('Y-m-d'),
            ],
            [
                'codigo' => '07',
                'descripcion' => 'CONVIVENCIA',
                'created_at' => date('Y-m-d'),
            ],
            [
                'codigo' => '99',
                'descripcion' => 'SIN IDENTIFICAR',
                'created_at' => date('Y-m-d'),
            ],
        ]);
    }
}
