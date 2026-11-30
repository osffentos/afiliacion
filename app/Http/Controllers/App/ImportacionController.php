<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Afiliado;
use App\Models\AfiliadoMovimiento;
use App\Models\AltaBajaAfiliadoSistema;
use App\Models\AltaBajaAfiliadoSSSRecive;
use App\Models\Consulta;
use App\Models\Empresa;
use App\Models\EmpresaMaestro;
use App\Models\Movimiento;

use App\Helpers\HelperCertificadoEstudio;


class ImportacionController extends controller
{

    public function maestroCodigoPostal() {

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        AltaBajaAfiliadoSistema::truncate();
        AltaBajaAfiliadoSSSRecive::truncate();

        $array = array_map(function ($v) {
            return str_getcsv($v, ',');
        }, file(storage_path('data/old_afiliado.csv')));

        array_shift($array);

        foreach ($array as $value) {

            if ($value[39]) {
                $afiliado = Afiliado::
                    where('cuil_titular','=',$value[3])
                    ->where(function($query) use ($value){
                        $query->where('cuil','=',$value[5]);
                        $query->orWhere('numero_documento','=',$value[7]);
                    })->first();

                if ($afiliado) {
                    $afiliado->provincia_code = $value[19];
                    $afiliado->localidad_id = $value[39] && $value[39]!= '' ? $value[39] : null;
                    $afiliado->codigo_postal = $value[18];
                    $afiliado->save();
                }
                
            }
        }
        dd('done');
    }

