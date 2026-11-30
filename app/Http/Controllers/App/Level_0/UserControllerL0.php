<?php

namespace App\Http\Controllers\App\Level_0;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use App\Helpers\Roles;
use App\Models\Filial;
use App\Models\Provincia;

class UserControllerL0 extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::paginate(10);

        for ($index=0; $index < count($users); $index++) { 
            $DBFilial = Filial::where('codigo','=',$users[$index]['filial'])->first();
            $users[$index]['filial'] = $DBFilial['descripcion'];
        }

        $viewData = [
            'users' => $users,
            'roles' => Roles::$data,
            'provincias' => Provincia::all(),
        ];

        return view('App.Level_0.User.index', ['viewData' => $viewData]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $viewData = [
            'roles' => Roles::$data,
            'filiales' => Filial::all(),
            'action' => 'create',
            'provincias' => Provincia::all(),
        ];
        return view('App.Level_0.User.create-edit', ['viewData' => $viewData]);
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
            'item' => User::find($id),
            'roles' => Roles::$data,
            'filiales' => Filial::all(),
            'provincias' => Provincia::all(),
            'action' => 'edit',
        ];
        return view('App.Level_0.User.create-edit', ['viewData' => $viewData]);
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
        //
    }

    public function storeOrUpdate(Request $request, $id = 0) {
        
        $user = $id ? User::find($id) : new User();
        
        if ($request->password) $user->password = \Hash::make($request->password);
        
        $user->email = $request->email;
        $user->name = $request->name;
        $user->role = $request->role;
        $user->telefono = $request->telefono;
        $user->direccion = $request->direccion;
        $user->localidad = $request->localidad;
        $user->provincia_code = $request->provincia_code;
        $user->filial = $request->filial;
        $user->save();

        return redirect()->route('manage-user.index');
    }

    public function validateData(Request $request, $id = 0) {
        $editing = ($id > 0);
        $request->validate([
            'email' => 'required' . (!$editing ? '|unique:users' : ''),
            'name' => 'required',
            'filial' => 'required',
            'password' => (!$editing ? 'required' : ''),
        ],
        [
            'required' => 'El campo :attribute es requerido.',
            'unique' => 'El campo :attribute ya existe en la base de datos.',
        ]);
    }

    function searchUserByEmail(Request $request) {

        if ($request->nombre) $user = User::where('name','=',$request->nombre)->first();
        if ($request->id) $user = User::find($request->id);
        return $user;
    }
}
