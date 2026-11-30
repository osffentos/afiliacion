<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;

class EmpresaActaController extends Controller {

    public function asdf(Request $request) {
        try {

            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);

            $messageBag->add('success', '');
            
            $viewData = [

            ];

            return response()->view('App.', ['viewData' => $viewData]);

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function nuevaActa(Request $request) {
        try {

            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);

            //$messageBag->add('success', '');

            $empresa = null;

            $viewData = [
                'empresa' => $empresa
            ];

            //dd($request->all());

            if ($request->busquedaEmpresa) {
                $empresa = Empresa::where('cuit','=',$request->busquedaEmpresa)->orWhere('denominacion','=',$request->busquedaEmpresa)->first();

                if (!$empresa) {
                    $messageBag->add('danger', 'Empresa no enontrada');
                    return response()->view('App.EmpresaActa.nueva_acta', ['viewData' => $viewData]);
                }
            }
            
            $viewData = [
                'empresa' => $empresa
            ];

            //dd($empresa);

            return response()->view('App.EmpresaActa.nueva_acta', ['viewData' => $viewData]);

        } catch (\Throwable $th) {
            throw $th;
        }
    }
}