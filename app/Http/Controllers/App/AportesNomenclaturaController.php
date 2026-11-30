<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;

use App\Models\AportesNomenclatura;

class AportesNomenclaturaController extends Controller {

    public function panel() {
        try {
            
            $viewData = [
                'nomenclaturas' => AportesNomenclatura::all()
            ];

            return view('App.Aportes.nomenclatura', ['viewData' => $viewData]);

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function update(Request $request) {
        try {

            // Create a new MessageBag instance flashed to the session.
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);
            
            $item = AportesNomenclatura::find($request->id);

            $item->descripcion = $request->descripcion;
            $item->save();

            $messageBag->add('success', 'Nomenclatura actualizada con éxito.');

            return back();

        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
