<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;
use App\Exports\InvoicesExport;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;

use App\Models\Afiliado;
use App\Models\Empresa;
use App\Models\EmpresaCampo;
use App\Models\Filial;
use App\Models\Grupo;
use App\Models\ProvinciaAfip;

class EmpresaController extends Controller
{

    public function index(Request $request)
    {
        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = null;
        $item = null;

        if ($request->cuit) {
            $item = Empresa::where('cuit','=',$request->cuit)->first();
        }

        if ($request->submit == 'empresas-cargadas' || $request->submit == 'exportar-excel' || $request->submit == 'exportar-pdf') {
            $items = Empresa::
                leftJoin('filial','filial.codigo','=','empresa.codigo_filial')
                ->leftJoin('provincia','provincia.codigo','=','empresa.codigo_provincia')
                ->select(
                    'empresa.cuit',
                    'empresa.denominacion',
                    'filial.codigo as filial_codigo',
                    'filial.descripcion as filial_descripcion',
                    'provincia.codigo as provincia_codigo',
                    'provincia.descripcion as provincia_descripcion',
                    'empresa.codigo_empresa_campo',
                    DB::raw('DATE_FORMAT(empresa.fecha_aprobacion, "%d-%m-%Y") as fecha_aprobacion'),
                    DB::raw('DATE_FORMAT(empresa.fecha_alta, "%d-%m-%Y") as fecha_alta'),
                    DB::raw('DATE_FORMAT(empresa.fecha_baja, "%d-%m-%Y") as fecha_baja')
                )
                ->where('codigo_empresa_campo','!=',null)
                ->where('codigo_empresa_campo','!=',1);
        }

        switch ($request->submit) {
            case 'exportar-pdf':
                $items = $items->get();
                $viewData = [
                    'items' => $items
                ];
                return PDF::
                    setOptions(['isPhpEnabled' => true])
                    ->loadView('App.Empresa.pdf_empresas_cargadas', ['viewData' => $viewData])
                    //->setPaper('a4', 'landscape')
                    ->stream('empresas_cargadas.pdf');
                break;
            case 'exportar-excel':
                $itemsExport = $items->get()->toArray();
                if (isset($itemsExport[0])) {
                    $columns = array_keys($itemsExport[0]);
                    array_unshift($itemsExport, $columns);
                    $export = new \App\Exports\InvoicesExport($itemsExport);
        
                    $fileName = $request->FECPROC ? $request->FECPROC . '_' : '';
                    return \Excel::download($export, $fileName . 'empresas_cargadas.xlsx');
                }
                break;
            case 'empresas-cargadas':
                $items = $items->paginate(20);
                break;
            default:
                break;
        }

        $viewData = [
            'item' => $item,
            'items' => $items
        ];

        return view('App.Empresa.index', ['viewData' => $viewData]);
    }

    public function create(Request $request)
    {
        $viewData = [
            'action' => 'create',
            'filial' => Filial::all(),
            'empresa_campo' => EmpresaCampo::all(),
            'grupo' => Grupo::all(),
            'provincia_afip' => ProvinciaAfip::all(),
            'noAfip' => $request->noAfip
        ];
        return view('App.Empresa.create-edit', ['viewData' => $viewData]);
    }

    public function edit(Request $request)
    {
        $item = Empresa::
            leftJoin('filial','empresa.codigo_filial','=','filial.codigo')
            ->where('cuit','=',$request->cuit)
            ->select('empresa.*')
            ->first();

        $viewData = [
            'item' => $item,
            'action' => 'edit',
            'filial' => Filial::all(),
            'empresa_campo' => EmpresaCampo::all(),
            'grupo' => Grupo::all(),
            'provincia_afip' => ProvinciaAfip::all()
        ];
        return view('App.Empresa.create-edit', ['viewData' => $viewData]);
    }

    public function storeOrUpdate(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = Empresa::where('cuit','=',$request->cuit)->first();
        
        if (!$item) {
            $item = new Empresa();
        }

        $item->cuit = $request->cuit;
        $item->denominacion = $request->denominacion;
        $item->codigo_empresa_campo = $request->empresa_campo;
        $item->fecha_alta = $request->fecha_alta;
        $item->fecha_baja = $request->fecha_baja;
        $item->fecha_aprobacion = $request->fecha_aprobacion;
        $item->codigo_empresa_campo = $request->codigo_empresa_campo;

        $item->save();

        $messageBag->add('success', 'Empresa '.($request->id ? 'actualizada' : 'almacenada').' con exito.');

        return redirect()->route('empresa.index',['cuit'=>$request->cuit]);
    }

