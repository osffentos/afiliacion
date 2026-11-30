<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;

use App\Models\AltaBajaAfiliadoSSSRecive;
use App\Models\Afiliado;
use App\Models\FileSSS;
use App\Models\FileSSSDetalle;
use App\Models\FileSSSDetalleAceptadoRechazado;
use App\Models\FileSSSDetalleOpciones;

class HelperFileSSS extends Controller
{

    static public function generateRowFileSSS($afiliado, $tipo_code, $periodo)
    {

        //$row = $afiliado->obra_social_code . '|';
        $row = (new self)->mb_str_pad('', 6) . '|';

        if (strlen($afiliado->cuit_empleador) > 11) {
            $row = $row . mb_substr($afiliado->cuit_empleador, 0, 11) . '|';
        }
        if (strlen($afiliado->cuit_empleador) == 11) {
            $row = $row . $afiliado->cuit_empleador . '|';
        }
        if (strlen($afiliado->cuit_empleador) < 11) {
            $row = $row . (new self)->mb_str_pad($afiliado->cuit_empleador, 11, "0", STR_PAD_LEFT) . '|';
        }

        if (strlen($afiliado->cuil_titular) > 11) {
            $row = $row . mb_substr($afiliado->cuil_titular, 0, 11) . '|';
        }
        if (strlen($afiliado->cuil_titular) == 11) {
            $row = $row . $afiliado->cuil_titular . '|';
        }
        if (strlen($afiliado->cuil_titular) < 11) {
            $row = $row . (new self)->mb_str_pad($afiliado->cuil_titular, 11, "0", STR_PAD_LEFT) . '|';
        }

        $row = $row . $afiliado->tipo_parentesco_code . '|';

        if (strlen($afiliado->cuil) > 11) {
            $row = $row . mb_substr($afiliado->cuil, 0, 11) . '|';
        }
        if (strlen($afiliado->cuil) == 11) {
            $row = $row . $afiliado->cuil . '|';
        }
        if (strlen($afiliado->cuil) < 11) {
            $row = $row . (new self)->mb_str_pad($afiliado->cuil, 11) . '|';
        }

        $row = $row . $afiliado->tipo_documento_code . '|';

        if (strlen($afiliado->numero_documento) > 8) {
            $row = $row . mb_substr($afiliado->numero_documento, 0, 8) . '|';
        }
        if (strlen($afiliado->numero_documento) == 8) {
            $row = $row . $afiliado->numero_documento . '|';
        }
        if (strlen($afiliado->numero_documento) < 8) {
            $row = $row . (new self)->mb_str_pad($afiliado->numero_documento, 8, "0", STR_PAD_LEFT) . '|';
        }

        if (strlen($afiliado->apellido_nombre) > 30) {
            $row = $row . mb_substr($afiliado->apellido_nombre, 0, 30) . '|';
        }
        if (strlen($afiliado->apellido_nombre) == 30) {
            $row = $row . $afiliado->apellido_nombre . '|';
        }
        if (strlen($afiliado->apellido_nombre) < 30) {
            $row = $row . (new self)->mb_str_pad($afiliado->apellido_nombre, 30) . '|';
        }

        $row = $row . $afiliado->tipo_sexo_code . '|';
        $row = $row . $afiliado->estado_civil_code . '|';
        $row = $row . date("dmY", strtotime($afiliado->fecha_nacimiento)) . '|';
        $row = $row . $afiliado->nacionalidad_code . '|';

        if (strlen($afiliado->calle) > 20) {
            $row = $row . mb_substr($afiliado->calle, 0, 20) . '|';
        }
        if (strlen($afiliado->calle) == 20) {
            $row = $row . $afiliado->calle . '|';
        }
        if (strlen($afiliado->calle) < 20) {
            $row = $row . (new self)->mb_str_pad($afiliado->calle, 20) . '|';
        }

        if (strlen($afiliado->numero_puerta) > 5) {
            $row = $row . mb_substr($afiliado->numero_puerta, 0, 4) . '|';
        }
        if (strlen($afiliado->numero_puerta) == 5) {
            $row = $row . $afiliado->numero_puerta . '|';
        }
        if (strlen($afiliado->numero_puerta) < 5) {
            $row = $row . (new self)->mb_str_pad($afiliado->numero_puerta, 5) . '|';
        }

        if (strlen($afiliado->piso) > 4) {
            $row = $row . mb_substr($afiliado->piso, 0, 3) . '|';
        }
        if (strlen($afiliado->piso) == 4) {
            $row = $row . $afiliado->piso . '|';
        }
        if (strlen($afiliado->piso) < 4) {
            $row = $row . (new self)->mb_str_pad($afiliado->piso, 4) . '|';
        }

        if (strlen($afiliado->departamento) > 4) {
            $row = $row . mb_substr($afiliado->departamento, 0, 3) . '|';
        }
        if (strlen($afiliado->departamento) == 4) {
            $row = $row . $afiliado->departamento . '|';
        }
        if (strlen($afiliado->departamento) < 4) {
            $row = $row . (new self)->mb_str_pad($afiliado->departamento, 4) . '|';
        }

        if ($afiliado->localidad) {
            if (strlen($afiliado->localidad) > 20) {
                $row = $row . mb_substr($afiliado->localidad, 0, 20) . '|';
            }
            if (strlen($afiliado->localidad) == 20) {
                $row = $row . $afiliado->localidad . '|';
            }
            if (strlen($afiliado->localidad) < 20) {
                $row = $row . (new self)->mb_str_pad($afiliado->localidad, 20) . '|';
            }
        } else {
            $row = $row . (new self)->mb_str_pad('', 20) . '|';
        }


        if ($afiliado->codigo_postal) {
            if (strlen($afiliado->codigo_postal) > 8) {
                $row = $row . mb_substr($afiliado->codigo_postal, 0, 7) . '|';
            }
            if (strlen($afiliado->codigo_postal) == 8) {
                $row = $row . $afiliado->codigo_postal . '|';
            }
            if (strlen($afiliado->codigo_postal) < 8) {
                $row = $row . (new self)->mb_str_pad($afiliado->codigo_postal, 8) . '|';
            }
        } else {
            $row = $row . (new self)->mb_str_pad('', 8) . '|';
        }

        if ($afiliado->provincia_code) {
            $row = $row . $afiliado->provincia_code . '|';
        } else {
            $row = $row . (new self)->mb_str_pad('', 2) . '|';
        }

        if ($afiliado->tipo_domicilio_code) {
            $row = $row . $afiliado->tipo_domicilio_code . '|';
        } else {
            $row = $row . (new self)->mb_str_pad('', 2) . '|';
        }


        $telefono = $afiliado->telefono;
        if ($afiliado->telefono_celular) {
            $telefono = $telefono . '/' . $afiliado->telefono_celular;
        }

        if (strlen($telefono) > 20) {
            $row = $row . mb_substr($telefono, 0, 20) . '|';
        }
        if (strlen($telefono) == 20) {
            $row = $row . $telefono . '|';
        }
        if (strlen($telefono) < 20) {
            $row = $row . (new self)->mb_str_pad($telefono, 20) . '|';
        }

        $row = $row . $afiliado->tipo_situacion_code . '|';
        $row = $row . $afiliado->tipo_incapacidad_code . '|';
        $row = $row . $afiliado->tipo_beneficiario_code . '|';

        $row = $row . (new \DateTime($afiliado->fecha_alta_sistema))->format('dmY')  . '|';
        $row = $row . $periodo->format('tmY');
        //$row = $row . $code . '|';

        return $row;
    }

