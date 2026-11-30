<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use App\Models\Proceso;
use App\Models\ProcesoOrigen;
use Illuminate\Support\Facades\Auth;

class ProcesoController extends Controller
{
    
    public function formCreate(Request $request, $id = null)
    {
        try {
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            session()->flash('messageBag', $messageBag);

            $afiliado = Afiliado::findOrFail($id);
            $proceso = null;

            $viewData = [
                'proceso_origen' => ProcesoOrigen::all(),
                'afiliado' => $afiliado,
                'item' => $proceso
            ];

            return response()->view('App.Proceso.form', ['viewData' => $viewData]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function formUpdate(Request $request, $idItem = null)
    {
        try {
            
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            session()->flash('messageBag', $messageBag);

            $proceso = Proceso::findOrFail($idItem);
            $afiliado = Afiliado::findOrFail($proceso->id_afiliado);

            $viewData = [
                'proceso_origen' => ProcesoOrigen::all(),
                'afiliado' => $afiliado,
                'item' => $proceso
            ];

            return response()->view('App.Proceso.form', ['viewData' => $viewData]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateStore(Request $request)
    {
        try {

            $messageBag = session()->get('messageBag') ?? new MessageBag;
            session()->flash('messageBag', $messageBag);

            //dd($request->all());

            $proceso = null;
            $observaciones = [];
            if ($request->id_item) {
                $proceso = Proceso::findOrFail($request->id_item);
                $observaciones = json_decode($proceso->observacion);
            } else {
                $proceso = new Proceso();
                $observaciones = [
                    [
                        'fecha' => date('Y-m-d H:i:s'),
                        'texto' => 'Inicio de proceso'
                    ]
                ];
            }

            $proceso->id_afiliado = $request->id_afiliado;
            $proceso->id_user = Auth::user()->id;
            
            $proceso->origen = $request->origen;

            if ($request->observacion) {
                $observaciones[] = [
                    'fecha' => date('Y-m-d H:i:s'),
                    'texto' => $request->observacion
                ];
            }

            if ($request->seguimiento && !$proceso->seguimiento) {
                $observaciones[] = [
                    'fecha' => date('Y-m-d H:i:s'),
                    'texto' => 'Inicio de seguimiento'
                ];
            }

            if (!$request->seguimiento && $proceso->seguimiento) {
                $observaciones[] = [
                    'fecha' => date('Y-m-d H:i:s'),
                    'texto' => 'Finalizacion de seguimiento'
                ];
            }
            $proceso->seguimiento = $request->seguimiento ? 1 : 0;

            $proceso->observacion = json_encode($observaciones);

            $proceso->save();

            $messageBag->add('success', 'Seguimiento guardado con éxito');

            return redirect()->route('proceso.form.update-store', ['idItem' => $proceso->id]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
