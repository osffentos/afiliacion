<?php

namespace App\Http\Controllers\App;

use App\Exports\EstadisticaLocalidad\ExcelEstadisticaLocalidad;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\MessageBag;

use App\Models\Afiliado;
use App\Models\Provincia;
use App\Models\Filial;
use App\Models\Grupo;
use Illuminate\Support\Facades\Log;

class EstadisticasController extends Controller
{

    public function grupoFilialIndex()
    {

        $filial = Filial::select('codigo', 'descripcion')->where('codigo', '!=', '99')->orderBy('codigo', 'asc')->get()->toArray();
        array_unshift($filial, ['codigo' => 'all', 'descripcion' => 'Todas']);
        $grupo = Grupo::select('codigo', 'descripcion')->where('codigo', '!=', '99')->orderBy('codigo', 'asc')->get()->toArray();
        array_unshift($grupo, ['codigo' => 'all_grupo', 'descripcion' => 'Todos por Grupo']);
        array_unshift($grupo, ['codigo' => 'all', 'descripcion' => 'Todos por Localidad']);
        array_push($grupo, ['codigo' => 'detalle_grupo', 'descripcion' => 'Con detalle Grupo']);

        $viewData = [
            'filial' => $filial,
            'grupo' => $grupo
        ];

        return view('App.Estadisticas.grupo_filial', ['viewData' => $viewData]);
    }

