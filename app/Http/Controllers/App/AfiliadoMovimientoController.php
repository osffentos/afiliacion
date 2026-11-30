<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\App\ConsultaController;

use App\Models\Afiliado;
use App\Models\AfiliadoMovimiento;
use App\Models\Archivo;
use App\Models\CertificadoDiscapacidad;
use App\Models\CertificadoEstudio;
use App\Models\Consulta;
use App\Models\Movimiento;

use App\Helpers\Helper;
use App\Helpers\HelperAfiliado;
use App\Helpers\HelperAltaBajaAfiliado;
use App\Helpers\HelperCertificadoDiscapacidad;
use App\Helpers\HelperCertificadoEstudio;
use App\Helpers\HelperFormularioAfiliado;
use App\Helpers\HelperNovedad;
use Illuminate\Support\Facades\Log;

class AfiliadoMovimientoController extends Controller
{
    public function crearTitular(Request $request)
    {
        $item = null;
        if ($request->origen) {
            switch ($request->origen) {
                case 'novedades':
                    $item = \App\Models\FileSSSDetalle::find($request->item_id);
                    break;
                case 'opciones':
                    $item = \App\Models\FileSSSDetalleOpciones::find($request->item_id);
                    $item['telefono_celular'] = trim($item['telefono_contacto']);
                    $item['telefono'] = trim($item['telefono_laboral']);
                    $item['correo'] = trim($item['correo_electronico']);
                    break;
                default:
                    break;
            }
            $item['origen'] = $request->origen;
            $item['item_id'] = $request->item_id;
            $item['fecha_nacimiento'] = $item['fecha_nacimiento'] ? \DateTime::createFromFormat('dmY', $item['fecha_nacimiento'])->format('Y-m-d') : '';
            $item['status'] = $request->status;
        }

        $viewData = array_merge([
            'action' => 'mov-alta-titular',
            'item' => $item
        ], HelperAfiliado::getAdditionalViewData());

        return view('App.Afiliado.form', ['viewData' => $viewData]);
    }

    public function crearIGF(Request $request)
    {
        $item = Afiliado::leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
            ->leftJoin('users', 'users.filial', 'filial.codigo')
            ->select(
                'afiliado.*',
                'users.id as user_filial_id',
                'users.name as user_filial_name'
            )
            ->find($request->titular_id)->toArray();
        $item_ = [];

        $item['titular_apellido_nombre'] = $item['apellido_nombre'];
        if ($request->origen) {
            switch ($request->origen) {
                case 'novedades':
                    $item_ = \App\Models\FileSSSDetalle::find($request->item_id)->toArray();
                    break;
                default:
                    break;
            }
            $item['origen'] = $request->origen;
            $item['item_id'] = $request->item_id;
            $item['titular_apellido_nombre'] = $item['apellido_nombre'];
            $item['fecha_nacimiento'] = \DateTime::createFromFormat('dmY', $item_['fecha_nacimiento'])->format('Y-m-d');
            $item['apellido_nombre'] = $item_['apellido_nombre'];
            $item['tipo_parentesco_code'] = $item_['tipo_parentesco_code'];
            $item['cuil'] = $item_['cuil'];
            $item['tipo_documento_code'] = $item_['tipo_documento_code'];
            $item['numero_documento'] = $item_['numero_documento'];
            $item['estado_civil_code'] = $item_['estado_civil_code'];
            $item['nacionalidad_code'] = $item_['nacionalidad_code'];
            $item['tipo_sexo_code'] = $item_['tipo_sexo_code'];
            $item['tipo_incapacidad_code'] = $item_['tipo_incapacidad_code'];
            $item['status'] = $request->status;
        }

        $viewData = array_merge([
            'action' => 'mov-alta-adherente',
            'item' => $item
        ], HelperAfiliado::getAdditionalViewData());

        return view('App.Afiliado.form', ['viewData' => $viewData]);
    }

