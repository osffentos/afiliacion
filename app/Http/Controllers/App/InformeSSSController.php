<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\AltaBajaAfiliadoSSSRecive;
use App\Models\FileSSSDetalleAceptadoRechazado;
use App\Models\CodigoError;

class InformeSSSController extends Controller {

    public function periodo(Request $request) {

        $user = Auth::user();

        $aceptados = null;
        $rechazados = null;
        $fecha = null;

        if (isset($request->periodo)) {

            $fecha = new \DateTime($request->periodo);

            $altas = AltaBajaAfiliadoSSSRecive::
                leftJoin('afiliado','afiliado.id','alta_baja_afiliado_sss_recive.afiliado_id')
                ->select('afiliado.*',DB::raw("'A' as codigo_movimiento"))
                ->where('filial_code','=',$user->filial)
                ->whereMonth('fecha',$fecha->format('m'))
                ->whereYear('fecha',$fecha->format('Y'))
                ->where('tipo','=','alta')
                ->get();

            $aceptados['altas'] = count($altas);

            $bajas = AltaBajaAfiliadoSSSRecive::
                leftJoin('afiliado','afiliado.id','alta_baja_afiliado_sss_recive.afiliado_id')
                ->select('afiliado.*',DB::raw("'B' as codigo_movimiento"))
                ->where('filial_code','=',$user->filial)
                ->whereMonth('fecha',$fecha->format('m'))
                ->whereYear('fecha',$fecha->format('Y'))
                ->where('tipo','=','baja')
                ->get();

            $aceptados['bajas'] = count($bajas);

            $modificaciones = AltaBajaAfiliadoSSSRecive::
                leftJoin('afiliado','afiliado.id','alta_baja_afiliado_sss_recive.afiliado_id')
                ->select('afiliado.*',DB::raw("'M' as codigo_movimiento"))
                ->where('filial_code','=',$user->filial)
                ->whereMonth('fecha',$fecha->format('m'))
                ->whereYear('fecha',$fecha->format('Y'))
                ->where('tipo','=','modificacion')
                ->get();

            $aceptados['modificaciones'] = count($modificaciones);

            $aceptadosAfiliados = $altas->toArray();
            $aceptadosAfiliados = array_merge($aceptadosAfiliados,$bajas->toArray());
            $aceptadosAfiliados = array_merge($aceptadosAfiliados,$modificaciones->toArray());

            $rechazados = FileSSSDetalleAceptadoRechazado::
                select('file_sss_detalle_aceptado_rechazado.*','afiliado.id as afiliado_id')
                ->leftJoin('afiliado', function($join ){
                    $join->on('afiliado.cuil', '=', 'file_sss_detalle_aceptado_rechazado.cuil');
                    $join->on('afiliado.cuil_titular','>=','file_sss_detalle_aceptado_rechazado.cuil_titular');
                })
                ->whereMonth('fecha_cierre_prestacion',$fecha->format('m'))
                ->whereYear('fecha_cierre_prestacion',$fecha->format('Y'))
                ->where('codigo_error','!=','0')
                ->where('afiliado.filial_code','=',$user->filial)
                ->get();

            $rechazadosCount['altas'] = 0;
            $rechazadosCount['bajas'] = 0;
            $rechazadosCount['modificaciones'] = 0;

            foreach ($rechazados as $key => $value) {
                if ($value['codigo_movimiento'] == 'A') $rechazadosCount['altas'] += 1;
                if ($value['codigo_movimiento'] == 'B') $rechazadosCount['bajas'] += 1;
                if ($value['codigo_movimiento'] == 'M') $rechazadosCount['modificaciones'] += 1;
            }
        }

        $viewData = [
            'aceptados' => $aceptados,
            'aceptadosAfiliados' => $aceptadosAfiliados,
            //'rechazados' => $rechazados,
            'fecha' => $fecha,
            'rechazadosCount' => $rechazadosCount,
            'codigo_error' => CodigoError::all()
        ];

        return view('App.InformeSSS.delegacion_periodo',['viewData'=>$viewData]);

    }

}