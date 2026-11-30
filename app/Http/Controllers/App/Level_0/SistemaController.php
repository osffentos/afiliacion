<?php

namespace App\Http\Controllers\App\Level_0;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\Afiliado;
use App\Models\Movimiento;
use App\Models\AltaBajaAfiliadoSistema;

class SistemaController extends Controller {

    public function downloadFolderZip($folderPath) {
        $folderPath = str_replace('.','\\',$folderPath);
        $folderName = explode('\\',$folderPath);
        $folderName = $folderName[count($folderName)-1];

        $zip_file = $folderName.'.zip';
        $zip = new \ZipArchive();
        $zip->open($zip_file, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        $path = storage_path($folderPath);
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path));
        foreach ($files as $name => $file)
        {
            // We're skipping all subfolders
            if (!$file->isDir()) {
                $filePath     = $file->getRealPath();

                // extracting filename with substr/strlen
                $relativePath = $folderName . '\\' . substr($filePath, strlen($path) + 1);

                $zip->addFile($filePath, $relativePath);
            }
        }
        $zip->close();
        return response()->download($zip_file);
    }

    public function hash($aux) {
        dd(Hash::make($aux));
    }

    public function bajaAdherente() {

        return 404;

        $array = [
            18669,
            4832,
            12736,
            914,
            9620,
            22437,
            21364,
            15824,
            593,
            15289,
            11345,
            4781,
            5637,
            9437,
            27368
        ];

        foreach ($array as $key => $value) {
            $titular = \App\Models\Afiliado::find($value);

            $abas = \App\Models\AltaBajaAfiliadoSistema::
                where('afiliado_id','=',$value)
                ->where('tipo','=','baja')
                ->orderBy('fecha','desc')
                ->first();

            if ($titular && $titular->tipo_parentesco_code == '00') {
                // INTEGRANTES GRUPO FAMILIAR NO TITULAR
                $igfs = \App\Models\Afiliado::
                    select('id','apellido_nombre','filial_code','activo')
                    ->where('cuil_titular','=',$titular->cuil)
                    ->where('tipo_parentesco_code','!=','00')
                    ->get();
    
                foreach ($igfs as $key => $igf) {
                    // igf ACTIVO Y ES BAJA REPLICA
                    // MODIFICACION REPLICA SIEMPRE
                    if ( $igf->activo ) {
                        \App\Helpers\HelperAltaBajaAfiliado::StoreApprove([
                            'motivo' => $abas->motivo,
                            'tipo' => 'baja',
                            'afiliado_id' => $igf->id,
                            'fecha' => $abas->fecha,
                            'movimiento_id'=>$abas->movimiento_id,
                            'status'=>'aprobado',
                            'crear_fecha_presentacion'=> true
                        ]);
                    }
                }
            }
        }

        return 200;
    }

    public function test() {

        return 404;

        $user = Auth::user();

        $movimiento = new Movimiento();
        $movimiento->status = 'aprobado';
        $movimiento->created_by = $user->id;
        $movimiento->approved_by = $user->id;
        $movimiento->descripcion = 'IMPORTACION SISTEMA 2022-01';
        $movimiento->save();

        
        // ALTAS
        $array = array_map(function($v){return str_getcsv($v, '|');}, file(storage_path('data/A26012022.csv')));
        foreach ($array as $key1 => $value) {
            foreach ($value as $key2 => $item) {
                $array[$key1][$key2] = mb_convert_encoding($item, "ASCII");
                $array[$key1][$key2] = trim($array[$key1][$key2]);
                $array[$key1][$key2] = str_replace('?','',$array[$key1][$key2]);
                $array[$key1][$key2] = str_replace('`','',$array[$key1][$key2]);
            }
        }
        unset($array[0]);
        
        $newAfiliadosA = [];
        $altaAfilaidosA = [];

        foreach ($array as $key => $value) {

            $exists = Afiliado::
                where('cuil_titular','=',$value[2])
                ->where('cuil','=',$value[4])
                ->where('numero_documento','=',$value[6])
                ->first();

            if (!$exists) {

                $fechaAlta = (\DateTime::createFromFormat('dmY',$value[24]))->format('Y-m-d');
                $newAfiliado = new Afiliado();

                $newAfiliado->obra_social_code = '125301';
                $newAfiliado->cuit_empleador = $value[1];
                $newAfiliado->cuil_titular = $value[2];
                $newAfiliado->tipo_parentesco_code = $value[3];
                $newAfiliado->cuil = $value[4];
                $newAfiliado->tipo_documento_code = $value[5];
                $newAfiliado->numero_documento = $value[6];
                $newAfiliado->apellido_nombre = $value[7];
                $newAfiliado->tipo_sexo_code = $value[8];
                $newAfiliado->estado_civil_code = $value[9];
                $newAfiliado->fecha_nacimiento = $value[10];
                $newAfiliado->nacionalidad_code = $value[11];
                $newAfiliado->calle = $value[12];
                $newAfiliado->numero_puerta = $value[13];
                $newAfiliado->piso = $value[14];
                $newAfiliado->departamento = $value[15];
                $newAfiliado->localidad = $value[16];
                $newAfiliado->codigo_postal = $value[17];
                $newAfiliado->provincia_code = $value[18];
                $newAfiliado->tipo_domicilio_code = '0'.$value[19];
                $newAfiliado->telefono = $value[20];
                $newAfiliado->tipo_situacion_code = $value[21];
                $newAfiliado->tipo_incapacidad_code = $value[22];
                $newAfiliado->tipo_beneficiario_code = $value[23];
                $newAfiliado->activo = true;
                $newAfiliado->alta = $fechaAlta;

                $newAfiliado->save();

                $abItem = new AltaBajaAfiliadoSistema();
                $abItem->movimiento_id = $movimiento->id;
                $abItem->afiliado_id = $newAfiliado->id;
                $abItem->status = 'aprobado';
                $abItem->tipo = 'alta';
                $abItem->motivo = 'IMPORTACION SISTEMA 2022-01';
                $abItem->fecha = $fechaAlta;
                $abItem->save();

                array_push($newAfiliadosA,$newAfiliado['id']);

            }

            if ($exists && !$exists['activo']) {
                $fechaAlta = (\DateTime::createFromFormat('dmY',$value[24]))->format('Y-m-d');

                $abItem = new AltaBajaAfiliadoSistema();
                $abItem->movimiento_id = $movimiento->id;
                $abItem->afiliado_id = $exists->id;
                $abItem->status = 'aprobado';
                $abItem->tipo = 'alta';
                $abItem->motivo = 'IMPORTACION SISTEMA 2022-01';
                $abItem->fecha = $fechaAlta;
                $abItem->save();

                $exists->activo = true;
                $exists->alta = $fechaAlta;
                $exists->save();

                array_push($altaAfilaidosA,$exists['id']);

            }
        }

        // BAJAS

        $array = array_map(function($v){return str_getcsv($v, '|');}, file(storage_path('data/B26012022.csv')));
        foreach ($array as $key1 => $value) {
            foreach ($value as $key2 => $item) {
                $array[$key1][$key2] = mb_convert_encoding($item, "ASCII");
                $array[$key1][$key2] = trim($array[$key1][$key2]);
                $array[$key1][$key2] = str_replace('?','',$array[$key1][$key2]);
                $array[$key1][$key2] = str_replace('`','',$array[$key1][$key2]);
            }
        }
        unset($array[0]);
        
        $newAfiliadosB = [];
        $bajaAfilaidosB = [];

        foreach ($array as $key => $value) {

            $exists = Afiliado::
                where('cuil_titular','=',$value[2])
                ->where('cuil','=',$value[4])
                ->where('numero_documento','=',$value[6])
                ->first();

            if (!$exists) {

                $fechaAlta = (\DateTime::createFromFormat('dmY',$value[24]))->format('Y-m-d');
                $newAfiliado = new Afiliado();

                $newAfiliado->obra_social_code = '125301';
                $newAfiliado->cuit_empleador = $value[1];
                $newAfiliado->cuil_titular = $value[2];
                $newAfiliado->tipo_parentesco_code = $value[3];
                $newAfiliado->cuil = $value[4];
                $newAfiliado->tipo_documento_code = $value[5];
                $newAfiliado->numero_documento = $value[6];
                $newAfiliado->apellido_nombre = $value[7];
                $newAfiliado->tipo_sexo_code = $value[8];
                $newAfiliado->estado_civil_code = $value[9];
                $newAfiliado->fecha_nacimiento = $value[10];
                $newAfiliado->nacionalidad_code = $value[11];
                $newAfiliado->calle = $value[12];
                $newAfiliado->numero_puerta = $value[13];
                $newAfiliado->piso = $value[14];
                $newAfiliado->departamento = $value[15];
                $newAfiliado->localidad = $value[16];
                $newAfiliado->codigo_postal = $value[17];
                $newAfiliado->provincia_code = $value[18];
                $newAfiliado->tipo_domicilio_code = '0'.$value[19];
                $newAfiliado->telefono = $value[20];
                $newAfiliado->tipo_situacion_code = $value[21];
                $newAfiliado->tipo_incapacidad_code = $value[22];
                $newAfiliado->tipo_beneficiario_code = $value[23];
                $newAfiliado->activo = false;
                $newAfiliado->baja = date('Y-m-d');

                $newAfiliado->save();

                $abItem = new AltaBajaAfiliadoSistema();
                $abItem->movimiento_id = $movimiento->id;
                $abItem->afiliado_id = $newAfiliado->id;
                $abItem->status = 'aprobado';
                $abItem->tipo = 'alta';
                $abItem->motivo = 'IMPORTACION SISTEMA 2022-01';
                $abItem->fecha = $fechaAlta;
                $abItem->save();

                $abItem = new AltaBajaAfiliadoSistema();
                $abItem->movimiento_id = $movimiento->id;
                $abItem->afiliado_id = $newAfiliado->id;
                $abItem->status = 'aprobado';
                $abItem->tipo = 'baja';
                $abItem->motivo = 'IMPORTACION SISTEMA 2022-01';
                $abItem->fecha = date('Y-m-d');
                $abItem->save();

                array_push($newAfiliadosB,$newAfiliado['id']);

            }

            if ($exists && $exists['activo']) {

                $abItem = new AltaBajaAfiliadoSistema();
                $abItem->movimiento_id = $movimiento->id;
                $abItem->afiliado_id = $exists->id;
                $abItem->status = 'aprobado';
                $abItem->tipo = 'baja';
                $abItem->motivo = 'IMPORTACION SISTEMA 2022-01';
                $abItem->fecha = date('Y-m-d');
                $abItem->save();

                $exists->activo = false;
                $exists->baja = date('Y-m-d');
                $exists->save();

                array_push($bajaAfilaidosB,$exists['id']);

            }
        }

        return [$newAfiliadosA,$altaAfilaidosA,$newAfiliadosB,$bajaAfilaidosB];
        /*

        $cuilAfiliados = ['20589889046', '20403649849', '27412173576', '20334707467', '27410406808', '27526505803', '20561520691', '20267300691', '27427049596', '27384482800', '27425582874', '20465753227', '27528742225', '27422362687', '20346287560', '27482561492', '27507589532', '23526931459', '27374355061', '27585033354', '27260940398', '20416510580', '27584288340', '23424342904', '20546185711', '20357501831', '27358726629', '20541841610', '20393625865', '27395363862', '27582395026', '20310190323', '27299207310', '27581215075', '27436384861', '27487263864', '20510897243', '20255095936', '20471087298', '27509407121', '20457905816', '27556176081', '20382925549', '27577655222', '20295682672', '20258705158', '20417073559', '20352563537', '27219848191', '20215572529', '20554087028', '27572050543', '20554346341', '20232602016', '27287281825', '20452914922', '27543640730', '20395052498', '27391727096', '20207601560', '20561335045', '20383730326', '20320151806', '20267966703', '23507204694', '27434755684', '23245215819', '20352932966', '20289267299', '27278747587', '20127620742', '23243330629', '27307713360', '23452474999', '20468494524', '27507261308', '20287697024', '20218283188', '23460046289', '20175102044', '27179943544', '20428675259', '20464448072', '27179932518', '20177291065', '20206933659', '23382038444', '20476340226', '20223950532', '20185679994', '27243984586', '27422660289', '20220433626', '20144801785', '27214221824'];

        $request = new Request();
        $request['afiliadoId'] = '';
        $request['tipo'] = 'alta';
        $request['periodo'] = '2021-10';

        for ($i=0; $i < count($cuilAfiliados); $i++) { 

            $afiliado = \App\Models\Afiliado::
                select('id')
                ->where('cuil','=',$cuilAfiliados[$i])
                ->where('activo','=',true)
                ->get();

            if (count($afiliado) > 1) {
                dd($afiliado);
            } else 
            if (count($afiliado) == 0) {
                dd($afiliado);
            } else {
                $request['afiliadoId'] = $afiliado[0]->id;
                \App\Http\Controllers\App\FileSSSExportacion\FileSSSExportacionController::addAfiliado($request);
            }
        }
        
        dd('DONE');
        */

        // DATE FORMAT EXPORTACION SSS
        /*
        $fechas = ['02032009', '02032009', '02032009', '02032009', '01011997', '16032000', '16032000', '06022017', '19072021', '01102021', '01102021', '01102021', '01102021', '01102021', '01102021', '01102021', '01102021', '11092019', '11092019', '11092019', '11092019', '11092019', '04102021', '11042018', '11042018', '11042018', '11042018', '07052018', '04102021', '04102021', '08042009', '28062021', '08042009', '08062020', '04102021', '15092021', '15092021', '12102021', '12102021', '12102021', '12102021', '12102021', '12102021', '12102021', '12102021', '12102021', '12102021', '12102021', '01102021', '01102021', '01102021', '01102021', '15102021', '15102021', '19102021', '19102021', '19102021', '28022007', '19102021', '01082019', '19102021', '13092021', '13092021', '13092021', '13092021', '19102021', '29042019', '19102021', '20112020', '20112020', '24112020', '19102021', '01011997', '18102021', '19102021', '21102021', '01032020', '01032020', '19102021', '15122020', '15012021', '22102021', '27012016', '22102021', '01122015', '01122015', '19102021', '22102021', '22102021', '22102021', '22102021', '22102021', '22102021', '22102021', '28082015', '28122020', '12102021', '01092021', '01092021', '25102021', '12062015', '27102021', '27102021', '10112006', '10112006', '28102021', '10112006', '28062021', '28062021', '28062021', '28062021', '01102021', '01102021', '27072015', '16032018', '23082018', '06042020', '30042020', '30042020', '27092021', '06092007', '05102021', '22102021', '22102021', '26012001', '25012019', '23092019', '06072015', '06072015', '20092019', '20092019', '12062015', '12062015', '12062015', '12062015', '08102015', '10032017', '01122020', '01011997', '26092006', '25102021', '14062010', '22102021', '08082011', '28022020', '13092018', '08072021', '08072021', '08072021', '12082019', '12082019', '30112020', '29072019', '29072019', '21032018', '13092018', '25022021', '12102017'];
        $resultFechas = [];

        for ($i=0; $i < count($fechas); $i++) { 
            //$resultFechas[] = (\DateTime::createFromFormat('dmY',$fechas[$i]))->format('Y-m-d');
            //echo $fechas[$i].' ';
            echo (\DateTime::createFromFormat('dmY',$fechas[$i]))->format('Y-m-d').'<br/>';
        }
        */

    }

    public function phpInfo() {
        return phpinfo( );
    }
}