<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;

use App\Models\FileSSSAceptadoRechazado;
use App\Models\FileSSSDetalleAceptadoRechazado;
use App\Models\AltaBajaAfiliadoSSSRecive;
use App\Models\Afiliado;
use App\Models\AltaBajaAfiliadoSSS;
use App\Models\CodigoError;
use App\Models\Movimiento;

use Illuminate\Support\Facades\Log;

class FileSSSAceptadosRechazadosController extends Controller
{

    public function index()
    {

        $fileSSS = FileSSSAceptadoRechazado::orderBy('fecha','desc')->paginate(10);

        $viewData = [
            'file_sss' => $fileSSS,
        ];

        return view('App.FileSSSAceptadoRechazado.index', ['viewData' => $viewData]);
    }

    public function detalle($id)
    {

        $file = FileSSSAceptadoRechazado::find($id);

        $items = FileSSSDetalleAceptadoRechazado::leftJoin('file_sss_exportacion', function ($join) {
                $join->on('file_sss_exportacion.cuil', '=', 'file_sss_detalle_aceptado_rechazado.cuil');
                $join->on('file_sss_exportacion.cuil_titular', '=', 'file_sss_detalle_aceptado_rechazado.cuil_titular');
                $join->on('file_sss_exportacion.periodo', '=', 'file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion');
            })
            ->leftJoin('afiliado', function ($join) {
                $join->on('afiliado.cuil', '=', 'file_sss_detalle_aceptado_rechazado.cuil');
                $join->on('afiliado.cuil_titular', '=', 'file_sss_detalle_aceptado_rechazado.cuil_titular');
            })
            ->select(
                'file_sss_detalle_aceptado_rechazado.*',

                'file_sss_exportacion.apellido_nombre as file_sss_exportacion.apellido_nombre',
                'file_sss_exportacion.cuit_empleador as file_sss_exportacion.cuit_empleador',
                'file_sss_exportacion.cuil_titular as file_sss_exportacion.cuil_titular',
                'file_sss_exportacion.tipo_parentesco_code as file_sss_exportacion.tipo_parentesco_code',
                'file_sss_exportacion.cuil as file_sss_exportacion.cuil',
                'file_sss_exportacion.tipo_documento_code as file_sss_exportacion.tipo_documento_code',
                'file_sss_exportacion.numero_documento as file_sss_exportacion.numero_documento',
                'file_sss_exportacion.tipo_sexo_code as file_sss_exportacion.tipo_sexo_code',
                'file_sss_exportacion.estado_civil_code as file_sss_exportacion.estado_civil_code',
                'file_sss_exportacion.fecha_nacimiento as file_sss_exportacion.fecha_nacimiento',
                'file_sss_exportacion.nacionalidad_code as file_sss_exportacion.nacionalidad_code',
                'file_sss_exportacion.calle as file_sss_exportacion.calle',
                'file_sss_exportacion.numero_puerta as file_sss_exportacion.numero_puerta',
                'file_sss_exportacion.piso as file_sss_exportacion.piso',
                'file_sss_exportacion.departamento as file_sss_exportacion.departamento',
                'file_sss_exportacion.localidad as file_sss_exportacion.localidad',
                'file_sss_exportacion.codigo_postal as file_sss_exportacion.codigo_postal',
                'file_sss_exportacion.provincia_code as file_sss_exportacion.provincia_code',
                'file_sss_exportacion.tipo_domicilio_code as file_sss_exportacion.tipo_domicilio_code',
                'file_sss_exportacion.telefono as file_sss_exportacion.telefono',
                'file_sss_exportacion.tipo_situacion_code as file_sss_exportacion.tipo_situacion_code',
                'file_sss_exportacion.tipo_incapacidad_code as file_sss_exportacion.tipo_incapacidad_code',
                'file_sss_exportacion.tipo_beneficiario_code as file_sss_exportacion.tipo_beneficiario_code',
                'file_sss_exportacion.fecha_alta_sistema as file_sss_exportacion.fecha_alta_sistema',
                'file_sss_exportacion.fecha_cierre_presentacion as file_sss_exportacion.fecha_cierre_presentacion',

                'afiliado.id as afiliado_id'
            )
            ->where('file_sss_detalle_aceptado_rechazado.file_id', '=', $id)
            ->paginate(20);

        $viewData = [
            'items' => $items,
            'file' => $file,
            'codigo_error' => CodigoError::all(),
        ];

        return view('App.FileSSSAceptadoRechazado.detalle', ['viewData' => $viewData]);
    }

