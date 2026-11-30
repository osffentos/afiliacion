<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;

use App\Models\FileSSSDetalleOpcionesRGAltas;
use App\Models\FileSSSDetalleOpcionesRGBajas;
use App\Models\FileSSSDetalleOpcionesRGExpediente;
use App\Models\FileSSSDetalleOpcionesMAdhesionAfip;
use App\Models\FileSSSDetalleOpcionesMAltas;
use App\Models\FileSSSDetalleOpcionesMBajas;
use App\Models\FileSSSDetalleOpcionesMBajasAfip;
use App\Models\FileSSSDetalleOpcionesMEfectorSocial;
use App\Models\FileSSSDetalleOpcionesMFamiliar;
use App\Models\FileSSSOpciones;

class HelperFileSSSOpciones extends Controller
{

    static public function processFileSSSOpciones($fileId, $type)
    {

        $fileDB = FileSSSOpciones::find($fileId);
        $file = fopen(storage_path("app/" . $fileDB->path), "r");
        $itemsSaved = [];

        try {

            array_push($itemsSaved,$fileDB);
            switch (true) {
                case $type == "rg_a":
                    
                    $row = fgets($file);
                    while (!feof($file)) {

                        
                        // To remove extra white space
                        $row = preg_replace('/\s+/', ' ', $row);

                        // To array
                        $row = explode('|',$row);

                        // To remove beginning and end white spaces
                        foreach ($row as $key => $value) {
                            $row[$key] = trim($row[$key]);
                        }

                        // To delete empty last line
                        array_pop($row);

                        $newDetalle = new FileSSSDetalleOpcionesRGAltas();
                        $newDetalle->file_id = $fileId;
    
                        $newDetalle->numero_formulario = $row[0];
                        $newDetalle->obra_social_elegida = $row[1];
                        $newDetalle->cuil_titular = $row[2];
                        $newDetalle->apellido_nombre = $row[3];
                        $newDetalle->telefono_contacto = $row[4];
                        $newDetalle->telefono_laboral = $row[5];
                        $newDetalle->calle = $row[6];
                        $newDetalle->numero_puerta = $row[7];
                        $newDetalle->piso = $row[8];
                        $newDetalle->departamento = $row[9];
                        $newDetalle->codigo_postal = $row[10];
                        $newDetalle->localidad = $row[11];
                        $newDetalle->provincia = $row[12];
                        $newDetalle->cuit_empleador = $row[13];
                        $newDetalle->razon_social_empleador = $row[14];
                        $newDetalle->obra_social_origen = $row[15];
                        $newDetalle->fecha_eleccion = \DateTime::createFromFormat('d/m/Y', $row[16]);
                        $newDetalle->periodo_vigencia = (\DateTime::createFromFormat('Ym', $row[17]))->format('Y-m-01');
                        $newDetalle->fecha_confirmacion = \DateTime::createFromFormat('d/m/Y', $row[18]);
                        $newDetalle->correo_electronico = $row[19];
    
                        $newDetalle->status = 'pendiente';

                        $newDetalle->save();
                        array_push($itemsSaved,$newDetalle);

                        $row = fgets($file);
                    }
                    break;
                case $type == "rg_b":
                    
                    $row = fgets($file);
                    while (!feof($file)) {

                        
                        // To remove extra white space
                        $row = preg_replace('/\s+/', ' ', $row);

                        // To array
                        $row = explode('|',$row);

                        // To remove beginning and end white spaces
                        foreach ($row as $key => $value) {
                            $row[$key] = trim($row[$key]);
                        }

                        // To delete empty last line
                        array_pop($row);

                        $newDetalle = new FileSSSDetalleOpcionesRGBajas();
                        $newDetalle->file_id = $fileId;
    
                        $newDetalle->numero_formulario = $row[0];
                        $newDetalle->obra_social_elegida = $row[1];
                        $newDetalle->cuil_titular = $row[2];
                        $newDetalle->apellido_nombre = $row[3];
                        $newDetalle->telefono_contacto = $row[4];
                        $newDetalle->telefono_laboral = $row[5];
                        $newDetalle->calle = $row[6];
                        $newDetalle->numero_puerta = $row[7];
                        $newDetalle->piso = $row[8];
                        $newDetalle->departamento = $row[9];
                        $newDetalle->codigo_postal = $row[10];
                        $newDetalle->localidad = $row[11];
                        $newDetalle->provincia = $row[12];
                        $newDetalle->cuit_empleador = $row[13];
                        $newDetalle->razon_social_empleador = $row[14];
                        $newDetalle->obra_social_origen = $row[15];
                        $newDetalle->fecha_eleccion = \DateTime::createFromFormat('d/m/Y', $row[16]);
                        $newDetalle->periodo_vigencia = (\DateTime::createFromFormat('Ym', $row[17]))->format('Y-m-01');
                        $newDetalle->fecha_confirmacion = \DateTime::createFromFormat('d/m/Y', $row[18]);
                        $newDetalle->correo_electronico = $row[19];
    
                        $newDetalle->status = 'pendiente';
    
                        $newDetalle->save();                        
                        array_push($itemsSaved,$newDetalle);

                        $row = fgets($file);
                    }
                    break;
                case $type == "rg_e":

                    $row = fgets($file);
                    while (!feof($file)) {

                        
                        // To remove extra white space
                        $row = preg_replace('/\s+/', ' ', $row);
                        
                        // To array
                        $row = explode('|',$row);

                        // To remove beginning and end white spaces
                        foreach ($row as $key => $value) {
                            $row[$key] = trim($row[$key]);
                        }

                        // To delete empty last line
                        array_pop($row);

                        $newDetalle = new FileSSSDetalleOpcionesRGExpediente();
                        $newDetalle->file_id = $fileId;
    
                        $newDetalle->obra_social = $row[0];
                        $newDetalle->cuil_titular = $row[1];
                        $newDetalle->apellido_nombre = $row[2];
                        $newDetalle->codigo_movimiento = $row[3];
                        $newDetalle->detalle_movimiento = $row[4];
                        $newDetalle->fecha_vigencia = \DateTime::createFromFormat('d/m/Y', $row[5]);
                        $newDetalle->numero_expediente = $row[6];
                        $newDetalle->año_expediente = $row[7];
                        $newDetalle->tipo_disposicion = $row[8];
                        $newDetalle->disposicion = $row[9];
    
                        $newDetalle->status = 'pendiente';
    
                        $newDetalle->save();
                        array_push($itemsSaved,$newDetalle);

                        $row = fgets($file);
                    }
                    break;
                case $type == "m_a":

                    $row = fgets($file);
                    while (!feof($file)) {

                        // To remove extra white space
                        $row = preg_replace('/\s+/', ' ', $row);
                        
                        // To array
                        $row = explode('|',$row);

                        // To remove beginning and end white spaces
                        foreach ($row as $key => $value) {
                            $row[$key] = trim($row[$key]);
                        }

                        // To delete empty last line
                        array_pop($row);

                        $newDetalle = new FileSSSDetalleOpcionesMAltas();
                        $newDetalle->file_id = $fileId;
    
                        $newDetalle->numero_formulario = $row[0];
                        $newDetalle->obra_social_elegida = $row[1];
                        $newDetalle->cuil_titular = $row[2];
                        $newDetalle->apellido_nombre = $row[3];
                        $newDetalle->telefono_contacto = $row[4];
                        $newDetalle->telefono_laboral = $row[5];
                        $newDetalle->calle = $row[6];
                        $newDetalle->numero_puerta = $row[7];
                        $newDetalle->piso = $row[8];
                        $newDetalle->departamento = $row[9];
                        $newDetalle->codigo_postal = $row[10];
                        $newDetalle->localidad = $row[11];
                        $newDetalle->provincia = $row[12];
                        $newDetalle->obra_social_origen = $row[13];
                        $newDetalle->fecha_eleccion = \DateTime::createFromFormat('d/m/Y', $row[14]);
                        $newDetalle->periodo = (\DateTime::createFromFormat('Ym', $row[15]))->format('Y-m-01');
                        $newDetalle->fecha_entrerga = \DateTime::createFromFormat('d/m/Y', $row[16]);
                        $newDetalle->mail = $row[17];
                        $newDetalle->categoria_mtr = $row[18];
                        $newDetalle->categoria_aut = $row[19];
                        $newDetalle->movimiento_afip = $row[20];
    
                        $newDetalle->status = 'pendiente';
    
                        $newDetalle->save();
                        array_push($itemsSaved,$newDetalle);
                        
                        $row = fgets($file);
                    }
                    break;
                case $type == "m_b":

                    $row = fgets($file);
                    while (!feof($file)) {

                        
                        // To remove extra white space
                        $row = preg_replace('/\s+/', ' ', $row);

                        // To array
                        $row = explode('|',$row);

                        // To remove beginning and end white spaces
                        foreach ($row as $key => $value) {
                            $row[$key] = trim($row[$key]);
                        }

                        // To delete empty last line
                        array_pop($row);

                        $newDetalle = new FileSSSDetalleOpcionesMBajas();
                        $newDetalle->file_id = $fileId;
    
                        $newDetalle->numero_formulario = $row[0];
                        $newDetalle->obra_social_elegida = $row[1];
                        $newDetalle->cuil_titular = $row[2];
                        $newDetalle->apellido_nombre = $row[3];
                        $newDetalle->telefono_contacto = $row[4];
                        $newDetalle->telefono_laboral = $row[5];
                        $newDetalle->calle = $row[6];
                        $newDetalle->numero_puerta = $row[7];
                        $newDetalle->piso = $row[8];
                        $newDetalle->departamento = $row[9];
                        $newDetalle->codigo_postal = $row[10];
                        $newDetalle->localidad = $row[11];
                        $newDetalle->provincia = $row[12];
                        $newDetalle->obra_social_origen = $row[13];
                        $newDetalle->fecha_eleccion = \DateTime::createFromFormat('d/m/Y', $row[14]);
                        $newDetalle->periodo = \DateTime::createFromFormat('Ym', $row[15]);
                        $newDetalle->fecha_entrega = \DateTime::createFromFormat('d/m/Y', $row[16]);
                        $newDetalle->mail = $row[17];
                        $newDetalle->categoria_mtr = $row[18];
                        $newDetalle->categoria_aut = $row[19];
                        $newDetalle->regimen = $row[20];
    
                        $newDetalle->status = 'pendiente';
    
                        $newDetalle->save();
                        array_push($itemsSaved,$newDetalle);
                        
                        $row = fgets($file);
                    }
                    break;
                case $type == "m_b15":

                    $row = fgets($file);
                    while (!feof($file)) {

                        
                        // To remove extra white space
                        $row = preg_replace('/\s+/', ' ', $row);

                        // To array
                        $row = explode('|',$row);

                        // To remove beginning and end white spaces
                        foreach ($row as $key => $value) {
                            $row[$key] = trim($row[$key]);
                        }

                        // To delete empty last line
                        array_pop($row);

                        $newDetalle = new FileSSSDetalleOpcionesMBajasAfip();
                        $newDetalle->file_id = $fileId;
    
                        $newDetalle->cuit_titular = $row[0];
                        $newDetalle->obra_social_elegida = $row[1];
                        $newDetalle->periodo = (\DateTime::createFromFormat('Ym', $row[2]))->format('Y-m-01');
                        $newDetalle->cuil_nuevo = $row[3];
                        $newDetalle->apellido_nombre = $row[4];
                        $newDetalle->categoria_mtr = $row[5];
                        $newDetalle->categoria_aut = $row[6];
    
                        $newDetalle->status = 'pendiente';
    
                        $newDetalle->save();
                        array_push($itemsSaved,$newDetalle);
                        
                        $row = fgets($file);
                    }
                    break;
                case $type == "m_ef":

                    $row = fgets($file);
                    while (!feof($file)) {

                        
                        // To remove extra white space
                        $row = preg_replace('/\s+/', ' ', $row);
                        
                        // To array
                        $row = explode('|',$row);

                        // To remove beginning and end white spaces
                        foreach ($row as $key => $value) {
                            $row[$key] = trim($row[$key]);
                        }

                        // To delete empty last line
                        array_pop($row);

                        $newDetalle = new FileSSSDetalleOpcionesMEfectorSocial();
                        $newDetalle->file_id = $fileId;
    
                        $newDetalle->cuil_titular = $row[0];
                        $newDetalle->obra_social_elegida = $row[1];
                        $newDetalle->apellido_nombre = $row[2];
                        $newDetalle->calle = $row[3];
                        $newDetalle->numero = $row[4];
                        $newDetalle->piso = $row[5];
                        $newDetalle->departamento = $row[6];
                        $newDetalle->localidad = $row[7];
                        $newDetalle->codigo_postal = $row[8];
                        $newDetalle->provincia = $row[9];
    
                        $newDetalle->status = 'pendiente';
    
                        $newDetalle->save();
                        array_push($itemsSaved,$newDetalle);
                        
                        $row = fgets($file);
                    }
                    break;
                case $type == "m_fa":

                    $row = fgets($file);
                    while (!feof($file)) {

                        
                        // To remove extra white space
                        $row = preg_replace('/\s+/', ' ', $row);
                        
                        // To array
                        $row = explode('|',$row);

                        // To remove beginning and end white spaces
                        foreach ($row as $key => $value) {
                            $row[$key] = trim($row[$key]);
                        }

                        // To delete empty last line
                        array_pop($row);

                        $newDetalle = new FileSSSDetalleOpcionesMFamiliar();
                        $newDetalle->file_id = $fileId;
    
                        $newDetalle->obra_social = $row[0];
                        $newDetalle->cuit_titular = $row[1];
                        $newDetalle->tipo_documento_adherente = $row[2];
                        $newDetalle->numero_documento = $row[3];
                        $newDetalle->apellido_adherente = $row[4];
                        $newDetalle->nombre_adherente = $row[5];
                        $newDetalle->parentesco_adherente = $row[6];
                        $newDetalle->fecha_incorporacion_adherente = \DateTime::createFromFormat('d/m/Y', $row[7]);
                        $newDetalle->categoria_mtr = $row[8];
                        $newDetalle->categoria_aut = $row[9];
    
                        $newDetalle->status = 'pendiente';
    
                        $newDetalle->save();
                        array_push($itemsSaved,$newDetalle);
                        
                        $row = fgets($file);
                    }
                    break;
                case $type == "m_n":

                    $row = fgets($file);
                    while (!feof($file)) {

                        
                        // To remove extra white space
                        $row = preg_replace('/\s+/', ' ', $row);
                        
                        // To array
                        $row = explode('|',$row);

                        // To remove beginning and end white spaces
                        foreach ($row as $key => $value) {
                            $row[$key] = trim($row[$key]);
                        }

                        // To delete empty last line
                        array_pop($row);

                        $newDetalle = new FileSSSDetalleOpcionesMAdhesionAfip();
                        $newDetalle->file_id = $fileId;
    
                        $newDetalle->cuit_titular = $row[0];
                        $newDetalle->obra_social_elegida = $row[1];
                        $newDetalle->periodo = (\DateTime::createFromFormat('Ym', $row[2]))->format('Y-m-01');
                        $newDetalle->cuit_nuevo = $row[3];
                        $newDetalle->apellido_nombre = $row[4];
                        $newDetalle->calle = $row[5];
                        $newDetalle->numero = $row[6];
                        $newDetalle->piso = $row[7];
                        $newDetalle->departamento = $row[8];
                        $newDetalle->localidad = $row[9];
                        $newDetalle->codigo_postal = $row[10];
                        $newDetalle->provincia = $row[11];
                        $newDetalle->categoria_mtr = $row[12];
                        $newDetalle->categoria_aut = $row[13];
    
                        $newDetalle->status = 'pendiente';
    
                        $newDetalle->save();
                        array_push($itemsSaved,$newDetalle);
                        
                        $row = fgets($file);
                    }
                    break;
                default: break;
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
}
