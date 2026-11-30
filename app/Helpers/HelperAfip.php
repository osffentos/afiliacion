<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;

use App\Models\Afip;
use App\Models\AfipDetalleTransDiarias;
use App\Models\AfipDetalleTransExternas;
use App\Models\AfipDetalleNomina;
use App\Models\AfipDetalleDDJJPadron;
use Illuminate\Support\Facades\Log;

class HelperAfip extends Controller
{

    static public function scan($file_id, $tipo)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $fileDB = Afip::find($file_id);
        $file = fopen(storage_path("app/afip/" . $fileDB['path']), "r");
        $rawRow = fgets($file);

        // TRANSFERENCIAS DIARIAS
        if (str_contains($rawRow, 'HFTRANSF-DGI')) {

            $rawDate = substr($rawRow, 22, 8);
            $rawDate = substr($rawDate, 0, 4) . '-' . substr($rawDate, 4, 2) . '-' . substr($rawDate, 6, 2);
            $fecha = $rawDate;
            if (!$fecha) {
                $messageBag->add('danger', 'La fecha del archivo ' . $fileDB->name . ' no tiene el formato correcto.');
                return null;
            }
            if (Afip::where('fecha', '=', $fecha)
                ->where('tipo', '=', 'HFTRANSF-DGI')
                ->first()
            ) {
                $messageBag->add('danger', 'El archivo ' . $fileDB->name . ' ya fue cargado en el sistema (omitido).');
                return null;
            }
            $fileDB->fecha = $fecha;
            $fileDB->tipo = 'HFTRANSF-DGI';
            $fileDB->save();
            messageWarning($tipo, 'HFTRANSF-DGI', $fileDB->name);
            return transferenciasDiarias($fileDB, $file);
        }

        // TRANSFERENCIAS EXTERNAS
        if (str_contains($rawRow, 'HFTEX')) {

            $rawDate = substr($rawRow, 22, 8);
            $rawDate = substr($rawDate, 0, 4) . '-' . substr($rawDate, 4, 2) . '-' . substr($rawDate, 6, 2);
            $fecha = $rawDate;
            if (!$fecha) {
                $messageBag->add('danger', 'La fecha del archivo ' . $fileDB->name . ' no tiene el formato correcto.');
                return null;
            }
            if (Afip::where('fecha', '=', $fecha)
                ->where('tipo', '=', 'HFTEX')
                ->first()
            ) {
                $messageBag->add('danger', 'El archivo ' . $fileDB->name . ' ya fue cargado en el sistema (omitido).');
                return null;
            }
            $fileDB->fecha = $fecha;
            $fileDB->tipo = 'HFTEX';
            $fileDB->save();
            messageWarning($tipo, 'HFTEX', $fileDB->name);
            return transferenciasExternas($fileDB, $file);
        }

