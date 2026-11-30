<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\DB;

use App\Models\Afiliado;
use App\Models\FileSSSDetalleAceptadoRechazado;
use App\Models\FileSssDetalleImportacionEnviado;

class AfiliadoHIstorialSssController extends Controller
{

    public function index(Request $request)
    {
        try {

            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);

            $messageBag->add('success', '');

            $afiliado = Afiliado::find($request->afiliado_id);

            //dd($afiliado);

            $itemsSinrespuesta = FileSssDetalleImportacionEnviado::leftJoin('file_sss_detalle_aceptado_rechazado', function ($join) {
                // CUIL
                $join->whereRaw("
                        TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil))
                        LIKE
                        CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil)), '%')
                    ");

                // CUIL titular
                $join->whereRaw("
                        TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil_titular))
                        LIKE
                        CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil_titular)), '%')
                    ");

                // Fecha
                $join->on(
                    DB::raw("DATE_FORMAT(STR_TO_DATE(file_sss_detalle_importacion_enviado.fecha_cierre, '%d%m%Y'), '%Y-%m')"),
                    '=',
                    DB::raw("DATE_FORMAT(file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion, '%Y-%m')")
                );

                // No eliminados
                $join->whereNull('file_sss_detalle_aceptado_rechazado.deleted_at');

                // Movimiento
                $join->on(
                    'file_sss_detalle_importacion_enviado.tipo',
                    '=',
                    'file_sss_detalle_aceptado_rechazado.codigo_movimiento'
                );
            })
            ->whereRaw("
                TRIM(LEADING '0' FROM LTRIM(" . $afiliado->cuil . ")) 
                LIKE 
                CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil)), '%')
            ")
            ->select([
                DB::raw("DATE_FORMAT(STR_TO_DATE(file_sss_detalle_importacion_enviado.fecha_cierre, '%d%m%Y'), '%Y-%m-%d') as fecha_cierre_presentacion"),
                DB::raw("'sin_resupuesta' as codigo_error"),
            ])
            ->whereNull('file_sss_detalle_aceptado_rechazado.id');

            $itemsAceptadosRechazados = FileSSSDetalleAceptadoRechazado::leftJoin('file_sss_detalle_importacion_enviado', function ($join) {
                // CUIL
                $join->whereRaw("
                    TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil))
                    LIKE
                    CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil)), '%')
                ");

                // CUIL titular
                $join->whereRaw("
                    TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil_titular))
                    LIKE
                    CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil_titular)), '%')
                ");

                // Fecha
                $join->on(
                    DB::raw("DATE_FORMAT(STR_TO_DATE(file_sss_detalle_importacion_enviado.fecha_cierre, '%d%m%Y'), '%Y-%m')"),
                    '=',
                    DB::raw("DATE_FORMAT(file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion, '%Y-%m')")
                );

                // Movimiento
                $join->on(
                    'file_sss_detalle_importacion_enviado.tipo',
                    '=',
                    'file_sss_detalle_aceptado_rechazado.codigo_movimiento'
                );
            })
            ->leftJoin('file_sss_aceptado_rechazado', 'file_sss_aceptado_rechazado.id', '=', 'file_sss_detalle_aceptado_rechazado.file_id')
            ->whereRaw("
                TRIM(LEADING '0' FROM LTRIM(".$afiliado->cuil."))
                LIKE
                CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil)), '%')
            ")
            ->select([
                'file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion as fecha_cierre_presentacion',
                'file_sss_detalle_aceptado_rechazado.codigo_error',

            ])
            ->whereNull('file_sss_aceptado_rechazado.deleted_at');

            $items = $itemsSinrespuesta->union($itemsAceptadosRechazados);
            $items = $items->orderBy('fecha_cierre_presentacion','desc')->get()->toArray();

            //dd($items->toArray());

            $viewData = [
                "action" => "afiliado-show",
                'item' => $afiliado,
                'items' => $items,
            ];

            return response()->view('App.Afiliado.historial-sss', ['viewData' => $viewData]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
