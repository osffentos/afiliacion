<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmpresaCampoSeeder extends Seeder
{
    public function run()
    {
        DB::table('empresa_campo')->insert([
            ['codigo' => '1', 'descripcion' => '100', 'created_at' => date('Y-m-d')],
            ['codigo' => '2', 'descripcion' => '250', 'created_at' => date('Y-m-d')],
            ['codigo' => '3', 'descripcion' => '300', 'created_at' => date('Y-m-d')]
        ]);
    }
}