    public function maestro()
    {
        //return 404;

        if (!AltaBajaAfiliadoSistema::first()) {

            ini_set('memory_limit', '-1');
            ini_set('max_execution_time', 0);

            $description = 'IMPORTACION 12-12-2025';

            $user = Auth::user();

            $movimiento = new Movimiento();
            $movimiento->status = 'aprobado';
            $movimiento->created_by = $user->id;
            $movimiento->approved_by = $user->id;
            $movimiento->descripcion = $description;
            $movimiento->save();

            $array = array_map(function ($v) {
                return str_getcsv($v, ',');
            }, file(storage_path('data/maestro.csv')));


            array_shift($array);

            foreach ($array as $value) {

                // TO NOT LOOSE SPECIAL CHARACTER
                foreach ($value as $key => $valueAux) {
                    $value[$key] = utf8_encode($value[$key]);
                }

                $afiliado = Afiliado::where('cuil_titular','=',$value[8])->where('cuil','=',$value[12])->first();
                $new = false;
                if (!$afiliado) {
                    $afiliado = new Afiliado();
                    $new = true;
                    $afiliado->apellido_nombre = $value[18];
                }

                $afiliado->alta = null;
                $afiliado->baja = null;
                $afiliado->modificacion = null;
                
                $afiliado->obra_social_code = '125301';
                $afiliado->cuit_empleador = $value[6];
                $afiliado->cuil_titular = $value[8];
                $afiliado->tipo_parentesco_code = $value[10];
                $afiliado->cuil = $value[12];
                $afiliado->tipo_documento_code = $value[14];
                $afiliado->numero_documento = $value[16];
                
                if ($value[20] == 'F' || $value[20] == 'M') {
                    $afiliado->tipo_sexo_code = $value[20];
                } else {
                    $afiliado->tipo_sexo_code = 'N';
                }

                $afiliado->estado_civil_code = $value[22] ? $value[22] : '99';

                if ($value[24]) {
                    $ageDay = substr($value[24],0,2);
                    $ageMonth = substr($value[24],3,2);
                    $ageYear = intval(substr($value[24],6,2)) <= 30 ? '20'.substr($value[24],6,2) : '19'.substr($value[24],6,2);
                    $age = $ageYear.'-'.$ageMonth.'-'.$ageDay;
                    $afiliado->fecha_nacimiento = $age;
                } else {
                    $afiliado->fecha_nacimiento = null;
                }

                $afiliado->nacionalidad_code = str_pad($value[26], 3, "0", STR_PAD_LEFT);
                $afiliado->calle = $value[28];
                $afiliado->numero_puerta = $value[30];
                $afiliado->piso = $value[32];
                $afiliado->departamento = $value[34];
                if ($new) {
                    $afiliado->localidad = $value[36];
                    $afiliado->codigo_postal = $value[38];
                    $afiliado->provincia_code = $value[40] == '00' || !$value[40] ? '99' : $value[40];
                }
                if ($value[42]) {
                    $afiliado->tipo_domicilio_code = strlen($value[42]) == 1 ? '0' . $value[42] : $value[42];
                } else {
                    $afiliado->tipo_domicilio_code = '99';
                }

                $afiliado->telefono = $value[44];
                $afiliado->tipo_situacion_code = $value[46] == '01' || !$value[46] ? '99' : $value[46];
                $afiliado->tipo_incapacidad_code = $value[48] ? $value[48] : '99';
                $afiliado->tipo_beneficiario_code = $value[50] ? str_pad($value[50], 2, "0", STR_PAD_LEFT) : '99';

                $afiliado->filial_code = $value[62] ? $value[62] : '99';

                switch (true) {
                    case str_contains($value[63], 'S'):
                        $afiliado->grupo_code = 'S';
                        break;
                    case str_contains($value[63], 'D'):
                        $afiliado->grupo_code = 'D';
                        break;
                    case $value[63] == '':
                        $afiliado->grupo_code = '99';
                        break;
                    default:
                        $afiliado->grupo_code = $value[63];
                        break;
                }

                $afiliado->sub_grupo_code = $value[77] ? $value[77] : '99';
                $afiliado->prejubilado = $value[69];
                $afiliado->fallecido = $value[74];

                $afiliado->telefono_celular = $value[81];
                $afiliado->correo = $value[82];

                if ($value[52] && $value[52] != "  -   -") {
                    $fechaAlta = \DateTime::createFromFormat('d/m/y', $value[52]);
                    $afiliado->alta = $fechaAlta->format('Y-m-d');
                } else {
                    $fechaAlta = null;
                }

                if ($value[59] && $value[59] != "  -   -") {
                    $fechaBaja = \DateTime::createFromFormat('d/m/y', $value[59]);
                    $afiliado->baja = $fechaBaja->format('Y-m-d');
                } else {
                    $fechaBaja = null;
                }

                if ($value[80] && $value[80] != "  -   -") {
                    $fechaModificacion = \DateTime::createFromFormat('d/m/y', $value[80]);
                    $afiliado->modificacion = $fechaModificacion->format('Y-m-d');
                } else {
                    $fechaModificacion = null;
                }

                // Por requerimiento explisito del cliente, todo afiliado que posea fecha de baja en la importacion esta dado de baja

                if ($fechaBaja) {
                    $afiliado->activo = false;
                } else {
                    $afiliado->activo = true;
                }

                /*
                if ($fechaBaja >= $fechaAlta) {
                    $afiliado->activo = false;
                }

                if ($fechaAlta > $fechaBaja || !$fechaBaja && $fechaAlta) {
                    $afiliado->activo = true;
                }
                */

                $afiliado->save();

                if ($value[60] && $value[60] != "  -   -") {
                    $fechaAltaS = \DateTime::createFromFormat('d/m/y', $value[60])->format('Y-m-d');

                    $altaS = new AltaBajaAfiliadoSSSRecive();
                    $altaS->movimiento_id = $movimiento->id;
                    $altaS->afiliado_id = $afiliado->id;
                    $altaS->status = 'aprobado';
                    $altaS->tipo = 'alta';
                    $altaS->motivo = '';
                    $altaS->fecha = $fechaAltaS;
                    $altaS->save();
                }

                if ($value[79] && $value[79] != "  -   -") {
                    $fechaBajaS = \DateTime::createFromFormat('d/m/y', $value[79])->format('Y-m-d');

                    $bajaS = new AltaBajaAfiliadoSSSRecive();
                    $bajaS->movimiento_id = $movimiento->id;
                    $bajaS->afiliado_id = $afiliado->id;
                    $bajaS->status = 'aprobado';
                    $bajaS->tipo = 'baja';
                    $bajaS->motivo = '';
                    $bajaS->fecha = $fechaBajaS;
                    $bajaS->save();
                }

                if ($value[52] && $value[52] != "  -   -") {
                    $fechaAlta = \DateTime::createFromFormat('d/m/y', $value[52])->format('Y-m-d');

                    $alta = new AltaBajaAfiliadoSistema();
                    $alta->movimiento_id = $movimiento->id;
                    $alta->afiliado_id = $afiliado->id;
                    $alta->status = 'aprobado';
                    $alta->tipo = 'alta';
                    $alta->motivo = '';
                    $alta->fecha = $fechaAlta;
                    /*
                    if ($fechaBaja) {
                        $alta->anulado = true;
                    }
                    */
                    $alta->save();
                }

                if ($value[59] && $value[59] != "  -   -") {
                    $fechaBaja = \DateTime::createFromFormat('d/m/y', $value[59])->format('Y-m-d');

                    $baja = new AltaBajaAfiliadoSistema();
                    $baja->movimiento_id = $movimiento->id;
                    $baja->afiliado_id = $afiliado->id;
                    $baja->status = 'aprobado';
                    $baja->tipo = 'baja';
                    if (!$value[0] && !$value[1] && !$value[72] && !$value[71]) {
                        $baja->motivo = '';
                    }
                    if ($value[0]) {
                        $baja->motivo = $value[0];
                    } 
                    if ($value[1]) {
                        $baja->motivo = $baja->motivo ? $baja->motivo.' - '.$value[1] : $value[1];
                    }
                    if ($value[72]) {
                        $baja->motivo = $baja->motivo ? $baja->motivo.' - '.$value[72] : $value[72];
                    }
                    $baja->fecha = $fechaBaja;
                    $baja->save();
                }

                if ($value[80] && $value[80] != "  -   -") {
                    $fechaModificacion = \DateTime::createFromFormat('d/m/y', $value[80])->format('Y-m-d');
                    
                    $modiicacion = new AltaBajaAfiliadoSistema();
                    $modiicacion->movimiento_id = $movimiento->id;
                    $modiicacion->afiliado_id = $afiliado->id;
                    $modiicacion->status = 'aprobado';
                    $modiicacion->tipo = 'modificacion';
                    $modiicacion->motivo = $value[71] ? $value[71] : '';
                    $modiicacion->fecha = $fechaModificacion;
                    $modiicacion->save();
                }

                if ($value[0] != '') {
                    if (!Consulta::
                        where('descripcion','=','Motivo 1: ' . $value[0])
                        ->where('item_id','=',$afiliado->id)
                        ->first()) {
                        $newConsulta = new Consulta();
                        $newConsulta->movimiento_id = $movimiento->id;
                        $newConsulta->item_table = 'afiliado';
                        $newConsulta->item_id = $afiliado->id;
                        $newConsulta->user_id = $user->id;
                        $newConsulta->descripcion = 'Motivo 1: ' . $value[0];
                        $newConsulta->save();
                    }
                    
                }
                if ($value[1] != '') {
                    if (!Consulta::
                        where('descripcion','=','Motivo 2: ' . $value[1])
                        ->where('item_id','=',$afiliado->id)
                        ->first()) {
                        $newConsulta = new Consulta();
                        $newConsulta->movimiento_id = $movimiento->id;
                        $newConsulta->item_table = 'afiliado';
                        $newConsulta->item_id = $afiliado->id;
                        $newConsulta->user_id = $user->id;
                        $newConsulta->descripcion = 'Motivo 2: ' . $value[1];
                        $newConsulta->save();
                    }
                }
                if ($value[72] != '') {
                    if (!Consulta::
                        where('descripcion','=','Motivo: ' . $value[72])
                        ->where('item_id','=',$afiliado->id)
                        ->first()) {
                        $newConsulta = new Consulta();
                        $newConsulta->movimiento_id = $movimiento->id;
                        $newConsulta->item_table = 'afiliado';
                        $newConsulta->item_id = $afiliado->id;
                        $newConsulta->user_id = $user->id;
                        $newConsulta->descripcion = 'Motivo: ' . $value[72];
                        $newConsulta->save();
                    }
                }
                if ($value[71] != '') {
                    if (!Consulta::
                        where('descripcion','=','ObservaF: ' . $value[71])
                        ->where('item_id','=',$afiliado->id)
                        ->first()) {
                        $newConsulta = new Consulta();
                        $newConsulta->movimiento_id = $movimiento->id;
                        $newConsulta->item_table = 'afiliado';
                        $newConsulta->item_id = $afiliado->id;
                        $newConsulta->user_id = $user->id;
                        $newConsulta->descripcion = 'ObservaF: ' . $value[71];
                        $newConsulta->save();
                    }
                }

                if ($value[70] && $value[70] != "  -   -") {
                    $fecha_certificado_estudio = \DateTime::createFromFormat('d/m/y', $value[70]);

                    if (!\App\Models\CertificadoEstudio::
                        where('fecha_vencimiento','=',$fecha_certificado_estudio)
                        ->where('afiliado_id','=',$afiliado->id)
                        ->first()) {
                        HelperCertificadoEstudio::storeUpdate([
                            'movimiento_id' => $movimiento->id,
                            'afiliado_id' => $afiliado->id,
                            'fecha_vencimiento' => $fecha_certificado_estudio
                        ]);
                    }
                }

                if ($new) {
                    $afiliadoMovimiento = new AfiliadoMovimiento();

                    $afiliadoMovimiento->movimiento_id = $movimiento->id;
                    $afiliadoMovimiento->afiliado_id = $afiliado->id;
                    
                    $afiliadoMovimiento->tipo = 'mov-alta-titular';
    
                    $afiliadoMovimiento->obra_social_code = $afiliado->obra_social_code;
                    $afiliadoMovimiento->cuit_empleador = $afiliado->cuit_empleador;
                    $afiliadoMovimiento->cuil_titular = $afiliado->cuil_titular;
                    $afiliadoMovimiento->tipo_parentesco_code = $afiliado->tipo_parentesco_code;
                    $afiliadoMovimiento->cuil = $afiliado->cuil;
                    $afiliadoMovimiento->tipo_documento_code = $afiliado->tipo_documento_code;
                    $afiliadoMovimiento->numero_documento = $afiliado->numero_documento;
                    $afiliadoMovimiento->apellido_nombre = $afiliado->apellido_nombre;
                    $afiliadoMovimiento->tipo_sexo_code = $afiliado->tipo_sexo_code;
                    $afiliadoMovimiento->estado_civil_code = $afiliado->estado_civil_code;
                    $afiliadoMovimiento->fecha_nacimiento = $afiliado->fecha_nacimiento;
                    $afiliadoMovimiento->nacionalidad_code = $afiliado->nacionalidad_code;
                    $afiliadoMovimiento->calle = $afiliado->calle;
                    $afiliadoMovimiento->numero_puerta = $afiliado->numero_puerta;
                    $afiliadoMovimiento->piso = $afiliado->piso;
                    $afiliadoMovimiento->departamento = $afiliado->departamento;
                    $afiliadoMovimiento->localidad = $afiliado->localidad;
                    $afiliadoMovimiento->codigo_postal = $afiliado->codigo_postal;
                    $afiliadoMovimiento->provincia_code = $afiliado->provincia_code;
                    $afiliadoMovimiento->tipo_domicilio_code = $afiliado->tipo_domicilio_code;
                    $afiliadoMovimiento->telefono = $afiliado->telefono;
                    $afiliadoMovimiento->telefono_celular = $afiliado->telefono_celular;
                    $afiliadoMovimiento->correo = $afiliado->correo;
                    $afiliadoMovimiento->tipo_situacion_code = $afiliado->tipo_situacion_code;
                    $afiliadoMovimiento->tipo_incapacidad_code = $afiliado->tipo_incapacidad_code;
                    $afiliadoMovimiento->tipo_beneficiario_code = $afiliado->tipo_beneficiario_code;
                    $afiliadoMovimiento->filial_code = $afiliado->filial_code;
                    $afiliadoMovimiento->grupo_code = $afiliado->grupo_code;
                    $afiliadoMovimiento->sub_grupo_code = $afiliado->sub_grupo_code;
                    $afiliadoMovimiento->prejubilado = $afiliado->prejubilado;
                    $afiliadoMovimiento->fallecido = $afiliado->fallecido;
                    $afiliadoMovimiento->save();
                }
            }
        }

        //$movimiento = Movimiento::first();

        $integrantes = Afiliado::
            leftJoin('afiliado as titular','titular.cuil','=','afiliado.cuil_titular')
            ->select('afiliado.id', 'afiliado.activo', 'afiliado.baja')
            ->where('afiliado.tipo_parentesco_code','!=','00')
            ->where('afiliado.activo','=',true)
            ->where('titular.tipo_parentesco_code','=','00')
            ->where('titular.activo','=',false)
            ->get();

        foreach ($integrantes as $afiliado) {
            $baja = new AltaBajaAfiliadoSistema();
            $baja->movimiento_id = $movimiento->id;
            $baja->afiliado_id = $afiliado->id;
            $baja->status = 'aprobado';
            $baja->tipo = 'baja';
            $baja->motivo = $description . ' DEPURACION';
            $baja->fecha = date('Y-m-d');
            $baja->save();

            $afiliado->activo = false;
            $afiliado->baja = date('Y-m-d');
            $afiliado->save();
        }

        return 200;
    }

