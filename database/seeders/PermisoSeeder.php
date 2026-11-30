<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermisoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('permiso')->insert([
            ['codigo' => '1', 'descripcion' => 'Aportes'],
            ['codigo' => '2', 'descripcion' => 'Aportes No Afip']
        ]);
    }
}