    public function grupoFilialPost(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        if (!$request->grupo || !$request->filial) {
            $messageBag->add('warning', 'Debe seleccionar al menos una Filial y un Grupo');
            return back();
        }

        $titulares = Afiliado::where('activo', '=', true)
            ->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id')
            ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
            ->leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
            ->where('afiliado.tipo_parentesco_code', '=', '00');
        $integrantes = Afiliado::where('activo', '=', true)
            ->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id')
            ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
            ->leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
            ->where('afiliado.tipo_parentesco_code', '!=', '00');

        if ($request->filial[0] != 'all') {
            $titulares = $titulares->where(function ($query) use ($request) {
                $query->where('afiliado.filial_code', '=', $request->filial[0]);
                for ($i = 1; $i < count($request->filial); $i++) {
                    $query->orWhere('afiliado.filial_code', '=', $request->filial[$i]);
                }
            });
        }
        if ($request->filial[0] != 'all') {
            $integrantes = $integrantes->where(function ($query) use ($request) {
                $query->where('afiliado.filial_code', '=', $request->filial[0]);
                for ($i = 1; $i < count($request->filial); $i++) {
                    $query->orWhere('afiliado.filial_code', '=', $request->filial[$i]);
                }
            });
        }
        if ($request->grupo[0] != 'all' && $request->grupo[0] != 'all_grupo') {
            $titulares = $titulares->where(function ($query) use ($request) {
                $query->where('afiliado.grupo_code', '=', $request->grupo[0]);
                for ($i = 1; $i < count($request->grupo); $i++) {
                    $query->orWhere('afiliado.grupo_code', '=', $request->grupo[$i]);
                }
            });
        }
        if ($request->grupo[0] != 'all' && $request->grupo[0] != 'all_grupo') {
            $integrantes = $integrantes->where(function ($query) use ($request) {
                $query->where('afiliado.grupo_code', '=', $request->grupo[0]);
                for ($i = 1; $i < count($request->grupo); $i++) {
                    $query->orWhere('afiliado.grupo_code', '=', $request->grupo[$i]);
                }
            });
        }

        if ($request->grupo[0] == 'all_grupo' || $request->grupo[count($request->grupo) - 1] == 'detalle_grupo') {
            $titulares = $titulares->select(
                'filial.codigo as filial_codigo',
                'filial.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                'grupo.descripcion as grupo',
                DB::raw("count(afiliado.id) as total")
            )
                ->groupBy(['afiliado.filial_code', 'afiliado.grupo_code', 'afiliado.localidad_id']);
            $integrantes = $integrantes->select(
                'filial.codigo as filial_codigo',
                'filial.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                'grupo.descripcion as grupo',
                DB::raw("count(afiliado.id) as total")
            )
                ->groupBy(['afiliado.filial_code', 'afiliado.grupo_code', 'afiliado.localidad_id']);
        } else {
            $titulares = $titulares->select(
                'filial.codigo as filial_codigo',
                'filial.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                DB::raw("count(afiliado.id) as total")
            )
                ->groupBy(['afiliado.filial_code', 'afiliado.grupo_code', 'afiliado.localidad_id']);
            $integrantes = $integrantes->select(
                'filial.codigo as filial_codigo',
                'filial.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                DB::raw("count(afiliado.id) as total")
            )
                ->groupBy(['afiliado.filial_code', 'afiliado.localidad_id']);
        }

        $titulares = $titulares->orderBy('filial_codigo')->orderBy('codigo_postal.localidad')->get()->toArray();
        $integrantes = $integrantes->orderBy('filial_codigo')->orderBy('codigo_postal.localidad')->get()->toArray();

        $result = [];

        if ($request->grupo[0] == 'all_grupo' || $request->grupo[count($request->grupo) - 1] == 'detalle_grupo') {
            foreach ($titulares as $key => $value) {
                $filial = $value['group'];
                $localidad = $value['localidad'];
                $grupo = $value['grupo'];
                if (!isset($result[$filial])) {
                    $result[$filial] = [];
                }
                if (!isset($result[$filial][$localidad])) {
                    $result[$filial][$localidad] = [];
                }
                if (!isset($result[$filial][$localidad][$grupo])) {
                    $result[$filial][$localidad][$grupo] = [
                        'titulares' => 0,
                        'integrantes' => 0,
                        'codigo' => $value['codigo']
                    ];
                }
                $result[$filial][$localidad][$grupo]['titulares'] += $value['total'];
            }
            foreach ($integrantes as $key => $value) {
                $localidad = $value['localidad'];
                $filial = $value['group'];
                $grupo = $value['grupo'];
                if (!isset($result[$filial])) {
                    $result[$filial] = [];
                }
                if (!isset($result[$filial][$localidad])) {
                    $result[$filial][$localidad] = [];
                }
                if (!isset($result[$filial][$localidad][$grupo])) {
                    $result[$filial][$localidad][$grupo] = [
                        'titulares' => 0,
                        'integrantes' => 0,
                        'codigo' => $value['codigo']
                    ];
                }
                $result[$filial][$localidad][$grupo]['integrantes'] += $value['total'];
            }
        } else {
            foreach ($titulares as $key => $value) {
                $filial = $value['group'];
                $localidad = $value['localidad'];
                if (!isset($result[$filial])) {
                    $result[$filial] = [];
                }
                if (!isset($result[$filial][$localidad])) {
                    $result[$filial][$localidad] = [
                        'titulares' => 0,
                        'integrantes' => 0,
                        'codigo' => $value['codigo']
                    ];
                }
                if (!str_contains($result[$filial][$localidad]['codigo'], $value['codigo'])) {
                    $result[$filial][$localidad]['codigo'] = $result[$filial][$localidad]['codigo'] . ' - ' . $value['codigo'];
                }
                $result[$filial][$localidad]['titulares'] += $value['total'];
            }
            foreach ($integrantes as $key => $value) {
                $localidad = $value['localidad'];
                $filial = $value['group'];
                if (!isset($result[$filial])) {
                    $result[$filial] = [];
                }
                if (!isset($result[$filial][$localidad])) {
                    $result[$filial][$localidad] = [
                        'titulares' => 0,
                        'integrantes' => 0,
                        'codigo' => $value['codigo']
                    ];
                }
                if (!str_contains($result[$filial][$localidad]['codigo'], $value['codigo'])) {
                    $result[$filial][$localidad]['codigo'] = $result[$filial][$localidad]['codigo'] . ' - ' . $value['codigo'];
                }
                $result[$filial][$localidad]['integrantes'] += $value['total'];
            }
        }

        $title = "Filial";
        //dd($result);

        if ($request->submit == 'pdf') {
            return \Barryvdh\DomPDF\Facade::loadView('App.Estadisticas.provincia_grupo_pdf', ['items' => $result, 'title' => $title, 'all_grupo' => ($request->grupo[0] == 'all_grupo' || $request->grupo[count($request->grupo) - 1] == 'detalle_grupo')])
                ->stream('Localidades.pdf');
        } else {
            return (new ExcelEstadisticaLocalidad($result, ($request->grupo[0] == 'all_grupo' || $request->grupo[count($request->grupo) - 1] == 'detalle_grupo')))->download('estadistica_filiales' . date('Y_m_d') . '.xlsx');
        }
    }

    public function grupoProvinciaIndex()
    {

        $provincia = Provincia::select('codigo', 'descripcion')
            ->where('codigo', '!=', '99')
            ->where('codigo', '!=', '25')
            ->orderBy('codigo', 'asc')
            ->get()
            ->toArray();
        array_unshift($provincia, ['codigo' => 'all', 'descripcion' => 'Todas']);
        $grupo = Grupo::select('codigo', 'descripcion')->where('codigo', '!=', '99')->orderBy('codigo', 'asc')->get()->toArray();
        array_unshift($grupo, ['codigo' => 'all_grupo', 'descripcion' => 'Todos por Grupo']);
        array_unshift($grupo, ['codigo' => 'all', 'descripcion' => 'Todos por Localidad']);
        array_push($grupo, ['codigo' => 'detalle_grupo', 'descripcion' => 'Con detalle Grupo']);

        $viewData = [
            'provincia' => $provincia,
            'grupo' => $grupo
        ];

        return view('App.Estadisticas.grupo_provincia', ['viewData' => $viewData]);
    }

