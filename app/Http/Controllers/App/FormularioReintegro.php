<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Afiliado;
use App\Models\Archivo;
use App\Models\Consulta;
use App\Models\Movimiento;
use App\Models\ReintegroAfiliadoMovimiento;
use App\Models\ReintegroAfiliado;
use App\Models\TipoArchivo;
use App\Models\User;

use App\Helpers\HelperNovedad;

class FormularioReintegro extends Controller {

    public function resolver(Request $request,$afiliado_id,$movimiento_id) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();

        $reintegro_movimiento = ReintegroAfiliadoMovimiento::where('movimiento_id','=',$movimiento_id)->first();

        $reintegro_movimiento->monto_otorgado = $request->monto_otorgado;
        $reintegro_movimiento->mo_scis = $request->mo_scis;
        $reintegro_movimiento->mo_no_autorizado = $request->mo_no_autorizado;
        $reintegro_movimiento->mo_20_de_octubre = $request->mo_20_de_octubre;
        $reintegro_movimiento->mo_prevision_salud = $request->mo_prevision_salud;
        $reintegro_movimiento->mo_osffentos = $request->mo_osffentos;
        $reintegro_movimiento->mo_abonado_sindicato = $request->mo_abonado_sindicato;
        $reintegro_movimiento->fecha_aprobacion = $request->fecha_aprobacion;
        $reintegro_movimiento->abonado_sindicato = $request->abonado_sindicato ? true : false;

        $reintegro_movimiento->save();

        $itemTable = 'reintegro_afiliado_movimiento';
        $itemId = $reintegro_movimiento->id;

        if ($request->submit_value == 'aprobado') {

            $reintegro = new ReintegroAfiliado();

            $reintegro->movimiento_id = $movimiento_id;
            $reintegro->afiliado_id = $reintegro_movimiento->afiliado_id;
            $reintegro->afiliado_titular_id = $reintegro_movimiento->afiliado_titular_id;

            $reintegro->monto = $reintegro_movimiento->monto;
            $reintegro->cbu = $reintegro_movimiento->cbu;
            $reintegro->titular_cuenta = $reintegro_movimiento->titular_cuenta;
            $reintegro->banco = $reintegro_movimiento->banco;

            $reintegro->monto_otorgado = $reintegro_movimiento->monto_otorgado;
            $reintegro->mo_scis = $reintegro_movimiento->mo_scis;
            $reintegro->mo_no_autorizado = $reintegro_movimiento->mo_no_autorizado;
            $reintegro->mo_20_de_octubre = $reintegro_movimiento->mo_20_de_octubre;
            $reintegro->mo_prevision_salud = $reintegro_movimiento->mo_prevision_salud;
            $reintegro->mo_osffentos = $reintegro_movimiento->mo_osffentos;
            $reintegro->mo_abonado_sindicato = $reintegro_movimiento->mo_abonado_sindicato;

            $reintegro->cp_razon_social_nombre_comercial = $reintegro_movimiento->cp_razon_social_nombre_comercial;
            $reintegro->cp_cuil_cuit = $reintegro_movimiento->cp_cuil_cuit;
            $reintegro->cp_fecha = $reintegro_movimiento->cp_fecha;
            $reintegro->cp_factura = $reintegro_movimiento->cp_factura;
            $reintegro->cp_ticket = $reintegro_movimiento->cp_ticket;
            $reintegro->cp_numero = $reintegro_movimiento->cp_numero;
            $reintegro->cp_detalle = $reintegro_movimiento->cp_detalle;

            $reintegro->fecha_solicitud = $reintegro_movimiento->created_at;
            $reintegro->fecha_aprobacion = $reintegro_movimiento->fecha_aprobacion;
            $reintegro->abonado_sindicato = $reintegro_movimiento->abonado_sindicato;

            $reintegro->save();

            $itemTable = 'reintegro_afiliado';
            $itemId = $reintegro->id;

            $reintegro_movimiento->reintegro_afiliado_id = $reintegro->id;
            $reintegro_movimiento->save();

            $itemConsultas = Consulta::
                where('item_table','=','reintegro_afiliado_movimiento')
                ->where('item_id','=',$reintegro_movimiento->id)
                ->get();

            foreach ($itemConsultas as $key => $value) {
                $value->item_table = 'reintegro_afiliado';
                $value->item_id = $reintegro->id;
                $value->save();
            }

            $indexFiles = 0;
            $filesAfiliado = Archivo::
                where('movimiento_id','=',$movimiento_id)
                ->get();
            foreach ($filesAfiliado as $file) {
                $file->status = true;
                $file->item_table = 'reintegro_afiliado';
                $file->item_id = $reintegro->id;
                $file->save();
                $indexFiles += 1;
            }
        }

