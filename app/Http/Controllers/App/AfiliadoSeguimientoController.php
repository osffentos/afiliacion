<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;

use App\Models\AfiliadoSeguimiento;

class AfiliadoSeguimientoController extends Controller
{

    public function updateStore(Request $request) {
        try {

            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);

            if ($request->id) {
                $afiliadoSeguimiento = AfiliadoSeguimiento::find($request->id);
            } else {
                $afiliadoSeguimiento = new AfiliadoSeguimiento();
            }

            if ($request->inicio) $afiliadoSeguimiento->inicio = $request->inicio;
            if ($request->fin) $afiliadoSeguimiento->inicio = $request->fininicio;
            if ($request->motivo) $afiliadoSeguimiento->motivo = $request->motivo;
            if ($request->detalle) $afiliadoSeguimiento->detalle = $request->detalle;

            $afiliadoSeguimiento->save();

            $messageBag->add('success', '');

            $viewData = [

            ];

            return response()->view('App.'. ['viewData' => $viewData]);

        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
