<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Auth;

use App\Models\Movimiento;
use App\Models\AltaBajaAfiliadoSSS;
use App\Models\Afiliado;

use App\Helpers\Helper;
use App\Models\FileSSSExportacion;

class AltaBajaAfiliadoSSSController extends Controller
{
    public function panel($afiliado_id, $tipo) {
        $items = AltaBajaAfiliadoSSS::
            where('afiliado_id','=',$afiliado_id)
            ->leftJoin('movimiento','movimiento.id','=','alta_baja_afiliado_sss.movimiento_id')
            ->leftJoin('users as uc', 'movimiento.created_by', '=', 'uc.id')
            ->leftJoin('users as ua', 'movimiento.approved_by', '=', 'ua.id')
            ->leftJoin('users as ur', 'movimiento.rejected_by', '=', 'ur.id')
            ->select(
                'uc.name as user_create',
                'alta_baja_afiliado_sss.fecha',
                'alta_baja_afiliado_sss.motivo',
                'alta_baja_afiliado_sss.tipo',
                'alta_baja_afiliado_sss.id',
                'alta_baja_afiliado_sss.status',
                'alta_baja_afiliado_sss.anulado'
            )
            ->orderBy('alta_baja_afiliado_sss.fecha','desc')
            ->paginate(10);

        $afiliado = Afiliado::find($afiliado_id);

        $viewData = [
            'tipo'=>$tipo,
            'action' => 'create',
            'afiliado'=>$afiliado,
            'items' => $items,
        ];
        return view('App.AltaBajaAfiliadoSSS.panel', ['viewData' => $viewData]);
    }

    static public function storeOrUpdate($data)
    {

        $fecha = new \DateTime($data['fecha']);

        $item = AltaBajaAfiliadoSSS::query();

        if (isset($data['afiliado_id'])) {
            $item = $item->where('afiliado_id', '=', $data['afiliado_id']);
        }
        if (isset($data['cuil']) && isset($data['cuil_titular'])) {
            $item = $item
                ->leftJoin('afiliado', 'afiliado.id', '=', 'alta_baja_afiliado_sss.afiliado_id')
                ->where('afiliado.cuil', '=', $data['cuil'])
                ->where('afiliado.cuil_titular', '=', $data['cuil_titular']);
        }
        $item = $item
            ->select('alta_baja_afiliado_sss.*')
            ->whereYear('fecha', '=', $fecha->format('Y'))
            ->whereMonth('fecha', '=', $fecha->format('m'))
            ->first();

        if (isset($data['delete']) && $data['delete'] == true) {
            if ($item) {
                $item->delete();
            }            
            return;
        }

        if (!$item) {
            $afiliado = null;
            if (isset($data['afiliado_id'])) {
                $afiliado = Afiliado::find($data['afiliado_id']);
            }
            if (isset($data['cuil']) && isset($data['cuil_titular'])) {
                $afiliado = Afiliado::where('cuil', '=', $data['cuil'])
                    ->where('cuil_titular', '=', $data['cuil_titular'])
                    ->first();
            }
            if ($afiliado) {
                $item = new AltaBajaAfiliadoSSS();
                $item->afiliado_id = $afiliado['id'];
            } else {
                return;
            }
        } else {
            $afiliado = Afiliado::find($item['afiliado_id']);
        }

        $item->tipo = $data['tipo'];
        $item->fecha = $fecha;

        if (isset($data['motivo'])) $item->motivo = $data['motivo'];
        if (isset($data['anulado'])) {
            $item->anulado = $data['anulado'];
        } else {
            $item->anulado = false;
        }
        if (isset($data['status'])) {
            $item->status = $data['status'];
        } else {
            $item->status = 'aprobado';
        }
        $item->deleted_at = null;
        $item->save();

        if ($afiliado->tipo_parentesco_code == '00') {
            $adherentes = Afiliado::where('cuil_titular','=',$afiliado->cuil_titular)->where('tipo_parentesco_code','!=','00')->get();

            foreach ($adherentes as $key => $adherente) {
                $itemAdh = new AltaBajaAfiliadoSSS();

                $itemAdh->afiliado_id = $adherente['id'];
                $itemAdh->tipo = $data['tipo'];
                $itemAdh->fecha = $fecha;
                $itemAdh->anulado = false;
                $itemAdh->status = 'aprobado';
                $itemAdh->save();
            }
        }        

        return $item;
    }

    public function store(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();
        if ($user->name == 'afiaportes') $user->role = 10;

        $lastAltaBaja = AltaBajaAfiliadoSSS::where('afiliado_id', '=', $request->afiliado_id)
            ->where('tipo', '!=', 'modificacion')
            ->where('anulado', '!=', true)
            ->orderBy('fecha', 'desc')
            ->first();

        /*
        if ($lastAltaBaja && new \DateTime($lastAltaBaja->fecha) >= new \DateTime($request->fecha)) {
            $messageBag->add('danger', 'La fecha ingresada no puede ser menor o igual a la ultima Alta/Baja.');
            return back()->withInput();
        }
        */

        $movimiento = new Movimiento();
        $movimiento->status = 'aprobado';
        $movimiento->created_by = $user->id;
        $movimiento->approved_by = $user->id;
        $movimiento->save();

        return Helper::altaBajaAfiliadoSSSStoreApprove([
            'movimiento_id' => $movimiento->id,
            'motivo' => $request->motivo,
            'tipo' => $request->tipo,
            'afiliado_id' => $request->afiliado_id,
            'fecha' => $request->fecha,
        ]);
    }

    public function changeAnulado($id)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = AltaBajaAfiliadoSSS::find($id);
        $item->anulado = !$item->anulado;
        $item->save();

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
            $item = AltaBajaAfiliadoSSS::find($request->id);
            $item->delete();
            $messageBag->add('success', 'Fecha borrada con exito');
        }
        if ($request->action == 'update') {
            $item = AltaBajaAfiliadoSSS::find($request->id);
            $item->fecha = $request->fecha;
            $item->save();

            $messageBag->add('success', 'Fecha actualizada con exito');
        }
        return back();
    }

    public function delete(Request $request) {
        try {

            // Create a new MessageBag instance flashed to the session.
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);
            
            $item = AltaBajaAfiliadoSSS::find($request->id);

            $afiliado = Afiliado::find($item['afiliado_id']);            

            $messageBag->add('success', 'Fecha eliminada con éxito');

            if ($afiliado) {
                $anioMes = date('Y-m', strtotime($item['fecha']));

                $presentaciones = FileSSSExportacion::where('cuil', $afiliado->cuil)
                    ->whereRaw("DATE_FORMAT(periodo, '%Y-%m') = ?", [$anioMes])
                    ->where('tipo','=',$item['tipo'])
                    ->get();


                foreach ($presentaciones as $key => $value) {
                    $value->delete();
                }
            }

            $item->delete();            

            return back();

        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