    public function crearModificacion($afiliado_id, Request $request)
    {
        $item = Afiliado::leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
            ->leftJoin('users', 'users.filial', 'filial.codigo')
            ->select(
                'afiliado.*',
                'users.id as user_filial_id',
                'users.name as user_filial_name'
            );

        $item = HelperAfiliado::addAfiliadoLastDates($item);
        $item = $item->find($afiliado_id)->toArray();

        $item['certificado_discapacidad'] = CertificadoDiscapacidad::where('afiliado_id', '=', $item['id'])->first() ? true : false;
        $item['certificado_estudio'] = CertificadoEstudio::where('afiliado_id', '=', $item['id'])->first() ? true : false;

        if ($request->origen) {
            switch ($request->origen) {
                case 'novedades':
                    $item['item_table'] = 'file_sss_detalle';
                    break;
                default:
                    break;
            }
            $item['origen'] = $request->origen;
            $item['item_id'] = isset($request->item_id) ? $request->item_id : null;
            $item['status'] = $request->status;
        }

        $viewData = array_merge([
            'action' => 'mov-modificacion',
            'item' => $item,
            'page' => $request->page ? $request->page : null
        ], HelperAfiliado::getAdditionalViewData());

        return view('App.Afiliado.form', ['viewData' => $viewData]);
    }

