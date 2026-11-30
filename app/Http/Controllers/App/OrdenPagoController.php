<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;

use App\Models\Reintegro;
use App\Models\Liquidacion;
use App\Models\LiquidacionReintegro;
use App\Models\OrdenPago;

use App\Helpers\HelperNovedad;

class OrdenPagoController extends Controller {

    public function ordenPagoView($option) {

        $items = OrdenPago::
            leftJoin('liquidacion','liquidacion.id','=','orden_pago.liquidacion_id')
            ->select('orden_pago.*','liquidacion.monto_total','liquidacion.tipo');

        if ($option == 'vistos') {
            $items = $items->where('checked_contaduria','=',TRUE);
        }

        if ($option == 'no-vistos') {
            $items = $items->where('checked_contaduria','=',FALSE);
        }

        $items = $items->paginate(15);

        $viewData = [
            'items' => $items,
        ];

        return view('App.OrdenPago.Reintegro.orden_pago',['viewData'=>$viewData]);
    }

    public function ordenPagoChecked($orden_pago_id) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $orden_pago = OrdenPago::find($orden_pago_id);

        $orden_pago->checked_contaduria = TRUE;
        $orden_pago->save();

        $liquidacion_reintegro = LiquidacionReintegro::where('liquidacion_id','=',$orden_pago['liquidacion_id'])->get();
        
        foreach ($liquidacion_reintegro as $key => $value) {
            $reintegro = Reintegro::find($value['reintegro_id']);
            $reintegro->pagado = TRUE;
            $reintegro->save();
        }

        HelperNovedad::novedadStore([
            'afiliado_apellido_nombre' => '',
            'afiliado_filial_code' => '',
            'descripcion' => 'OP -> Contabilizar',
            'table' => 'orden_pago',
            'reference_id' => $orden_pago->id,
            'users_id' => [],
            'status' => 'contabilizado',
        ]);

        $messageBag->add('success', 'Orden de Pago contabilizada con exito.');