        $afiliado = Afiliado::select('filial_code')->find($afiliado_id);

        HelperNovedad::novedadStore([
            'movimiento_id' => $request->movimiento_id,
            'status' => $request->submit_value,
            'approved_by' => $request->submit_value == 'aprobado' ? true : false,
            'rejected_by' => $request->submit_value == 'rechazado' ? true : false,
            'item_table' => $itemTable,
            'item_id' => $itemId,
            'observacion' => '',
            'filial_code' => $afiliado['filial_code'],
        ]);

        if ($request->submit_value == "aprobado") $messageBag->add('success', 'Formulario aprobado con exito.');

        if ($request->submit_value == "rechazado") $messageBag->add('success', 'Formulario rechazado con exito.');

        if ($request->submit_value == "revision") $messageBag->add('success', 'Formulario puesto en revision con exito.');

        return redirect()->route('novedades.get-index',['sub_page'=>'recibidas']);

    }

    public function viewCreate($afiliado_id) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();

        $afiliado = Afiliado::
            leftJoin('entidad','entidad.id','=','afiliado.entidad_id')
            ->leftJoin('filial','filial.codigo','=','afiliado.filial_code')
            ->select(
                'afiliado.correo',
                'afiliado.id',
                'afiliado.apellido_nombre',
                'afiliado.filial_code',
                'afiliado.cuil',
                'afiliado.cuil_titular',
                'filial.descripcion as filial_descripcion',
                'entidad.numero_expediente'
            )
            ->find($afiliado_id);
            
        // ---

        $afiliado_titular_id = Afiliado::
            select('id')
            ->where('cuil','=',$afiliado->cuil_titular)
            ->where('cuil_titular','=',$afiliado->cuil_titular)
            ->first()['id'];

        if ($user->role == 20 && $user->filial != $afiliado->filial_code) {
            $messageBag->add('danger', 'No tiene permisos suficientes para realizar esta accion');
            return back();
        }

        if (!$afiliado->numero_expediente) {
            $messageBag->add('danger', 'Nro. Exp. Inexistente. Chat deshabilitado. Envio a Mesa de Entrada');
        }

        $movimiento = new Movimiento();
        $movimiento->item_table = 'reintegro_afiliado_movimiento';
        $movimiento->descripcion = "formulario-reintegro-afiliado";
        $movimiento->created_by = $user->id;
        $movimiento->status = 'creacion';
        $movimiento->save();
        

        $viewData = [
            'afiliado' => $afiliado,
            'action' => 'create',
            'item' => null,
            'movimiento' => $movimiento,
            'tipo_archivo' => TipoArchivo::where('formulario','=','reintegro')->orWhere('formulario','=','todos')->get(),
            'user' => User::all(),
        ];

        return view('App.Reintegro.form',['viewData'=>$viewData]);
    }

    public function viewShowMovimiento($afiliado_id, $formular_reintegro_id) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();

        // Consulta

        $itemConsultas = Consulta::
            leftJoin('users as userName','userName.id','=','consulta.user_id')
            ->select('consulta.created_at','name','descripcion','user_id')
            ->where('item_table','=','reintegro_movimiento')
            ->where('item_id','=',$formular_reintegro_id)
            ->get();

        $item = ReintegroAfiliadoMovimiento::find($formular_reintegro_id);

        if ($user->id != $item->created_by && !($user->role == 30)) {
            $messageBag->add('danger', 'No tiene permisos suficientes para realizar esta accion');
            return back();
        }

        $afiliado = Afiliado::
            leftJoin('entidad','entidad.id','=','afiliado.entidad_id')
            ->leftJoin('filial','filial.codigo','=','afiliado.filial_code')
            ->select(
                'afiliado.correo',
                'afiliado.id',
                'afiliado.apellido_nombre',
                'afiliado.filial_code',
                'afiliado.cuil',
                'filial.descripcion as filial_descripcion',
                'entidad.numero_expediente'
            )
            ->find($afiliado_id);

        $movimiento = Movimiento::select('status','id')->find($item->movimiento_id);

        $files = Archivo::
            leftJoin('tipo_archivo','tipo_archivo.id','=','archivo.tipo_archivo_id')
            ->select(
                'archivo.*',
                'tipo_archivo.descripcion as tipo_file_descripcion'
            )
            ->where('movimiento_id','=',$item->movimiento_id)
            ->get();

        $viewData = [
            'item' => $item,
            'files' => $files,
            'movimiento' => $movimiento,
            'afiliado' => $afiliado,
            'action' => 'show-movimiento',
            'itemConsultas' => $itemConsultas,
            'tipo_archivo' => TipoArchivo::where('formulario','=','reintegro')->orWhere('formulario','=','todos')->get(),
            'user' => User::all(),
        ];

        return view('App.Reintegro.form',['viewData'=>$viewData]);
    }

    public function store(Request $request, $afiliado_id) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();

        // Afiliado

        $afiliado = Afiliado::
            leftJoin('entidad','entidad.id','=','afiliado.entidad_id')
            ->select(
                'afiliado.correo',
                'afiliado.cuil_titular',
                'afiliado.apellido_nombre',
                'afiliado.id',
                'afiliado.filial_code',
                'entidad.numero_expediente'
            )->find($afiliado_id);

        $afiliado_titular_id = Afiliado::
            select('id')
            ->where('cuil','=',$afiliado->cuil_titular)
            ->where('cuil_titular','=',$afiliado->cuil_titular)
            ->first()['id'];

        // Reintegro Movimiento

        $reintegro_movimiento = new ReintegroAfiliadoMovimiento();
        $reintegro_movimiento->movimiento_id = $request->movimiento_id;
        $reintegro_movimiento->afiliado_id = $afiliado->id;
        $reintegro_movimiento->afiliado_titular_id = $afiliado_titular_id;

        $reintegro_movimiento->cbu = $request->cbu;
        $reintegro_movimiento->titular_cuenta = $request->titular_cuenta;
        $reintegro_movimiento->banco = $request->banco;
        $reintegro_movimiento->monto = $request->monto;
        $reintegro_movimiento->cp_razon_social_nombre_comercial = $request->cp_razon_social_nombre_comercial;
        $reintegro_movimiento->cp_cuil_cuit = $request->cp_cuil_cuit;
        $reintegro_movimiento->cp_fecha = $request->cp_fecha;
        $reintegro_movimiento->cp_factura = $request->cp_factura ? true : false;
        $reintegro_movimiento->cp_ticket = $request->cp_ticket ? true : false;
        $reintegro_movimiento->cp_numero = $request->cp_numero;
        $reintegro_movimiento->cp_detalle = $request->cp_detalle;
        $reintegro_movimiento->fecha_solicitud = date('Y-m-d H:i:s');
        $reintegro_movimiento->abonado_sindicato = $request->abonado_sindicato ? true : false;

        if ($user->role == 30) {
            $reintegro_movimiento->monto_otorgado = $request->monto_otorgado;
            $reintegro_movimiento->mo_scis = $request->mo_scis;
            $reintegro_movimiento->mo_no_autorizado = $request->mo_no_autorizado;
            $reintegro_movimiento->mo_20_de_octubre = $request->mo_20_de_octubre;
            $reintegro_movimiento->mo_prevision_salud = $request->mo_prevision_salud;
            $reintegro_movimiento->mo_osffentos = $request->mo_osffentos;
            $reintegro_movimiento->mo_abonado_sindicato = $request->mo_abonado_sindicato;
            $reintegro_movimiento->fecha_aprobacion = $request->fecha_aprobacion;
        }

        $reintegro_movimiento->save();

        $itemTable = 'reintegro_afiliado_movimiento';
        $itemId = $reintegro_movimiento->id;

        if ($user->role == 30 && $afiliado->numero_expediente) {
            $reintegro = new ReintegroAfiliado();

            $reintegro->movimiento_id = $request->movimiento_id;
            $reintegro->afiliado_id = $reintegro_movimiento->afiliado_id;
            $reintegro->afiliado_titular_id = $reintegro_movimiento->afiliado_titular_id;

            $reintegro->monto = $reintegro_movimiento->monto;
            $reintegro->titular_cuenta =  $reintegro_movimiento->titular_cuenta;
            $reintegro->cbu = $reintegro_movimiento->cbu;
            $reintegro->banco = $reintegro_movimiento->banco;

            $reintegro->monto_otorgado = $reintegro_movimiento->monto_otorgado;
            $reintegro->mo_scis = $reintegro_movimiento->mo_scis;
            $reintegro->mo_no_autorizado = $reintegro_movimiento->mo_no_autorizado;
            $reintegro->mo_20_de_octubre = $reintegro_movimiento->mo_20_de_octubre;
            $reintegro->mo_prevision_salud = $reintegro_movimiento->mo_prevision_salud;
            $reintegro->mo_osffentos = $reintegro_movimiento->mo_osffentos;
            $reintegro->mo_abonado_sindicato = $reintegro_movimiento->mo_abonado_sindicato;

            $reintegro->cp_razon_social_nombre_comercial = $reintegro_movimiento->cp_razon_social_nombre_comercial;
            $reintegro->cp_cuil_cuit = $reintegro_movimiento->cp_cuil_cuit;
            $reintegro->cp_fecha = $reintegro_movimiento->cp_fecha;
            $reintegro->cp_factura = $reintegro_movimiento->cp_factura;
            $reintegro->cp_ticket = $reintegro_movimiento->cp_ticket;
            $reintegro->cp_numero = $reintegro_movimiento->cp_numero;
            $reintegro->cp_detalle = $reintegro_movimiento->cp_detalle;

            $reintegro->fecha_solicitud = $reintegro_movimiento->fecha_solicitud;
            $reintegro->fecha_aprobacion = $reintegro_movimiento->fecha_aprobacion;
            $reintegro->abonado_sindicato = $reintegro_movimiento->abonado_sindicato;

            $reintegro->save();

            

            $itemConsultas = Consulta::
                where('item_table','=','reintegro_movimiento')
                ->where('item_id','=',$reintegro_movimiento->id)
                ->get();

            foreach ($itemConsultas as $key => $value) {
                $newConsulta = new Consulta();
                $newConsulta->item_table = 'reintegro_afiliado';
                $newConsulta->item_id = $reintegro->id;
                $newConsulta->save();
            }

            $reintegro_movimiento->reintegro_afiliado_id = $reintegro->id;
            $reintegro_movimiento->save();

            $itemTable = 'reintegro_afiliado';
            $itemId = $reintegro->id;
            
        }

        $files = $request->files_afiliado;
        $files_tipo_archivo = $request->files_tipo_archivo;
        
        if ($files) {
            foreach ($files as $key => $file) {
                $newFile = new Archivo();
                $newFile->movimiento_id = $request->movimiento_id;
                $newFile->item_table = $itemTable;
                $newFile->item_table = $itemId;
                $newFile->tipo_archivo_id = $files_tipo_archivo[$key];
                $newFile->name = $file->getClientOriginalName();
                $newFile->path = $file->store('documentos');
                $newFile->status = $user->role == 30 && $afiliado->numero_expediente ? true : false;
                $newFile->save();
            }
        }

        $afiliado->correo = $request->afiliado_correo;
        $afiliado->save();

        
        // Movimiento

        if ($user->role == 20 ) {
            $movimientoStatus = $afiliado->numero_expediente ? 'pendiente' : 'pendiente-falta_nro_expediente';
            $movimientoApprovedBy = null;
        }
        if ($user->role == 30) {
            $movimientoStatus =  $afiliado->numero_expediente ? 'aprobado' : 'aprobado-falta_nro_expediente';
            $movimientoApprovedBy = $user->id;
        }

        // --

        HelperNovedad::novedadStore([
            'movimiento_id' => $request->movimiento_id,
            'status' => $movimientoStatus,
            'approved_by' => true,
            'item_table' => $itemTable,
            'item_id' => $itemId,
            'filial_code' => $afiliado['filial_code'],
        ]);

        $messageBag->add('success', 'Formulario enviado con exito.');

        return route('novedades.get-index',['sub_page'=>'recibidas']);
    }

    public function viewShow($afiliado_id,$formulario_reintegro_id) {

        $item = ReintegroAfiliado::find($formulario_reintegro_id);

        $afiliado = Afiliado::
            leftJoin('entidad','entidad.id','=','afiliado.entidad_id')
            ->leftJoin('filial','filial.codigo','=','afiliado.filial_code')
            ->select(
                'afiliado.correo',
                'afiliado.id',
                'afiliado.apellido_nombre',
                'afiliado.filial_code',
                'afiliado.cuil',
                'entidad.numero_expediente',
                'filial.descripcion as filial_descripcion'
            )
            ->find($afiliado_id);

        $movimiento = Movimiento::select('status','id',)->find($item->movimiento_id);

        $itemConsultas = Consulta::
                leftJoin('users','users.id','=','consulta.user_id')
                ->select(
                    'consulta.created_at',
                    'consulta.descripcion',
                    'consulta.user_id',
                    'users.name'
                )
                ->where('item_table','=','reintegro_afiliado')
                ->where('item_id','=',$formulario_reintegro_id)
                ->get();

        $files = Archivo::
            leftJoin('tipo_archivo','tipo_archivo.id','=','archivo.tipo_archivo_id')
            ->select('archivo.*','tipo_archivo.descripcion as tipo_archivo_descripcion')
            ->where('item_table','=','reintegro_afiliado')
            ->where('item_id','=',$formulario_reintegro_id)
            ->get();

        $viewData = [
            'item' => $item,
            'files' => $files,
            'afiliado' => $afiliado,
            'action' => 'show',
            'itemConsultas' => $itemConsultas,
            'tipo_archivo' => TipoArchivo::where('formulario','=','reintegro')->orWhere('formulario','=','todos')->get(),
            'user' => User::all(),
        ];

        return view('App.Reintegro.form',['viewData'=>$viewData]);
        
    }
}