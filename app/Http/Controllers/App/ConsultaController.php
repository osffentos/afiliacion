<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Models\Consulta;
use App\Models\ConsultaUser;

class ConsultaController extends Controller {

    public function Store(Request $request) {

        $user = Auth::user();

        $newConsulta = new Consulta();
        $newConsulta->user_id = Auth::user()->id;

        if (isset($request->movimiento_id)) {
            $newConsulta->movimiento_id = $request->movimiento_id;
        }
        if (isset($request->item_id) && isset($request->item_table)) {
            $newConsulta->item_id = $request->item_id;
            $newConsulta->item_table = $request->item_table;
        }

        $newConsulta->descripcion = $request->consulta_descripcion ? $request->consulta_descripcion : '';
        $newConsulta->save();

        $consultas = Consulta::
            leftJoin('users','users.id','=','consulta.user_id')
            ->select('consulta.*','users.name');

        if (isset($request->movimiento_id)) {
            $consultas = $consultas->where('movimiento_id','=',$request->movimiento_id);
        }
        if (isset($request->item_id) && isset($request->item_table)) {
            $consultas = $consultas->where('item_id','=',$request->item_id);
            $consultas = $consultas->where('item_table','=',$request->item_table);
        }

        if (isset($request->users)) {
            $users = explode(",", $request->users);
            foreach ($users as $key => $toUser) {
                $newConsultaUser = new ConsultaUser();
                $newConsultaUser->consulta_id = $newConsulta->id;
                $newConsultaUser->user_id = $toUser;
                $newConsultaUser->save();
            }
        }

        $consultas = $consultas->get();

        return $consultas;
    }

    static public function StoreArray($consultasJson,$consultasUsers, $movimiento_id) {

        $user = Auth::user();

        $consultas = json_decode($consultasJson);

        foreach ( $consultas as $key => $value) {

            $newConsulta = new Consulta();
            $newConsulta->user_id = Auth::user()->id;

            if (isset($movimiento_id)) {
                $newConsulta->movimiento_id = $movimiento_id;
            }

            if (isset($item_id) && isset($item_table)) {
                $newConsulta->item_id = $item_id;
                $newConsulta->item_table = $item_table;
            }

            $newConsulta->descripcion = $value->consulta_descripcion;
            $newConsulta->save();

            foreach ($value->users as $key => $userId) {
                $newConsultaUser = new ConsultaUser();
                $newConsultaUser->consulta_id = $newConsulta->id;
                $newConsultaUser->user_id = $userId;
                $newConsultaUser->save();
            }
        }
    }
}