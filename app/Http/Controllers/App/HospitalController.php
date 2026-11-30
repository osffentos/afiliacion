<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;

use App\Models\Hospital;
use App\Models\Institucion;

class HospitalController extends Controller
{
    public function listadoInstitucion(Request $request)
    {

        try {
            
            $instituciones = Institucion::leftJoin('codigo_postal', 'codigo_postal.id', '=', 'institucion.id_localidad')
                ->leftJoin('provincia', 'provincia.codigo', '=', 'institucion.provincia_codigo')
                ->select(
                    'institucion.*',
                    'codigo_postal.localidad',
                    'provincia.descripcion as provincia'
                )
                ->orderBy('razon_social')
                ->get();

            $viewData = [
                'instituciones' => $instituciones,
            ];

            return view('App.Hospital.listadoInstitucion', ['viewData' => $viewData]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function createInstitucion(Request $request)
    {

        $instituciones = Institucion::leftJoin('codigo_postal', 'codigo_postal.id', '=', 'institucion.id_localidad')
            ->leftJoin('provincia', 'provincia.codigo', '=', 'institucion.provincia_codigo')
            ->select(
                'institucion.*',
                'codigo_postal.localidad',
                'provincia.descripcion as provincia'
            )
            ->orderBy('razon_social')
            ->get();

        $institucion = null;
        $hospitales = null;
        if ($request->editarInstitucion) {
            $institucion = \App\Models\Institucion::leftJoin('codigo_postal', 'codigo_postal.id', '=', 'institucion.id_localidad')
                ->select('institucion.*', 'codigo_postal.localidad')
                ->where('institucion.id', '=', $request->editarInstitucion)
                ->first();

            $hospitales = \App\Models\Hospital::
                leftJoin('codigo_postal', 'codigo_postal.id', '=', 'hospital.id_localidad')
                ->leftJoin('provincia', 'provincia.codigo', '=', 'hospital.provincia_codigo')
                ->select(
                    'hospital.*',
                    'codigo_postal.localidad',
                    'provincia.descripcion as provincia'
                )
                ->where('institucion_id', '=', $institucion->id)
                ->get();
        }

        $viewData = [
            'instituciones' => $instituciones,
            'hospitales' => $hospitales,
            'provincias' => \App\Models\Provincia::all(),
            'localidades' => \App\Models\CodigoPostal::all(),
            'rubros' => \App\Models\InstitucionRubro::all(),
            'institucion' => $institucion,
            'hospitales' => $hospitales,
            'createHospital' => $request->createHospital ? true : false
        ];

        return view('App.Hospital.createInstitucion', ['viewData' => $viewData]);
    }

    public function hospitalCreate(Request $request)
    {

        try {

            $institucion = null;
            $item = null;

            if ($request->hospital) {                

                $item = \App\Models\Hospital::leftJoin('codigo_postal', 'codigo_postal.id', '=', 'hospital.id_localidad')
                    ->select('hospital.*', 'codigo_postal.localidad')
                    ->where('hospital.id', '=', $request->hospital)
                    ->first();

                $institucion = \App\Models\Institucion::leftJoin('codigo_postal', 'codigo_postal.id', '=', 'institucion.id_localidad')
                    ->select('institucion.*', 'codigo_postal.localidad')
                    ->where('institucion.id', '=', $item->institucion_id)
                    ->first();

                //dd($item);
            }

            $viewData = [
                'item' => $item,
                'provincias' => \App\Models\Provincia::all(),
                'localidades' => \App\Models\CodigoPostal::all(),
                'rubros' => \App\Models\InstitucionRubro::all(),
                'institucion' => $institucion,
            ];

            return view('App.Hospital.createHospital', ['viewData' => $viewData]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function storeUpdateHospital(Request $request)
    {

        try {
            // Create a new MessageBag instance flashed to the session.
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);

            $item = null;

            

            if ($request->id) {
                $item = Hospital::find($request->id);
                $messageBag->add('success', 'Hospital actualizado con extio.');
            } else {
                $item = new Hospital();
                $item->institucion_id = $request->institucion_id;
                $messageBag->add('success', 'Hospital creado con extio.');
            }


            $item->nombre_hospital = $request->nombre_hospital;

            $item->id_localidad = $request->id_localidad;
            $item->provincia_codigo = $request->provincia_codigo;

            $item->contacto_nombre = $request->contacto_nombre;
            $item->whatsapp = $request->whatsapp;
            $item->email = $request->email;

            $item->save();

            return redirect()->route('factura-hospital.create-factura');
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function storeUpdateInstitucion(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = null;

        if ($request->id) {
            $item = Institucion::find($request->id);
            $messageBag->add('success', 'Emisor actualizado con extio.');
        } else {
            $item = new Institucion();
            $messageBag->add('success', 'Emisor creado con extio.');
        }

        $item->cuit = $request->cuit;
        $item->razon_social = $request->razon_social;
        $item->email = $request->email;
        $item->contacto_nombre = $request->contacto_nombre;
        $item->whatsapp = $request->whatsapp;
        $item->id_institucion_rubro = $request->id_institucion_rubro;
        $item->id_localidad = $request->id_localidad;
        $item->provincia_codigo = $request->provincia_codigo;
        $item->cbu = $request->cbu ? $request->cbu : $item->cbu;
        $item->alias = $request->alias ? $request->alias : $item->alias;
        $item->save();

        return redirect()->route('factura-hospital.create-factura', ['idInstitucion' => $item->id]);
        //return redirect()->route('hospital.listado-institucion');
    }
}