    public function show(Request $request, $id)
    {
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $afiliadoMovimiento = AfiliadoMovimiento::leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado_movimiento.localidad_id')
            ->select(
                'afiliado_movimiento.*',
                'codigo_postal.localidad as localidad_nueva'
            )
            ->where('afiliado_movimiento.movimiento_id', '=', $id)
            ->first();

        $movimiento = Movimiento::find($afiliadoMovimiento->movimiento_id);
        $user = Auth::user();
        if ($user->name == 'afiaportes') $user->role = 10;

        $filial_code = AfiliadoMovimiento::find($movimiento['item_id'])['filial_code'];

        /*
        if (!Helper::CheckFilialPermission($filial_code) && ($user->role != 20 || $user->role != 0)) {
            $messageBag->add('danger', 'No tiene suficientes permisos para realizar esta accion.');
            return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
        }
        */

        if (Auth::user()->role == 20) {
            $filial = Auth::user()->filial;
            $grupo = $afiliadoMovimiento->grupo_code;

            // Reglas de delegaciones

            if (
                ($filial == '02' && !in_array($grupo, ['01', 'S'])) ||
                ($filial == '25' && !in_array($grupo, ['01', '02', 'S'])) ||
                ($filial == '09' && !in_array($grupo, ['D'])) ||
                ($filial == '15' && !in_array($grupo, ['01'])) ||
                ($filial == '25' && !in_array($grupo, ['01', '02', 'S'])) ||
                ($filial == '30' && !in_array($grupo, ['01', 'S'])) || 
                ($filial == '07' && !in_array($grupo, ['01'])) || 
                ($filial == '12' && !in_array($grupo, ['01', 'S'])) || 
                ($filial == '27' && !in_array($grupo, ['01', 'S'])) || 
                ($filial == '07' && !in_array($grupo, ['20'])) || 
                ($filial == '29' && !in_array($grupo, ['01', 'S'])) || 
                ($filial == '14' && !in_array($grupo, ['01'])) || 
                ($filial == '18' && !in_array($grupo, ['01'])) || 
                ($filial == '04' && !in_array($grupo, ['01', 'S'])) || 
                ($filial == '08' && !in_array($grupo, ['01'])) || 
                ($filial == '30' && !in_array($grupo, ['01', 'S']))
            ) {
                $messageBag->add(
                    'danger',
                    'No tiene suficientes permisos para realizar esta acción.'
                );

                return back();
            }
        }

        if ($afiliadoMovimiento['tipo_parentesco_code'] != '00') {
            $titular = Afiliado::select('id', 'apellido_nombre')
                ->where('cuil', '=', $afiliadoMovimiento['cuil_titular'])
                ->where('tipo_parentesco_code', '=', '00')->first();

            $afiliadoMovimiento['titular_id'] = $titular['id'];
            $afiliadoMovimiento['titular_apellido_nombre'] = $titular['apellido_nombre'];
        }

        if (!$afiliadoMovimiento) {
            $messageBag->add('danger', 'El formulario tuvo cambios, intente ingresar otra vez.');
            return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
        }

        $afiliadoMovimiento->files = Archivo::leftJoin('tipo_archivo', 'tipo_archivo.id', '=', 'archivo.tipo_archivo_id')
            ->select(
                'archivo.name',
                'archivo.path',
                'archivo.status',
                'tipo_archivo.descripcion'
            )
            ->where('movimiento_id', '=', $id)
            ->get();

        $repeatedAfiliado = [];
        $repeatedTitular = Afiliado::where('numero_documento', '=', $afiliadoMovimiento->numero_documento)
            ->first()['numero_documento'];
        $repeatedAfiliadoCount = 0;
        if ($repeatedTitular && $movimiento->status != 'aprobado' && $afiliadoMovimiento->tipo != 'mov-modificacion') {
            $repeatedAfiliado[0] = $repeatedTitular;
            $repeatedAfiliadoCount += 1;
        }

        $adherentes = [];

        if ($movimiento->descripcion == 'formulario-alta-titular') {

            $adherentes = AfiliadoMovimiento::where('movimiento_id', '=', $id)
                ->where('tipo_parentesco_code', '!=', '00')
                ->get();

            foreach ($adherentes as $key => $adherente) {
                $adherente->files = Archivo::leftJoin('tipo_archivo', 'tipo_archivo.id', '=', 'archivo.tipo_archivo_id')
                    ->select(
                        'archivo.name',
                        'archivo.path',
                        'archivo.status',
                        'tipo_archivo.descripcion'
                    )
                    ->where('movimiento_id', '=', $id)
                    ->where('item_id', '=', $adherente->id)
                    ->get();

                $repeatedIgf = Afiliado::where('numero_documento', '=', $adherente->numero_documento)->first()['numero_documento'];
                if ($repeatedIgf && $movimiento->status != 'aprobado') {
                    $repeatedAfiliado[$repeatedAfiliadoCount] = $repeatedIgf;
                }

                $repeatedAfiliadoCount += 1;
            }
        }

        if (count($repeatedAfiliado) > 0) {
            $messageDocumentos = '';
            foreach ($repeatedAfiliado as $documento) {
                $messageDocumentos = $messageDocumentos . $documento . ', ';
            }
            $messageBag->add('danger', 'El/los documentos ' . $messageDocumentos . 'estan repetidos.');
        }

        $itemConsultas = Consulta::leftJoin('users as userName', 'userName.id', '=', 'consulta.user_id')
            ->select('consulta.created_at', 'name', 'descripcion', 'user_id')
            ->where('movimiento_id', '=', $movimiento['id'])
            ->where('item_id', '=', $afiliadoMovimiento->afiliado_id)
            ->get();

        if ($movimiento->descripcion == 'formulario-modificacion-afiliado') {

            $oldAfiliado = AfiliadoMovimiento::leftJoin('movimiento', 'movimiento.id', '=', 'afiliado_movimiento.movimiento_id')
                ->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado_movimiento.localidad_id')
                ->select(
                    'afiliado_movimiento.*',
                    'codigo_postal.localidad as localidad_nueva'
                )
                ->where('afiliado_movimiento.afiliado_id', '=', $afiliadoMovimiento->afiliado_id)
                ->where('movimiento.status', '=', 'aprobado')
                ->where('afiliado_movimiento.updated_at', '<', $afiliadoMovimiento->updated_at)
                ->orderBy('afiliado_movimiento.updated_at', 'desc')
                ->first();
        }

        if ($afiliadoMovimiento) {
            $viewData = array_merge([
                'item' => $afiliadoMovimiento,
                'itemMovimiento' => $movimiento,
                'oldAfiliado' => $movimiento->descripcion == 'formulario-modificacion-afiliado' ? $oldAfiliado : null,
                'itemAdherentes' => $adherentes,
                'itemConsultas' => $itemConsultas,
                'action' => 'mov-show',
                'repeatedAfiliado' => $repeatedAfiliado,
            ], HelperAfiliado::getAdditionalViewData());

            return view('App.Afiliado.form', ['viewData' => $viewData]);
        } else {
            $messageBag->add('danger', 'Movimiento no encontrado.');
            return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
        }
    }

