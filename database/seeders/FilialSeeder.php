<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FilialSeeder extends Seeder
{
    public function run()
    {
        DB::table('filial')->insert([
            ['codigo' => '01', 'descripcion' => 'CAPITAL FEDERAL', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '02', 'descripcion' => 'LA PLATA', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '03', 'descripcion' => 'CATAMARCA', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '04', 'descripcion' => 'CORDOBA', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '05', 'descripcion' => 'CORRIENTES', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '06', 'descripcion' => 'ENTRE RIOS', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '07', 'descripcion' => 'JUJUY', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '08', 'descripcion' => 'LA RIOJA', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '09', 'descripcion' => 'MENDOZA', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '10', 'descripcion' => 'SALTA', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '11', 'descripcion' => 'SAN JUAN', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '12', 'descripcion' => 'SAN LUIS', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '13', 'descripcion' => 'SANTA FE', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '14', 'descripcion' => 'SANTIAGO DEL ESTERO', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '15', 'descripcion' => 'TUCUMAN', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '16', 'descripcion' => 'CHACO', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '17', 'descripcion' => 'CHUBUT', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '18', 'descripcion' => 'FORMOSA', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '19', 'descripcion' => 'LA PAMPA', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '20', 'descripcion' => 'MISIONES', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '21', 'descripcion' => 'NEUQUEN', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '22', 'descripcion' => 'RIO NEGRO', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '23', 'descripcion' => 'SANTA CRUZ', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '24', 'descripcion' => 'TERCERA VERIFICACION', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '25', 'descripcion' => 'ROSARIO', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '26', 'descripcion' => 'PATAGONIA', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '27', 'descripcion' => 'MAR DEL PLATA', 'calle' => 'GARAY', 'numero' => '3452', 'piso' => '', 'cod_postal' => '7600', 'telefono' => '2234918858', 'localidad' => '', 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '28', 'descripcion' => 'BAHIA BLANCA', 'calle' => 'ROCAS', 'numero' => '119', 'piso' => '', 'cod_postal' => '8000', 'telefono' => '2914565200', 'localidad' => '', 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '29', 'descripcion' => 'VENADO TUERTO', 'calle' => 'RIVADAVIA', 'numero' => '230', 'piso' => '', 'cod_postal' => '2600', 'telefono' => '', 'localidad' => '', 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '30', 'descripcion' => 'RIO IV', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
            ['codigo' => '99', 'descripcion' => 'SIN IDENTIFICAR', 'calle' => '', 'numero' => '', 'piso' => '', 'cod_postal' => '', 'telefono' => '', 'localidad' => null, 'responsable_id' => null, 'sgeneral' => '', 'created_at' => date('Y-m-d')],
        ]);
    }
}
