<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubGrupoSeeder extends Seeder
{
    public function run()
    {
        DB::table('sub_grupo')->insert([
            ['codigo'=>'01','grupo_code'=>'01','descripcion'=>'ENCUADRE','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'C1','grupo_code'=>'02','descripcion'=>'RELACION DEPENDENCIA','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'C2','grupo_code'=>'02','descripcion'=>'MONOTRIBUTISTA','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'C3','grupo_code'=>'02','descripcion'=>'SERV DOM','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'03','grupo_code'=>'03','descripcion'=>'OSDE','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'04','grupo_code'=>'04','descripcion'=>'PLENIMEDICAL','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'05','grupo_code'=>'05','descripcion'=>'PRONTOSALUD','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'06','grupo_code'=>'06','descripcion'=>'JUNTA NACIONAL DE GRANOS','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'07','grupo_code'=>'07','descripcion'=>'MEMED','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'D','grupo_code'=>'D','descripcion'=>'20 DE OCTUBRE','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'D1','grupo_code'=>'D','descripcion'=>'20 DE OCTUBRE','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'D2','grupo_code'=>'D','descripcion'=>'MUPOS TUCUMAN ENC','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S','grupo_code'=>'S','descripcion'=>'DESREGULADOS SCIS','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S0','grupo_code'=>'S','descripcion'=>'SCIS','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S1','grupo_code'=>'S','descripcion'=>'SCIS CORDOBA','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S2','grupo_code'=>'S','descripcion'=>'MENDOZA','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S3','grupo_code'=>'S','descripcion'=>'SAN JUAN','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S4','grupo_code'=>'S','descripcion'=>'LA PLATA','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S5','grupo_code'=>'S','descripcion'=>'CORRIENTES','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S6','grupo_code'=>'S','descripcion'=>'VILLA MARIA','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S7','grupo_code'=>'S','descripcion'=>'SAN LUIS','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S8','grupo_code'=>'S','descripcion'=>'SALTA','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S9','grupo_code'=>'S','descripcion'=>'SCIS MISIONES','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S41','grupo_code'=>'S','descripcion'=>'MAR DEL PLATA','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S42','grupo_code'=>'S','descripcion'=>'CAMPANA','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S43','grupo_code'=>'S','descripcion'=>'LA PLATA','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S48','grupo_code'=>'S','descripcion'=>'ROSARIO','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'S49','grupo_code'=>'S','descripcion'=>'NEUQUEN','porcentaje'=>0,'created_at'=>date('Y-m-d')],
            ['codigo'=>'99','grupo_code'=>'99','descripcion'=>'SIN ESPECIFICAR','porcentaje'=>0,'created_at'=>date('Y-m-d')],
        ]);
    }
}