    public function store(Request $request)
    {
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();
        if ($user->name == 'afiaportes') $user->role = 10;

        if (!Helper::CheckFilialPermission($request->filial_code)) {
            return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
        }

        if ($request->action == 'mov-alta-titular' && Afiliado::where('cuil_titular', '=', $request->cuil_titular)->where('cuil', '=', $request->cuil)->first()) {
            $messageBag->add('danger', 'Ya existe un titular con el cuil ' . $request->cuil_titular . '.');
            return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
        }

        if (new \DateTime($request->fecha_alta_sistema) > new \DateTime()) {
            $messageBag->add('danger', 'La fecha de alta no puede ser mayor al dia actual');
            return back();
        }

        $movimiento = null;
        if (isset($request->movimiento_id)) {
            $movimiento = Movimiento::find($request->movimiento_id);
            $movimiento->save();
        } else {
            $movimiento = new Movimiento();

            $movimiento->item_table = 'afiliado_movimiento';
            $movimiento->created_by = $user->id;
            $movimiento->status = 'creacion';

            if ($request->action == 'mov-alta-titular') {
                $movimiento->descripcion = 'formulario-alta-titular';
            }
            if ($request->action == 'mov-alta-adherente') {
                $movimiento->descripcion = 'formulario-alta-adherente';
            }
            if ($request->action == 'mov-modificacion') {
                $movimiento->descripcion = 'formulario-modificacion-afiliado';
            }
            $movimiento->save();
        }

        $afiliadoMovimiento = HelperFormularioAfiliado::StoreFormAltaAfiliado($request->all(), $movimiento->id, $user->id)['afiliadoMovimiento'];

        $movimiento->item_id = $afiliadoMovimiento['id'];
        $movimiento->observacion = $request->observacion;
        $movimiento->save();

        if (isset($request->consultas)) {
            ConsultaController::StoreArray($request->consultas, $request->consultasUsers, $movimiento->id);
        }

        HelperNovedad::novedadStore([
            'movimiento_id' => $movimiento->id,
            'status' => 'pendiente',
            'filial_code' => $afiliadoMovimiento['filial_code'],
        ]);

        $messageBag->add('success', 'Formulario de alta/modificacion enviado con exito.');

        return 200;
    }

    public function resolve(Request $request)
    {

        //Log::debug(json_encode($request->all()));

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);
        
        if (isset($request->origen) && !$request->confirmacion_sss) {
            $messageBag->add('danger', 'Debe ingresar la fecha de confirmacion SSS.');
            return url()->previous();
        }

        $user = Auth::user();
        if ($user->name == 'afiaportes') $user->role = 10;

        if (
            $request->action == 'mov-alta-titular' &&
            Afiliado::where('cuil_titular', '=', $request->cuil_titular)->where('cuil', '=', $request->cuil)->first()
        ) {
            $messageBag->add('danger', 'Ya existe un titular con el cuil ' . $request->cuil_titular . '.');

            if ($request->redirectInJS) {
                return 200;
            } else {
                return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
            }
        }

        if (isset($request->movimiento_id)) {
            $movimiento = Movimiento::find($request->movimiento_id);
        } else {
            $movimiento = new Movimiento();

            $movimiento->item_table = $request->item_table ? 'afiliado_movimiento' . '-' . $request->item_table : 'afiliado_movimiento';
            $movimiento->created_by = $user->id;
            $movimiento->status = 'creacion';

            if ($request->action == 'mov-alta-titular') {
                $movimiento->descripcion = 'formulario-alta-titular';
            }
            if ($request->action == 'mov-alta-adherente') {
                $movimiento->descripcion = 'formulario-alta-adherente';
            }
            if ($request->action == 'mov-modificacion') {
                $movimiento->descripcion = 'formulario-modificacion-afiliado';
            }
            $movimiento->save();
        }

        if (isset($request->consultas)) {
            ConsultaController::StoreArray($request->consultas, $request->consultasUsers, $movimiento->id);
        }

        if ($movimiento->approved_by || $movimiento->rejected_by) {
            $messageBag->add('danger', 'No puede realizar esta accion, el movimiento ya fue resuelto.');
            return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
        }