        return redirect()->route('novedades.get-index',['sub_page'=>'recibidas']);

    }

    public function viewCreate($liquidacion_id) {

        $afiliados = Liquidacion::
            leftJoin('liquidacion_item','liquidacion_item.liquidacion_id','=','liquidacion.id')
            ->leftJoin('reintegro_afiliado','reintegro_afiliado.id','=','liquidacion_item.item_id')
            ->leftJoin('afiliado','afiliado.id','=','reintegro_afiliado.afiliado_id')
            ->leftJoin('entidad','entidad.id','=','afiliado.entidad_id')
            ->select(
                'liquidacion.monto_acreditar',
                'afiliado.id as afiliado_id',
                'afiliado.apellido_nombre',
                DB::raw('SUM(reintegro_afiliado.monto_otorgado) as afiliado_monto'),
                'entidad.numero_expediente',
                'reintegro_afiliado.banco',
                'reintegro_afiliado.cbu')
            ->where('liquidacion.id','=',$liquidacion_id)
            ->groupBy('afiliado.id','reintegro_afiliado.cbu')
            ->get();

        $monto = Liquidacion::select('monto_acreditar')->find($liquidacion_id)['monto_acreditar'];

        $viewData = [
            'monto' => $monto,
            'liquidacion_id' => $liquidacion_id,
            'afiliados' => $afiliados,
        ];

        return view('App.OrdenPago.Reintegro.crear_orden_pago',['viewData'=>$viewData]);
    }

    public function guardar(Request $request, $liquidacion_id) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();

        $item = new OrdenPago();
        $item->liquidacion_id = $liquidacion_id;
        $item->fecha = $request->fecha;
        $item->banco = $request->banco;
        $item->save();

        $files = $request->file;
        $comprobantes_deleted = $request->comprobantes_deleted;

        foreach ($files as $key => $file) {
            if ($comprobantes_deleted[(intval($key))] == 'false') {
                $selectValue = explode(",", $request->input('owner_id'.(intval($key)+1)));
                $newFile = new FileOrdenPago();
                $newFile->orden_pago_id = $item->id;
                $newFile->owner = 'afiliado';
                $newFile->owner_id = intval($selectValue[0]);
                $newFile->fecha = $request->input('fecha'.(intval($key)+1));
                $newFile->cbu = $request->input('cbu'.(intval($key)+1));
                $newFile->banco = $request->input('banco'.(intval($key)+1));
                $newFile->monto = $request->input('monto'.(intval($key)+1));
                $newFile->file_name = $file->getClientOriginalName();
                $newFile->file_path = $file->store('documentos');
                $newFile->save();
            }
        }

        $liquidacion = Liquidacion::find($liquidacion_id);
        $liquidacion->pagado = TRUE;
        $liquidacion->save();

        HelperNovedad::novedadStore([
            'movimiento_id' => $liquidacion->movimiento_id,
            'status' => 'pendiente',
            'descripcion' => 'orden-pago',
            'item_table' => 'orden_pago',
            'item_id' => $item['id'],
        ]);

        $messageBag->add('success', 'Orden de Pago generada con exito. Se envio a contaduria.');

        return '200';
    }

    public function reintegrosVer($orden_pago_id){

        $item = OrdenPago::
            leftJoin('liquidacion','liquidacion.id','=','orden_pago.liquidacion_id')
            ->select(
                'orden_pago.*',
                'liquidacion.tipo'
            )
            ->find($orden_pago_id);

        $comprobantes = FileOrdenPago::
            leftJoin('afiliado','afiliado.id','=','file_orden_pago.owner_id')
            ->select('file_orden_pago.*','afiliado.apellido_nombre')
            ->where('orden_pago_id','=',$item->id)
            ->get();

        $viewData = [
            'item' => $item,
            'comprobantes' => $comprobantes,
        ];

        return view('App.OrdenPago.Reintegro.ver_orden_pago',['viewData'=>$viewData]);
    }

    public function reintegrosOrdenPagoPDF($orden_pago_id) {

        $orden_pago = OrdenPago::find($orden_pago_id);

        $liquidacion_id = $orden_pago['liquidacion_id'];
        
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

        $lastAfiliado = $items[0];
        $finalItems = [];
        $finalItems[0] = [];

        $comprobantes = [];

        foreach ($items as $key => $value) {

            // Ticket o Factura (imagen) de reintegro

            $new_tk_fac = Archivo::
            select('path')
            ->where('movimiento_id','=',$value->movimiento_id)
            ->where('tipo_archivo_id','=',11)
            ->get();
        
            foreach ($new_tk_fac as $key => $comprobante) {
                $path = storage_path('app\\'.$comprobante->path);
                $path = str_replace('\\','/',$path);
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64 = 'data:image/JPG' . ';base64,' . base64_encode($data);
                array_push($comprobantes, $base64);
            }

            // Si es afiliado diferente, creo array
            if ( $value->afiliado_id != $lastAfiliado->afiliado_id) {
                $finalItems[count($finalItems)] = [];
            }

            array_push($finalItems[count($finalItems)-1],$value);

            $lastAfiliado = $value;
        }

        

            $new_comprobante = FileOrdenPago::
                select('file_path as path')
                ->where('orden_pago_id','=',$orden_pago_id)
                ->get();

            foreach ($new_comprobante as $key => $comprobante) {
                    $path = storage_path('app\\'.$comprobante->path);
                    $path = str_replace('\\','/',$path);
                    $type = pathinfo($path, PATHINFO_EXTENSION);
                    $data = file_get_contents($path);
                    $base64 = 'data:image/JPG' . ';base64,' . base64_encode($data);
                    array_push($comprobantes, $base64);
                }
        

        $viewData = [
            'items' => $finalItems,
            'comprobantes' => $comprobantes,
            'pagado' => true,
            'orden_pago' => $orden_pago,
        ];

        return PDF::loadView('App.OrdenPago.Reintegro.pdf_reintegro_liquidacion_orden_pago', ['viewData'=>$viewData])
            ->setPaper('a4')
            ->stream('archivo.pdf');
    }
}