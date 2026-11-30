<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;

use App\Models\FileSSS;
use App\Models\FileSSSDetalle;
use App\Models\FileSSSMovimiento;
use App\Models\Afiliado;
use App\Models\AfiliadoMovimiento;
use App\Models\Movimiento;
use App\Models\MovimientoUser;
use App\Models\AltaBajaAfiliadoSistema;
use App\Models\AltaBajaAfiliadoSSSRecive;
use App\Models\Empresa;

use App\Helpers\HelperFileSSS;
use App\Helpers\HelperAfiliadoForm;
use App\Models\FileSSSDetalleAceptadoRechazado;
use App\Models\FileSSSDetalleDesempleo;
use App\Models\FileSSSDetalleDesempleoAfiliado;
use App\Models\FileSSSDetalleOpcionesMAdhesionAfip;
use App\Models\FileSSSDetalleOpcionesMAltas;
use App\Models\FileSSSDetalleOpcionesMBajas;
use App\Models\FileSSSDetalleOpcionesMBajasAfip;
use App\Models\FileSSSDetalleOpcionesMEfectorSocial;
use App\Models\FileSSSDetalleOpcionesMFamiliar;
use App\Models\FileSSSDetalleOpcionesRGAltas;
use App\Models\FileSSSDetalleOpcionesRGBajas;
use App\Models\FileSSSDetalleOpcionesRGExpediente;
use App\Models\FileSSSExportacion;

class FileSSSController extends Controller {