    function mb_str_pad($str, $pad_len, $pad_str = ' ', $dir = STR_PAD_RIGHT)
    {
        $str_len = mb_strlen($str);
        $pad_str_len = mb_strlen($pad_str);
        if (!$str_len && ($dir == STR_PAD_RIGHT || $dir == STR_PAD_LEFT)) {
            $str_len = 1; // @debug
        }
        if (!$pad_len || !$pad_str_len || $pad_len <= $str_len) {
            return $str;
        }

        $result = null;
        $repeat = ceil($str_len - $pad_str_len + $pad_len);
        if ($dir == STR_PAD_RIGHT) {
            $result = $str . str_repeat($pad_str, $repeat);
            $result = mb_substr($result, 0, $pad_len);
        } else if ($dir == STR_PAD_LEFT) {
            $result = str_repeat($pad_str, $repeat) . $str;
            $result = mb_substr($result, -$pad_len);
        } else if ($dir == STR_PAD_BOTH) {
            $length = ($pad_len - $str_len) / 2;
            $repeat = ceil($length / $pad_str_len);
            $result = mb_substr(str_repeat($pad_str, $repeat), 0, floor($length))
                . $str
                . mb_substr(str_repeat($pad_str, $repeat), 0, ceil($length));
        }

        return $result;
    }

