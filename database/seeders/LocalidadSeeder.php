<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocalidadSeeder extends Seeder
{
    public function run()
    {
        DB::table('localidad')->insert([
            ['codigo' => '01', 'descripcion' => 'LA PLATA', 'created_at' => date('Y-m-d')],
            ['codigo' => '02', 'descripcion' => 'SAN FERNANDO DEL VALLE DE CATAMARCA', 'created_at' => date('Y-m-d')],
            ['codigo' => '03', 'descripcion' => 'RESISTENCIA', 'created_at' => date('Y-m-d')],
            ['codigo' => '04', 'descripcion' => 'RAWSON', 'created_at' => date('Y-m-d')],
            ['codigo' => '05', 'descripcion' => 'CORDOBA', 'created_at' => date('Y-m-d')],
            ['codigo' => '06', 'descripcion' => 'CORRIENTES', 'created_at' => date('Y-m-d')],
            ['codigo' => '07', 'descripcion' => 'PARANA', 'created_at' => date('Y-m-d')],
            ['codigo' => '08', 'descripcion' => 'FORMOSA', 'created_at' => date('Y-m-d')],
            ['codigo' => '09', 'descripcion' => 'SAN SALVADOR DE JUJUY', 'created_at' => date('Y-m-d')],
            ['codigo' => '10', 'descripcion' => 'SANTA ROSA', 'created_at' => date('Y-m-d')],
            ['codigo' => '11', 'descripcion' => 'LA RIOJA', 'created_at' => date('Y-m-d')],
            ['codigo' => '12', 'descripcion' => 'MENDOZA', 'created_at' => date('Y-m-d')],
            ['codigo' => '13', 'descripcion' => 'POSADAS', 'created_at' => date('Y-m-d')],
            ['codigo' => '14', 'descripcion' => 'NEUQUEN', 'created_at' => date('Y-m-d')],
            ['codigo' => '15', 'descripcion' => 'VIEDMA', 'created_at' => date('Y-m-d')],
            ['codigo' => '16', 'descripcion' => 'SALTA', 'created_at' => date('Y-m-d')],
            ['codigo' => '17', 'descripcion' => 'SAN JUAN', 'created_at' => date('Y-m-d')],
            ['codigo' => '18', 'descripcion' => 'SAN LUIS', 'created_at' => date('Y-m-d')],
            ['codigo' => '19', 'descripcion' => 'RIO GALLEGOS', 'created_at' => date('Y-m-d')],
            ['codigo' => '20', 'descripcion' => 'SANTA FE', 'created_at' => date('Y-m-d')],
            ['codigo' => '21', 'descripcion' => 'SANTIAGO DEL ESTERO', 'created_at' => date('Y-m-d')],
            ['codigo' => '22', 'descripcion' => 'USHUAIA', 'created_at' => date('Y-m-d')],
            ['codigo' => '23', 'descripcion' => 'SAN MIGUEL DE TUCUMAN', 'created_at' => date('Y-m-d')],
            ['codigo' => '24', 'descripcion' => 'MAR DEL PLATA', 'created_at' => date('Y-m-d')],
            ['codigo' => '25', 'descripcion' => 'BAHIA BLANCA', 'created_at' => date('Y-m-d')],
            ['codigo' => '26', 'descripcion' => 'VENADO TUERTO', 'created_at' => date('Y-m-d')],
        ]);
    }
}
