<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\AfiliadoPlan;
use App\Models\Cuit;
use App\Models\Empresa;
use App\Models\Filial;
use App\Models\PlanSuperador;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Storage;

class CuitController extends Controller
{

    /**
     * Listado de CUITs
     */
    public function index()
    {
        $cuits = Cuit::
            leftJoin('plan_superador','plan_superador.id','=','cuit.id_plan_superador')
            ->select(
                'cuit.*',
                'plan_superador.descripcion as plan_descripcion'
            )
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $viewData = [
            'cuits' => $cuits
        ];

        return view('App.Cuit.index', ['viewData' => $viewData]);
    }

    public function createSearch(Request $request)
    {

        $empresa = Empresa::where('cuit', '=', $request->cuit)->first();

        $viewData = [
            'filiales' => Filial::all(),
            'empresa' => $empresa
        ];

        return view('App.Cuit.create-search', ['viewData' => $viewData]);
    }

    public function create(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $cuit = null;
        $empresa = null;
        if ($request->cuit) {
            $empresa = Empresa::where('cuit', '=', $request->cuit)->first();
            if (!$empresa) {
                $messageBag->add('danger', 'No exsite una empresa con CUIT' . $request->cuit . ' en la base de datos');
                return back();
            }
        } else {
            $cuit = Cuit::find($request->idCuit);
        }

        $afiliados = Afiliado::
            leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
            ->select(
                'afiliado.id',
                'afiliado.cuil',
                'afiliado.apellido_nombre',
                'grupo.codigo as grupo_codigo',
                'grupo.descripcion as grupo_descripcion',

            )
            ->where('afiliado.grupo_code', '=', '01')
            ->where('activo', '=', true)
            ->where('cuit_empleador', '=', $empresa ? $empresa->cuit : $cuit->cuit)
            ->where('tipo_parentesco_code','=','00')
            ->orderBy('afiliado.apellido_nombre')
            ->get();

        foreach ($afiliados as $afiliado) {
            //$afiliado->id_plan_superador = $request->id_plan_superador;
            //$afiliado->save();

            $afiliadoPlan = AfiliadoPlan::where('id_afiliado','=',$afiliado['id'])
                ->where('fecha_final','=',null)
                ->first();

            if ($afiliadoPlan) {
                //dd($afiliadoPlan);
                $afiliado->plan_superador = PlanSuperador::find($afiliadoPlan['id_plan_superador']);
                //dd($afiliado->plan_superador);
            } else if ($cuit) {
                $afiliado->plan_superador = PlanSuperador::find($cuit->id_plan_superador);
            }
            
        }

        $viewData = [
            'filiales' => Filial::all(),
            'empresa' => $empresa,
            'cuit' => $cuit,
            'afiliados' => $afiliados,
            'plan_superador' => PlanSuperador::all(),
            'function' => 'create'
        ];

        return view('App.Cuit.create', ['viewData' => $viewData]);
    }

    public function updateStore(Request $request, $id = null)
    {
        $validated = $request->validate([
            'id_plan_superador' => 'required|exists:plan_superador,id',
            'razon_social'      => 'required|string|max:255',
            'fecha_inicio'      => 'required|date',
            'fecha_baja'        => 'nullable|date',
        ]);

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        //dd($request->all());
        //dd($request->plan_superador);

        if ($request->idCuit) {
            $cuit = Cuit::find($request->idCuit);
        } else {
            $cuit = new Cuit();
        }

        Afiliado::where('activo', '=', true)
            ->where('afiliado.grupo_code', '=', '01')
            ->where('cuit_empleador', '=', $request->cuit)
            ->update(['id_plan_superador' => $request->id_plan_superador]);

        $cuit->id_plan_superador = $request->id_plan_superador;
        $cuit->cuit = $request->cuit;
        $cuit->razon_social = $request->razon_social;
        $cuit->fecha_inicio = $request->fecha_inicio;
        $cuit->fecha_baja = $request->fecha_baja;
        $cuit->plan_superador = $request->plan_superador ? true : false;
        $cuit->save();

        $messageBag->add('success', 'Cuit guardado con éxito');

        return redirect()->route('cuit.index');
    }

}