        if ($request->btn_submit == 'aprobado' || $request->btn_submit == 'alta') $movimiento->status = 'aprobado';
        if ($request->btn_submit == 'rechazado') $movimiento->status = 'rechazado';
        if ($request->btn_submit == 'revision') $movimiento->status = 'revision';
        if ($request->btn_submit == 'aprobado' || $request->btn_submit == 'alta') $movimiento->approved_by = $user->id;
        if ($request->btn_submit == 'rechazado') $movimiento->rejected_by = $user->id;

        $movimiento->updated_by = $user->id;
        $movimiento->save();

        // TODO: refactor HelperFormularioAfiliado::StoreFormAltaAfiliado
        HelperFormularioAfiliado::StoreFormAltaAfiliado($request->all(), $movimiento->id, $user->id);

        $indexFiles = 0;

        // TODO: make one afiliado instead many
        $afiliado = AfiliadoMovimiento::where('movimiento_id', '=', $movimiento->id)->first();
        $archivos = Archivo::where('movimiento_id', '=', $movimiento->id)->get();

        for ($indexArchivos = 0; $indexArchivos < count($archivos); $indexArchivos++) {
            $archivo = $archivos[$indexArchivos];

            if ($request->input('file_status' . $indexFiles) || $request->btn_submit == 'alta') {
                $archivo->status = true;
            } else {
                $archivo->status = false;
            }
            $archivo->save();
        }

