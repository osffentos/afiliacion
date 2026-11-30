<?php

namespace App\Http\Controllers\App\Level_0;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;

use App\Models\Grupo;
use App\Models\SubGrupo;

class SubGrupoControllerL0 extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $items = SubGrupo::paginate(10);

        $viewData = [
            'items' => $items,
            'grupos' => Grupo::all(),
        ];

        return view('App.Level_0.SubGrupo.index', ['viewData' => $viewData]);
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
            'grupos' => Grupo::all(),
        ];
        return view('App.Level_0.SubGrupo.create-edit', ['viewData' => $viewData]);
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
            'item' => SubGrupo::find($id),
            'action' => 'edit',
            'grupos' => Grupo::all(),
        ];
        return view('App.Level_0.SubGrupo.create-edit', ['viewData' => $viewData]);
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
        SubGrupo::find($id)->delete();
        return redirect()->route('manage-sub-grupo.index');
    }

    public function storeOrUpdate(Request $request, $id = 0) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);
        
        try {
            $item = $id ? SubGrupo::find($id) : new SubGrupo();
            
            $item->codigo = $request->codigo;
            $item->descripcion = $request->descripcion;
            //$item->porcentaje = $request->porcentaje;
            $item->grupo_code = $request->grupo_code;
            $item->save();
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1451) {
                $messageBag->add('danger', 'No puede cambiar el codigo, hay registros que hacen referencia a el.');
            } else {
                dd($e);
            }
        }

        return redirect()->route('manage-sub-grupo.index');
    }

    public function validateData(Request $request, $id = 0) {
        $editing = ($id > 0);
        $request->validate([
            'codigo' => 'required' . (!$editing ? '|unique:sub_grupo' : ''),
            'descripcion' => 'required',
        ],
        [
            'required' => 'El campo :attribute es requerido.',
            'unique' => 'El campo :attribute ya existe en la base de datos.',
        ]);
    }
}