    public function panel(Request $request)
    {

        $items = FileSSSDetalleAceptadoRechazado::
            leftJoin('file_sss_aceptado_rechazado', 'file_sss_aceptado_rechazado.id', '=', 'file_sss_detalle_aceptado_rechazado.file_id')
            ->leftJoin('afiliado', function ($join) {
                $join->on('afiliado.cuil', '=', 'file_sss_detalle_aceptado_rechazado.cuil');
                $join->on('afiliado.tipo_parentesco_code', '=', 'file_sss_detalle_aceptado_rechazado.codigo_parentesco');
            })
            ->select(
                'file_sss_detalle_aceptado_rechazado.*',

                'afiliado.id as afiliado_id',
                'afiliado.cuil_titular as afiliado_cuil_titular',
                'afiliado.cuil as afiliado_cuil'
            )
            ->whereNull('file_sss_aceptado_rechazado.deleted_at');

        if ($request->codigo_movimiento) {
            $items = $items->where('file_sss_detalle_aceptado_rechazado.codigo_movimiento', '=', $request->codigo_movimiento);
        }
        if ($request->fecha_cierre_presentacion) {
            $fecha = \DateTime::createFromFormat('Y-m', $request->fecha_cierre_presentacion);
            $items = $items
                ->whereMonth('file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion', '=', $fecha->format('m'))
                ->whereYear('file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion', '=', $fecha->format('Y'));
        }
        if ($request->apellido_nombre) {
            $items = $items->where('file_sss_detalle_aceptado_rechazado.apellido_nombre', 'like', '%' . $request->apellido_nombre . '%');
        }
        if ($request->cuil) {
            $items = $items->where('file_sss_detalle_aceptado_rechazado.cuil', 'like', '%' . $request->cuil . '%');
        }
        if (isset($request->codigo_error)) {
            if ($request->codigo_error == '-1') {
                $items = $items->where('file_sss_detalle_aceptado_rechazado.codigo_error', '!=', '0');
            } else {
                $items = $items->where('file_sss_detalle_aceptado_rechazado.codigo_error', '=', $request->codigo_error);
            }
        }

        $items = $items->paginate(20);

        $viewData = [
            'items' => $items,
            'codigo_error' => CodigoError::orderBy('codigo', 'asc')->get(),
            'filtros' => $request->all()
        ];

        return view('App.FileSSSAceptadoRechazado.panel', ['viewData' => $viewData]);
    }

    public function import(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $newFileSSS = new FileSSSAceptadoRechazado();

        $newFileSSS->name = $request->input_file_import_sss_aceptado_rechazado->getClientOriginalName();
        $newFileSSS->path = $request->input_file_import_sss_aceptado_rechazado->store('importSSS');
        //$newFileSSS->fecha = (new \DateTime($request->fecha))->format('Y-m-t');

        $newFileSSS->save();

        $result = $this->importFileSSSAceptadosRechazados($newFileSSS->path, $newFileSSS->id);

        if ($result) {
            $messageBag->add('success', 'Importacion exitosa');
        } else {
            $messageBag->add('danger', 'Hubo un error en la importacion del archivo. Contacte con el area de sistemas');
        }
        

        return redirect()->route('file-sss-aceptados-rechazados.index');
    }

    public function processAceptados($file_id, $fecha)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = FileSSSDetalleAceptadoRechazado::where('file_id', '=', $file_id)->get();

        $altas = 0;
        $bajas = 0;
        $modificaciones = 0;

        foreach ($items as $key => $item) {
            $afiliado = Afiliado::where('cuil', '=', $item['cuil'])
                ->where('cuil_titular', '=', $item['cuil_titular'])
                ->orderBy('id', 'desc')
                ->first();

            if ($afiliado) {
                $tipo = null;

                if ($item['codigo_movimiento'] == 'A') {
                    $tipo = 'alta';
                    $altas += 1;
                }
                if ($item['codigo_movimiento'] == 'B') {
                    $tipo = 'baja';
                    $bajas += 1;
                }
                if ($item['codigo_movimiento'] == 'M') {
                    $tipo = 'modificacion';
                    $modificaciones += 1;
                }

                if ($tipo) {
                    $item = new AltaBajaAfiliadoSSSRecive();

                    $item->motivo = 'novedad-aceptada';
                    $item->tipo = $tipo;

                    $item->afiliado_id = $afiliado['id'];
                    $item->status = 'aprobado';
                    $item->fecha = $fecha;

                    $item->save();
                }
            }
        }

