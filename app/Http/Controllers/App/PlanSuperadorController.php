<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\AfiliadoPlan;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use App\Models\PlanSuperador;

class PlanSuperadorController extends Controller
{
    /**
     * Listado
     */
    public function index(Request $request)
    {
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        session()->flash('messageBag', $messageBag);

        $planes = PlanSuperador::orderBy('descripcion')->get();

        return view('App.PlanSuperador.index', [
            'planes' => $planes
        ]);
    }

    /**
     * Alta / Edición
     * Puede recibir ID
     */
    public function create(Request $request, $id = null)
    {
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        session()->flash('messageBag', $messageBag);

        $plan = null;

        if ($id) {
            $plan = PlanSuperador::findOrFail($id);
        }

        return view('App.PlanSuperador.form', [
            'plan' => $plan
        ]);
    }

    /**
     * Guarda alta o actualización
     */
    public function updateStore(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'id' => 'nullable|integer|exists:plan_superador,id'
        ]);

        $messageBag = new MessageBag;

        if ($request->id) {
            $plan = PlanSuperador::findOrFail($request->id);
        } else {
            $plan = new PlanSuperador;
        }

        $plan->descripcion = $request->descripcion;
        $plan->save();

        $messageBag->add('success', 'Plan guardado correctamente');
        session()->flash('messageBag', $messageBag);

        return redirect()->route('plan-superador.index');
    }

    public function afiliadoUpdatePlan(Request $request)
    {
        $afiliadoPlan = null;
        if ($request->id_afiliado_plan) {
            $afiliadoPlan = AfiliadoPlan::find($request->id_afiliado_plan);
        }
        $afiliado = Afiliado::findOrFail($request->id_afiliado);

        return view('App.Cuit.createAfiliadoPlan', [
            'viewData' => [
                'afiliado' => $afiliado,
                'planes'   => PlanSuperador::all(),
                'afiliadoPlan' => $afiliadoPlan
            ]
        ]);
    }

    public function afiliadoStorePlan(Request $request)
    {
        try {
            // Create a new MessageBag instance flashed to the session.
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);

            //dd($request->all());

            $filePath = null;
            if ($request->file('path')) {
                $file = $request->file('path');
                $folder = storage_path('app/afiliadoPlan');
                if (!file_exists($folder)) {
                    mkdir($folder, 0777, true);
                }
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move($folder, $filename);
                $filePath = 'afiliadoPlan/' . $filename;
            }
            

            $afiliado = Afiliado::find($request->id_afiliado);
            $afiliado->id_plan_superador = $request->id_plan_superador;
            $afiliado->save();

            if ($request->id) {
                $item = AfiliadoPlan::find($request->id);
            } else {
                $item = new AfiliadoPlan();
            }

            $item->id_afiliado = $request->id_afiliado;
            $item->id_plan_superador = $request->id_plan_superador;
            $item->fecha_inicio = $request->fecha_inicio;
            $item->fecha_final = $request->fecha_fin;
            if ($filePath) {
                $item->path = $filePath;
            }
            $item->save();

            $messageBag->add('success', 'Plan guardado con éxito');

            return redirect()->route('afiliado.show', ['afiliado_id' => $request->id_afiliado]);
        } catch (\Throwable $e) {
            throw $e;
        }
    }
}