    public function grupoProvinciaPost(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        if (!$request->grupo || !$request->provincia || (count($request->grupo) == 1 && $request->grupo[0] == 'detalle_grupo')) {
            $messageBag->add('warning', 'Debe seleccionar al menos una Provincia y un Grupo');
            return back();
        }

        $titulares = Afiliado::leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id')
            ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
            ->leftJoin('provincia', 'provincia.codigo', '=', 'codigo_postal.provincia_codigo')
            ->where('afiliado.activo', '=', true)
            ->where('afiliado.tipo_parentesco_code', '=', '00');
        $integrantes = Afiliado::leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id')
            ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
            ->leftJoin('provincia', 'provincia.codigo', '=', 'codigo_postal.provincia_codigo')
            ->where('afiliado.activo', '=', true)
            ->where('afiliado.tipo_parentesco_code', '!=', '00');

        if ($request->provincia[0] != 'all') {
            $titulares = $titulares->where(function ($query) use ($request) {
                $query->where('afiliado.provincia_code', '=', $request->provincia[0]);
                for ($i = 1; $i < count($request->provincia); $i++) {
                    $query->orWhere('afiliado.provincia_code', '=', $request->provincia[$i]);
                }
            });
        }
        if ($request->provincia[0] != 'all') {
            $integrantes = $integrantes->where(function ($query) use ($request) {
                $query->where('afiliado.provincia_code', '=', $request->provincia[0]);
                for ($i = 1; $i < count($request->provincia); $i++) {
                    $query->orWhere('afiliado.provincia_code', '=', $request->provincia[$i]);
                }
            });
        }
        if ($request->grupo[0] != 'all' && $request->grupo[0] != 'all_grupo') {
            $titulares = $titulares->where(function ($query) use ($request) {
                $query->where('afiliado.grupo_code', '=', $request->grupo[0]);
                for ($i = 1; $i < count($request->grupo); $i++) {
                    $query->orWhere('afiliado.grupo_code', '=', $request->grupo[$i]);
                }
            });
        }
        if ($request->grupo[0] != 'all' && $request->grupo[0] != 'all_grupo') {
            $integrantes = $integrantes->where(function ($query) use ($request) {
                $query->where('afiliado.grupo_code', '=', $request->grupo[0]);
                for ($i = 1; $i < count($request->grupo); $i++) {
                    $query->orWhere('afiliado.grupo_code', '=', $request->grupo[$i]);
                }
            });
        }

        if ($request->grupo[0] == 'all_grupo' || $request->grupo[count($request->grupo) - 1] == 'detalle_grupo') {
            $titulares = $titulares->select(
                'provincia.codigo as provincia_codigo',
                'provincia.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                'grupo.descripcion as grupo',
                DB::raw("count(*) as total")
            )
                ->groupBy(['codigo_postal.provincia_codigo', 'afiliado.grupo_code', 'afiliado.localidad_id']);
            $integrantes = $integrantes->select(
                'provincia.codigo as provincia_codigo',
                'provincia.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                'grupo.descripcion as grupo',
                DB::raw("count(*) as total")
            )
                ->groupBy(['codigo_postal.provincia_codigo', 'afiliado.grupo_code', 'afiliado.localidad_id']);
        } else {
            $titulares = $titulares->select(
                'provincia.codigo as provincia_codigo',
                'provincia.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                DB::raw("count(*) as total")
            )
                ->groupBy(['codigo_postal.provincia_codigo', 'afiliado.localidad_id']);
            $integrantes = $integrantes->select(
                'provincia.codigo as provincia_codigo',
                'provincia.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                DB::raw("count(*) as total")
            )
                ->groupBy(['codigo_postal.provincia_codigo', 'afiliado.localidad_id']);
        }


        $titulares = $titulares->orderBy('provincia_codigo')->orderBy('codigo_postal.localidad')->get()->toArray();
        $integrantes = $integrantes->orderBy('provincia_codigo')->orderBy('codigo_postal.localidad')->get()->toArray();

        $result = [];

        if ($request->grupo[0] == 'all_grupo' || $request->grupo[count($request->grupo) - 1] == 'detalle_grupo') {
            foreach ($titulares as $key => $value) {
                //$localidad = isset($value['provincia']) ? $value['provincia'] . ' - ' . $value['localidad'] : $value['localidad'];
                $provincia = $value['group'];
                $localidad = $value['localidad'];
                $grupo = $value['grupo'];
                if (!isset($result[$provincia])) {
                    $result[$provincia] = [];
                }
                if (!isset($result[$provincia][$localidad])) {
                    $result[$provincia][$localidad] = [];
                }
                if (!isset($result[$provincia][$localidad][$grupo])) {
                    $result[$provincia][$localidad][$grupo] = [
                        'titulares' => 0,
                        'integrantes' => 0,
                        'codigo' => $value['codigo']
                    ];
                }
                if (!str_contains($result[$provincia][$localidad][$grupo]['codigo'], $value['codigo'])) {
                    $result[$provincia][$localidad][$grupo]['codigo'] = $result[$provincia][$localidad][$grupo]['codigo'] . ' - ' . $value['codigo'];
                }
                $result[$provincia][$localidad][$grupo]['titulares'] += $value['total'];
            }

            foreach ($integrantes as $key => $value) {
                //$localidad = isset($value['provincia']) ? $value['provincia'] . ' - ' . $value['localidad'] : $value['localidad'];
                $provincia = $value['group'];
                $localidad = $value['localidad'];
                $grupo = $value['grupo'];
                if (!isset($result[$provincia])) {
                    $result[$provincia] = [];
                }
                if (!isset($result[$provincia][$localidad])) {
                    $result[$provincia][$localidad] = [];
                }
                if (!isset($result[$provincia][$localidad][$grupo])) {
                    $result[$provincia][$localidad][$grupo] = [
                        'titulares' => 0,
                        'integrantes' => 0,
                        'codigo' => $value['codigo']
                    ];
                }
                if (!str_contains($result[$provincia][$localidad][$grupo]['codigo'], $value['codigo'])) {
                    $result[$provincia][$localidad][$grupo]['codigo'] = $result[$provincia][$localidad][$grupo]['codigo'] . ' - ' . $value['codigo'];
                }
                $result[$provincia][$localidad][$grupo]['integrantes'] += $value['total'];
            }
        } else {
            foreach ($titulares as $key => $value) {
                //$localidad = isset($value['provincia']) ? $value['provincia'] . ' - ' . $value['localidad'] : $value['localidad'];
                $provincia = $value['group'];
                $localidad = $value['localidad'];
                if (!isset($result[$provincia])) {
                    $result[$provincia] = [];
                }
                if (!isset($result[$provincia][$localidad])) {
                    $result[$provincia][$localidad] = [
                        'titulares' => 0,
                        'integrantes' => 0,
                        'codigo' => $value['codigo']
                    ];
                }
                if (!str_contains($result[$provincia][$localidad]['codigo'], $value['codigo'])) {
                    $result[$provincia][$localidad]['codigo'] = $result[$provincia][$localidad]['codigo'] . ' - ' . $value['codigo'];
                }
                $result[$provincia][$localidad]['titulares'] += $value['total'];
            }

            foreach ($integrantes as $key => $value) {
                //$localidad = isset($value['provincia']) ? $value['provincia'] . ' - ' . $value['localidad'] : $value['localidad'];
                $provincia = $value['group'];
                $localidad = $value['localidad'];
                if (!isset($result[$provincia])) {
                    $result[$provincia] = [];
                }
                if (!isset($result[$provincia][$localidad])) {
                    $result[$provincia][$localidad] = [
                        'titulares' => 0,
                        'integrantes' => 0,
                        'codigo' => $value['codigo']
                    ];
                }
                if (!str_contains($result[$provincia][$localidad]['codigo'], $value['codigo'])) {
                    $result[$provincia][$localidad]['codigo'] = $result[$provincia][$localidad]['codigo'] . ' - ' . $value['codigo'];
                }
                $result[$provincia][$localidad]['integrantes'] += $value['total'];
            }
        }

        $title = "Provincia";

        //array_shift($result);
        //dd($result);

        if ($request->submit == 'pdf') {
            return \Barryvdh\DomPDF\Facade::loadView('App.Estadisticas.provincia_grupo_pdf', ['items' => $result, 'title' => $title, 'all_grupo' => ($request->grupo[0] == 'all_grupo' || $request->grupo[count($request->grupo) - 1] == 'detalle_grupo')])
                ->stream('Localidades.pdf');
        } else {
            return (new ExcelEstadisticaLocalidad($result, ($request->grupo[0] == 'all_grupo' || $request->grupo[count($request->grupo) - 1] == 'detalle_grupo')))->download('estadistica_provincias' . date('Y_m_d') . '.xlsx');
        }
    }

