<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;

use App\Models\Afiliado;
use App\Models\Provincia;
use Illuminate\Support\Facades\DB;

class HelperPiramide extends controller {

    public function hoja($provinciaCode) {

        $ageRange = [
            [00, 01],
            [02, 05],
            [06, 10],
            [11, 15],
            [16, 20],
            [21, 25],
            [26, 30],
            [31, 35],
            [36, 40],
            [41, 45],
            [46, 50],
            [51, 55],
            [56, 60],
            [61, 65],
            [66, 70],
            [71, 75]
        ];
    
        $result = [];
        $result[] = [
            'edad',
            'cf',
            'cm'
        ];
    
        $totalFemenino = 0;
        $totalMasculino = 0;
    
        for ($indexAgeRange=0; $indexAgeRange < count($ageRange); $indexAgeRange++) {
            
            $cantidadFemenino = Afiliado::
                where('provincia_code','=',$provinciaCode)
                ->where('tipo_sexo_code','=','F')
                ->where('activo','=',true)
                ->where(DB::raw('TIMESTAMPDIFF(YEAR, afiliado.fecha_nacimiento, CURDATE())'), '>=',$ageRange[$indexAgeRange][0])
                ->where(DB::raw('TIMESTAMPDIFF(YEAR, afiliado.fecha_nacimiento, CURDATE())'), '<=',$ageRange[$indexAgeRange][1])
                ->count();
            $totalFemenino += $cantidadFemenino;
    
            $cantidadMasculino = Afiliado::
                where('provincia_code','=',$provinciaCode)
                ->where(DB::raw('TIMESTAMPDIFF(YEAR, afiliado.fecha_nacimiento, CURDATE())'), '>=',$ageRange[$indexAgeRange][0])
                ->where(DB::raw('TIMESTAMPDIFF(YEAR, afiliado.fecha_nacimiento, CURDATE())'), '<=',$ageRange[$indexAgeRange][1])
                ->where('tipo_sexo_code','=','M')
                ->where('activo','=',true)
                ->count();
            $totalMasculino += $cantidadMasculino;
    
            $result[] = [
                $ageRange[$indexAgeRange][0].' a '.$ageRange[$indexAgeRange][1],
                ''.$cantidadFemenino,
                ''.$cantidadMasculino
            ];
        }
    
        $cantidadFemenino = Afiliado::
            where('provincia_code','=',$provinciaCode)
            ->where('tipo_sexo_code','=','F')
            ->where(DB::raw('TIMESTAMPDIFF(YEAR, afiliado.fecha_nacimiento, CURDATE())'), '>=',76)
            ->where('activo','=',true)
            ->count();
        $totalFemenino += $cantidadFemenino;
    
        $cantidadMasculino = Afiliado::
            where('provincia_code','=',$provinciaCode)
            ->where('tipo_sexo_code','=','M')
            ->where(DB::raw('TIMESTAMPDIFF(YEAR, afiliado.fecha_nacimiento, CURDATE())'), '>=',76)
            ->where('activo','=',true)
            ->count();
        $totalMasculino += $cantidadMasculino;
    
        $result[] = [
            'MAY A 75',
            ''.$cantidadFemenino,
            ''.$cantidadMasculino
        ];

        //dd(Afiliado::where('activo','=',true)->count());
    
        $result[] = [
            '', 
            ''.$totalFemenino, 
            ''.$totalMasculino
        ];
    
        return $result;
    }
}