<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Reintegro;
use App\Models\Liquidacion;

class InformeController extends Controller {

    public function indexGet() {
        return view ('App.Informe.index');
    }

    public function indexPost(Request $request) {

        $monto_otorgado_liquidacion = 0;
        $cantidad_aprobado_reintegro = 0;
        $monto_otorgado_reintegro = 0;
        $monto_solicitado_reintegro = 0;

        if ($request->fecha_inicio && $request->fecha_fin) {

            $liquidacion = Liquidacion::
                leftJoin('liquidacion_reintegro','liquidacion_reintegro.liquidacion_id','=','liquidacion.id')
                ->leftJoin('reintegro','reintegro.id','=','liquidacion_reintegro.reintegro_id')
                ->select('liquidacion.fecha','reintegro.monto_otorgado')
                ->whereDate('liquidacion.fecha','>=',$request->fecha_inicio)
                ->whereDate('liquidacion.fecha','<=',$request->fecha_fin)
                ->where('liquidacion.anulada','=',FALSE)
                ->get();

            foreach ($liquidacion as $key => $value) {
                $monto_otorgado_liquidacion += $value->monto_otorgado;
            }
            
        }

        if ($request->fecha_inicio && $request->fecha_fin) {

            $reintegro = Reintegro::where('checked_tesoreria_liquidacion','=',TRUE)->where('checked_contaduria','=',TRUE)->get();

            foreach ($reintegro as $key => $value) {
                $monto_otorgado_reintegro += $value->monto_otorgado;
                $monto_solicitado_reintegro += $value->monto;
            }

            $cantidad_aprobado_reintegro = count($reintegro);
            
        }

        $viewData = [
            'monto_otorgado_liquidacion' => $monto_otorgado_liquidacion,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'cantidad_aprobado_reintegro' => $cantidad_aprobado_reintegro,
            'monto_otorgado_reintegro' => $monto_otorgado_reintegro,
            'monto_solicitado_reintegro' => $monto_solicitado_reintegro,
        ];

        return view ('App.Informe.index',['viewData' => $viewData]);
    }
}