    public function localidadesIndex()
    {

        $provincia = Provincia::select('codigo', 'descripcion')->where('codigo', '!=', '99')->orderBy('codigo', 'asc')->get()->toArray();
        array_unshift($provincia, ['codigo' => 'all', 'descripcion' => 'Todas']);
        $filial = Filial::select('codigo', 'descripcion')->where('codigo', '!=', '99')->orderBy('codigo', 'asc')->get()->toArray();
        array_unshift($filial, ['codigo' => 'all', 'descripcion' => 'Todas']);
        $grupo = Grupo::select('codigo', 'descripcion')->where('codigo', '!=', '99')->orderBy('codigo', 'asc')->get()->toArray();
        array_unshift($grupo, ['codigo' => 'all', 'descripcion' => 'Todos']);

        $viewData = [
            'provincia' => $provincia,
            'filial' => $filial,
            'grupo' => $grupo
        ];

        return view('App.Estadisticas.index', ['viewData' => $viewData]);
    }

    public function localidadesPost(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        if (!$request->grupo && !$request->filial && !$request->provincia) {
            $messageBag->add('warning', 'Debe seleccionar al menos una Provincia, Grupo o Filial');
            return back();
        }

        $titulares = Afiliado::where('activo', '=', true)
            ->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id');
        $integrantes = Afiliado::where('activo', '=', true)
            ->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id');
        $title = "";

        $titulares = $titulares->leftJoin('provincia', 'provincia.codigo', '=', 'codigo_postal.provincia_codigo');
        $integrantes = $integrantes->leftJoin('provincia', 'provincia.codigo', '=', 'codigo_postal.provincia_codigo');

        if ($request->provincia) {

            if ($request->provincia[0] != 'all') {
                $titulares = $titulares->where(function ($query) use ($request) {
                    $query->where('codigo_postal.provincia_codigo', '=', $request->provincia[0]);
                    for ($i = 1; $i < count($request->provincia); $i++) {
                        $query->orWhere('codigo_postal.provincia_codigo', '=', $request->provincia[$i]);
                    }
                });
            }
            if ($request->provincia[0] != 'all') {
                $integrantes = $integrantes->where(function ($query) use ($request) {
                    $query->where('codigo_postal.provincia_codigo', '=', $request->provincia[0]);
                    for ($i = 1; $i < count($request->provincia); $i++) {
                        $query->orWhere('codigo_postal.provincia_codigo', '=', $request->provincia[$i]);
                    }
                });
            }

            $titulares = $titulares->select(
                'provincia.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                DB::raw("count(*) as total")
            )
                ->groupBy(['afiliado.provincia_code', 'afiliado.localidad_id']);
            $integrantes = $integrantes->select(
                'provincia.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                DB::raw("count(*) as total")
            )
                ->groupBy(['afiliado.provincia_code', 'afiliado.localidad_id']);
            $title = 'Provincia';
        }

        if ($request->filial) {

            $titulares = $titulares->leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code');
            $integrantes = $integrantes->leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code');

            if ($request->filial[0] != 'all') {
                $titulares = $titulares->where(function ($query) use ($request) {
                    $query->where('afiliado.filial_code', '=', $request->filial[0]);
                    for ($i = 1; $i < count($request->filial); $i++) {
                        $query->orWhere('afiliado.filial_code', '=', $request->filial[$i]);
                    }
                });
            }
            if ($request->filial[0] != 'all') {
                $integrantes = $integrantes->where(function ($query) use ($request) {
                    $query->where('afiliado.filial_code', '=', $request->filial[0]);
                    for ($i = 1; $i < count($request->filial); $i++) {
                        $query->orWhere('afiliado.filial_code', '=', $request->filial[$i]);
                    }
                });
            }

            $titulares = $titulares->select(
                'provincia.descripcion as provincia',
                'filial.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                DB::raw("count(*) as total")
            )
                ->groupBy(['afiliado.filial_code', 'afiliado.localidad_id'])
                ->orderBy('provincia.descripcion');
            $integrantes = $integrantes->select(
                'provincia.descripcion as provincia',
                'filial.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                DB::raw("count(*) as total")
            )
                ->groupBy(['afiliado.filial_code', 'afiliado.localidad_id'])
                ->orderBy('provincia.descripcion');
            $title = 'Filial';
        }

        if ($request->grupo) {

            $titulares = $titulares->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code');
            $integrantes = $integrantes->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code');

            if ($request->grupo[0] != 'all') {
                $titulares = $titulares->where(function ($query) use ($request) {
                    $query->where('afiliado.grupo_code', '=', $request->grupo[0]);
                    for ($i = 1; $i < count($request->grupo); $i++) {
                        $query->orWhere('afiliado.grupo_code', '=', $request->grupo[$i]);
                    }
                });
            }
            if ($request->grupo[0] != 'all') {
                $integrantes = $integrantes->where(function ($query) use ($request) {
                    $query->where('afiliado.grupo_code', '=', $request->grupo[0]);
                    for ($i = 1; $i < count($request->grupo); $i++) {
                        $query->orWhere('afiliado.grupo_code', '=', $request->grupo[$i]);
                    }
                });
            }

            $titulares = $titulares->select(
                'provincia.descripcion as provincia',
                'grupo.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                DB::raw("count(*) as total")
            )
                ->groupBy(['afiliado.grupo_code', 'afiliado.localidad_id'])
                ->orderBy('provincia.descripcion');
            $integrantes = $integrantes->select(
                'provincia.descripcion as provincia',
                'grupo.descripcion as group',
                'codigo_postal.localidad',
                'codigo_postal.codigo',
                DB::raw("count(*) as total")
            )
                ->orderBy('provincia.descripcion')
                ->groupBy(['afiliado.grupo_code', 'afiliado.localidad_id']);
            $title = 'Grupo';
        }



        $titulares = $titulares->orderBy('codigo_postal.localidad')->where('afiliado.tipo_parentesco_code', '=', '00')->get()->toArray();
        $integrantes = $integrantes->orderBy('codigo_postal.localidad')->where('afiliado.tipo_parentesco_code', '!=', '00')->get()->toArray();

        $result = [];

        foreach ($titulares as $key => $value) {
            $localidad = isset($value['provincia']) ? $value['provincia'] . ' - ' . $value['localidad'] : $value['localidad'];
            if (!isset($result[$value['group']])) {
                $result[$value['group']] = [];
            }
            if (!isset($result[$value['group']][$localidad])) {
                $result[$value['group']][$localidad] = [
                    'titulares' => 0,
                    'integrantes' => 0,
                    'codigo' => $value['codigo']
                ];
            }
            $result[$value['group']][$localidad]['titulares'] += $value['total'];
        }
        foreach ($integrantes as $key => $value) {
            $localidad = isset($value['provincia']) ? $value['provincia'] . ' - ' . $value['localidad'] : $value['localidad'];
            if (!isset($result[$value['group']])) {
                $result[$value['group']] = [];
            }
            if (!isset($result[$value['group']][$localidad])) {
                $result[$value['group']][$localidad] = [
                    'titulares' => 0,
                    'integrantes' => 0,
                    'codigo' => $value['codigo']
                ];
            }
            $result[$value['group']][$localidad]['integrantes'] += $value['total'];
        }

        //dd($result);

        return \Barryvdh\DomPDF\Facade::loadView('App.Estadisticas.localidades_pdf', ['items' => $result, 'title' => $title])
            ->stream('Localidades.pdf');
    }

