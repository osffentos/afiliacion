<?php

namespace App\Http\Controllers\App\Level_0;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;
use App\Models\Grupo;

class GrupoControllerL0 extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $items = Grupo::paginate(10);

        $viewData = [
            'items' => $items,
        ];

        return view('App.Level_0.Grupo.index', ['viewData' => $viewData]);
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
        return view('App.Level_0.Grupo.create-edit', ['viewData' => $viewData]);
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
            'item' => Grupo::find($id),
            'action' => 'edit',
        ];
        return view('App.Level_0.Grupo.create-edit', ['viewData' => $viewData]);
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
        Grupo::find($id)->delete();
        return redirect()->route('manage-grupo.index');
    }

    public function storeOrUpdate(Request $request, $id = 0) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);
        
        try {
            $item = $id ? Grupo::find($id) : new Grupo();
            
            $item->codigo = $request->codigo;
            $item->descripcion = $request->descripcion;
            //$item->porcentaje = $request->porcentaje;
            $item->save();
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1451) {
                $messageBag->add('danger', 'No puede cambiar el codigo, hay registros que hacen referencia a el.');
            }
        }

        $viewData = [
            'action' => 'create',
            'grupos' => Grupo::all(),
            'codigo_grupo' => $item->codigo
        ];

        return view('App.Level_0.SubGrupo.create-edit', ['viewData' => $viewData]);

        //return redirect()->route('manage-grupo.index');
    }

    public function validateData(Request $request, $id = 0) {
        $editing = ($id > 0);
        $request->validate([
            'codigo' => 'required' . (!$editing ? '|unique:grupo' : ''),
            'descripcion' => 'required',
        ],
        [
            'required' => 'El campo :attribute es requerido.',
            'unique' => 'El campo :attribute ya existe en la base de datos.',
        ]);
    }

    public function remove($id) {

        try {
            // Create a new MessageBag instance flashed to the session.
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);
            
            $item = Grupo::find($id);

            $afiliados = Afiliado::where('tipo_parentesco_code','=','00')->where('grupo_code','=',$item['codigo'])->where('activo','=',true)->get();

            if (count($afiliados)) {
                $messageBag->add('danger', 'No se puede eliminar el grupo ya que posee afiliados activos (' . count($afiliados) . ' titulares)');
                foreach ($afiliados as $key => $value) {
                    $messageBag->add('warning', $value['cuil'] . ' - ' . $value['apellido_nombre']);
                }

                return back();
            } else {
                $item->removed_at = date('Y-m-d');
                $item->save();

                $messageBag->add('success', 'Grupo eliminado exitosamente');

                return back();
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
