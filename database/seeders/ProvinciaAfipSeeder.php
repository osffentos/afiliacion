<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvinciaAfipSeeder extends Seeder
{
    public function run()
    {
        DB::table('provincia_afip')->insert([
            ['codigo'=>'000','descripcion'=>'CIUDAD AUTONOMA BUENOS AIRES','created_at'=>date('Y-m-d')],
            ['codigo'=>'001','descripcion'=>'BUENOS AIRES','created_at'=>date('Y-m-d')],
            ['codigo'=>'002','descripcion'=>'CATAMARCA','created_at'=>date('Y-m-d')],
            ['codigo'=>'003','descripcion'=>'CORDOBA','created_at'=>date('Y-m-d')],
            ['codigo'=>'004','descripcion'=>'CORRIENTES','created_at'=>date('Y-m-d')],
            ['codigo'=>'005','descripcion'=>'ENTRE RIOS','created_at'=>date('Y-m-d')],
            ['codigo'=>'006','descripcion'=>'JUJUY','created_at'=>date('Y-m-d')],
            ['codigo'=>'007','descripcion'=>'MENDOZA','created_at'=>date('Y-m-d')],
            ['codigo'=>'008','descripcion'=>'LA RIOJA','created_at'=>date('Y-m-d')],
            ['codigo'=>'009','descripcion'=>'SALTA','created_at'=>date('Y-m-d')],
            ['codigo'=>'010','descripcion'=>'SAN JUAN','created_at'=>date('Y-m-d')],
            ['codigo'=>'011','descripcion'=>'SAN LUIS','created_at'=>date('Y-m-d')],
            ['codigo'=>'012','descripcion'=>'SANTA FE','created_at'=>date('Y-m-d')],
            ['codigo'=>'013','descripcion'=>'SANTIAGO DEL ESTERO','created_at'=>date('Y-m-d')],
            ['codigo'=>'014','descripcion'=>'TUCUMAN','created_at'=>date('Y-m-d')],
            ['codigo'=>'016','descripcion'=>'CHACO','created_at'=>date('Y-m-d')],
            ['codigo'=>'017','descripcion'=>'CHUBUT','created_at'=>date('Y-m-d')],
            ['codigo'=>'018','descripcion'=>'FORMOSA','created_at'=>date('Y-m-d')],
            ['codigo'=>'019','descripcion'=>'MISIONES','created_at'=>date('Y-m-d')],
            ['codigo'=>'020','descripcion'=>'NEUQUEN','created_at'=>date('Y-m-d')],
            ['codigo'=>'021','descripcion'=>'LA PAMPA','created_at'=>date('Y-m-d')],
            ['codigo'=>'022','descripcion'=>'RIO NEGRO','created_at'=>date('Y-m-d')],
            ['codigo'=>'023','descripcion'=>'SANTA CRUZ','created_at'=>date('Y-m-d')],
            ['codigo'=>'024','descripcion'=>'TIERRA DEL FUEGO','created_at'=>date('Y-m-d')],
            ['codigo'=>'025','descripcion'=>'EXTRANGERO','created_at'=>date('Y-m-d')],
            ['codigo'=>'099','descripcion'=>'SIN IDENTIFICAR','created_at'=>date('Y-m-d')]
        ]);
    }
}