    static public function scanFileSSSNovedades($path)
    {

        $file = fopen(storage_path("app/" . $path), "r");

        $control = true;
        $row = fgets($file);

        while (!feof($file)) {

            //$afiliado->obra_social = substr($row,0,6);
            $row = substr_replace($row, '', 0, 6);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->cuit_empleador = substr($row,0,11);
            $row = substr_replace($row, '', 0, 11);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->cuil_titular = substr($row,0,11);
            $row = substr_replace($row, '', 0, 11);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->codigo_parentesco = substr($row,0,2);
            $row = substr_replace($row, '', 0, 2);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->cuil = substr($row,0,11);
            $row = substr_replace($row, '', 0, 11);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->tipo_documento = substr($row,0,2);
            $row = substr_replace($row, '', 0, 2);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->numero_documento = substr($row,0,8);
            $row = substr_replace($row, '', 0, 8);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->apellido_nombre = substr($row,0,30);
            $row = substr_replace($row, '', 0, 30);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->sexo = substr($row,0,1);
            $row = substr_replace($row, '', 0, 1);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->estado_civil = substr($row,0,2);
            $row = substr_replace($row, '', 0, 2);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->fecha_nacimiento = substr($row,0,8);
            $row = substr_replace($row, '', 0, 8);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->nacionalidad = substr($row,0,3);
            $row = substr_replace($row, '', 0, 3);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->calle = substr($row,0,20);
            $row = substr_replace($row, '', 0, 20);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->numero_puerta = substr($row,0,5);
            $row = substr_replace($row, '', 0, 5);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->piso = substr($row,0,4);
            $row = substr_replace($row, '', 0, 4);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->departamento = substr($row,0,4);
            $row = substr_replace($row, '', 0, 4);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->localidad = substr($row,0,20);
            $row = substr_replace($row, '', 0, 20);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->codigo_postal = substr($row,0,8);
            $row = substr_replace($row, '', 0, 8);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->provincia = substr($row,0,2);
            $row = substr_replace($row, '', 0, 2);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->tipo_domicilio = substr($row,0,2);
            $row = substr_replace($row, '', 0, 2);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->telefono = substr($row,0,20);
            $row = substr_replace($row, '', 0, 20);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->situacion_revista = substr($row,0,2);
            $row = substr_replace($row, '', 0, 2);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->incapacidad = substr($row,0,2);
            $row = substr_replace($row, '', 0, 2);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->tipo_beneficiario = substr($row,0,2);
            $row = substr_replace($row, '', 0, 2);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$fecha = \DateTime::createFromFormat('dmY', substr($row,0,8));
            //$afiliado->fecha_alta_obra_social = $fecha;
            $row = substr_replace($row, '', 0, 8);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$fecha = \DateTime::createFromFormat('dmY', substr($row,0,8));
            //$afiliado->fecha_cierre_prestacion = $fecha;
            $row = substr_replace($row, '', 0, 8);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->codigo_movimiento = substr($row,0,2);
            $row = substr_replace($row, '', 0, 2);
            if (substr($row, 0, 1) != '|') {
                $control = false;
                break;
            }
            $row = substr_replace($row, '', 0, 1);

            //$afiliado->detalle_novedad = substr($row,0,11);
            $row = substr_replace($row, '', 0, 11);

            $row = fgets($file);
        }

        return $control;
    }

