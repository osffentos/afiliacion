<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Archivo;
use App\Models\Liquidacion;
use App\Models\LiquidacionItem;
use App\Models\Movimiento;
use App\Models\Reintegro;
use App\Models\ReintegroAfiliado;
use App\Models\OrdenPago;

use App\Helpers\HelperNovedad;

class LiquidacionReintegroController extends Controller {

    public function create(Request $request) {

        $liquidacion = [];
        $items_in_liquidacion = [];

        $user = Auth::user();

        if ($request->liquidacion_id) {
            $liquidacion = Liquidacion::find($request->liquidacion_id);
            $items_in_liquidacion = LiquidacionItem::
                leftJoin('reintegro_afiliado','reintegro_afiliado.id','=','liquidacion_item.item_id')
                ->where('liquidacion_item.liquidacion_id','=',$request->liquidacion_id)
                ->where('liquidacion_item.item_table','=','reintegro_afiliado')
                ->get()
                ->toArray();
        } else {
            $movimiento = new Movimiento();
            $movimiento->status = 'creacion';
            $movimiento->item_table = 'liquidacion';
            $movimiento->descripcion = 'liquidacion-reintegros';
            $movimiento->created_by = $user->id;
            $movimiento->save();

            $liquidacion = new Liquidacion();
            $liquidacion->movimiento_id = $movimiento->id;
            $liquidacion->tipo = 'reintegro_afiliado';
            $liquidacion->save();

            $movimiento->item_id = $liquidacion->id;
            $movimiento->save();
        }

        $items = ReintegroAfiliado::
            leftJoin('afiliado','afiliado.id','=','reintegro_afiliado.afiliado_id')
            ->select(
                'afiliado.id as afiliado_id',
                'afiliado.apellido_nombre',
                'reintegro_afiliado.monto_otorgado',
                'reintegro_afiliado.checked_contaduria',
                'reintegro_afiliado.id as reintegro_afiliado_id',
                'reintegro_afiliado.fecha_aprobacion'
            )
            ->where('reintegro_afiliado.checked_contaduria','=',TRUE)
            ->where('reintegro_afiliado.checked_tesoreria_liquidacion','=',FALSE)
            ->paginate(15);

        $viewData = [
            'items' => $items,
            'liquidacion' => $liquidacion,
            'items_in_liquidacion' => $items_in_liquidacion,
        ];

        return view('App.Liquidacion.Reintegro.crear_liquidacion',['viewData'=>$viewData]);

    }

    public function itemCreate($liquidacion_id,$reintegro_id) {

        $item = new LiquidacionItem();

        $item->liquidacion_id = $liquidacion_id;
        $item->item_id = $reintegro_id;
        $item->item_table = 'reintegro_afiliado';
        $item->save();

        $liquidacionItem = LiquidacionItem::
            where('liquidacion_id','=',$liquidacion_id)
            ->where('item_table','=','reintegro_afiliado')
            ->get();
        $montoTotal = 0;
        foreach ($liquidacionItem as $key => $value) {
            $reintegro = ReintegroAfiliado::find($value->item_id);
            $montoTotal = $montoTotal + $reintegro->monto_otorgado;
        }

        return $montoTotal;

    }

    public function finish($liquidacion_id) {

        $liquidacionItem = LiquidacionItem::
            where('liquidacion_id','=',$liquidacion_id)
            ->where('item_table','=','reintegro_afiliado')
            ->get();
        $montoTotal = 0;

        foreach ($liquidacionItem as $key => $value) {
            $reintegro = ReintegroAfiliado::find($value->item_id);
            $reintegro->checked_tesoreria_liquidacion = TRUE;
            $reintegro->save();

            $montoTotal = $montoTotal + $reintegro->monto_otorgado;
        }

        $liquidacion = Liquidacion::find($liquidacion_id);
        $liquidacion->monto_acreditar = $montoTotal;
        $liquidacion->fecha = date('Y-m-d H:i:s');
        $liquidacion->finalizada = true;
        $liquidacion->save();

        HelperNovedad::novedadStore([
            'movimiento_id' => $liquidacion->movimiento_id,
            'status' => 'pendiente',
        ]);

        return redirect()->route('liquidacion.reintegro.show',['liquidacion_id'=>$liquidacion_id]);
    }

    public function nulify($liquidacion_id) {

        $items = Reintegro::
            leftJoin('liquidacion_item','liquidacion_item.item_id','=','reintegro.id')
            ->where('liquidacion_item.liquidacion_id','=',$liquidacion_id)
            ->where('item_table','=','reintegro')
            ->get();

        foreach ($items as $key => $item) {
            $item->checked_tesoreria_liquidacion = false;
            $item->save();
        }

        $liquidacion = Liquidacion::find($liquidacion_id);
        $liquidacion->anulada = TRUE;
        $liquidacion->save();

        return redirect()->route('liquidacion.reintegro.list');
    }