        // DDJJ-NOMINAS        
        if (str_contains($rawRow, 'DDJJ-NOMINAS')) {

            try {
                $fecha = substr($rawRow, 23, 10);
                if (!$fecha) {
                    $messageBag->add('danger', 'La fecha del archivo ' . $fileDB->name . ' no tiene el formato correcto.');
                    return null;
                }
                if (Afip::where('fecha', '=', $fecha)
                    ->where('tipo', '=', 'DDJJ-NOMINAS')
                    ->first()
                ) {
                    $messageBag->add('danger', 'El archivo ' . $fileDB->name . ' ya fue cargado en el sistema (omitido).');
                    return null;
                }

                $fileDB->fecha = $fecha;
                $fileDB->tipo = 'DDJJ-NOMINAS';
                $fileDB->save();
                messageWarning($tipo, 'DDJJ-NOMINAS', $fileDB->name);

                /*
                $control = true;
                $rawRow = fgets($file);
                $items = [];

                while (!feof($file) && $control) {

                    if (strlen(preg_replace("/\r|\n/", "", $rawRow)) != 230) {
                        return null;
                    }

                    try {
                        $item = [];

                        $item = new AfipDetalleNomina();
                        $item['file_id'] = $fileDB->id;

                        $item['CODOSOC'] = substr($rawRow, 0, 6);
                        $rawDate = substr($rawRow, 6, 4);
                        $rawDate = substr($rawDate, 0, 2) . '-' . substr($rawDate, 2, 2) . '-' . '01';
                        $rawDate = date('Y-m-t', strtotime($rawDate));
                        $item['PERIODO'] = $rawRow;
                        $item['CUIT'] = substr($rawRow, 10, 11);
                        $item['CUIL'] = substr($rawRow, 21, 11);
                        $item['REMOSIMP'] = floatval(substr_replace(substr($rawRow, 32, 14), '.', 12, 0));
                        $item['IMPOSAD'] = floatval(substr_replace(substr($rawRow, 46, 14), '.', 12, 0));
                        $item['ZONA'] = substr($rawRow, 60, 2);
                        $item['GRPFAM'] = substr($rawRow, 62, 2);
                        $item['NOGRPFAM'] = substr($rawRow, 64, 2);
                        $item['SECOBLIG'] = substr($rawRow, 66, 2);
                        $item['CONDCUIL'] = substr($rawRow, 69, 2);
                        $item['SITCUIL'] = substr($rawRow, 71, 2);
                        $item['ACTIVDES'] = substr($rawRow, 73, 3);
                        $item['MODALIDAD'] = substr($rawRow, 76, 3);
                        $item['CODSINI'] = substr($rawRow, 79, 2);
                        $item['APADIOS'] = floatval(substr_replace(substr($rawRow, 81, 14), '.', 12, 0));
                        $item['VERSION'] = substr($rawRow, 95, 2);
                        $item['REM5'] = floatval(substr_replace(substr($rawRow, 97, 14), '.', 12, 0));
                        $item['ESPOSA'] = substr($rawRow, 111, 1);
                        $item['EXCOSAPO'] = floatval(substr_replace(substr($rawRow, 112, 12), '.', 10, 0));
                        $item['INDRETAP'] = substr($rawRow, 124, 1);
                        $item['INDEXCCON'] = substr($rawRow, 125, 1);
                        $item['FECPRESENT'] = substr($rawRow, 126, 10);
                        Log::debug(substr($rawRow, 126, 10));
                        $item['FECPROC'] = substr($rawRow, 136, 10);
                        $item['ORIGRECT'] = substr($rawRow, 146, 1);
                        $item['APOSBOC'] = floatval(substr_replace(substr($rawRow, 147, 11), '.', 9, 0));
                        $item['CONOS'] = floatval(substr_replace(substr($rawRow, 158, 14), '.', 12, 0));
                        $item['REMOTT'] = floatval(substr_replace(substr($rawRow, 172, 14), '.', 12, 0));
                        $item['USOFUT_2'] = substr($rawRow, 186, 1);
                        $item['CODOSOC_INFORM'] = substr($rawRow, 187, 6);
                        $item['REMBASE_COS'] = floatval(substr_replace(substr($rawRow, 193, 14), '.', 12, 0));
                        $item['RELEASE_VER'] = substr($rawRow, 207, 2);
                        $item['USOFUT_3'] = substr($rawRow, 209, 21);

                        array_push($items, $item);

                        $rawRow = fgets($file);
                        if (str_starts_with($rawRow, 'TF')) {
                            $control = false;
                        }
                    } catch (\Exception $ex) {
                        Log::error($ex);
                    }
                }
            */
                return nominas($fileDB, $file);
            } catch (\Throwable $th) {
                throw $th;
            }
        }