    public function exportar(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $query = Afiliado::
            where('alta','>=',$request->desde)
            ->where('alta','<=',$request->hasta)
            ->where('activo','=',true);

        $query = $query->leftJoin('tipo_parentesco','tipo_parentesco.codigo','=','afiliado.tipo_parentesco_code');
        $query = $query->leftJoin('tipo_beneficiario','tipo_beneficiario.codigo','=','afiliado.tipo_beneficiario_code');
        $query = $query->leftJoin('provincia','provincia.codigo','=','afiliado.provincia_code');
        $query = $query->leftJoin('empresa','empresa.cuit','=','afiliado.cuit_empleador');
        $query = $query->leftJoin('codigo_postal','codigo_postal.id','=','afiliado.localidad_id');

        $query = $query->select(
            'afiliado.cuil_titular as CUIL TIT',
            'afiliado.tipo_parentesco_code as COD.PAR.',
            'tipo_parentesco.descripcion as DESCRIPCION',
            'afiliado.numero_documento as DNI Nº',
            'afiliado.apellido_nombre as Ape y Nom',
            DB::raw('DATE_FORMAT(afiliado.fecha_nacimiento, "%d-%b-%Y") as "Fecha Nac."'),
            //'afiliado.localidad as Localidad',
            'codigo_postal.localidad as Localidad',
            'provincia.descripcion as Provincia',
            DB::raw('DATE_FORMAT(afiliado.alta, "%d-%b-%Y") as "Fecha Alta"'),
            'afiliado.filial_code as FILIAL',
            'afiliado.tipo_incapacidad_code as DISC.',
            DB::raw('(CASE WHEN empresa.codigo_empresa_campo THEN empresa.codigo_empresa_campo ELSE 1 END) as CAMPO')
        );
        $query = $query->where('afiliado.activo','=',true);
        if ($request->grupo) {
            $query = $query->where('afiliado.grupo_code','=',$request->grupo);
        }
        $items = $query->get()->toArray();
        if (isset($items[0])) {

            $columns = array_keys($items[0]);
            array_unshift($items,$columns);

            $export = new InvoicesExport($items);
            return \Excel::download($export, 'CREDENCIALES.xlsx');

        } else {
            $messageBag->add('warning', 'SIN REGISTROS!');
            return back();
        }
    }

    public function checkCuitEmpresa(Request $request) {

        $empresa = Empresa::where('cuit','=',$request->cuit)->first();
            
        if ($empresa) {
            $empresa->toArray();
        } else {
            $empresa = null;
        }

        return $empresa;
        
    }


    // TODO: OLD FOR AFIP
    public function createConvenio(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = new \App\Models\EmpresaSCIS();

        $item->cuit_empleador = $request->cuit_empleador;
        $item->fecha_convenio = $request->fecha_convenio;
        $item->empresa_scis_campo_codigo = $request->empresa_scis_campo_codigo;
        $item->save();

        // UPDATE GRUPO - SUB_GRUPO
        \App\Models\Afiliado::
            where('activo','=',true)
            ->where('cuit_empleador','=',$request->cuit_empleador)->update(['grupo_code'=>'01', 'sub_grupo_code' => '01']);
        $messageBag->add('success', 'Convenio creado correctamente. Los Afiliados Activos con CUIT_EMPLEADOR '.$request->cuit_empleador.' ahora poseen GRUPO 01');

        return redirect()->route('afip.ddjj-padron.panel',['cuit_empleador' => $request->cuit_empleador, 'submit' => 'filtrar']);
    }

    public function panelCampo() {

        $items = EmpresaCampo::select('codigo','descripcion','fecha_aprobacion')->get();

        $viewData = [
            'items' => $items
        ];

        return view('App.Empresa.panel_campo', ['viewData' => $viewData]);
    }

    public function createCampo() {
        return view('App.Empresa.create_campo');
    }

    public function storeCampo(Request $request) {
        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        if (EmpresaCampo::where('codigo','=',$request->codigo)->first()) {
            $messageBag->add('danger', 'Ya existe un plan con ese codigo.');
            return back();
        }

        $item = new EmpresaCampo();
        $item->codigo = $request->codigo;
        $item->descripcion = $request->descripcion ? $request->descripcion : '';
        $item->fecha_aprobacion = $request->fechaAprobacion ? $request->fechaAprobacion : '';
        $item->fecha_alta = $request->fechaAlta ? $request->fechaAalta : '';
        $item->save();

        $messageBag->add('success', 'Plan cargado con exito.');

        return redirect()->route('empresa.index');
    }

    public function bajaPlan($cuit) {
        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = Empresa::where('cuit','=',$cuit)->first();
        $item->codigo_empresa_campo = 1;
        $item->save();

        $messageBag->add('success', 'Empresa con CUIT '.$item->cuit.' '.$item->denominacion.', dada de baja con exito.');

        return redirect()->route('empresa.index',['submit'=>'empresas-cargadas']);
    }

    public function comparativo(Request $request) {

        $items = \App\Models\EmpresaOsffentos::
            leftJoin('empresa_afip','empresa_afip.cuit','=','empresa_osffentos.cuit')
            ->select(
                'empresa_osffentos.cuit',
                'empresa_osffentos.fantasia as fantasia_osffentos',
                'empresa_osffentos.denominacion as denominacion_osffentos',
                'empresa_afip.denominacion as denominacion_afip'
            );

        if ($request->search) {
            $items = $items->where('empresa_osffentos.cuit','=',$request->search)
                ->orWhere('empresa_osffentos.denominacion','like','%'.$request->search.'%')
                ->orWhere('empresa_afip.denominacion','like','%'.$request->search.'%');
        }

        $items = $items->paginate(50);

        $viewData = [
            'items' => $items
        ];

        return view('App.Empresa.comparativo', ['viewData' => $viewData]);
    }
}