    public function list(Request $request) {

        $items = Liquidacion::where('tipo','=','reintegro_afiliado');

        if ($request->query('cuil') || $request->query('nombre') || $request->query('numero_expediente')) {
            $items = $items
                ->leftJoin('liquidacion_reintegro','liquidacion_reintegro.liquidacion_id','=','liquidacion.id')
                ->leftJoin('reintegro','reintegro.id','=','liquidacion_reintegro.reintegro_id')
                ->leftJoin('afiliado','afiliado.id','=','reintegro.afiliado_id');
        }

        $items = $items->select('liquidacion.*');

        if($request->query('cuil')) {
            $items = $items->addSelect('afiliado.cuil');
        }

        if($request->query('apellido_nombre')) {
            $items = $items->addSelect('afiliado.apellido_nombre');
        }

        if($request->query('numero_expediente')) {
            $items = $items->addSelect('afiliado.numero_expediente');
        }

        $items = $items->where('fecha','!=',NULL);

        if($request->query('cuil')) {
            $items = $items->where('cuil','=',$request->query('cuil'));
        }

        if($request->query('apellido_nombre')) {
            $items = $items->where('apellido_nombre','LIKE', '%' . $request->query('apellido_nombre') . '%');
        }

        if($request->query('numero_expediente')) {
            $items = $items->where('numero_expediente','=',$request->query('numero_expediente'));
        }

        if($request->query('fecha_inicio')) {
            $items = $items->whereDate('fecha','>=',$request->query('fecha_inicio'));
        }

        if($request->query('fecha_fin')) {
            $items = $items->whereDate('fecha','<=',$request->query('fecha_fin'));
        }

        $items = $items
            ->groupBy('id')
            ->orderBy('id','desc')
            ->paginate(15);

        $viewData = [
            'items' => $items,
        ];

        return view('App.Liquidacion.lista_liquidacion',['viewData'=>$viewData]);
    }

    public function show($liquidacion_id) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $liquidacion = Liquidacion::select('id','fecha','anulada','pagado','checked_contaduria')->find($liquidacion_id);

        if ($liquidacion['pagado']) {
            $liquidacion['orden_pago_id'] = OrdenPago::select('id')->where('liquidacion_id','=',$liquidacion['id'])->first()['id'];
            $messageBag->add('success', 'Liquidacion pagada.');
        }
        if ($liquidacion['anulada']) {
            $messageBag->add('danger', 'Liquidacion anulada.');
        }
        if ($liquidacion['checked_contaduria'] == false) {
            $messageBag->add('danger', 'Liquidacion no contabilizada.');
        } else {
            $messageBag->add('success', 'Liquidacion contabilizada.');
        }

        $items = LiquidacionItem::
            leftJoin('reintegro_afiliado','reintegro_afiliado.id','=','liquidacion_item.item_id')
            ->leftJoin('afiliado','afiliado.id','=','reintegro_afiliado.afiliado_id')
            ->select(
                'afiliado.id as afiliado_id',
                'afiliado.apellido_nombre',
                'liquidacion_item.id as liquidacion_reintegro_id',
                'reintegro_afiliado.monto_otorgado',
                'reintegro_afiliado.id as reintegro_id',
                'reintegro_afiliado.fecha_aprobacion')
            ->where('liquidacion_item.liquidacion_id','=',$liquidacion_id)
            ->paginate(15);

        $viewData = [
            'items' => $items,
            'liquidacion' => $liquidacion,
        ];

        return view ('App.Liquidacion.Reintegro.ver_liquidacion',['viewData'=>$viewData]);
    }

    public function pdf($liquidacion_id) {

        $liquidacion = Liquidacion::select('pagado','movimiento_id')->find($liquidacion_id);
        $pagado = $liquidacion['pagado'];
        $orden_pago = NULL;
        if ($pagado) {
            $orden_pago = OrdenPago::where('liquidacion_id','=',$liquidacion_id)->first();
        }
        
        $items = LiquidacionItem::
            leftJoin('reintegro_afiliado','reintegro_afiliado.id','=','liquidacion_item.item_id')
            ->leftJoin('afiliado','afiliado.id','=','reintegro_afiliado.afiliado_id')
            ->leftJoin('entidad','entidad.id','=','afiliado.entidad_id')
            ->select(
                'reintegro_afiliado.*',
                'entidad.numero_expediente',
                'afiliado.apellido_nombre',
                'afiliado.cuil'
            )
            ->where('liquidacion_item.liquidacion_id','=',$liquidacion_id)
            ->groupBy('reintegro_afiliado.id')
            ->orderBy('reintegro_afiliado.afiliado_id','desc')
            ->get();

        $lastAfiliado = NULL;
        $finalItems = [];
        $finalItems[0] = [];

        $comprobantes = [];

        foreach ($items as $key => $value) {

            $new_comprobantes = Archivo::
                select('path')
                ->where('movimiento_id','=',$value->movimiento_id)
                ->where('tipo_archivo_id','=',11)
                ->get();

            foreach ($new_comprobantes as $key => $comprobante) {
                $path = storage_path('app\\'.$comprobante->path);
                $path = str_replace('\\','/',$path);
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64 = 'data:image/JPG' . ';base64,' . base64_encode($data);
                array_push($comprobantes, $base64);
            }

            if (!$lastAfiliado || $value->afiliado_id == $lastAfiliado->afiliado_id) {
                array_push($finalItems[count($finalItems)-1],$value);
            } else {
                $finalItems[count($finalItems)] = [];
                array_push($finalItems[count($finalItems)-1],$value);
            }
            $lastAfiliado = $value;
        }

        
        $viewData = [
            'items' => $finalItems,
            'comprobantes' => $comprobantes,
            'pagado' => $pagado,
            'orden_pago' => $orden_pago,
        ];

        return PDF::loadView('App.OrdenPago.Reintegro.pdf_reintegro_liquidacion_orden_pago', ['viewData'=>$viewData])
            ->setPaper('a4')
            ->stream('archivo.pdf');
    }
    
}