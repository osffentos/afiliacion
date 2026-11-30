<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\MessageBag;

use App\Models\DatosComplementarios;
use App\Models\Afiliado;

class DatosComplementariosController extends Controller {

    public function index($afiliado_id) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();

        $afiliado = Afiliado::select('id','apellido_nombre','filial_code')->find($afiliado_id);

        $items = DatosComplementarios::
            leftJoin('users','users.id','=','datos_complementarios.created_by')
            ->where('afiliado_id','=',$afiliado_id)
            ->where('datos_complementarios.created_by','=',$user->id)
            ->select('users.name','datos_complementarios.descripcion','datos_complementarios.created_at')
            ->get();

        $viewData = [
            'items' => $items,
            'afiliado' => $afiliado,
        ];

        return view('App.Afiliado.datos-complementarios',['viewData'=>$viewData]);
    }

    public function store(Request $request, $afiliado_id) {

        $newDatosComplementarios = new DatosComplementarios();

        $newDatosComplementarios->afiliado_id = $afiliado_id;
        $newDatosComplementarios->descripcion = $request->descripcion;
        $newDatosComplementarios->created_by = Auth::user()->id;
        $newDatosComplementarios->save();

        return back();
    }
}