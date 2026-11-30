<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvinciaSeeder extends Seeder
{
    public function run()
    {
        DB::table('provincia')->insert([
            ['codigo'=>'01','descripcion'=>'CAPITAL FEDERAL','created_at'=>date('Y-m-d')],
            ['codigo'=>'02','descripcion'=>'BUENOS AIRES','created_at'=>date('Y-m-d')],
            ['codigo'=>'03','descripcion'=>'CATAMARCA','created_at'=>date('Y-m-d')],
            ['codigo'=>'04','descripcion'=>'CORDOBA','created_at'=>date('Y-m-d')],
            ['codigo'=>'05','descripcion'=>'CORRIENTES','created_at'=>date('Y-m-d')],
            ['codigo'=>'06','descripcion'=>'ENTRE RIOS','created_at'=>date('Y-m-d')],
            ['codigo'=>'07','descripcion'=>'JUJUY','created_at'=>date('Y-m-d')],
            ['codigo'=>'08','descripcion'=>'LA RIOJA','created_at'=>date('Y-m-d')],
            ['codigo'=>'09','descripcion'=>'MENDOZA','created_at'=>date('Y-m-d')],
            ['codigo'=>'10','descripcion'=>'SALTA','created_at'=>date('Y-m-d')],
            ['codigo'=>'11','descripcion'=>'SAN JUAN','created_at'=>date('Y-m-d')],
            ['codigo'=>'12','descripcion'=>'SAN LUIS','created_at'=>date('Y-m-d')],
            ['codigo'=>'13','descripcion'=>'SANTA FE','created_at'=>date('Y-m-d')],
            ['codigo'=>'14','descripcion'=>'SANTIAGO DEL ESTERO','created_at'=>date('Y-m-d')],
            ['codigo'=>'15','descripcion'=>'TUCUMAN','created_at'=>date('Y-m-d')],
            ['codigo'=>'16','descripcion'=>'CHACO','created_at'=>date('Y-m-d')],
            ['codigo'=>'17','descripcion'=>'CHUBUT','created_at'=>date('Y-m-d')],
            ['codigo'=>'18','descripcion'=>'FORMOSA','created_at'=>date('Y-m-d')],
            ['codigo'=>'19','descripcion'=>'LA PAMPA','created_at'=>date('Y-m-d')],
            ['codigo'=>'20','descripcion'=>'MISIONES','created_at'=>date('Y-m-d')],
            ['codigo'=>'21','descripcion'=>'NEUQUEN','created_at'=>date('Y-m-d')],
            ['codigo'=>'22','descripcion'=>'RIO NEGRO','created_at'=>date('Y-m-d')],
            ['codigo'=>'23','descripcion'=>'SANTA CRUZ','created_at'=>date('Y-m-d')],
            ['codigo'=>'24','descripcion'=>'TIERRA DEL FUEGO','created_at'=>date('Y-m-d')],
            ['codigo'=>'25','descripcion'=>'EXTRANGERO','created_at'=>date('Y-m-d')],
            ['codigo'=>'99','descripcion'=>'NO IDENTIFICA','created_at'=>date('Y-m-d')],
        ]);
    }
}
