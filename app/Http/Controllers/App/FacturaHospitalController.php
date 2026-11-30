<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;

use App\Models\FacturaHospital;
use App\Models\FacturaHospitalArchivos;
use App\Models\FacturaHospitalItem;
use App\Models\Hospital;
use App\Models\Institucion;


class FacturaHospitalController extends Controller
{
    public function createFactura() {

        $institucionId = request()->get('idInstitucion');
        $instituciones = Institucion::all();

        // Buscar la institución seleccionada (si existe)
        $institucionSeleccionada = collect($instituciones)->firstWhere('id', $institucionId);

        $viewData = [
            'instituciones' => Institucion::with('hospitales')->get(),
            'hospitales' => Hospital::all(),
            'institucionSeleccionada' => $institucionSeleccionada
        ];

        return view('App.FacturaHospital.create', ['viewData' => $viewData]);
    }

    public function editFactura($id) {

        $factura = FacturaHospital::
            with(['facturaHospitalItems', 'institucion', 'hospital', 'facturaHospitalArchivos'])
            ->where('factura_hospital.id','=',$id)
            ->first();

        $viewData = [
            'instituciones' => Institucion::all(),
            'hospitales' => Hospital::all(),
            'factura' => $factura,
            'institucionSeleccionada' => null
        ];

        return view('App.FacturaHospital.create', ['viewData' => $viewData]);
    }

    public function storeFactura(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        //dd($request->all());

        if ($request->id) {
            $factura = FacturaHospital::find($request->id);
        } else {
            $factura = new FacturaHospital();
        }

        $factura->numero_expediente = $request->numero_expediente;
        $factura->numero_factura = $request->numero_factura;
        $factura->punto_venta = $request->punto_venta;
        $factura->fecha_factura = $request->fecha_factura;
        $factura->fecha_recepcion = $request->fecha_recepcion;
        $factura->fecha_registracion = $request->fecha_registracion;
        $factura->fecha_vencimiento = $request->fecha_vencimiento;
        $factura->monto_total = $request->monto_total;
        $factura->observacion = $request->observacion;
        $factura->finalizado = $request->finalizado ? true : false;
        $factura->save();
        
        if ($request->checkNewInstitucion == 'true') {
            $institucion = new Institucion();
            $institucion->cuit = $request->institucion_cuit;
            $institucion->razon_social = $request->institucion_razon_social;
            $institucion->save();

            $factura->institucion_id = $institucion->id;
        } else {
            $factura->institucion_id = $request->inputInstitucion;
        }
        $factura->save();

        if ($request->inputHospital) {
            if ($request->checkNewHospital == 'true') {
                $hospital = new Hospital();
                $hospital->institucion_id = $factura->institucion_id;
                $hospital->nombre_hospital = $request->inputHospital;
                $hospital->save();
    
                $factura->hospital_id = $hospital->id;
            } else {
                $factura->hospital_id = $request->inputHospital;
            }
        }
        $factura->save();    

        $items = FacturaHospitalItem::where('factura_hospital_id','=',$request->id)->get();
        foreach ($items as $key => $item) {
            $item->delete();
        }
        if ($request->documentos) {
            for ($i=0; $i < count($request->documentos); $i++) {
                $afiliado = new FacturaHospitalItem();
                $afiliado->factura_hospital_id = $factura->id;
                $afiliado->documento = $request->documentos[$i];
                $afiliado->apellido_nombre = $request->nombres[$i];
                $afiliado->monto = $request->montos[$i];
                $afiliado->exist_sss = $request->exist_sss[$i] == 'true' ? true : false;
                $afiliado->fecha_prestacion = $request->fecha_prestacion[$i];
                if (isset($request->fileSss[$i])) {
                    $newFile = new FacturaHospitalArchivos();
                    $newFile->factura_hospital_id = $factura->id;
                    $newFile->name = $afiliado->documento.'_verificacion_sss_'.$request->fileSss[$i]->getClientOriginalName();
                    $newFile->path = $request->fileSss[$i]->store("facturaHospital");
                    $newFile->save();
                }
                $afiliado->save();
            }
        }
        

        if ($request->archivos) {
            $items = FacturaHospitalArchivos::where('factura_hospital_id','=',$request->id)->get();
            foreach ($items as $key => $item) {
                $item->delete();
            }
            for ($i=0; $i < count($request->archivos); $i++) { 
                $newFile = new FacturaHospitalArchivos();
                $newFile->factura_hospital_id = $factura->id;
                $newFile->name = $request->archivos[$i]->getClientOriginalName();
                $newFile->path = $request->archivos[$i]->store("facturaHospital");
                $newFile->save();
            }
        }

        $messageBag->add('success', 'Factura cargada con exito!');
        return back();
        
    }

