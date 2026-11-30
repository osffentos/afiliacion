<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;

use App\Models\Afiliado;
use App\Models\AltaBajaAfiliadoSSSRecive;
use App\Models\FileSSSDetalleAceptadoRechazado;
use App\Models\FileSSSAceptadoRechazado;


class HelperFileSSSAceptadosRechazados extends Controller
{

    static public function importFileSSSAceptadosRechazados($path, $file_id)
    {

        $file = fopen(storage_path("app/" . $path), "r");

        $row = fgets($file);

        $fileDB = FileSSSAceptadoRechazado::find($file_id);

        $inseted = [];

        array_push($inseted,$fileDB);

        try {
            while (!feof($file)) {

                $afiliado = new FileSSSDetalleAceptadoRechazado();
                $afiliado->file_id = $file_id;

                // To remove extra white space
                $row = preg_replace('/\s+/', ' ', $row);

                $row = explode('|',$row);

                foreach ($row as $key => $value) {
                    // To remove benningn and end white spaces
                    $row[$key] = trim($row[$key]);
                }
                
                $afiliado->obra_social = $row[0];
                $afiliado->cuit_empleador = $row[1];
                $afiliado->cuil_titular = $row[2];            
                $afiliado->codigo_parentesco = $row[3];            
                $afiliado->cuil = $row[4];
                $afiliado->tipo_documento = $row[5];
                $afiliado->numero_documento = $row[6];
                $afiliado->apellido_nombre = $row[7];
                $afiliado->sexo = $row[8];
                $afiliado->estado_civil = $row[9];
                $afiliado->fecha_nacimiento = $row[10];
                $afiliado->nacionalidad = $row[11];
                $afiliado->calle = $row[12];
                $afiliado->numero_puerta = $row[13];
                $afiliado->piso = $row[14];
                $afiliado->departamento = $row[15];
                $afiliado->localidad = $row[16];
                $afiliado->codigo_postal = $row[17];
                $afiliado->provincia = $row[18];
                $afiliado->tipo_domicilio = $row[19];
                $afiliado->telefono = $row[20];
                $afiliado->situacion_revista = $row[21];
                $afiliado->incapacidad = $row[22];
                $afiliado->tipo_beneficiario = $row[23];
    
                $fecha = \DateTime::createFromFormat('dmY', $row[24]);
                $afiliado->fecha_alta_obra_social = $fecha;
    
                $fecha = \DateTime::createFromFormat('dmY', $row[25]);
                $afiliado->fecha_cierre_prestacion = $fecha;
    
                $afiliado->codigo_movimiento = $row[26];
                $afiliado->codigo_error = $row[27];
                $afiliado->validacion_cuil = $row[28];
                $afiliado->cuil_distinto = $row[29];
    
                if (!$fileDB->tipo) {
                    if (trim($afiliado->codigo_error) == '0') {
                        $fileDB->tipo = 'aceptados';
                    } else {
                        $fileDB->tipo = 'rechazados';
                    }
                    $fileDB->save();
                }
    
                // Nueva fecha confirmacion SSS
                if ($afiliado->codigo_error == '0') {
                    $afiliadoDB = Afiliado::select('id')
                        ->where('cuil', '=', $afiliado->cuil)
                        ->where('cuil_titular', '=', $afiliado->cuil_titular)
                        ->first();
    
                    if ($afiliadoDB) {
                        $newConfirmacion = new AltaBajaAfiliadoSSSRecive();
    
                        switch ($afiliado->codigo_movimiento) {
                            case 'A':
                                $newConfirmacion->tipo = 'alta';
                                break;
                            case 'B':
                                $newConfirmacion->tipo = 'baja';
                                break;
                            case 'M':
                                $newConfirmacion->tipo = 'modificacion';
                                break;
                            default:
                                break;
                        }
                        $newConfirmacion->fecha = $afiliado->fecha_cierre_prestacion;
                        $newConfirmacion->afiliado_id = $afiliadoDB->id;
                        $newConfirmacion->status = 'aprobado';
                        $newConfirmacion->motivo = 'IMPORTACION DEVOLUCION DE NOVEDADES';
                        $newConfirmacion->save();
                    }
                }
    
                $afiliado->save();
                array_push($inseted,$afiliado);
    
                $row = fgets($file);
            }
            return true;
        } catch (\Throwable $th) {
            foreach ($inseted as $key => $value) {
                $value->delete();
            }
            return false;
        }
    }
}