        $idAfiliado = null;
        if ($request->btn_submit == 'aprobado' || $request->btn_submit == 'alta') {

            if ($afiliado->tipo == 'mov-modificacion') {
                $newAfiliado = Afiliado::find($afiliado->afiliado_id);
                $cuilViejo = $newAfiliado->cuil;
            }
            if ($afiliado->tipo == 'mov-alta-titular' || $afiliado->tipo == 'mov-alta-adherente') {
                $newAfiliado = new Afiliado();
            }

            $crearFechaModificacionAdh = false;
            if (
                $newAfiliado->codigo_scis != $afiliado->codigo_scis ||
                $newAfiliado->obra_social_code != $afiliado->obra_social_code ||
                $newAfiliado->cuit_empleador != $afiliado->cuit_empleador ||
                $newAfiliado->cuil_titular != $afiliado->cuil_titular ||
                $newAfiliado->tipo_parentesco_code != $afiliado->tipo_parentesco_code ||
                $newAfiliado->cuil != $afiliado->cuil ||
                $newAfiliado->tipo_documento_code != $afiliado->tipo_documento_code ||
                $newAfiliado->numero_documento != $afiliado->numero_documento ||
                $newAfiliado->apellido_nombre != $afiliado->apellido_nombre ||
                $newAfiliado->tipo_sexo_code != $afiliado->tipo_sexo_code ||
                $newAfiliado->estado_civil_code != $afiliado->estado_civil_code ||
                $newAfiliado->fecha_nacimiento != $afiliado->fecha_nacimiento ||
                $newAfiliado->nacionalidad_code != $afiliado->nacionalidad_code ||
                $newAfiliado->calle != $afiliado->calle ||
                $newAfiliado->numero_puerta != $afiliado->numero_puerta ||
                $newAfiliado->piso != $afiliado->piso ||
                $newAfiliado->departamento != $afiliado->departamento ||
                //$newAfiliado->localidad != $afiliado->localidad ||
                $newAfiliado->localidad_id != $afiliado->localidad_id ||
                $newAfiliado->codigo_postal != $afiliado->codigo_postal ||
                $newAfiliado->provincia_code != $afiliado->provincia_code ||
                $newAfiliado->tipo_domicilio_code != $afiliado->tipo_domicilio_code ||
                $newAfiliado->telefono != $afiliado->telefono ||
                $newAfiliado->tipo_situacion_code != $afiliado->tipo_situacion_code ||
                $newAfiliado->tipo_incapacidad_code != $afiliado->tipo_incapacidad_code ||
                $newAfiliado->tipo_beneficiario_code != $afiliado->tipo_beneficiario_code
            ) {
                $crearFechaModificacionAdh = true;
            }

            // AGREGAR OBSERVACIONES
            $campos = [
                'codigo_scis'             => 'Codigo SCIS',
                'cuit_empleador'          => 'CUIT Empleador',
                'cuil_titular'            => 'CUIL Titular',
                'tipo_parentesco_code'    => 'Tipo Parentesco',
                'cuil'                    => 'CUIL',
                'tipo_documento_code'     => 'Tipo Documento',
                'numero_documento'        => 'Número Documento',
                'apellido_nombre'         => 'Apellido y Nombre',
                'tipo_sexo_code'          => 'Sexo',
                'estado_civil_code'       => 'Estado Civil',
                'fecha_nacimiento'        => 'Fecha Nacimiento',
                'nacionalidad_code'       => 'Nacionalidad',
                'calle'                   => 'Calle',
                'numero_puerta'           => 'Número',
                'piso'                    => 'Piso',
                'departamento'            => 'Departamento',
                'localidad_id'            => 'Localidad',
                'codigo_postal'           => 'Código Postal',
                'provincia_code'          => 'Provincia',
                'tipo_domicilio_code'     => 'Tipo Domicilio',
                'telefono'                => 'Teléfono',
                'tipo_situacion_code'     => 'Situación',
                'tipo_incapacidad_code'   => 'Incapacidad',
                'tipo_beneficiario_code'  => 'Beneficiario',
                'filial_code'             => 'Filial',
                'grupo_code'              => 'Grupo',
                'sub_grupo_code'          => 'Subgrupo',
                'prejubilado'             => 'Prejubilado',
                'fallecido'               => 'Fallecido',
                'telefono_celular'        => 'Celular',
                'correo'                  => 'Correo Electrónico',
            ];

            $observacion = $request->osbervacion;
            
            if (isset($request->observacion)) {
                $observacion = $request->observacion;
            } else {
                $observacion = '';
            }

            foreach ($campos as $campo => $nombre) {
                // Comparar con el afiliado original
                if ($newAfiliado[$campo] != $afiliado[$campo]) {
                    $observacion .= ($observacion ? PHP_EOL : '') .
                        "{$nombre} cambia de '{$newAfiliado[$campo]}' -> '{$afiliado[$campo]}'";
                }
            }

            $newAfiliado->codigo_scis = $afiliado->codigo_scis;
            $newAfiliado->obra_social_code = $afiliado->obra_social_code;
            $newAfiliado->cuit_empleador = $afiliado->cuit_empleador;
            $newAfiliado->cuil_titular = $afiliado->cuil_titular;
            $newAfiliado->tipo_parentesco_code = $afiliado->tipo_parentesco_code;
            $newAfiliado->cuil = $afiliado->cuil;
            $newAfiliado->tipo_documento_code = $afiliado->tipo_documento_code;
            $newAfiliado->numero_documento = $afiliado->numero_documento;
            $newAfiliado->apellido_nombre = $afiliado->apellido_nombre;
            $newAfiliado->tipo_sexo_code = $afiliado->tipo_sexo_code;
            $newAfiliado->estado_civil_code = $afiliado->estado_civil_code;
            $newAfiliado->fecha_nacimiento = $afiliado->fecha_nacimiento;
            $newAfiliado->nacionalidad_code = $afiliado->nacionalidad_code;
            $newAfiliado->calle = $afiliado->calle;
            $newAfiliado->numero_puerta = $afiliado->numero_puerta;
            $newAfiliado->piso = $afiliado->piso;
            $newAfiliado->departamento = $afiliado->departamento;
            //$newAfiliado->localidad = $afiliado->localidad;
            $newAfiliado->localidad_id = $afiliado->localidad_id;
            $newAfiliado->codigo_postal = $afiliado->codigo_postal;
            $newAfiliado->provincia_code = $afiliado->provincia_code;
            $newAfiliado->tipo_domicilio_code = $afiliado->tipo_domicilio_code;
            $newAfiliado->telefono = $afiliado->telefono;
            $newAfiliado->tipo_situacion_code = $afiliado->tipo_situacion_code;
            $newAfiliado->tipo_incapacidad_code = $afiliado->tipo_incapacidad_code;
            $newAfiliado->tipo_beneficiario_code = $afiliado->tipo_beneficiario_code;
            $newAfiliado->filial_code = $afiliado->filial_code;
            $newAfiliado->grupo_code = $afiliado->grupo_code;
            $newAfiliado->sub_grupo_code = $afiliado->sub_grupo_code;
            $newAfiliado->prejubilado = $afiliado->prejubilado;
            $newAfiliado->fallecido = $afiliado->fallecido;
            $newAfiliado->telefono_celular = $afiliado->telefono_celular;
            $newAfiliado->correo = $afiliado->correo;

            $newAfiliado->save();

            $afiliado->afiliado_id = $newAfiliado->id;
            $afiliado->save();

            $idAfiliado = $newAfiliado['id'];

            $consultas = Consulta::where('movimiento_id', '=', $movimiento->id)
                ->get();

            foreach ($consultas as $consulta) {
                $consulta->item_table = 'afiliado';
                $consulta->item_id = $newAfiliado->id;
                $consulta->save();
            }

            $movimiento->item_table = 'afiliado';
            $movimiento->item_id = $newAfiliado->id;
            $movimiento->save();

            $archivos = Archivo::where('item_table', '=', 'afiliado_movimiento')
                ->where('item_id', '=', $afiliado->id)
                ->where('status', '=', true)
                ->get();

            foreach ($archivos as $key => $archivo) {
                $archivo->item_table = 'afiliado';
                $archivo->item_id = $newAfiliado->id;
                $archivo->save();
            }

            $certificadoDiscapacidadArchivo = $request->file('certificado_discapacidad_archivo');
            if ($certificadoDiscapacidadArchivo) {
                $certificadoDiscapacidad = CertificadoDiscapacidad::select('id')->where('movimiento_id', '=', $movimiento['id'])->first();

                if (
                    $certificadoDiscapacidadArchivo &&
                    $request->certificado_discapacidad_fecha_vencimiento
                ) {
                    HelperCertificadoDiscapacidad::storeUpdate([
                        'id' => $certificadoDiscapacidad ? $certificadoDiscapacidad['id'] : null,
                        'afiliado_id' => $idAfiliado,
                        'movimiento_id' => $movimiento['id'],
                        'fecha_carga' => $request->certificado_discapacidad_fecha_carga,
                        'fecha_emision' => $request->certificado_discapacidad_fecha_emision,
                        'fecha_vencimiento' => $request->certificado_discapacidad_fecha_vencimiento,
                        'archivo' => $certificadoDiscapacidadArchivo,
                        'status' => $request->btn_submit
                    ]);
                    $newAfiliado->tipo_incapacidad_code = '01';
                    $newAfiliado->save();
                }
            }

            $certificadoEstudioArchivo = $request->file('certificado_estudio_archivo');
            if ($certificadoEstudioArchivo) {
                $certificadoEstudio = CertificadoEstudio::select('id')->where('movimiento_id', '=', $movimiento['id'])->first();

                if (
                    $certificadoEstudioArchivo &&
                    $request->certificado_estudio_fecha_vencimiento
                ) {
                    HelperCertificadoEstudio::storeUpdate([
                        'id' => $certificadoEstudio ? $certificadoEstudio['id'] : null,
                        'afiliado_id' => $idAfiliado,
                        'movimiento_id' => $movimiento['id'],
                        'fecha_carga' => $request->certificado_estudio_fecha_carga,
                        'fecha_emision' => $request->certificado_estudio_fecha_emision,
                        'fecha_vencimiento' => $request->certificado_estudio_fecha_vencimiento,
                        'archivo' => $certificadoEstudioArchivo,
                        'status' => $request->btn_submit
                    ]);
                }
            }

            if ( /*$crearFechaModificacionAdh && */$afiliado->tipo == 'mov-modificacion' && $newAfiliado['tipo_parentesco_code']  == '00') {

                Log::debug($cuilViejo);
                $adherentes = Afiliado::where('cuil_titular', '=', $cuilViejo)->get();

                foreach ($adherentes as $adherente) {

                    $adherente->cuil_titular = $newAfiliado->cuil;
                    $adherente->tipo_beneficiario_code = $afiliado->tipo_beneficiario_code;
                    $adherente->tipo_situacion_code = $afiliado->tipo_situacion_code;
                    $adherente->calle = $afiliado->calle;
                    $adherente->numero_puerta = $afiliado->numero_puerta;
                    $adherente->piso = $afiliado->piso;
                    $adherente->departamento = $afiliado->departamento;
                    //$adherente->localidad = $afiliado->localidad;
                    $adherente->filial_code = $afiliado->filial_code;
                    $adherente->localidad_id = $afiliado->localidad_id;
                    $adherente->codigo_postal = $afiliado->codigo_postal;
                    $adherente->provincia_code = $afiliado->provincia_code;
                    $adherente->tipo_domicilio_code = $afiliado->tipo_domicilio_code;
                    $adherente->telefono = $afiliado->telefono;
                    $adherente->grupo_code = $afiliado->grupo_code;
                    $adherente->sub_grupo_code = $afiliado->sub_grupo_code;
                    $adherente->save();
                }

                Helper::altaBajaAfiliadoReplicate([
                    'motivo' => 'modificacion-nueva',
                    'tipo' => 'modificacion',
                    'afiliado_id' => $newAfiliado->id,
                    'fecha' => date('Y-m-d'),
                    'table' => 'sistema',
                    'movimiento_id' => $movimiento->id,
                    'crear_fecha_presentacion' => ($crearFechaModificacionAdh && $newAfiliado->activo == true)
                ]);
            }

            if ($afiliado->tipo == 'mov-alta-titular' || $afiliado->tipo == 'mov-alta-adherente') {
                HelperAltaBajaAfiliado::StoreApprove([
                    'motivo' => 'alta-nueva',
                    'tipo' => 'alta',
                    'finalize_date' => date('Y-m-d'),
                    'afiliado_id' => $newAfiliado->id,
                    'fecha' => $request->fecha_alta_sistema ? $request->fecha_alta_sistema : date('Y-m-d'),
                    'movimiento_id' => $movimiento->id,
                    'status' => 'aprobado',
                    'crear_fecha_presentacion' => true
                ]);
            }

            if ($afiliado->tipo == 'mov-modificacion') {
                HelperAltaBajaAfiliado::StoreApprove([
                    'motivo' => 'modificacion-nueva',
                    'tipo' => 'modificacion',
                    'finalize_date' => date('Y-m-d'),
                    'afiliado_id' => $newAfiliado->id,
                    'fecha' => date('Y-m-d'),
                    'movimiento_id' => $movimiento->id,
                    'status' => 'aprobado',
                    'crear_fecha_presentacion' => ($crearFechaModificacionAdh && $newAfiliado->activo == true)
                ]);
            }
        }