    public function panelGeneral() {

        $itemsEnvio = FileSSSExportacion::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil','=','file_sss_exportacion.cuil');
                $query->on('afiliado.cuil_titular','=','file_sss_exportacion.cuil_titular');
            })
            ->select(
                'afiliado.id',
                'file_sss_exportacion.cuil',
                'file_sss_exportacion.apellido_nombre',
                'file_sss_exportacion.fecha_cierre_presentacion as fecha',
                DB::raw("true as envio"),
                DB::raw("false as aceptado_rechazado"),
                DB::raw("false as novedad"),
                DB::raw("false as opcion"),
                DB::raw("false as desempleo")
            )
            ->where('fecha_cierre_presentacion', '!=', null);

        $itemsAceptadosRechazados = FileSSSDetalleAceptadoRechazado::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil','=','file_sss_detalle_aceptado_rechazado.cuil');
                $query->on('afiliado.cuil_titular','=','file_sss_detalle_aceptado_rechazado.cuil_titular');
            })
            ->select(
                'afiliado.id',
                'file_sss_detalle_aceptado_rechazado.cuil',
                'file_sss_detalle_aceptado_rechazado.apellido_nombre',
                'file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion as fecha',
                DB::raw("false as envio"),
                DB::raw("true as aceptado_rechazado"),
                DB::raw("false as novedad"),
                DB::raw("false as opcion"),
                DB::raw("false as desempleo")
            );

        $itemsNovedades = FileSSSDetalle::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil','=','file_sss_detalle.cuil');
                $query->on('afiliado.cuil_titular','=','file_sss_detalle.cuil_titular');
            })
            ->select(
                'afiliado.id',
                'file_sss_detalle.cuil',
                'file_sss_detalle.apellido_nombre',
                'file_sss_detalle.fecha_cierre_presentacion as fecha',
                DB::raw("false as envio"),
                DB::raw("false as aceptado_rechazado"),
                DB::raw("true as novedad"),
                DB::raw("false as opcion"),
                DB::raw("false as desempleo")
            );

        $itemsDesempleo = FileSSSDetalleDesempleoAfiliado::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil','=','file_sss_detalle_desempleo_afiliado.cuil');
                $query->on('afiliado.cuil_titular','=','file_sss_detalle_desempleo_afiliado.cuil');
            })
            ->select(
                'afiliado.id',
                'file_sss_detalle_desempleo_afiliado.cuil',
                'file_sss_detalle_desempleo_afiliado.nombre as apellido_nombre',
                'file_sss_detalle_desempleo_afiliado.fecha as fecha',
                DB::raw("false as envio"),
                DB::raw("false as aceptado_rechazado"),
                DB::raw("false as novedad"),
                DB::raw("false as opcion"),
                DB::raw("true as desempleo")
            );

        $itemsOpcionesMAdhesion = FileSSSDetalleOpcionesMAdhesionAfip::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil_titular','=','file_sss_detalle_opciones_m_adhesion_afip.cuit_titular');
                $query->on('afiliado.cuil','=','file_sss_detalle_opciones_m_adhesion_afip.cuit_titular');
            })
            ->leftJoin('file_sss_opciones','file_sss_opciones.id','=','file_sss_detalle_opciones_m_adhesion_afip.file_id')
            ->select(
                'afiliado.id',
                'file_sss_detalle_opciones_m_adhesion_afip.cuit_titular as cuil',
                'file_sss_detalle_opciones_m_adhesion_afip.apellido_nombre',
                'file_sss_opciones.fecha as fecha',
                DB::raw("false as envio"),
                DB::raw("false as aceptado_rechazado"),
                DB::raw("false as novedad"),
                DB::raw("true as opcion"),
                DB::raw("false as desempleo")
            );

        $itemsOpcionesMAltas = FileSSSDetalleOpcionesMAltas::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil_titular','=','file_sss_detalle_opciones_m_altas.cuil_titular');
                $query->on('afiliado.cuil','=','file_sss_detalle_opciones_m_altas.cuil_titular');
            })
            ->leftJoin('file_sss_opciones','file_sss_opciones.id','=','file_sss_detalle_opciones_m_altas.file_id')
            ->select(
                'afiliado.id',
                'file_sss_detalle_opciones_m_altas.cuil_titular as cuil',
                'file_sss_detalle_opciones_m_altas.apellido_nombre',
                'file_sss_opciones.fecha as fecha',
                DB::raw("false as envio"),
                DB::raw("false as aceptado_rechazado"),
                DB::raw("false as novedad"),
                DB::raw("true as opcion"),
                DB::raw("false as desempleo")
            );

        $itemsOpcionesMBajas = FileSSSDetalleOpcionesMBajas::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil_titular','=','file_sss_detalle_opciones_m_bajas.cuil_titular');
                $query->on('afiliado.cuil','=','file_sss_detalle_opciones_m_bajas.cuil_titular');
            })
            ->leftJoin('file_sss_opciones','file_sss_opciones.id','=','file_sss_detalle_opciones_m_bajas.file_id')
            ->select(
                'afiliado.id',
                'file_sss_detalle_opciones_m_bajas.cuil_titular as cuil',
                'file_sss_detalle_opciones_m_bajas.apellido_nombre',
                'file_sss_opciones.fecha as fecha',
                DB::raw("false as envio"),
                DB::raw("false as aceptado_rechazado"),
                DB::raw("false as novedad"),
                DB::raw("true as opcion"),
                DB::raw("false as desempleo")
            );

        $itemsOpcionesMBajasAfip = FileSSSDetalleOpcionesMBajasAfip::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil_titular','=','file_sss_detalle_opciones_m_bajas_afip.cuit_titular');
                $query->on('afiliado.cuil','=','file_sss_detalle_opciones_m_bajas_afip.cuit_titular');
            })
            ->leftJoin('file_sss_opciones','file_sss_opciones.id','=','file_sss_detalle_opciones_m_bajas_afip.file_id')
            ->select(
                'afiliado.id',
                'file_sss_detalle_opciones_m_bajas_afip.cuit_titular as cuil',
                'file_sss_detalle_opciones_m_bajas_afip.apellido_nombre',
                'file_sss_opciones.fecha as fecha',
                DB::raw("false as envio"),
                DB::raw("false as aceptado_rechazado"),
                DB::raw("false as novedad"),
                DB::raw("true as opcion"),
                DB::raw("false as desempleo")
            );

        $itemsOpcionesMEfectorSocial = FileSSSDetalleOpcionesMEfectorSocial::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil_titular','=','file_sss_detalle_opciones_m_efector_social.cuil_titular');
                $query->on('afiliado.cuil','=','file_sss_detalle_opciones_m_efector_social.cuil_titular');
            })
            ->leftJoin('file_sss_opciones','file_sss_opciones.id','=','file_sss_detalle_opciones_m_efector_social.file_id')
            ->select(
                'afiliado.id',
                'file_sss_detalle_opciones_m_efector_social.cuil_titular as cuil',
                'file_sss_detalle_opciones_m_efector_social.apellido_nombre',
                'file_sss_opciones.fecha as fecha',
                DB::raw("false as envio"),
                DB::raw("false as aceptado_rechazado"),
                DB::raw("false as novedad"),
                DB::raw("true as opcion"),
                DB::raw("false as desempleo")
            );

        $itemsOpcionesMFamiliar = FileSSSDetalleOpcionesMFamiliar::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil_titular','=','file_sss_detalle_opciones_m_familiar.cuit_titular');
                $query->on('afiliado.cuil','=','file_sss_detalle_opciones_m_familiar.cuit_titular');
            })
            ->leftJoin('file_sss_opciones','file_sss_opciones.id','=','file_sss_detalle_opciones_m_familiar.file_id')
            ->select(
                'afiliado.id',
                'file_sss_detalle_opciones_m_familiar.cuit_titular as cuil',
                DB::raw("CONCAT(file_sss_detalle_opciones_m_familiar.apellido_adherente,', ' ,file_sss_detalle_opciones_m_familiar.nombre_adherente) as apellido_nombre"),
                'file_sss_opciones.fecha as fecha',
                DB::raw("false as envio"),
                DB::raw("false as aceptado_rechazado"),
                DB::raw("false as novedad"),
                DB::raw("true as opcion"),
                DB::raw("false as desempleo")
            );


        $itemsOpcionesRGAltas = FileSSSDetalleOpcionesRGAltas::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil_titular','=','file_sss_detalle_opciones_rg_altas.cuil_titular');
                $query->on('afiliado.cuil','=','file_sss_detalle_opciones_rg_altas.cuil_titular');
            })
            ->leftJoin('file_sss_opciones','file_sss_opciones.id','=','file_sss_detalle_opciones_rg_altas.file_id')
            ->select(
                'afiliado.id',
                'file_sss_detalle_opciones_rg_altas.cuil_titular as cuil',
                'file_sss_detalle_opciones_rg_altas.apellido_nombre',
                'file_sss_opciones.fecha as fecha',
                DB::raw("false as envio"),
                DB::raw("false as aceptado_rechazado"),
                DB::raw("false as novedad"),
                DB::raw("true as opcion"),
                DB::raw("false as desempleo")
            );

        $itemsOpcionesRGBajas = FileSSSDetalleOpcionesRGBajas::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil_titular','=','file_sss_detalle_opciones_rg_bajas.cuil_titular');
                $query->on('afiliado.cuil','=','file_sss_detalle_opciones_rg_bajas.cuil_titular');
            })
            ->leftJoin('file_sss_opciones','file_sss_opciones.id','=','file_sss_detalle_opciones_rg_bajas.file_id')
            ->select(
                'afiliado.id',
                'file_sss_detalle_opciones_rg_bajas.cuil_titular as cuil',
                'file_sss_detalle_opciones_rg_bajas.apellido_nombre',
                'file_sss_opciones.fecha as fecha',
                DB::raw("false as envio"),
                DB::raw("false as aceptado_rechazado"),
                DB::raw("false as novedad"),
                DB::raw("true as opcion"),
                DB::raw("false as desempleo")
            );

        $itemsOpcionesRGExpediente = FileSSSDetalleOpcionesRGExpediente::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil_titular','=','file_sss_detalle_opciones_rg_expediente.cuil_titular');
                $query->on('afiliado.cuil','=','file_sss_detalle_opciones_rg_expediente.cuil_titular');
            })
            ->leftJoin('file_sss_opciones','file_sss_opciones.id','=','file_sss_detalle_opciones_rg_expediente.file_id')
            ->select(
                'afiliado.id',
                'file_sss_detalle_opciones_rg_expediente.cuil_titular as cuil',
                'file_sss_detalle_opciones_rg_expediente.apellido_nombre',
                'file_sss_opciones.fecha as fecha',
                DB::raw("false as envio"),
                DB::raw("false as aceptado_rechazado"),
                DB::raw("false as novedad"),
                DB::raw("true as opcion"),
                DB::raw("false as desempleo")
            );

        $items = $itemsEnvio;
        $items = $items->union($itemsAceptadosRechazados);
        $items = $items->union($itemsNovedades);
        $items = $items->union($itemsDesempleo);
        $items = $items->union($itemsOpcionesMAdhesion);
        $items = $items->union($itemsOpcionesMAltas);
        $items = $items->union($itemsOpcionesMBajas);
        $items = $items->union($itemsOpcionesMBajasAfip);
        $items = $items->union($itemsOpcionesMEfectorSocial);
        $items = $items->union($itemsOpcionesMFamiliar);
        $items = $items->union($itemsOpcionesRGAltas);
        $items = $items->union($itemsOpcionesRGBajas);
        $items = $items->union($itemsOpcionesRGExpediente);

        $items = $items->orderBy('fecha','desc')->paginate(30);

        $viewData = [
            'items' => $items
        ];

        return view('App.InformeSSS.panel_general', ['viewData' => $viewData]);

    }

    public function index() {

        $fileSSS = FileSSS::paginate(30);

        $viewData = [
            'file_sss' => $fileSSS
        ];

        return view('App.FileSSS.index',['viewData' => $viewData]);
    }
    

    public function panel(Request $request) {

        $items = FileSSSDetalle::
            leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil','=','file_sss_detalle.cuil');
                $query->where('afiliado.deleted_at','=',null);
            })
            ->select(
                'file_sss_detalle.*',
                'afiliado.id as afiliado_id',
                'afiliado.cuil_titular as afiliado_cuil_titular',
                'afiliado.cuil as afiliado_cuil'
            );

        if ($request->status) {
            $items = $items->where('status','=',$request->status);
        }
        if ($request->fecha) {
            $fecha = \DateTime::createFromFormat('Y-m',$request->fecha);
            $items = $items
                ->leftJoin('file_sss','file_sss.id','=','file_sss_detalle.file_id')
                ->whereMonth('file_sss.fecha','=',$fecha->format('m'))
                ->whereYear('file_sss.fecha','=',$fecha->format('Y'));
        }
        if ($request->codigo_movimiento) {
            $items = $items->where('codigo_movimiento','=',$request->codigo_movimiento);
        }
        if ($request->apellido_nombre) {
            $items = $items->where('file_sss_detalle.apellido_nombre','like','%'.$request->apellido_nombre.'%');
        }
        if ($request->cuil) {
            $items = $items->where('file_sss_detalle.cuil','like','%'.$request->cuil.'%');
        }
        
        $items = $items->paginate(30);


        $viewData = [
            'items' => $items,
            'file_sss_movimiento' => FileSSSMovimiento::all(),
            'filtros' => $request->all()
        ];

        return view('App.FileSSS.panel',['viewData'=>$viewData]);
    }

    public function detalle($id) {

        $file = FileSSS::find($id);
        $movimiento = FileSSSMovimiento::all();

        $items = FileSSSDetalle::
            leftJoin('afiliado', function($query){
                $query->on('afiliado.cuil','=','file_sss_detalle.cuil');
                $query->on('afiliado.cuil_titular','=','file_sss_detalle.cuil_titular');
            })
            ->select(
                'file_sss_detalle.*',
                'afiliado.id as afiliado_id'
            )
            ->where('file_id','=',$id)
            ->paginate(20);

        $viewData = [
            'items' => $items,
            'file' => $file,
            'movimiento' => $movimiento,
        ];

        return view('App.FileSSS.detalle',['viewData' => $viewData]);
    }

    public function importFileSSSNovedades(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $newFileSSS = new FileSSS();

        $newFileSSS->name = $request->input_file_import_sss->getClientOriginalName();
        $newFileSSS->path = $request->input_file_import_sss->store('importSSS');
        $newFileSSS->fecha = (\DateTime::createFromFormat('Y-m',$request->inputDate_modal_date_novedades_sss))->format('Y-m-t');
        $newFileSSS->save();

        $result = HelperFileSSS::generateRowFileSSSNovedades($newFileSSS->id);
        if ($result) {
            $messageBag->add('success', 'Importacion exitosa!.');
        } else {
            $messageBag->add('danger', 'Error en la importacion, contacte con el area de sistemas');
        }

        return redirect()->route('file-sss.index');
    }

    public function createMovimiento($id,$tipo) {

        $user = Auth::user();

        $data = FileSSSDetalle::find($id);

        $empresa = Empresa::where('cuit','=',$data['cuit_empleador'])->first();
        $action;

        $movimiento = new Movimiento();
        $movimiento->item_table = 'afiliado_movimiento';
        $movimiento->created_by = $user->id;
        $movimiento->status = 'creacion';

        if ($tipo == 'alta-t-a') {
            $action = 'mov-alta-titular';
            $movimiento->descripcion = 'formulario-alta-titular';

            $item = new AfiliadoMovimiento();
            $item['tipo_parentesco_code'] = '00';
            $item['cuil_titular'] = trim($data['cuil_titular']);
            $item['cuil'] = trim($data['cuil_titular']);
            $item['apellido_nombre'] = trim($data['apellido_nombre']);
            $item['telefono'] = trim($data['telefono_laboral']);
            $item['telefono_celular'] = trim($data['telefono_contacto']);
            $item['calle'] = trim($data['calle']);
            $item['numero_puerta'] = trim($data['numero_puerta']);
            $item['piso'] = trim($data['piso']);
            $item['departamento'] = trim($data['departamento']);
            $item['codigo_postal'] = trim($data['codigo_postal']);
            $item['cuit_empleador'] = $empresa ? $empresa['cuit'] : '';
            $item['correo'] = trim($data['correo_electronico']);
            $item['tipo'] = '';
            $item['id'] = '';
        }

        if ($tipo == 'alta-i-a') {
            $movimiento->descripcion = 'formulario-alta-adherente';

            $item = Afiliado::
                where('cuil','=',$data['cuil_titular'])
                ->where('cuil_titular','=',$data['cuil_titular'])
                ->first();

            $action = 'mov-alta-adherente';
        }

        if ($tipo == 'modi-a') {
            $movimiento->descripcion = 'formulario-modificacion';

            $item = Afiliado::
                where('cuil','=',$data['cuil'])
                ->where('cuil_titular','=',$data['cuil_titular'])
                ->first();

            $action = 'mov-modificacion';
        }

        $movimiento->save();

        $viewData = array_merge([
            'action' => $action,
            'item' => $item,
            'movimiento_id' => $movimiento->id
        ],HelperAfiliadoForm::getAdditionalViewData());

        return view('App.Afiliado.form', ['viewData' => $viewData]);
    }

    public function updateStatus(Request $request) {

        $item = FileSSSDetalle::find($request->itemId);
        $item->status = $request->status;
        $item->save();

        return back();
    }

    public function revertir($item_id) {

        $item = FileSSSDetalle::find($item_id);

        if ($item['status'] != 'resuelto') {

            if ($item['status'] == 'alta-t-a' || $item['status'] == 'alta-i-a') {

                $afiliadoMovimiento = AfiliadoMovimiento::find($item['item_table_id']);
                $afiliado = Afiliado::find($afiliadoMovimiento['afiliado_id']);
                $movimientoId = $afiliadoMovimiento['movimiento_id'];
    
                $afiliado->delete();
                $afiliadoMovimiento->delete();
            }
            if ($item['status'] == 'modi-a') {
    
                $afiliadoMovimiento = AfiliadoMovimiento::find($item['item_table_id']);
                $movimientoId = $afiliadoMovimiento['movimiento_id'];
                
                $toRestore = AfiliadoMovimiento::
                    where('afiliado_id','=',$afiliadoMovimiento['afiliado_id'])
                    ->orderBy('created_at','desc')
                    ->skip(1)
                    ->first();
                $afiliado = Afiliado::find($afiliadoMovimiento['afiliado_id']);
    
                $afiliado->obra_social_code = $toRestore['obra_social_code'];
                $afiliado->cuit_empleador = $toRestore['cuit_empleador'];
                $afiliado->cuil_titular = $toRestore['cuil_titular'];
                $afiliado->tipo_parentesco_code = $toRestore['tipo_parentesco_code'];
                $afiliado->cuil = $toRestore['cuil'];
                $afiliado->tipo_documento_code = $toRestore['tipo_documento_code'];
                $afiliado->numero_documento = $toRestore['numero_documento'];
                $afiliado->apellido_nombre = $toRestore['apellido_nombre'];
                //$afiliado->apellido_nombre_completo = $toRestore['apellido_nombre_completo'];
                $afiliado->tipo_sexo_code = $toRestore['tipo_sexo_code'];
                $afiliado->estado_civil_code = $toRestore['estado_civil_code'];
                $afiliado->fecha_nacimiento = $toRestore['fecha_nacimiento'];
                $afiliado->nacionalidad_code = $toRestore['nacionalidad_code'];
                $afiliado->calle = $toRestore['calle'];
                $afiliado->numero_puerta = $toRestore['numero_puerta'];
                $afiliado->piso = $toRestore['piso'];
                $afiliado->departamento = $toRestore['departamento'];
                $afiliado->localidad = $toRestore['localidad'];
                $afiliado->codigo_postal = $toRestore['codigo_postal'];
                $afiliado->provincia_code = $toRestore['provincia_code'];
                $afiliado->tipo_domicilio_code = $toRestore['tipo_domicilio_code'];
                $afiliado->telefono = $toRestore['telefono'];
                $afiliado->telefono_celular = $toRestore['telefono_celular'];
                $afiliado->correo = $toRestore['correo'];
                $afiliado->tipo_situacion_code = $toRestore['tipo_situacion_code'];
                $afiliado->tipo_incapacidad_code = $toRestore['tipo_incapacidad_code'];
                $afiliado->tipo_beneficiario_code = $toRestore['tipo_beneficiario_code'];
                $afiliado->filial_code = $toRestore['filial_code'];
                $afiliado->grupo_code = $toRestore['grupo_code'];
                $afiliado->sub_grupo_code = $toRestore['sub_grupo_code'];
                $afiliado->prejubilado = $toRestore['prejubilado'];
                $afiliado->fallecido = $toRestore['fallecido'];
                $afiliado->save();
    
                $afiliadoMovimiento->delete();
    
            }
            if ($item['item_table'] == 'alta_baja_afiliado_sistema') {
    
                $abas = AltaBajaAfiliadoSistema::find($item['item_table_id']);
                $movimientoId = $abas['movimiento_id'];
            }
    
            $movimiento = Movimiento::find($movimientoId);
            $movimientouser = MovimientoUser::where('movimiento_id','=',$movimientoId);
            $abas = AltaBajaAfiliadoSistema::where('movimiento_id','=',$movimientoId);
            $abaSSSRecive = AltaBajaAfiliadoSSSRecive::where('movimiento_id','=',$movimientoId);
    
            $abasAux = $abas->get();
    
            $abas->delete();
            $abaSSSRecive->delete();
            $movimientouser->delete();
            $movimiento->delete();
    
            foreach ($abasAux as $key => $value) {
                \App\Helpers\HelperAltaBajaAfiliado::updateStatusActive($value['afiliado_id']);
            }

        }

        $item->status = 'pendiente';
        $item->save();

        return back();
    }

    public function exportFileSSSAltas(Request $request) {

        $fechaActual = new \DateTime($request->date);
        $fileName = 'altas-' . $fechaActual->format('Y-m') . '.txt';
        $path = '/exportSSS' . '/' . $fileName;
        
        $user = Auth::user();
        if ($user->name == 'afiaportes') $user->role = 10;

        $altas = Afiliado::
            select('afiliado.*',DB::raw("'".$fechaActual->format('tmY')."'"." as fecha"))
            ->leftJoin('alta_baja_afiliado_sss','afiliado.id','=','alta_baja_afiliado_sss.afiliado_id')
            ->where('anulado','=',FALSE)
            ->where('alta_baja_afiliado_sss.tipo','=','alta')
            ->whereMonth('alta_baja_afiliado_sss.fecha','=',$fechaActual->format('m'))
            ->whereYear('alta_baja_afiliado_sss.fecha','=',$fechaActual->format('Y'))
            ->groupBy('afiliado.id')
            ->get();
        
        $stringFile = '';

        Storage::disk('local')->put($path,'');

        $first = true;
        foreach ($altas as $key => $afiliado) {

            $stringFile = HelperFileSSS::generateRowFileSSS($afiliado,'alta');
            $stringFile = mb_strtoupper($stringFile);
            $stringFile = mb_convert_encoding($stringFile, "Windows-1252");
            if ($first) {
                Storage::disk('local')->append($path, $stringFile, null);
                $first = false;
            } else {
                Storage::disk('local')->append($path, chr(13) . $stringFile, null);
            }
        }

        

        return Response::download(storage_path('app' . $path),$fileName);
    }

    public function exportFileSSSModificaciones(Request $request) {

        $fechaActual = new \DateTime($request->date);
        $fileName = 'modificaciones-' . $fechaActual->format('Y-m') . '.txt';
        $path = '/exportSSS' . '/' . $fileName;
        
        $user = Auth::user();
        if ($user->name == 'afiaportes') $user->role = 10;

        $modificaciones = Afiliado::
            select('afiliado.*',DB::raw("'".$fechaActual->format('tmY')."'"." as fecha"))
            ->leftJoin('alta_baja_afiliado_sss','afiliado.id','=','alta_baja_afiliado_sss.afiliado_id')
            ->where('anulado','=',FALSE)
            ->where('alta_baja_afiliado_sss.tipo','=','modificacion')
            ->whereMonth('alta_baja_afiliado_sss.fecha','=',$fechaActual->format('m'))
            ->whereYear('alta_baja_afiliado_sss.fecha','=',$fechaActual->format('Y'))
            ->groupBy('afiliado.id')
            ->get();

        $stringFile = '';

        Storage::disk('local')->put($path,'');
        
        foreach ($modificaciones as $key => $afiliado) {
                
            $stringFile = HelperFileSSS::generateRowFileSSS($afiliado,'modificacion');
            $stringFile = mb_strtoupper($stringFile);
            $stringFile = mb_convert_encoding($stringFile, "Windows-1252");
            Storage::disk('local')->append($path, $stringFile);
        }

        return Response::download(storage_path('app' . $path),$fileName);
    }

    public function exportFileSSSBajas(Request $request) {

        $fechaActual = new \DateTime($request->date);
        $fileName = 'bajas-' . $fechaActual->format('Y-m') . '.txt';
        $path = '/exportSSS' . '/' . $fileName;

        $user = Auth::user();
        if ($user->name == 'afiaportes') $user->role = 10;

        $bajas = Afiliado::
            select('afiliado.*',DB::raw("'".$fechaActual->format('tmY')."'"." as fecha"))
            ->leftJoin('alta_baja_afiliado_sss','afiliado.id','=','alta_baja_afiliado_sss.afiliado_id')
            ->where('alta_baja_afiliado_sss.tipo','=','baja')
            ->where('anulado','=',FALSE)
            ->whereMonth('alta_baja_afiliado_sss.fecha','=',$fechaActual->format('m'))
            ->whereYear('alta_baja_afiliado_sss.fecha','=',$fechaActual->format('Y'))
            ->groupBy('afiliado.id')
            ->get();

        $stringFile = '';

        Storage::disk('local')->put($path,'');
        
        $first = true;
        foreach ($bajas as $key => $afiliado) {

            $stringFile = HelperFileSSS::generateRowFileSSS($afiliado,'baja');
            $stringFile = mb_strtoupper($stringFile);
            $stringFile = mb_convert_encoding($stringFile, "Windows-1252");
            if ($first) {
                Storage::disk('local')->append($path, $stringFile, null);
                $first = false;
            } else {
                Storage::disk('local')->append($path, $stringFile);
            }
        }

        return Response::download(storage_path('app' . $path),$fileName);
    }
}