        // DDJJ-PADRON
        if (str_contains($rawRow, 'DDJJ-PADRON')) {

            $fecha = substr($rawRow, 23, 10);
            if (!$fecha) {
                $messageBag->add('danger', 'La fecha del archivo ' . $fileDB->name . ' no tiene el formato correcto.');
                return null;
            }
            if (Afip::where('fecha', '=', $fecha)
                ->where('tipo', '=', 'DDJJ-PADRON')
                ->first()
            ) {
                $messageBag->add('danger', 'El archivo ' . $fileDB->name . ' ya fue cargado en el sistema (omitido).');
                return null;
            }

            $fileDB->fecha = $fecha;
            $fileDB->tipo = 'DDJJ-PADRON';
            $fileDB->save();
            messageWarning($tipo, 'DDJJ-PADRON', $fileDB->name);
            return ddjj_padron($fileDB, $file);
        }
        return null;
    }

    static function filterAfiliadoCodes($items, $column, $query)
    {
        return $query->where(function ($query) use ($items, $column) {
            $query->where('afiliado.' . $column . '_code', '=', $items[0]);
            for ($i = 1; $i < count($items); $i++) {
                $value = $items[$i];
                $query->orWhere('afiliado.' . $column . '_code', '=', $value);
            }
        });
    }

    public function importar(Request $request)
    {

        function messageWarning($tipo, $tipoReal, $name)
        {
            // Create a new MessageBag instance flashed to the session.
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);

            if ($tipo != $tipoReal) {
                switch ($tipoReal) {
                    case 'HFTRANSF-DGI':
                        $messageBag->add('warning', 'El archivo ' . $name . ' pertence a Transferencias Diarias');
                        break;
                    case 'HFTEX':
                        $messageBag->add('warning', 'El archivo ' . $name . ' pertence a Debitos Externos');
                        break;
                    case 'DDJJ-NOMINAS':
                        $messageBag->add('warning', 'El archivo ' . $name . ' pertence a DDJJ Nominas');
                        break;
                    case 'DDJJ-PADRON':
                        $messageBag->add('warning', 'El archivo ' . $name . ' pertence a DDJJ PADRON');
                        break;
                    default:;
                }
            }
        }

        function transferenciasDiarias($fileDB, $file)
        {

            $control = true;
            $rawRow = fgets($file);
            $items = [];

            while (!feof($file) && $control) {
                if (strlen(preg_replace("/\r|\n/", "", $rawRow)) != 100) {
                    return null;
                }

                $item = [];

                $item = new AfipDetalleTransDiarias();

                $item['file_id'] =      $fileDB->id;
                $item['ORGAN'] =        substr($rawRow, 0, 4);
                $item['CODCONC'] =      substr($rawRow, 4, 3);
                $item['IMPORTE'] =      floatval(substr_replace(substr($rawRow, 7, 15), '.', 13, 0));
                $item['INDDBCR'] =      substr($rawRow, 22, 1);
                $item['FECPROC'] =      substr($rawRow, 23, 10);
                $item['FECREC'] =       substr($rawRow, 33, 10);
                $item['CUITCONT'] =     substr($rawRow, 43, 11);
                $rawDate = substr($rawRow, 54, 4);
                $rawDate = substr($rawDate, 0, 2) . '-' . substr($rawDate, 2, 2) . '-' . '01';
                $rawDate = date('Y-m-t', strtotime($rawDate));
                $item['PERIODO'] =      $rawDate;
                $item['ID_TRANSFER'] =  substr($rawRow, 58, 15);
                $item['CUITAPO'] =      substr($rawRow, 73, 11);
                $item['BANCO'] =        substr($rawRow, 84, 3);
                $item['CODSUC'] =       substr($rawRow, 87, 3);
                $item['ZONA'] =         substr($rawRow, 90, 2);
                $item['USOFUTURO1'] =   substr($rawRow, 92, 2);
                $item['USOFUTURO2'] =   substr($rawRow, 94, 1);
                $item['USOFUTURO3'] =   substr($rawRow, 95, 1);
                $item['USOFUTURO4'] =   substr($rawRow, 96, 2);
                $item['TIPOPAGO'] =     substr($rawRow, 98, 1);
                $item['MARCAPR'] =      substr($rawRow, 99, 1);

                array_push($items, $item);
                $rawRow = fgets($file);
                if (str_starts_with($rawRow, 'TN')) {
                    $control = false;
                }
            }

            while (!feof($file) && str_contains($rawRow, 'TNNOM')) {
                // TODO
                $rawRow = fgets($file);
            }

            if (substr($rawRow, 90, 1) == 'C') {
                $fileDB->diferencia = -floatval(substr_replace(substr($rawRow, 75, 15), '.', 13, 0));
                $fileDB->save();
            } else {
                $fileDB->delete();
                dd('ERROR! EL ARCHIVO NO FUE PROCESADO');
            }
            /*
            TODO??
            if (substr($rawRow,90,1) == 'D') {
                $fileDB->diferencia = floatval(substr_replace(substr($rawRow,75,15), '.', 13, 0));
                $fileDB->save();
            }*/

            return $items;
        }

        function ddjj_padron($fileDB, $file)
        {

            $control = true;
            $rawRow = fgets($file);
            $items = [];

            while (!feof($file) && $control) {
                /*
                if (strlen(preg_replace("/\r|\n/", "", $rawRow)) != 130) {
                    return null;
                }
                */

                $item = [];

                $item = new AfipDetalleDDJJPadron();

                $item['file_id'] =              $fileDB->id;
                $item['cuit_empleador'] =       substr($rawRow, 0, 11);
                $item['apellido_nombre'] =      substr($rawRow, 11, 50);
                $item['direccion_calle'] =      substr($rawRow, 61, 20);
                $item['direccion_numero'] =     substr($rawRow, 81, 7);
                $item['direccion_piso_dpto'] =  substr($rawRow, 88, 5);
                $item['localidad'] =            substr($rawRow, 93, 20);
                $item['codigo_provincia'] =     substr($rawRow, 113, 3);
                $item['codigo_postal'] =        substr($rawRow, 116, 8);
                $item['codigo_os'] =            substr($rawRow, 124, 6);

                array_push($items, $item);
                $rawRow = fgets($file);
                if (str_starts_with($rawRow, 'TF')) {
                    $control = false;
                }
            }

            return $items;
        }

        function transferenciasExternas($fileDB, $file)
        {
            $control = true;
            $rawRow = fgets($file);
            $items = [];

            while (!feof($file) && $control) {
                if (strlen(preg_replace("/\r|\n/", "", $rawRow)) != 1600) {
                    return null;
                }

                $item = [];

                $item = new AfipDetalleTransExternas();
                $item['file_id'] =      $fileDB->id;

                $item['ORGANISMO'] =    substr($rawRow, 0, 4);
                $item['NRO_EXPDTE'] =   substr($rawRow, 4, 9);
                $item['FECPROC'] =      substr($rawRow, 13, 10);
                $item['FEC_TRANSF'] =   substr($rawRow, 23, 10);
                $item['COD_CLAS'] =     substr($rawRow, 33, 2);
                $item['TOT_EXPDTE'] =   floatval(substr_replace(substr($rawRow, 35, 15), '.', 13, 0));
                $item['NRO_CUOTA'] =    substr($rawRow, 50, 4);
                $item['IMPORTE'] =      floatval(substr_replace(substr($rawRow, 54, 15), '.', 13, 0));
                $item['IND_DBCR'] =     substr($rawRow, 69, 1);
                $rawDate = substr($rawRow, 70, 6);
                $rawDate = substr($rawDate, 0, 4) . '-' . substr($rawDate, 4, 2) . '-' . '01';
                $rawDate = date('Y-m-t', strtotime($rawDate));
                $item['PERIODO'] =      $rawDate;
                $item['NRO_EXPDTE_ORIGINAL'] =   substr($rawRow, 76, 9);
                $item['COD_HOSPIT'] =   trim(substr($rawRow, 85, 9));
                $item['REF_EXTERNA'] =  trim(substr($rawRow, 94, 29));
                $item['OBSERVAC'] =     trim(substr($rawRow, 123, 50));
                $item['JUZGADO'] =      trim(substr($rawRow, 173, 100));
                $item['SECRETARIA'] =   trim(substr($rawRow, 273, 50));
                $item['AUTOS'] =        trim(substr($rawRow, 323, 1024));
                $item['DET_FACTURA'] =  trim(substr($rawRow, 1347, 200));

                array_push($items, $item);

                $rawRow = fgets($file);
                if (str_starts_with($rawRow, 'TF')) {
                    $control = false;
                }
            }
            return $items;
        }

        function nominas($fileDB, $file)
        {
            $control = true;
            $rawRow = fgets($file);
            $items = [];

            while (!feof($file) && $control) {

                if (strlen(preg_replace("/\r|\n/", "", $rawRow)) != 230) {
                    return null;
                }

                try {
                    $item = [];

                    $item = new AfipDetalleNomina();
                    $item['file_id'] = $fileDB->id;

                    $item['CODOSOC'] = substr($rawRow, 0, 6);
                    $rawDate = substr($rawRow, 6, 4);
                    $rawDate = substr($rawDate, 0, 2) . '-' . substr($rawDate, 2, 2) . '-' . '01';
                    $rawDate = date('Y-m-t', strtotime($rawDate));
                    $item['PERIODO'] = $rawDate;
                    $item['CUIT'] = substr($rawRow, 10, 11);
                    $item['CUIL'] = substr($rawRow, 21, 11);
                    $item['REMOSIMP'] = floatval(substr_replace(substr($rawRow, 32, 14), '.', 12, 0));
                    $item['IMPOSAD'] = floatval(substr_replace(substr($rawRow, 46, 14), '.', 12, 0));
                    $item['ZONA'] = substr($rawRow, 60, 2);
                    $item['GRPFAM'] = substr($rawRow, 62, 2);
                    $item['NOGRPFAM'] = substr($rawRow, 64, 2);
                    $item['SECOBLIG'] = substr($rawRow, 66, 2);
                    $item['CONDCUIL'] = substr($rawRow, 69, 2);
                    $item['SITCUIL'] = substr($rawRow, 71, 2);
                    $item['ACTIVDES'] = substr($rawRow, 73, 3);
                    $item['MODALIDAD'] = substr($rawRow, 76, 3);
                    $item['CODSINI'] = substr($rawRow, 79, 2);
                    $item['APADIOS'] = floatval(substr_replace(substr($rawRow, 81, 14), '.', 12, 0));
                    $item['VERSION'] = substr($rawRow, 95, 2);
                    $item['REM5'] = floatval(substr_replace(substr($rawRow, 97, 14), '.', 12, 0));
                    $item['ESPOSA'] = substr($rawRow, 111, 1);
                    $item['EXCOSAPO'] = floatval(substr_replace(substr($rawRow, 112, 12), '.', 10, 0));
                    $item['INDRETAP'] = substr($rawRow, 124, 1);
                    $item['INDEXCCON'] = substr($rawRow, 125, 1);
                    $item['FECPRESENT'] = substr($rawRow, 126, 10);
                    Log::debug(substr($rawRow, 126, 10));
                    $item['FECPROC'] = substr($rawRow, 136, 10);
                    $item['ORIGRECT'] = substr($rawRow, 146, 1);
                    $item['APOSBOC'] = floatval(substr_replace(substr($rawRow, 147, 11), '.', 9, 0));
                    $item['CONOS'] = floatval(substr_replace(substr($rawRow, 158, 14), '.', 12, 0));
                    $item['REMOTT'] = floatval(substr_replace(substr($rawRow, 172, 14), '.', 12, 0));
                    $item['USOFUT_2'] = substr($rawRow, 186, 1);
                    $item['CODOSOC_INFORM'] = substr($rawRow, 187, 6);
                    $item['REMBASE_COS'] = floatval(substr_replace(substr($rawRow, 193, 14), '.', 12, 0));
                    $item['RELEASE_VER'] = substr($rawRow, 207, 2);
                    $item['USOFUT_3'] = substr($rawRow, 209, 21);

                    array_push($items, $item);

                    $rawRow = fgets($file);
                    if (str_starts_with($rawRow, 'TF')) {
                        $control = false;
                    }
                } catch (\Exception $ex) {
                    Log::error($ex);
                }
            }
            return $items;
        }

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $archivos = $request->archivos;
        $tipo = $request->tipo;
        if (count($archivos) >= 20) {
            $messageBag->add('danger', 'Maxima cantidad de archivos por importacion: 20');
        } else {
            for ($indexArchivos = 0; $indexArchivos < count($archivos); $indexArchivos++) {
                $archivo = $archivos[$indexArchivos];

                $newFile = new Afip();
                $newFile->name = $archivo->getClientOriginalName();
                $newFile->path = $archivo->store("afip");
                $newFile->path = str_replace("afip/", '', $newFile->path);
                $newFile->save();

                $items = $this->scan($newFile['id'], $tipo);

                if ($items) {
                    foreach ($items as $key => $item) {
                        $item->save();
                    }
                    $messageBag->add('success', 'Archivo ' . $archivo->getClientOriginalName() . ' importado exitosamente!.');
                } else {
                    $newFile->delete();
                    $messageBag->add('danger', 'Hubo un error en la importacion. Contacte con el area de sistemas.');
                }
            }
        }

        return back();
    }

    static public function openFile($path)
    {
        return response()->file(storage_path("app/afip/" . $path));
    }

    public function test()
    {

        $files = Afip::get();

        foreach ($files as $key => $fileDB) {

            $file = fopen(storage_path("app/afip/" . $fileDB['path']), "r");
            $rawRow = fgets($file);

            switch ($fileDB->tipo) {
                case 'HFTRANSF-DGI':
                    $items = $this->transferenciasDiarias($fileDB, $file);
                    break;
                case 'DDJJ-NOMINAS':
                    $items = $this->nominas($fileDB, $file);
                    break;
                case 'HFTEX':
                    $items = $this->transferenciasExternas($fileDB, $file);
                    break;
                case 'DDJJ-PADRON':
                    $items = $this->ddjj_padron($fileDB, $file);
                    break;
                default:
                    break;
            }

            foreach ($items as $key => $item) {
                $item->save();
            }
        }

        dd('done');
    }

    public function restoreNominas()
    {
        try {

            ini_set('max_execution_time', '-1');
            ini_set('memory_limit', '-1');
            set_time_limit(-1);

            $archivos = Afip::where('fecha', '<=', '2024-11-30')->where('tipo', '=', 'DDJJ-NOMINAS')->get();

            foreach ($archivos as $key => $fileDB) {

                $eliminados = AfipDetalleNomina::where('file_id', '=', $fileDB->id)->delete();

                $file = fopen(storage_path("app/afip/" . $fileDB['path']), "r");

                $control = true;
                $rawRow = fgets($file);
                $items = [];

                while (!feof($file) && $control) {


                    $item = [];

                    $item = new AfipDetalleNomina();
                    $item['file_id'] =      $fileDB->id;

                    $item['CODOSOC'] =      substr($rawRow, 0, 6);
                    $rawDate = substr($rawRow, 6, 4);
                    $rawDate = substr($rawDate, 0, 2) . '-' . substr($rawDate, 2, 2) . '-' . '01';
                    $rawDate = date('Y-m-t', strtotime($rawDate));
                    $item['PERIODO'] =      $rawDate;
                    $item['CUIT'] =         substr($rawRow, 10, 11);
                    $item['CUIL'] =         substr($rawRow, 21, 11);
                    $item['REMOSIMP'] =     floatval(substr_replace(substr($rawRow, 32, 12), '.', 10, 0));
                    $item['IMPOSAD'] =      floatval(substr_replace(substr($rawRow, 44, 8), '.', 6, 0));
                    $item['ZONA'] =         substr($rawRow, 52, 2);
                    $item['GRPFAM'] =       substr($rawRow, 54, 2);
                    $item['NOGRPFAM'] =     substr($rawRow, 56, 2);
                    $item['SECOBLIG'] =     substr($rawRow, 58, 3);
                    $item['CONDCUIL'] =     substr($rawRow, 61, 2);
                    $item['SITCUIL'] =      substr($rawRow, 63, 2);
                    $item['ACTIVDES'] =     substr($rawRow, 65, 3);
                    $item['MODALIDAD'] =    substr($rawRow, 68, 3);
                    $item['CODSINI'] =      substr($rawRow, 71, 2);
                    $item['APADIOS'] =      floatval(substr_replace(substr($rawRow, 73, 8), '.', 6, 0));
                    $item['VERSION'] =      substr($rawRow, 81, 2);
                    $item['REM5'] =         floatval(substr_replace(substr($rawRow, 83, 11), '.', 9, 0));
                    $item['ESPOSA'] =       substr($rawRow, 94, 1);
                    $item['EXCOSAPO'] =     floatval(substr_replace(substr($rawRow, 95, 12), '.', 10, 0));
                    $item['INDRET'] =       substr($rawRow, 107, 1);
                    $item['INDEXCCON'] =    substr($rawRow, 108, 1);
                    $item['FECPRESENT'] =   substr($rawRow, 109, 10);
                    $item['FECPROC'] =      substr($rawRow, 119, 10);
                    $item['ORIGRECT'] =     substr($rawRow, 129, 1);
                    $item['FILLER'] =       substr($rawRow, 130, 34);
                    $item['REMCONT'] =      floatval(substr_replace(substr($rawRow, 164, 11), '.', 9, 0));
                    $item['RELEASE_VER'] =  substr($rawRow, 175, 2);
                    $item['USOFUT'] =       substr($rawRow, 177, 23);

                    $item->save();

                    array_push($items, $item);

                    $rawRow = fgets($file);
                    if (str_starts_with($rawRow, 'TF')) {
                        $control = false;
                    }
                }
            }

            return response()->json([], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