        $movimiento->observacion = $observacion;
        $movimiento->save();

        Log::debug('movimiento_id: ' . $movimiento->id . ' - status: ' . $movimiento->status . ' - observacion: ' . $observacion);
        if ($request->registrarNovedad == '1') {
            Log::debug('Registrando novedad para movimiento_id: ' . $movimiento->id . ' - status: ' . $movimiento->status);
            $helperNovedadSuccess = HelperNovedad::novedadStore([
                'movimiento_id' => $movimiento->id,
                'status' => $movimiento->status,
                'filial_code' => $request->filial_code
            ]);
        }

        if ($request->btn_submit == "aprobado" || $request->btn_submit == 'alta') $messageBag->add('success', 'Formulario aprobado con exito.');

        if ($request->btn_submit == "rechazado") $messageBag->add('success', 'Formulario rechazado con exito.');

        if ($request->btn_submit == "revision") $messageBag->add('success', 'Formulario puesto en revision con exito.');

        if ($request->redirectAfterSSS) {
            return Helper::redirectAfterSSS([
                'origen' => $request->origen,
                'item_id' => $request->item_id,
                'confirmacion_sss' => $request->confirmacion_sss,
                'movimiento_id' => $movimiento->id,
                'status' => $request->sss_status,
                'item_table' => 'afiliado_movimiento',
                'item_table_id' => $afiliado->id,
                'afiliado_id' => $newAfiliado->id,
            ]);
        } else if ($request->redirectInJS) {
            return $idAfiliado;
        } else {
            return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
        }
    }
}