    public function mensual()
    {

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', -1);

        $lastAltaSistema = Afiliado::leftJoin('alta_baja_afiliado_sistema', 'alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id')
            ->select(DB::raw('MAX(fecha) as last_alta_sistema'), 'afiliado_id')
            ->where('tipo', '=', 'alta')
            ->where('status', '=', 'aprobado')
            ->where('anulado', '=', false)
            ->groupBy('afiliado_id');

        $lastBajaSistema = Afiliado::leftJoin('alta_baja_afiliado_sistema', 'alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id')
            ->select(DB::raw('MAX(fecha) as last_baja_sistema'), 'afiliado_id')
            ->where('tipo', '=', 'baja')
            ->where('status', '=', 'aprobado')
            ->where('anulado', '=', false)
            ->groupBy('afiliado_id');

        $query = Afiliado::leftJoinSub($lastAltaSistema, 'abas1', function ($join) {
                $join->on('abas1.afiliado_id', '=', 'afiliado.id');
            })->leftJoinSub($lastBajaSistema, 'abas2', function ($join) {
                $join->on('abas2.afiliado_id', '=', 'afiliado.id');
            })->leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
            ->select(
                'afiliado.filial_code',
                'filial.descripcion',
                DB::raw("SUM(CASE WHEN tipo_parentesco_code = '00' THEN 1 ELSE 0 END) AS titular"),
                DB::raw("SUM(CASE WHEN tipo_parentesco_code != '00' THEN 1 ELSE 0 END) AS familiar"),
                DB::raw("COUNT(*) AS total")
            )
            ->where('afiliado.activo', '=', true)
            /*
            ->where(function ($query) {
                // LA SUB QUERY NO HACE BIEN NI WHERE NI WHEREDATE
                $query->whereColumn('abas1.last_alta_sistema', '>', 'abas2.last_baja_sistema');
                $query->orWhereNull('abas2.last_baja_sistema');
            })
            */
            //->where('afiliado.filial_code', '=', '14')
            ->groupBy('filial_code')
            ->orderBy('filial_code', 'asc');

        $items = $query->get();

        $totales = [];
        $totales['titular'] = 0;
        $totales['familiar'] = 0;
        $totales['total'] = 0;

        foreach ($items as $key => $value) {
            $totales['titular'] += $value['titular'];
            $totales['familiar'] += $value['familiar'];
            $totales['total'] += $value['total'];
        }

        $viewData = [
            'items' => $items,
            'totales' => $totales
        ];

        return PDF::setOptions(['isPhpEnabled' => true])
            ->loadView('App.Estadisticas.mensual_pdf', ['viewData' => $viewData])
            ->stream('archivo.pdf');
    }

