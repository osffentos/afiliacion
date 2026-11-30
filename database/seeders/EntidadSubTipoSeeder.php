<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EntidadSubTipoSeeder extends Seeder
{
    public function run()
    {
        DB::table('entidad_sub_tipo')->insert([
            ['descripcion' => 'HOSPITAL'],
        ]);
    }
}