    public function panel(Request $request) {

        //dd($request->all());

        $facturas = [];
        $type = '';

        if ($request->type == 'busqueda' || $request->type == 'resultado') {
            $type = $request->type;

            if ($request->id) {
                $facturas = FacturaHospital::where('factura_hospital.id','=',$request->id);
            } else {
                $facturas = FacturaHospital::query();
            }
            $facturas = $facturas->leftJoin('institucion','institucion.id','=','factura_hospital.institucion_id');
            $facturas = $facturas->leftJoin('hospital','hospital.id','=','factura_hospital.hospital_id');

            $facturas = $facturas->select(
                'factura_hospital.id',
                'factura_hospital.fecha_recepcion',
                'factura_hospital.fecha_vencimiento',
                'factura_hospital.numero_factura',
                'factura_hospital.monto_total',
                'institucion.razon_social',
                'institucion.cuit',
                'hospital.nombre_hospital'
            );

            if ($request->institucion) {
                $facturas = $facturas->where(function($query) use($request) {
                    $query->where('institucion.razon_social','like','%'.$request->institucion.'%');
                    $query->orWhere('institucion.cuit','like','%'.$request->institucion.'%');
                });
            }

            if ($request->hospital) {
                $facturas = $facturas->where('hospital.nombre_hospital','like','%'.$request->hospital.'%');
            }

            if ($request->numero_factura) {
                $facturas = $facturas->where('factura_hospital.numero_factura','like','%'.$request->numero_factura.'%');
            }

            if ($request->fecha_recepcion) {
                $facturas = $facturas->where('factura_hospital.fecha_recepcion','like','%'.$request->fecha_recepcion.'%');
            }

            if ($request->fecha_vencimiento) {
                $facturas = $facturas->where('factura_hospital.fecha_vencimiento','like','%'.$request->fecha_vencimiento.'%');
            }

            if ($request->id) {
                $facturas = $facturas->first()->toArray();
            } else {
                $facturas = $facturas->get()->toArray();

                foreach ($facturas as $key => $factura) {
                    $facturas[$key]['archivos'] = FacturaHospitalArchivos::
                        select('name','id')
                        ->where('factura_hospital_id','=',$factura['id'])
                        ->get()
                        ->toArray();
                }
            }

            if ($request->id) {            
                
                $facturas['items'] = FacturaHospitalItem::
                    where('factura_hospital_id','=',$facturas['id'])
                    ->select(
                        'factura_hospital_id',
                        'exist_sss',
                        'documento',
                        'apellido_nombre',
                        'monto',
                        'exist_sss')
                    ->get()
                    ->toArray();

                $facturas['archivos'] = FacturaHospitalArchivos::
                    where('factura_hospital_id','=',$facturas['id'])
                    ->get()
                    ->toArray();
            }
        }

        //dd($facturas);
        $viewData = [
            'instituciones' => Institucion::all(),
            'hospitales' => Hospital::all(),
            'facturas' => $facturas,
            'type' => $type
        ];

        return view('App.FacturaHospital.panel', ['viewData' => $viewData]);
    }

    public function openFile(Request $request) {
        $item = FacturaHospitalArchivos::find($request->id);
        return response()->download(storage_path("app/".$item->path), $item->name);
    }
}