    public function empresa() {

        if (!\App\Models\Empresa::first()) {

            ini_set('memory_limit', '-1');
            ini_set('max_execution_time', -1);

            /*
            $files = ['data/empresa1.txt','data/empresa2.txt','data/empresa3.txt','data/empresa4.txt','data/empresa5.txt','data/empresa6.txt','data/empresa7.txt'];

            foreach ($files as $key => $file) {

                $file = fopen(storage_path($file), "r");

                $rawRow = fgets($file);

                while(!feof($file)) {

                    // TO NOT LOOSE SPECIAL CHARACTER
                    $rawRow = utf8_encode($rawRow);

                    $empresa = new \App\Models\Empresa();
                
                    $empresa->cuit = substr($rawRow,0,11);
                    $empresa->denominacion = substr($rawRow,11,30);
                    $empresa->impganancias = substr($rawRow,41,2);
                    $empresa->impiva = substr($rawRow,43,2);
                    $empresa->monotributo = substr($rawRow,45,2);
                    $empresa->integrantesoc = substr($rawRow,47,1);
                    $empresa->empleador = substr($rawRow,48,1);
                    $empresa->actividadmonotributo = substr($rawRow,49,2);
                    $empresa->save();

                    $rawRow = fgets($file);
                }
            }
            */
            // --------------
            
            $array = array_map(function ($v) {
                return str_getcsv($v, ",");
            }, file(storage_path('data/empresa.csv')));
    
            unset($array[0]);

            foreach ($array as $value) {

                if ($value[21] != '') {

                    $empresa = Empresa::where('cuit','=',$value[21])->first();
                    if (!$empresa) {
                        $empresa = new \App\Models\Empresa();
                    }

                    $empresa->cuit = $value[21];
                    $empresa->fantasia = $value[1];
                    $empresa->denominacion = $value[0];
                    
                    $empresa->calle = $value[9];
                    $empresa->numero_puerta = $value[10];
                    $empresa->piso = $value[12];
                    $empresa->departamento = $value[13];
                    $empresa->telefono = $value[14];
                    $empresa->localidad = $value[15];
                    $empresa->codigo_postal = $value[16];
                    $empresa->correo = $value[17];

                    $empresa->fecha_alta = $value[18] ? \DateTime::createFromFormat('d/m/y', $value[18]) : null;
                    $empresa->fecha_baja = $value[19] ? \DateTime::createFromFormat('d/m/y', $value[19]) : null;
                    
                    $empresa->observacion = $value[22];
                    $empresa->codigo_provincia = $value[23];
                    $empresa->codigo_filial = $value[24] == '' || !$value[24] ? '99' : str_pad($value[24], 2, "0", STR_PAD_LEFT);
                    
                    $sub_grupo = $value[26];
                    $sub_grupo = is_numeric($sub_grupo) ? str_pad($sub_grupo, 2, "0", STR_PAD_LEFT) : $sub_grupo;

                    switch ($sub_grupo) {
                        case '01': $empresa->codigo_grupo = '01'; break;
                        case 'C1': $empresa->codigo_grupo = '02'; break;
                        case 'C2': $empresa->codigo_grupo = '02'; break;
                        case 'C3': $empresa->codigo_grupo = '02'; break;
                        case '03': $empresa->codigo_grupo = '03'; break;
                        case '04': $empresa->codigo_grupo = '04'; break;
                        case '05': $empresa->codigo_grupo = '05'; break;
                        case '06': $empresa->codigo_grupo = '06'; break;
                        case '07': $empresa->codigo_grupo = '07'; break;
                        case 'D': $empresa->codigo_grupo = 'D'; break;
                        case 'D1': $empresa->codigo_grupo = 'D'; break;
                        case 'D2': $empresa->codigo_grupo = 'D'; break;
                        case 'S': $empresa->codigo_grupo = 'S'; break;
                        case 'S0': $empresa->codigo_grupo = 'S'; break;
                        case 'S1': $empresa->codigo_grupo = 'S'; break;
                        case 'S2': $empresa->codigo_grupo = 'S'; break;
                        case 'S3': $empresa->codigo_grupo = 'S'; break;
                        case 'S4': $empresa->codigo_grupo = 'S'; break;
                        case 'S5': $empresa->codigo_grupo = 'S'; break;
                        case 'S6': $empresa->codigo_grupo = 'S'; break;
                        case 'S7': $empresa->codigo_grupo = 'S'; break;
                        case 'S8': $empresa->codigo_grupo = 'S'; break;
                        case 'S9': $empresa->codigo_grupo = 'S'; break;
                        case 'S41': $empresa->codigo_grupo = 'S'; break;
                        case 'S42': $empresa->codigo_grupo = 'S'; break;
                        case 'S43': $empresa->codigo_grupo = 'S'; break;
                        case 'S48': $empresa->codigo_grupo = 'S'; break;
                        case 'S49': $empresa->codigo_grupo = 'S'; break;
                        default: $empresa->codigo_grupo = '99'; break;
                    }

                    $sub_grupo = $sub_grupo == '00' || $sub_grupo == '' ? '99' : $sub_grupo;
    
                    $empresa->codigo_sub_grupo = $sub_grupo;

                    try {
                        $empresa->save();
                    } catch (\Throwable $th) {
                        //dd($empresa);
                    }
                }
            }
            
        }
        return 200;
    }
}