        $messageBag->add('success', 'Se generaron confirmaciones SSS: ' . $altas . ' altas, ' . $bajas . ' bajas y ' . $modificaciones . ' modificaciones..');

        return redirect()->route('file-sss-aceptados-rechazados.detalle', ['file_sss_id' => $file_id]);
    }

    public function importFileSSSAceptadosRechazados($path, $file_id)
    {

        $inseted = [];

        $file = fopen(storage_path("app/" . $path), "r");

        $row = fgets($file);

        $fileDB = FileSSSAceptadoRechazado::find($file_id);

        array_push($inseted,$fileDB);

        $periodo = '';

        try {
            while (!feof($file)) {

                $afiliado = new FileSSSDetalleAceptadoRechazado();
                $afiliado->file_id = $file_id;

                $row = mb_convert_encoding($row, 'UTF-8', 'ISO-8859-1');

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

                $periodo = $fecha;
    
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
                
                $afiliadoDB = Afiliado::select('id')
                    ->where('cuil', '=', $afiliado->cuil)
                    ->where('cuil_titular', '=', $afiliado->cuil_titular)
                    ->first();

                if ($afiliadoDB) {
                    $newConfirmacion = new AltaBajaAfiliadoSSSRecive();

                    // TODO programaticamente se deberia ingresar las 3 fechas si el archivo aceptado viene con el afiliado con las 3
                    // condiciones. Pregunta a resolver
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
                    $newConfirmacion->status = $afiliado->codigo_error == '0' ? 'aprobado' : 'rechazado';
                    $newConfirmacion->motivo = 'IMPORTACION DEVOLUCION DE NOVEDADES';
                    $newConfirmacion->save();
                    //$newConfirmacion = $newConfirmacion->toArray();

                    $inserted[] = $newConfirmacion;
                }
    
                $afiliado->save();
                //array_push($inseted,$afiliado);
    
                $row = fgets($file);
            }

            $fileDB->fecha = $periodo->format('Y-m-d');
            $fileDB->save();

            return true;
        } catch (\Exception $ex) {
            Log::debug($ex);
            foreach ($inseted as $key => $value) {
                $value->delete();
            }
            return false;
        }
    }

    public function delete($fileId) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $file = FileSSSAceptadoRechazado::find($fileId);

        $items = FileSSSDetalleAceptadoRechazado::where('file_id','=',$file->id)->get();

        foreach ($items as $item) {
            $item->delete();
        }

        $items = AltaBajaAfiliadoSSSRecive::
            where('fecha','=',$file->fecha)
            ->where('motivo','=','IMPORTACION DEVOLUCION DE NOVEDADES')
            ->groupBy('afiliado_id')
            ->get();

        foreach ($items as $item) {
            $item->delete();
        }

        $file->delete();

        $messageBag->add('success', 'Eliminacion de archivo exitosa');

        return back();

    }

    public function changeConfirmado(Request $request) {

        $item = FileSSSDetalleAceptadoRechazado::find($request->item_id);
        $item->status = $request->value;
        $item->save();

        return true;
    }

    public function generateDates() {


        $user = Auth::user();

        $abas = FileSSSDetalleAceptadoRechazado::all();

        $movimiento = new Movimiento();

        $movimiento->status = 'aprobado';
        $movimiento->created_by = $user->id;
        $movimiento->updated_by = $user->id;
        $movimiento->save();

        foreach ($abas as $item) {

            $afiliadoDB = Afiliado::select('id')
                        ->where('cuil', '=', $item->cuil)
                        ->where('cuil_titular', '=', $item->cuil_titular)
                        ->first();

            if ($afiliadoDB) {
                $newConfirmacion = new AltaBajaAfiliadoSSSRecive();

                switch ($item->codigo_movimiento) {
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

                $newConfirmacion->movimiento_id = $movimiento->id;
                $newConfirmacion->fecha = $item->fecha_cierre_prestacion;
                $newConfirmacion->afiliado_id = $afiliadoDB->id;
                $newConfirmacion->status = $item->codigo_error == '0' ? 'aprobado' : 'rechazado';
                $newConfirmacion->motivo = 'IMPORTACION ACEPTADOS RECHAZADOS';
                $newConfirmacion->save();
            }
        }

        return 200;
    }
}