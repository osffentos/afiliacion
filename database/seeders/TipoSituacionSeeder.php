<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoSituacionSeeder extends Seeder
{
    public function run()
    {
        DB::table('tipo_situacion')->insert([
            ['codigo'=>'00','descripcion'=>'RECIBE HABERER REGULARMENTE','created_at'=>date('Y-m-d')],
            ['codigo'=>'10','descripcion'=>'MATERNIDAD','created_at'=>date('Y-m-d')],
            ['codigo'=>'11','descripcion'=>'PERIODO DE RESERVA POR ENFERMEDAD','created_at'=>date('Y-m-d')],
            ['codigo'=>'12','descripcion'=>'PERIODO DE RESERVA POR ACCIDENTE','created_at'=>date('Y-m-d')],
            ['codigo'=>'13','descripcion'=>'DESEMPLEO','created_at'=>date('Y-m-d')],
            ['codigo'=>'50','descripcion'=>'BENEFICIARIOS DEL SIJP (JUBILADOS O PENSIONADOS DE LA ANSES)','created_at'=>date('Y-m-d')],
            ['codigo'=>'51','descripcion'=>'NUEVOS BENEFICIARIOS FUERA DEL SIJP','created_at'=>date('Y-m-d')],
            ['codigo'=>'52','descripcion'=>'MAYORES DE 70 AÑOS BENEFICIARIOS DEL PROFE','created_at'=>date('Y-m-d')],
            ['codigo'=>'53','descripcion'=>'CONYUGES ESPAÑOLAS DE LOS BENEFICIARIOS TITULARES','created_at'=>date('Y-m-d')],
            ['codigo'=>'98','descripcion'=>'CUIT EXCEPTUADO','created_at'=>date('Y-m-d')],
            ['codigo'=>'99','descripcion'=>'NO CONOCE SITUACION DE REVISTA','created_at'=>date('Y-m-d')],
        ]);
    }
}