    public function tipoBeneficiario()
    {

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', -1);

        $lastAltaSistema = Afiliado::leftJoin('alta_baja_afiliado_sistema', 'alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id')
            ->select(DB::raw('MAX(fecha) as last_alta_sistema'), 'afiliado_id')
            ->where('tipo', '=', 'alta')
            ->where('status', '=', 'aprobado')
            ->where('anulado', '=', false)
            ->groupBy('afiliado_id');

        $lastBajaSistema = Afiliado::leftJoin('alta_baja_afiliado_sistema', 'alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id')
            ->select(DB::raw('MAX(fecha) as last_baja_sistema'), 'afiliado_id')
            ->where('tipo', '=', 'baja')
            ->where('status', '=', 'aprobado')
            ->where('anulado', '=', false)
            ->groupBy('afiliado_id');

        $items = Afiliado::leftJoinSub($lastAltaSistema, 'abas1', function ($join) {
                $join->on('abas1.afiliado_id', '=', 'afiliado.id');
            })
            ->leftJoinSub($lastBajaSistema, 'abas2', function ($join) {
                $join->on('abas2.afiliado_id', '=', 'afiliado.id');
            })
            ->leftJoin('tipo_beneficiario', 'tipo_beneficiario.codigo', '=', 'afiliado.tipo_beneficiario_code')
            ->select(
                'tipo_beneficiario.descripcion',
                DB::raw("SUM(CASE WHEN tipo_parentesco_code = '00' THEN 1 ELSE 0 END) AS titular"),
                DB::raw("SUM(CASE WHEN tipo_parentesco_code != '00' THEN 1 ELSE 0 END) AS familiar"),
                DB::raw("COUNT(*) AS total")
            )
            ->where('afiliado.activo', '=', true)
            /*
            ->where(function ($query) {
                $query->where('abas1.last_alta_sistema', '>', 'abas2.last_baja_sistema');
                $query->orWhere('abas2.last_baja_sistema', '=', null);
            })
            */
            ->groupBy('tipo_beneficiario.id')
            ->get();

        $totales = [];
        $totales['titular'] = 0;
        $totales['familiar'] = 0;
        $totales['total'] = 0;
        foreach ($items as $key => $value) {
            $totales['titular'] += $value['titular'];
            $totales['familiar'] += $value['familiar'];
            $totales['total'] += $value['total'];
        }

        $viewData = [
            'items' => $items,
            'totales' => $totales
        ];

        return PDF::setOptions(['isPhpEnabled' => true])
            ->loadView('App.Estadisticas.tipo_beneficiario_pdf', ['viewData' => $viewData])
            ->stream('archivo.pdf');
    }

