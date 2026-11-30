<?php

namespace App\Http\Controllers\App\Level_0;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;
use App\Models\ObraSocial;

class ObraSocialControllerL0 extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $items = ObraSocial::paginate(10);

        $viewData = [
            'items' => $items,
        ];

        return view('App.Level_0.ObraSocial.index', ['viewData' => $viewData]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $viewData = [
            'action' => 'create',
        ];
        return view('App.Level_0.ObraSocial.create-edit', ['viewData' => $viewData]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validateData($request);
        return $this->storeOrUpdate($request);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $viewData = [
            'item' => ObraSocial::find($id),
            'action' => 'edit',
        ];
        return view('App.Level_0.ObraSocial.create-edit', ['viewData' => $viewData]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validateData($request, $id);
        return $this->storeOrUpdate($request, $id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        ObraSocial::find($id)->delete();
        return redirect()->route('manage-obra-social.index');
    }

    public function storeOrUpdate(Request $request, $id = 0) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);
        
        try {
            $item = $id ? ObraSocial::find($id) : new ObraSocial();
            
            $item->codigo = $request->codigo;
            $item->descripcion = $request->descripcion;
            $item->domicilio = $request->domicilio;
            $item->localidad = $request->localidad;
            $item->telefono = $request->telefono;
            $item->save();
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1451) {
                $messageBag->add('danger', 'No puede cambiar el codigo, hay registros que hacen referencia a el.');
            }
        }

        return redirect()->route('manage-obra-social.index');
    }

    public function validateData(Request $request, $id = 0) {
        $editing = ($id > 0);
        $request->validate([
            'codigo' => 'required' . (!$editing ? '|unique:obra_social' : ''),
            'descripcion' => 'required',
        ],
        [
            'required' => 'El campo :attribute es requerido.',
            'unique' => 'El campo :attribute ya existe en la base de datos.',
        ]);
    }
}
