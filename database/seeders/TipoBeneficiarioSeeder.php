<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoBeneficiarioSeeder extends Seeder
{
    public function run()
    {
        DB::table('tipo_beneficiario')->insert([
            ['codigo'=>'00','descripcion'=>'RELACION DE DEPENDENCIA','created_at'=>date('Y-m-d')],
            ['codigo'=>'01','descripcion'=>'PASANTES','created_at'=>date('Y-m-d')],
            ['codigo'=>'02','descripcion'=>'JUBILADOS DEL SIST. NAC. DEL SEG. DE SALUD','created_at'=>date('Y-m-d')],
            ['codigo'=>'03','descripcion'=>'ADHERENTES VOLUNTARIOS','created_at'=>date('Y-m-d')],
            ['codigo'=>'04','descripcion'=>'PEQUEÑOS CONTRIBUYENTES - MONOTRIBUTISTAS (LEY 25865)','created_at'=>date('Y-m-d')],
            ['codigo'=>'05','descripcion'=>'SERVICIO DOMESTICO (LEY 26.068)','created_at'=>date('Y-m-d')],
            ['codigo'=>'06','descripcion'=>'JUBILADOS DEL REG. PARA ATENCION DE ESPAÑOLES','created_at'=>date('Y-m-d')],
            ['codigo'=>'07','descripcion'=>'MONOTRIBUTISTAS EFECTORES SOCIALES','created_at'=>date('Y-m-d')],
            ['codigo'=>'08','descripcion'=>'BENEFICIARIOS DE SEGURO DE DESEMPLEO (LEY 24.013)','created_at'=>date('Y-m-d')],
            ['codigo'=>'09','descripcion'=>'BENEFICIARIOS DE SEGURO DE DESEMPLEO (RENATRE)','created_at'=>date('Y-m-d')],
            ['codigo'=>'10','descripcion'=>'JUBILADOS Y PENSIONADOS DEL INST. NAC. DE SERV. SOC.','created_at'=>date('Y-m-d')],
            ['codigo'=>'11','descripcion'=>'JUBILADOS Y PENSIONADOS DE OTROS SISTEMAS','created_at'=>date('Y-m-d')],
            ['codigo'=>'12','descripcion'=>'RELACION DE DEPENDENCIA (SIN AP Y CONT POR SIJP)','created_at'=>date('Y-m-d')],
            ['codigo'=>'99','descripcion'=>'SIN IDENTIFICAR','created_at'=>date('Y-m-d')],
        ]);
    }
}