    static public function generateRowFileSSSNovedades($fileId)
    {

        $fileDB = FileSSS::find($fileId);
        $file = fopen(storage_path("app/" . $fileDB->path), "r");
        $itemsSaved = [];

        try {

            array_push($itemsSaved,$fileDB);
                    
            $row = fgets($file);
            while (!feof($file)) {

                // To remove extra white space
                $row = preg_replace('/\s+/', ' ', $row);

                //To array
                $row = explode('|',$row);

                // To remove benningn and end white spaces
                foreach ($row as $key => $value) {
                    $row[$key] = trim($row[$key]);
                }

                if (count($row) > 0) {
                    $afiliado = new FileSSSDetalle();
                    $afiliado->file_id = $fileId;
    
                    $afiliado->obra_social = $row[0];
                    $afiliado->cuit_empleador = $row[1];
                    $afiliado->cuil_titular = $row[2];
                    $afiliado->tipo_parentesco_code = $row[3];
                    $afiliado->cuil = $row[4];
                    $afiliado->tipo_documento_code = $row[5];
                    $afiliado->numero_documento = $row[6];
                    $afiliado->apellido_nombre = $row[7];
                    $afiliado->tipo_sexo_code = $row[8];
                    $afiliado->estado_civil_code = $row[9];
                    $afiliado->fecha_nacimiento = $row[10];
                    $afiliado->nacionalidad_code = $row[11];
                    $afiliado->calle = $row[12];
                    $afiliado->numero_puerta = $row[13];
                    $afiliado->piso = $row[14];
                    $afiliado->departamento = $row[15];
                    $afiliado->localidad = $row[16];
                    $afiliado->codigo_postal = $row[17];
                    $afiliado->provincia_code = $row[18];
                    $afiliado->tipo_domicilio_code = $row[19];
                    $afiliado->telefono = $row[20];
                    $afiliado->tipo_situacion_code = $row[21];
                    $afiliado->tipo_incapacidad_code = $row[22];
                    $afiliado->tipo_beneficiario_code = $row[23];
                    $fecha = \DateTime::createFromFormat('dmY', $row[24]);
                    $afiliado->fecha_alta_obra_social = $fecha ? $fecha : null;
                    $fecha = \DateTime::createFromFormat('dmY', $row[25]);;
                    $afiliado->fecha_cierre_presentacion = $fecha ? $fecha : null;
                    $afiliado->codigo_movimiento = $row[26];
                    $afiliado->detalle_novedad = $row[27];
    
                    $afiliado->save();
                    array_push($itemsSaved,$afiliado);
    
                    $row = fgets($file);
                }
            }
            return true;
        } catch (\Throwable $th) {
            
            foreach ($itemsSaved as $key => $item) {
                $item->delete();
            }
            //throw $th;
            return false;
        }
    }

    static public function sistemaImportRowFileSSS($path, $condigoMovimiento)
    {

        $file = fopen($path, "r");

        $afiliados = [];

        while (!feof($file)) {

            $row = fgets($file);

            $afiliado = [];

            //$afiliado['obra_social'] = substr($row,0,6);
            $row = substr_replace($row, '', 0, 6);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['cuit_empleador'] = substr($row, 0, 11);
            $row = substr_replace($row, '', 0, 11);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['cuil_titular'] = substr($row, 0, 11);
            $row = substr_replace($row, '', 0, 11);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['codigo_parentesco'] = substr($row, 0, 2);
            $row = substr_replace($row, '', 0, 2);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['cuil'] = substr($row, 0, 11);
            $row = substr_replace($row, '', 0, 11);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['tipo_documento'] = substr($row, 0, 2);
            $row = substr_replace($row, '', 0, 2);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['numero_documento'] = substr($row, 0, 8);
            $row = substr_replace($row, '', 0, 8);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['apellido_nombre'] = substr($row, 0, 30);
            $row = substr_replace($row, '', 0, 30);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['sexo'] = substr($row, 0, 1);
            $row = substr_replace($row, '', 0, 1);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['estado_civil'] = substr($row, 0, 2);
            $row = substr_replace($row, '', 0, 2);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['fecha_nacimiento'] = substr($row, 0, 8);
            $row = substr_replace($row, '', 0, 8);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['nacionalidad'] = substr($row, 0, 3);
            $row = substr_replace($row, '', 0, 3);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['calle'] = substr($row, 0, 20);
            $row = substr_replace($row, '', 0, 20);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['numero_puerta'] = substr($row, 0, 5);
            $row = substr_replace($row, '', 0, 5);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['piso'] = substr($row, 0, 4);
            $row = substr_replace($row, '', 0, 4);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['departamento'] = substr($row, 0, 4);
            $row = substr_replace($row, '', 0, 4);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['localidad'] = substr($row, 0, 20);
            $row = substr_replace($row, '', 0, 20);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['codigo_postal'] = substr($row, 0, 8);
            $row = substr_replace($row, '', 0, 8);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['provincia'] = substr($row, 0, 2);
            $row = substr_replace($row, '', 0, 2);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['tipo_domicilio'] = substr($row, 0, 2);
            $row = substr_replace($row, '', 0, 2);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['telefono'] = substr($row, 0, 20);
            $row = substr_replace($row, '', 0, 20);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['situacion_revista'] = substr($row, 0, 2);
            $row = substr_replace($row, '', 0, 2);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['incapacidad'] = substr($row, 0, 2);
            $row = substr_replace($row, '', 0, 2);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['tipo_beneficiario'] = substr($row, 0, 2);
            $row = substr_replace($row, '', 0, 2);
            $row = substr_replace($row, '', 0, 1);

            $fecha = \DateTime::createFromFormat('dmY', substr($row, 0, 8));
            $afiliado['fecha_alta_obra_social'] = $fecha;
            $row = substr_replace($row, '', 0, 8);
            $row = substr_replace($row, '', 0, 1);

            $fecha = \DateTime::createFromFormat('dmY', substr($row, 0, 8));
            $afiliado['fecha_cierre_prestacion'] = $fecha;
            $row = substr_replace($row, '', 0, 8);
            $row = substr_replace($row, '', 0, 1);

            $afiliado['codigo_movimiento'] = $condigoMovimiento;

            array_push($afiliados, $afiliado);
        }

        return $afiliados;
    }

