<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Auth;

use App\Models\AltaBajaAfiliadoSistema;
use App\Models\Afiliado;
use App\Models\Archivo;
use App\Models\Filial;
use App\Models\Movimiento;
use App\Models\TipoArchivo;

use App\Helpers\Helper;
use App\Helpers\HelperAltaBajaAfiliado;
use App\Helpers\HelperNovedad;

class AltaBajaAfiliadoSistemaController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        if ($user->name == 'afiaportes') $user->role = 10;
        $filial = Filial::where('codigo', '=', $user->filial)->first();

        $query = Afiliado::where('filial_code', '=', $user->filial)
            ->leftJoin('alta_baja_afiliado_sistema as abas', 'abas.afiliado_id', '=', 'afiliado.id');

        if ($user->role >= 20) $query = $query->where('abas.created_by', '=', $user->id);

        $query = $query
            ->where('abas.tipo', '!=', 'afiliacion')
            ->leftJoin('movimiento', 'movimiento.id', '=', 'abas.movimiento_id')
            ->leftJoin('users as uc', 'movimiento.created_by', '=', 'uc.id')
            ->leftJoin('users as ua', 'movimiento.approved_by', '=', 'ua.id')
            ->leftJoin('users as ur', 'movimiento.rejected_by', '=', 'ur.id')
            ->select(
                'uc.name as user_create_name',
                'ua.name as user_approve_name',
                'ur.name as user_reject_name',
                'apellido_nombre as afiliado_name',
                'afiliado.id as afiliado_id',
                'abas.tipo'
            )
            ->addSelect('movimiento.created_at', 'movimiento.updated_at')
            ->orderBy('movimiento.created_at', 'desc');

        $items = $query->paginate(10);

        $viewData = [
            'filial_descripcion' => $filial->descripcion,
            'items' => $items
        ];

        return view('App.Novedades.alta_baja_afiliado', ['viewData' => $viewData]);
    }

    public function panel(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $afiliado = Afiliado::find($request->afiliado_id);

        if ($afiliado['cuil'] != $afiliado['cuil_titular']) {
            $afiliadoTit = Afiliado::select('activo')
                ->where('cuil', '=', $afiliado['cuil_titular'])
                ->where('cuil_titular', '=', $afiliado['cuil_titular'])
                ->first();

            if ($afiliadoTit) {
                $afiliado['titularActivo'] = $afiliadoTit['activo'];
            }
        }

        $items = AltaBajaAfiliadoSistema::leftJoin('movimiento', 'movimiento.id', '=', 'alta_baja_afiliado_sistema.movimiento_id')
            ->leftJoin('users as uc', 'movimiento.created_by', '=', 'uc.id')
            ->leftJoin('users as ua', 'movimiento.approved_by', '=', 'ua.id')
            ->leftJoin('users as ur', 'movimiento.rejected_by', '=', 'ur.id')
            ->leftJoin('afiliado as a', 'a.id', '=', 'alta_baja_afiliado_sistema.afiliado_id')
            ->select('alta_baja_afiliado_sistema.id as ab_id', 'alta_baja_afiliado_sistema.anulado')
            ->addSelect('alta_baja_afiliado_sistema.movimiento_id')
            ->addSelect('a.filial_code')
            ->addSelect('uc.name as user_create', 'ua.name as user_approve', 'ur.name as user_reject', 'motivo', 'tipo', 'alta_baja_afiliado_sistema.id')
            ->addSelect('movimiento.rejected_by', 'movimiento.approved_by')
            ->addSelect('alta_baja_afiliado_sistema.fecha')
            ->where('alta_baja_afiliado_sistema.afiliado_id', '=', $request->afiliado_id)
            ->orderBy('alta_baja_afiliado_sistema.fecha', 'desc')
            ->orderBy('alta_baja_afiliado_sistema.id', 'desc')
            ->paginate(10);

        foreach ($items as $item) {

            $files = Archivo::where('movimiento_id', $item->movimiento_id)
                ->where('item_table', 'afiliado')
                ->where('item_id', $request->afiliado_id)
                ->get();

            if ($files->isNotEmpty()) {

                foreach ($files as $file) {
                    // Concatenar tipo + nombre (como hacías antes)
                    if ($file->tipo_file_id) {
                        $tipo = Archivo::find($file->tipo_file_id);
                        if ($tipo) {
                            $file->name = $tipo->tipo . $file->name;
                        }
                    }
                }

                // ahora es una colección
                $item->files = $files;
            } else {
                $item->files = collect();
            }
        }


        $viewData = [
            'tipo' => $request->tipo,
            'action' => 'create',
            'afiliado' => $afiliado,
            'items' => $items,
            'origen' => $request->origen ? $request->origen : null,
            'item_id' => $request->item_id ? $request->item_id : null,
            'status' => $request->status ? $request->status : null,
            'tipo_archivo' => TipoArchivo::all()
        ];

        return view('App.AltaBajaAfiliadoSistema.panel', ['viewData' => $viewData]);
    }

    // destroy
    public function delete(Request $request)
    {
        $abmSistema = AltaBajaAfiliadoSistema::find($request->id);

        $afiliado = Afiliado::find($abmSistema->afiliado_id);

        $altaSistema = AltaBajaAfiliadoSistema::where('afiliado_id', '=', $abmSistema->afiliado_id)
            ->where('anulado', '=', false)
            ->where('tipo', '=', 'alta')
            ->where('id', '!=', $abmSistema->id)
            ->orderBy('fecha', 'desc')
            ->first();

        $bajaSistema = AltaBajaAfiliadoSistema::where('afiliado_id', '=', $abmSistema->afiliado_id)
            ->where('anulado', '=', false)
            ->where('tipo', '=', 'baja')
            ->where('id', '!=', $abmSistema->id)
            ->orderBy('fecha', 'desc')
            ->first();

        if ($bajaSistema) {
            $afiliado->baja = $bajaSistema->fecha;
        } else {
            $afiliado->baja = null;
        }

        if ($altaSistema) {
            $afiliado->alta = $altaSistema->alta;
        } else {
            $afiliado->alta = null;
        }

        if (!$bajaSistema) {
            $afiliado->activo = true;
        } else {
            if ($altaSistema->fecha > $bajaSistema->fecha) {
                $afiliado->activo = true;
            } else {
                $afiliado->activo = false;


                if ($afiliado->tipo_parentesco_code != '00') {
                    $afiliadoToSend = Afiliado::where('cuil_titular','=',$afiliado['cuil_titular'])->where('cuil','=',$afiliado['cuil_titular'])->first();
                } else {
                    $afiliadoToSend = $afiliado;
                }

                if ($afiliadoToSend && $afiliadoToSend->correo) {
                    $emailController = new EmailController();
                    $emailController->send(new Request([
                        'to' => $afiliadoToSend->correo,
                        'subject' => 'Actualización de estado de afiliación',
                        'message' => "
                            <h2>Hola {$afiliadoToSend->apellido_nombre},</h2>

                            <p>Te informamos que tu afiliación ha sido marcada como <strong>inactiva</strong>.</p>

                            <p>Si creés que se trata de un error o necesitás realizar alguna consulta, 
                            por favor comunicate con nuestro equipo de atención.</p>

                            <br>
                            <p>Saludos,<br>
                            Equipo de atención</p>
                        "
                    ]));
                }
            }
        }

        $abmSistema->delete();

        $afiliado->save();


        return back();
    }

    public function store(Request $request, $id = 0)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();

        // Check permission
        if ($user->role != 0) {
            $filial_code = Afiliado::find($request->afiliado_id)['filial_code'];
            if (!Helper::CheckFilialPermission($filial_code)) {
                return back();
            }
        }

        if (new \DateTime($request->fecha) > new \Datetime()) {
            $messageBag->add('danger', 'La fecha ingresada debe ser igual o anterior a hoy');
            return back();
        }

        // Creo un movimiento para vincularlo a la Alta/Baja
        $afiliado = Afiliado::select('apellido_nombre', 'id', 'filial_code')->find($request->afiliado_id);
        $movimiento = new Movimiento();
        $movimiento->descripcion = $request->tipo_code;
        $movimiento->item_table = 'alta_baja_afiliado_sistema';
        $movimiento->status = $user->role == 20 ? 'pendiente' : 'aprobado';
        $movimiento->created_by = $user->id;
        $movimiento->approved_by = $user->role == 20 ? null : $user->id;
        $movimiento->save();

        // NIVEL 20 DELEGACION NO APRUEBA NI CREA PRESENTACION
        $item = HelperAltaBajaAfiliado::StoreApprove([
            'motivo' => $request->motivo,
            'tipo' => $request->tipo_code,
            'fecha' => $request->fecha,
            'afiliado_id' => $request->afiliado_id,
            'movimiento_id' => $movimiento->id,
            'status' => $user->role == 20 ? 'pendiente' : 'aprobado',
            'crear_fecha_presentacion' => $user->role == 20 ? false : true
        ]);

        if ($item) {
            $movimiento->item_id = $item['id'];
            $movimiento->save();
        }

        if ($user->role == 20) {
            $messageBag->add('success', 'Solicitud de alta/baja/modificacion enviada con exito.');
        }

        // SI ES ADAFI Y BAJA
        if (
            $request->tipo_code == 'baja' &&
            ($user->role == 10 || $user->role == 0 || $user->role == "admin")
        ) {
            Helper::altaBajaAfiliadoReplicate([
                'motivo' => $request->motivo,
                'tipo' => $request->tipo_code,
                'afiliado_id' => $request->afiliado_id,
                'fecha' => $request->fecha,
                'movimiento_id' => $movimiento->id,
                'table' => 'sistema',
                'crear_fecha_modificacion' => true
            ]);
            $messageBag->add('success', 'Alta/baja actualizada con exito.');
        }

        if ($request->hasFile('files')) {

            foreach ($request->file('files') as $index => $file) {

                $newFile = new Archivo();

                $newFile->tipo = 'abas-' . $request->tipo_code;
                $newFile->movimiento_id = $movimiento->id;
                $newFile->item_table = 'afiliado';
                $newFile->item_id = $afiliado['id'];

                // Tipo de archivo asociado desde el select
                $newFile->tipo_archivo_id = $request->files_tipo[$index] ?? null;

                $newFile->name = $file->getClientOriginalName();
                $newFile->path = $file->store('documentos');

                $newFile->status = $user->role == 20 ? false : true;

                // Si querés que solo el primero sea ficha principal
                $newFile->ficha_principal = ($index === 0);

                $newFile->save();
            }
        }


        // ---

        // Envio Novedad
        HelperNovedad::novedadStore([
            'movimiento_id' => $movimiento->id,
            'status' => $user->role == 20 ? 'pendiente' : 'aprobado',
            'filial_code' => $afiliado['filial_code'],
        ]);

        // ---

        if ($request->origen && $request->sss_status && $item) {
            $url = Helper::redirectAfterSSS([
                'origen' => $request->origen,
                'item_id' => $request->item_id,
                'confirmacion_sss' => $item['fecha'],
                'movimiento_id' => $movimiento->id,
                'afiliado_id' => $afiliado->id,
                'status' => $request->sss_status,
                'item_table' => 'alta_baja_afiliado_sistema',
                'item_table_id' => $item['id']
            ]);

            return redirect()->to($url);
        } else {
            return redirect()->to("/afiliado/" . $request->afiliado_id);
        }
    }

    public function approve($id)
    {

        $user = Auth::user();
        if ($user->name == 'afiaportes') $user->role = 10;

        // Baja/alta Sistema Titular
        $item = AltaBajaAFiliadoSistema::find($id);
        $item->status = 'aprobado';

        $item->save();

        $movimiento = Movimiento::find($item->movimiento_id);

        $movimiento->status = 'aprobado';
        $movimiento->updated_by = $user->id;
        $movimiento->approved_by = $user->id;
        $movimiento->save();

        // Files for Afiliado
        $fileAfiliado = Archivo::where('movimiento_id', '=', $item->movimiento_id)
            ->where('status', '=', false)
            ->get();

        foreach ($fileAfiliado as $key => $file) {
            $file->status = true;
            $file->save();
        }

        $filial_code = Afiliado::find($item['afiliado_id'])['filial_code'];

        HelperNovedad::novedadStore([
            'movimiento_id' => $movimiento->id,
            'status' => $movimiento->status,
            'filial_code' => $filial_code,
        ]);

        Helper::altaBajaAfiliadoReplicate([
            'motivo' => $item['motivo'],
            'tipo' => $item['tipo'],
            'afiliado_id' => $item->afiliado_id,
            'movimiento_id' => $movimiento->id,
            'fecha' => $item->fecha,
            'table' => 'sistema',
        ]);

        return back();
    }

    public function reject($id)
    {

        $user = Auth::user();
        if ($user->name == 'afiaportes') $user->role = 10;

        $item = AltaBajaAfiliadoSistema::find($id);

        $item->status = 'rechazado';
        $item->save();

        $afiliado = Afiliado::select('apellido_nombre', 'filial_code')->find($item->afiliado_id);

        HelperNovedad::novedadStore([
            'rejected_by' => $user->id,
            'movimiento_id' => $movimiento->id,
            'status' => 'rechazado',
            'filial_code' => $afiliado['filial_code'],
        ]);

        return back();
    }

    public function changeAnulado($id)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = AltaBajaAfiliadoSistema::find($id);
        $item->anulado = !$item->anulado;
        $item->save();

        \App\Helpers\HelperAltaBajaAfiliado::updateStatusActive($item['afiliado_id']);

        $message = $item->anulado ? 'Fecha anulada con exito.' : 'Alta/Baja/Modificaicon restaurada con exito.';

        $messageBag->add('success', $message);

        return back();
    }

    public function update(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        if ($request->action == 'delete') {
            $item = AltaBajaAfiliadoSistema::find($request->id);
            $item->delete();
            $messageBag->add('success', 'Fecha borrada con exito');
        }
        if ($request->action == 'update') {
            $item = AltaBajaAfiliadoSistema::find($request->id);
            $item->fecha = $request->fecha;
            $item->save();

            $messageBag->add('success', 'Fecha actualizada con exito');
        }
        
        \App\Helpers\HelperAltaBajaAfiliado::updateStatusActive($item['afiliado_id']);
        return back();
    }
}
