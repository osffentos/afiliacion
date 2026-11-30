<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EntidadTipoSeeder extends Seeder
{
    public function run()
    {
        DB::table('entidad_tipo')->insert([
            ['descripcion' => 'PRESTADOR'],
            ['descripcion' => 'PROVEEDOR'],
        ]);
    }
}
