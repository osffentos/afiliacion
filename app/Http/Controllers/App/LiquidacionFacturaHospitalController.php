<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;

use App\Models\Archivo;
use App\Models\FacturaHospital;
use App\Models\Liquidacion;
use App\Models\LiquidacionItem;
use App\Models\Movimiento;
use App\Models\OrdenPago;

use App\Helpers\HelperNovedad;

class LiquidacionFacturaHospitalController extends Controller {

    public function liquidacionCrear(Request $request) {

        $user = Auth::user();

        $liquidacion = [];
        $items_in_liquidacion = [];

        if ($request->liquidacion_id) {
            $liquidacion = Liquidacion::find($request->liquidacion_id);
            $items_in_liquidacion = LiquidacionItem::
                leftJoin('factura','factura.id','=','item_id')
                ->where('liquidacion_id','=',$request->liquidacion_id)
                ->where('item_table','=','factura_hospital')
                ->get()
                ->toArray();
        } else {
            $movimiento = new Movimiento();
            $movimiento->item_table = 'liquidacion';
            $movimiento->created_by = $user->id;
            $movimiento->descripcion = 'liquidacion-factura-hospital';
            $movimiento->save();
            $liquidacion = new Liquidacion();
            $liquidacion->tipo = 'factura_hospital';
            $liquidacion->movimiento_id = $movimiento['id'];
            $liquidacion->save();
            $movimiento->item_id = $liquidacion['id'];
            $movimiento->save();
        }

        $items = FacturaHospital::
            leftJoin('entidad','entidad.id','factura_hospital.entidad_id')
            ->select(
                'factura_hospital.*',
                'entidad.nombre'
            )
            ->where('checked_contaduria','=',TRUE)
            ->where('checked_tesoreria_liquidacion','=',FALSE)
            ->paginate(15);

        $viewData = [
            'items' => $items,
            'liquidacion' => $liquidacion,
            'items_in_liquidacion' => $items_in_liquidacion,
        ];

        return view('App.Liquidacion.FacturaHospital.crear_liquidacion',['viewData'=>$viewData]);

    }

    public function liquidacionFacturaCrear($liquidacion_id,$factura_id) {

        $item = new LiquidacionItem();

        $item->liquidacion_id = $liquidacion_id;
        $item->item_table = 'factura_hospital';
        $item->item_id = $factura_id;
        $item->save();

        $liquidacionFactura = LiquidacionItem::where('liquidacion_id','=',$liquidacion_id)->get();
        $montoTotal = 0;
        $montoDebitar = 0;
        foreach ($liquidacionFactura as $key => $value) {
            $factura = FacturaHospital::find($value->item_id);
            $montoTotal = $montoTotal + $factura->monto_total_acreditar;
            $montoDebitar = $montoDebitar + $factura->monto_total_debitar;
        }

        return ['montoTotal' => $montoTotal, 'montoDebitar' => $montoDebitar];

    }

    public function liquidacionFinalizar($liquidacion_id) {

        $liquidacionFactura = LiquidacionItem::
            where('liquidacion_id','=',$liquidacion_id)
            ->get();
        $montoTotal = 0;
        $montoDebitar = 0;

        foreach ($liquidacionFactura as $key => $value) {
            $factura = FacturaHospital::find($value->item_id);
            $factura->checked_tesoreria_liquidacion = TRUE;
            $factura->save();

            $montoTotal = $montoTotal + $factura->monto_total_acreditar;
            $montoDebitar = $montoDebitar + $factura->monto_total_debitar;
        }

        $liquidacion = Liquidacion::find($liquidacion_id);
        $liquidacion->monto_acreditar = $montoTotal;
        $liquidacion->monto_debitar = $montoDebitar;
        $liquidacion->fecha = date('Y-m-d H:i:s');
        $liquidacion->finalizada = true;
        $liquidacion->save();

        HelperNovedad::novedadStore([
            'movimiento_id' => $liquidacion->movimiento_id,
            'status' => 'pendiente',
        ]);

        return redirect()->route('liquidacion.factura-hospital.list');
    }

