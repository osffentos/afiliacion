<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Auth;

use App\Helpers\Helper;
use App\Models\Afiliado;
use App\Models\AltaBajaAfiliadoSSSRecive;
use App\Models\Movimiento;

class AltaBajaAfiliadoSSSReciveController extends Controller {

    public function panel($afiliado_id, $tipo) {
        $items = AltaBajaAfiliadoSSSRecive::
            where('afiliado_id','=',$afiliado_id)
            ->leftJoin('movimiento','movimiento.id','=','alta_baja_afiliado_sss_recive.movimiento_id')
            ->leftJoin('users as uc', 'movimiento.created_by', '=', 'uc.id')
            ->leftJoin('users as ua', 'movimiento.approved_by', '=', 'ua.id')
            ->leftJoin('users as ur', 'movimiento.rejected_by', '=', 'ur.id')
            ->select(
                'uc.name as user_create',
                'alta_baja_afiliado_sss_recive.fecha',
                'alta_baja_afiliado_sss_recive.motivo',
                'alta_baja_afiliado_sss_recive.tipo',
                'alta_baja_afiliado_sss_recive.id',
                'alta_baja_afiliado_sss_recive.status',
                'alta_baja_afiliado_sss_recive.anulado'
            )
            ->orderBy('alta_baja_afiliado_sss_recive.fecha','desc')
            ->paginate(10);

        $afiliado = Afiliado::find($afiliado_id);

        $viewData = [
            'tipo'=>$tipo,
            'action' => 'create',
            'afiliado'=>$afiliado,
            'items' => $items,
        ];
        return view('App.AltaBajaAfiliadoSSSRecive.panel', ['viewData' => $viewData]);
    }

    public function store(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();
        if ($user->name == 'afiaportes') $user->role = 10;

        $lastAltaBaja = AltaBajaAfiliadoSSSRecive::
            where('afiliado_id','=',$request->afiliado_id)
            ->where('tipo','!=','modificacion')
            ->orderBy('fecha','desc')
            ->first();

        if ( $lastAltaBaja && new \DateTime($lastAltaBaja->fecha) >= new \DateTime($request->fecha)) {
            $messageBag->add('danger', 'La fecha ingresada no puede ser menor o igual a la ultima Alta/Baja.');
            return back()->withInput();
        }

        $movimiento = new Movimiento();
        $movimiento->status = 'aprobado';
        $movimiento->created_by = $user->id;
        $movimiento->approved_by = $user->id;
        $movimiento->save();

        return Helper::altaBajaAfiliadoSSSSReciveStoreApprove([
            'movimiento_id' => $movimiento->id,
            'motivo'=>$request->motivo,
            'tipo'=>$request->tipo,
            'afiliado_id'=>$request->afiliado_id,
            'fecha'=>$request->fecha,
        ]);
    }

    public function changeAnulado($id) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = AltaBajaAfiliadoSSSRecive::find($id);
        $item->anulado = !$item->anulado;
        $item->save();

        $message = $item->anulado ? 'Fecha anulada con exito.' : 'Alta/Baja/Modificaicon restaurada con exito.';

        $messageBag->add('success', $message);

        return back();

    }

    public function update(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        if ($request->action == 'delete') {
            $item = AltaBajaAfiliadoSSSRecive::find($request->id);
            $item->delete();
            $messageBag->add('success', 'Fecha borrada con exito');
        }
        if ($request->action == 'update') {
            $item = AltaBajaAfiliadoSSSRecive::find($request->id);
            $item->fecha = $request->fecha;
            $item->save();

            $messageBag->add('success', 'Fecha actualizada con exito');
        }
        return back();
    }
}