    public function tipoBeneficiarioZonaGeografica()
    {

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', -1);

        $lastAltaSistema = Afiliado::leftJoin('alta_baja_afiliado_sistema', 'alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id')
            ->select(DB::raw('MAX(fecha) as last_alta_sistema'), 'afiliado_id')
            ->where('tipo', '=', 'alta')
            ->where('status', '=', 'aprobado')
            ->where('anulado', '=', false)
            ->groupBy('afiliado_id');

        $lastBajaSistema = Afiliado::leftJoin('alta_baja_afiliado_sistema', 'alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id')
            ->select(DB::raw('MAX(fecha) as last_baja_sistema'), 'afiliado_id')
            ->where('tipo', '=', 'baja')
            ->where('status', '=', 'aprobado')
            ->where('anulado', '=', false)
            ->groupBy('afiliado_id');

        $items = Afiliado::leftJoinSub($lastAltaSistema, 'abas1', function ($join) {
            $join->on('abas1.afiliado_id', '=', 'afiliado.id');
        })
            ->leftJoinSub($lastBajaSistema, 'abas2', function ($join) {
                $join->on('abas2.afiliado_id', '=', 'afiliado.id');
            })
            ->leftJoin('tipo_beneficiario', 'tipo_beneficiario.codigo', '=', 'afiliado.tipo_beneficiario_code')
            ->leftJoin('provincia', 'provincia.codigo', '=', 'afiliado.provincia_code')
            ->select(
                'provincia.id as p_id',
                'tipo_beneficiario.id as t_id',
                'tipo_beneficiario.descripcion as tipo',
                'provincia.descripcion as provincia',
                DB::raw("SUM(case when grupo_code = '01' or grupo_code = 'D' or grupo_code = '03' then 1 else 0 end) as de_la_actividad"),
                DB::raw("SUM(case when grupo_code = '02' or grupo_code = '04' or grupo_code = '05' or grupo_code = '06' or grupo_code = '07' or grupo_code = 'S' then 1 else 0 end) as optante"),
                DB::raw("COUNT(*) AS total")

            )
            ->where(function ($query) {
                $query->where('abas1.last_alta_sistema', '>', 'abas2.last_baja_sistema');
                $query->orWhere('abas2.last_baja_sistema', '=', null);
            })
            ->groupBy('afiliado.provincia_code', 'afiliado.tipo_beneficiario_code')
            ->orderBy('p_id')
            ->get()
            ->toArray();

        $itemsSearch = $items;
        $finalItems = [];

        foreach ($items as $key => $item) {
            if (!isset($finalItems[$item['provincia']])) $finalItems[$item['provincia']] = [];
            if ($item['tipo'] == 'RELACION DE DEPENDENCIA') {
                $finalItems[$item['provincia']]['OPTANTE'] = $item['optante'];
                $finalItems[$item['provincia']]['DE LA ACTIVIDAD'] = $item['de_la_actividad'];
            } else {
                $finalItems[$item['provincia']][$item['tipo']] = $item['total'];
            }
        }

        // Totales por provincia
        $tipoBeneficiario = [];
        foreach ($finalItems as $keyProvincia => $provincia) {
            $total = 0;
            foreach ($provincia as $keyItem => $item) {
                if (!in_array($keyItem, $tipoBeneficiario)) {
                    array_push($tipoBeneficiario, $keyItem);
                }
                $total += $item;
            }
            $finalItems[$keyProvincia]['total'] = $total;
        }

        $viewData = [
            'items' => $finalItems,
            'tipo_beneficiario' => $tipoBeneficiario
        ];

        return PDF::setOptions(['isPhpEnabled' => true])
            ->loadView('App.Estadisticas.tipo_beneficiario_zona_geografica_pdf', ['viewData' => $viewData])
            //->setPaper('a4','landscape')
            ->stream('archivo.pdf');
    }

