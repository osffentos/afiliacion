<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CuentaCorrienteController extends Controller {

    public function createDocument(Request $request) {
        try {
            
            //dd($request->type_document);

            if ($request->type_document) {
                switch ($request->type_document) {
                    case 'factura-hospital':
                        return redirect()->route('factura-hospital.create-factura');
                        break;
                    case 'factura-cuenta-corriente':
                        return redirect()->route('cuenta-corriente.create-factura');
                        break;
                    case 'orden-pago':
                        return redirect()->route('cuenta-corriente.create-orden-pago');
                        break;
                    default:
                        # code...
                        break;
                }
            }

            return view('App.CuentaCorriente.create-document');

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function panel(Request $request) {
        try {
            
            $items = \App\Models\CuentaCorriente::leftJoin('institucion','institucion.cuit','=','cuenta_corriente.cuit');
            $itemsHospital = \App\Models\FacturaHospital::leftJoin('institucion','institucion.id','=','factura_hospital.institucion_id');

            if ($request->factura_numero) {
                $items = $items->where('cuenta_corriente.factura_numero','=',$request->factura_numero);
                $itemsHospital = $itemsHospital->where('factura_hospital.numero_factura','=',$request->factura_numero);
            }

            if ($request->cuit) {
                $items = $items->where('institucion.cuit','=',$request->cuit);
                $itemsHospital = $itemsHospital->where('institucion.cuit','=',$request->cuit);
            }

            if ($request->apellido_nombre) {
                $items = $items->where('institucion.razon_social','like','%'.$request->apellido_nombre.'%');
                $itemsHospital = $itemsHospital->where('institucion.razon_social','like','%'.$request->apellido_nombre.'%');
            }

            if ($request->fecha_desde) {
                $items = $items->where('cuenta_corriente.fecha_recepcion','>=',$request->fecha_desde);
                $itemsHospital = $itemsHospital->where('factura_hospital.fecha_registracion','>=',$request->fecha_desde);
            }

            if ($request->fecha_hasta) {
                $items = $items->where('cuenta_corriente.fecha_recepcion','<=',$request->fecha_hasta);
                $itemsHospital = $itemsHospital->where('factura_hospital.fecha_registracion','<=',$request->fecha_hasta);
            }

            if ($request->periodo) {
                $items = $items->where('cuenta_corriente.fecha_recepcion','<=', date('Y-m-t', strtotime($request->periodo)));
                $itemsHospital = $itemsHospital->where('factura_hospital.fecha_registracion','<=',date('Y-m-t', strtotime($request->periodo)));

                $items = $items->where('cuenta_corriente.fecha_recepcion','>=', date('Y-m-0', strtotime($request->periodo)));
                $itemsHospital = $itemsHospital->where('factura_hospital.fecha_registracion','>=',date('Y-m-0', strtotime($request->periodo)));
            }

            $items = $items->select(
                    'cuenta_corriente.id',
                    'type',
                    'institucion.cuit',
                    'institucion.razon_social',
                    'cuenta_corriente.factura_numero',
                    'cuenta_corriente.importe',
                    'cuenta_corriente.fecha_recepcion as fecha_registracion',
                    'cuenta_corriente.fecha_recepcion',
                    DB::raw("NULL as observacion")

            );

            $itemsHospital = $itemsHospital->select(
                //'factura_hospital.finalizado',
                'factura_hospital.id',
                DB::raw("'factura_hospital' as type"),
                'institucion.cuit',
                'institucion.razon_social',
                'factura_hospital.numero_factura as factura_numero',
                'factura_hospital.monto_total as importe',

                'factura_hospital.fecha_registracion',
                'factura_hospital.fecha_recepcion',
                'factura_hospital.observacion'
            );

            if (Auth::user()->email == 'mesaentrada') {
                $itemsResult = $itemsHospital;
            } else {
                $itemsResult = $items->union($itemsHospital);
                //$itemsResult = $items;
            }


            $itemsResult = $itemsResult->orderBy("fecha_registracion", "desc")->get();

            $saldoDeudor = \App\Models\CuentaCorriente::where('type', 'factura')->sum('importe');
            //$saldoDeudor += \App\Models\FacturaHospital::sum('monto_total');
            $saldoAcreedor = \App\Models\CuentaCorriente::where('type', 'orden_pago')->sum('importe');
            $saldo = 0;            

            for ($i=0; $i < count($itemsResult); $i++) { 
                switch ($itemsResult[$i]['type']) {
                    case 'factura':
                        $saldo = $saldo - $itemsResult[$i]['importe'];
                        $itemsResult[$i]->saldo = $saldo;
                        break;
                    case 'orden_pago':
                        $saldo = $saldo + $itemsResult[$i]['importe'];
                        $itemsResult[$i]->saldo = $saldo;
                        break;
                    case 'factura_hospital':
                        $saldo = $saldo - $itemsResult[$i]['importe'];
                        $itemsResult[$i]->saldo = $saldo;
                        break;
                    default:
                        # code...
                        break;
                }
            }

            //dd($itemsResult);
            //$saldo = $saldoDeudor - $saldoAcreedor;
            $saldo = 0;

            $viewData = [
                'items' => $itemsResult,
                'filtros' => $request->except(['_token', 'submit']),
                'saldo' => $saldo
            ];

            return view('App.CuentaCorriente.panel', ['viewData' => $viewData]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function createFactura(Request $request) {

        try {

            $item = null;

            if ($request->id) {
                $item = \App\Models\CuentaCorriente::find($request->id);
            }

            $viewData = [
                'item' => $item,
                'instituciones' => \App\Models\Institucion::all()
            ];
            
            return view('App.CuentaCorriente.create-factura', ['viewData' => $viewData]);

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function createOrdenPago(Request $request) {

        try {

            $item = null;

            if ($request->id) {
                $item = \App\Models\CuentaCorriente::find($request->id);
            }

            $viewData = [
                'item' => $item,
                'instituciones' => \App\Models\Institucion::all()
            ];
            
            return view('App.CuentaCorriente.create-orden-pago', ['viewData' => $viewData]);

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateStoreFactura(Request $request) {

        try {

            // Create a new MessageBag instance flashed to the session.
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);
            
            $item = null;

            if ($request->id) {
                $item = \App\Models\CuentaCorriente::find($request->id);
            } else {
                $item = new \App\Models\CuentaCorriente();
            }

            $item->type = 'factura';
            $item->cuit = $request->cuit;
            $item->apellido_nombre = $request->apellido_nombre;
            $item->factura_numero = $request->factura_numero;
            $item->factura_punto_venta = $request->factura_punto_venta;
            $item->fecha_emision = $request->fecha_emision;
            $item->fecha_recepcion = $request->fecha_recepcion;
            $item->fecha_vencimiento = $request->fecha_vencimiento;
            $item->importe = $request->importe;
            $item->concepto = $request->concepto;
            $item->periodo = date('Y-m-t', strtotime($request->periodo.'-01'));
            $item->tipo_factura = $request->tipo_factura;
            $item->save();

            $messageBag->add('success', 'Factura '.($request->id ? 'actualizada' : 'creada').' con exito');

            return back();

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateStoreOrdenPago(Request $request) {

        try {

            // Create a new MessageBag instance flashed to the session.
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);
            
            $item = null;

            if ($request->id) {
                $item = \App\Models\CuentaCorriente::find($request->id);
            } else {
                $item = new \App\Models\CuentaCorriente();
            }

            $item->type = 'orden_pago';
            $item->cuit = \App\Models\Institucion::find($request->cuit)['cuit'];
            $item->factura_numero = $request->factura_numero;
            $item->factura_punto_venta = $request->factura_punto_venta;
            $item->fecha_emision = $request->fecha;
            $item->importe = $request->importe;
            $item->save();

            $messageBag->add('success', 'Orden de Pago '.($request->id ? 'actualizada' : 'creada').' con exito');

            return back();

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function delete(Request $request) {

        try {

            // Create a new MessageBag instance flashed to the session.
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);
            
            $item = \App\Models\CuentaCorriente::find($request->id);
            $item->delete();

            $messageBag->add('success', 'Factura eliminada con exito');

            return back();

        } catch (\Throwable $th) {
            throw $th;
        }

    }
}