    static public function scanFileSSSOpciones($path)
    {

        $file = fopen(storage_path("app/" . $path), "r");

        $control = true;
        $rawRow = fgets($file);

        $items = [];

        while (!feof($file) && $control) {

            $row = explode('|', $rawRow);

            if (count($row) > 1) {
                if ($row[count($row) - 1] == "\n") {
                    array_pop($row);
                }

                foreach ($row as $key => $value) {
                    if ($key == 11) if (mb_strlen($value) != 50) $control = false;
                    if ($key == 19) if (mb_strlen($value) != 50) $control = false;
                    if ($key == 3) if (mb_strlen($value) != 30) $control = false;
                    if ($key == 12) if (mb_strlen($value) != 30) $control = false;
                    if ($key == 14) if (mb_strlen($value) != 30) $control = false;
                    if ($key == 4) if (mb_strlen($value) != 20) $control = false;
                    if ($key == 5) if (mb_strlen($value) != 20) $control = false;
                    if ($key == 6) if (mb_strlen($value) != 20) $control = false;
                    if ($key == 2) if (mb_strlen($value) != 11) $control = false;
                    if ($key == 13) if (mb_strlen($value) != 11) $control = false;
                    if ($key == 0) if (mb_strlen($value) != 10) $control = false;
                    if ($key == 16) if (mb_strlen($value) != 10) $control = false;
                    if ($key == 18) if (mb_strlen($value) != 10) $control = false;
                    if ($key == 1) if (mb_strlen($value) != 6) $control = false;
                    if ($key == 15) if (mb_strlen($value) != 6) $control = false;
                    if ($key == 17) if (mb_strlen($value) != 6) $control = false;
                    if ($key == 7) if (mb_strlen($value) != 5) $control = false;
                    if ($key == 8) if (mb_strlen($value) != 4) $control = false;
                    if ($key == 9) if (mb_strlen($value) != 4) $control = false;
                    if ($key == 10) if (mb_strlen($value) != 4) $control = false;
                }

                array_push($items, $row);

                $rawRow = fgets($file);
            }
        }

        if ($control) {
            return $items;
        } else {
            return false;
        }
    }

    static public function processFileSSSOpciones($items, $fileId)
    {

        foreach ($items as $key => $value) {
            $newDetalle = new FileSSSDetalleOpciones();
            $newDetalle->file_id = $fileId;

            $newDetalle->numero_formulario = $value[0];
            $newDetalle->obra_social_elegida = $value[1];
            $newDetalle->cuil_titular = $value[2];
            $newDetalle->apellido_nombre = $value[3];
            $newDetalle->telefono_contacto = $value[4];
            $newDetalle->telefono_laboral = $value[5];
            $newDetalle->calle = $value[6];
            $newDetalle->numero_puerta = $value[7];
            $newDetalle->piso = $value[8];
            $newDetalle->departamento = $value[9];
            $newDetalle->codigo_postal = $value[10];
            $newDetalle->localidad = $value[11];
            $newDetalle->provincia = $value[12];
            $newDetalle->cuit_empleador = $value[13];
            $newDetalle->razon_social_empleador = $value[14];
            $newDetalle->obra_social_origen = $value[15];
            $newDetalle->fecha_eleccion = \DateTime::createFromFormat('d/m/Y', $value[16]);
            $newDetalle->periodo_vigencia = \DateTime::createFromFormat('Y!m', $value[17]);
            $newDetalle->fecha_confirmacion = \DateTime::createFromFormat('d/m/Y', $value[18]);
            $newDetalle->correo_electronico = $value[19];

            $newDetalle->status = 'pendiente';

            $newDetalle->save();
        }
    }
}