    public function grupo()
    {

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', -1);

        $lastAltaSistema = Afiliado::leftJoin('alta_baja_afiliado_sistema', 'alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id')
            ->select(DB::raw('MAX(fecha) as last_alta_sistema'), 'afiliado_id')
            ->where('tipo', '=', 'alta')
            ->where('status', '=', 'aprobado')
            ->where('anulado', '=', false)
            ->groupBy('afiliado_id');

        $lastBajaSistema = Afiliado::leftJoin('alta_baja_afiliado_sistema', 'alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id')
            ->select(DB::raw('MAX(fecha) as last_baja_sistema'), 'afiliado_id')
            ->where('tipo', '=', 'baja')
            ->where('status', '=', 'aprobado')
            ->where('anulado', '=', false)
            ->groupBy('afiliado_id');

        $items = Afiliado::leftJoinSub($lastAltaSistema, 'abas1', function ($join) {
            $join->on('abas1.afiliado_id', '=', 'afiliado.id');
        })
            ->leftJoinSub($lastBajaSistema, 'abas2', function ($join) {
                $join->on('abas2.afiliado_id', '=', 'afiliado.id');
            })
            ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
            ->select(
                'grupo.descripcion',
                DB::raw("SUM(CASE WHEN tipo_parentesco_code = '00' THEN 1 ELSE 0 END) AS titular"),
                DB::raw("SUM(CASE WHEN tipo_parentesco_code != '00' THEN 1 ELSE 0 END) AS familiar"),
                DB::raw("COUNT(*) AS total")
            )
            ->where(function ($query) {
                $query->where('abas1.last_alta_sistema', '>', 'abas2.last_baja_sistema');
                $query->orWhere('abas2.last_baja_sistema', '=', null);
            })
            ->groupBy('grupo.id')
            ->get();

        $totales = [];
        $totales['titular'] = 0;
        $totales['familiar'] = 0;
        $totales['total'] = 0;
        foreach ($items as $key => $value) {
            $totales['titular'] += $value['titular'];
            $totales['familiar'] += $value['familiar'];
            $totales['total'] += $value['total'];
        }

        $viewData = [
            'items' => $items,
            'totales' => $totales
        ];

        return PDF::setOptions(['isPhpEnabled' => true])
            ->loadView('App.Estadisticas.grupo_pdf', ['viewData' => $viewData])
            ->stream('archivo.pdf');
    }
}