    public function liquidacionAnular($liquidacion_id) {

        $liquidacionFactura = LiquidacionItem::where('liquidacion_id','=',$liquidacion_id)->get();

        foreach ($liquidacionFactura as $key => $value) {
            $factura = FacturaHospital::find($value->item_id);
            $factura->checked_tesoreria_liquidacion = false;
            $factura->save();
        }

        $liquidacion = Liquidacion::find($liquidacion_id);
        $liquidacion->anulada = TRUE;
        $liquidacion->save();

        return redirect()->route('liquidacion.factura-hospital.list');
    }
    
    public function list(Request $request) {

        $items = Liquidacion::
            where('tipo','=','factura_hospital')
            ->where('finalizada','=',true);

        $items = $items->select('liquidacion.*');

        if($request->query('fecha_inicio')) {
            $items = $items->whereDate('fecha_ingreso','>=',$request->query('fecha_inicio'));
        }

        if($request->query('fecha_fin')) {
            $items = $items->whereDate('fecha_ingreso','<=',$request->query('fecha_fin'));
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

        $liquidacion = Liquidacion::
            select(
                'id',
                'fecha',
                'anulada',
                'pagado',
                'checked_contaduria'
            )->find($liquidacion_id);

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

        $items = LiquidacionItem::select('item_id')->where('liquidacion_id','=',$liquidacion_id)->paginate(15);

        foreach ($items as $key => $value) {
            
            $items[$key] = FacturaHospital::
                leftJoin('entidad','entidad.id','factura_hospital.entidad_id')
                ->select(
                    'factura_hospital.id',
                    'factura_hospital.fecha_ingreso',
                    'factura_hospital.monto_total_acreditar',
                    'factura_hospital.monto_total_debitar',
                    'entidad.nombre'
                )
                ->find($value['item_id']);
        }

        $viewData = [
            'items' => $items,
            'liquidacion' => $liquidacion,
        ];

        return view ('App.Liquidacion.FacturaHospital.ver_liquidacion',['viewData'=>$viewData]);
    }

    public function pdf($liquidacion_id) {

        $liquidacion = Liquidacion::select('pagado','movimiento_id')->find($liquidacion_id);
        $pagado = $liquidacion['pagado'];
        $orden_pago = NULL;
        if ($pagado) {
            $orden_pago = OrdenPago::where('liquidacion_id','=',$liquidacion_id)->first();
        }

        $items = LiquidacionItem::
            leftJoin('factura_hospital','factura_hospital.id','=','liquidacion_item.item_id')
            ->leftJoin('entidad','entidad.id','factura_hospital.entidad_id')
            ->select(
                'factura_hospital.monto_total_acreditar',
                'factura_hospital.movimiento_id'
            )
            ->where('liquidacion_item.liquidacion_id','=',$liquidacion_id)
            ->get();

        $lastAfiliado = NULL;
        $finalItems = [];

        $archivos = [];

        //dd($items);
        
        foreach ($items as $key => $value) {

            $new_archivo = Archivo::
                select('path')
                ->where('movimiento_id','=',$value->movimiento_id)
                ->get();

            foreach ($new_archivo as $key => $archivo) {
                $path = storage_path('app\\'.$archivo->path);
                $path = str_replace('\\','/',$path);
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64 = 'data:application/pdf;base64,' . base64_encode($data);
                //$base64 = 'data:image/JPG;base64,' . base64_encode($data);
                array_push($archivos, $base64);
            }
        }

        $viewData = [
            'items' => $finalItems,
            'archivos' => $archivos,
            'pagado' => $pagado,
            'orden_pago' => $orden_pago,
        ];

        return PDF::loadView('App.OrdenPago.Factura.pdf_factura_hospital_liquidacion_orden_pago', ['viewData'=>$viewData])
            ->setPaper('a4')
            ->stream('archivo.pdf');
    }
}