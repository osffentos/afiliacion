<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;
use App\Exports\InvoicesExport;

use App\Models\ProvinciaAfip;
use App\Models\Filial;
use App\Models\SubGrupo;

use App\Models\Afiliado;
use App\Models\Empresa;
use App\Models\AportesEmpresa;
use App\Models\Afip;
use App\Models\AfipDetalleNomina;
use App\Models\AfipDetalleDDJJPadron;
use App\Models\AfipDetalleTransDiarias;
use App\Models\AfipDetalleTransExternas;
use App\Models\ArchivosAportes;
use App\Models\AfipDetalleExtractoDiario;

use App\Helpers\HelperAfip;
use App\Helpers\HelperAfiliado;
use CreateAfipCodigoExtractoDiario;

class AfipController extends Controller
{

    // DDJJ NOMINAS
    public function ddjjNominasPanel(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = false;
        $fechaDiff = null;
        $filtros = [];

        if ($request->fecha_desde && $request->fecha_hasta) {
            $fechaDiff = (new \DateTime($request->fecha_desde))->diff(new \DateTime($request->fecha_hasta));
        }

        if (!($request->periodo || $request->cuil || $request->status == 'no_registrado' || $fechaDiff)) {
            $messageBag->add('warning', 'AL MENOS UNO DE LOS SIGUIENTES FILTROS ES NECESARIO: CONDICION - NO REGISTRADO | PERIODO | CUIL');
        }/* else if ($fechaDiff && $fechaDiff->y >= 1) {
            $messageBag->add('warning', 'RANGO MAXIMO PERMITIDO PERIODO: 1 AÑO');
        }*/ else {

            $items = AfipDetalleNomina::leftJoin('afiliado', function ($query) {
                $query->on('afiliado.cuil', '=', 'afip_detalle_nomina.CUIL');
            })
                ->select(
                    'afiliado.apellido_nombre',
                    'CODOSOC',
                    'PERIODO',
                    'CUIT',
                    'afip_detalle_nomina.CUIL',
                    'REMOSIMP',
                    'IMPOSAD',
                    'ZONA',
                    'GRPFAM',
                    'NOGRPFAM',
                    'SECOBLIG',
                    'CONDCUIL',
                    'SITCUIL',
                    'ACTIVDES',
                    'MODALIDAD',
                    'CODSINI',
                    'APADIOS',
                    'VERSION',
                    'REM5',
                    'ESPOSA',
                    'EXCOSAPO',
                    'INDRET',
                    'INDEXCCON',
                    'FECPRESENT',
                    'FECPROC',
                    'ORIGRECT',
                    //'FILLER',
                    'REMCONT',
                    'RELEASE_VER',
                    //'USOFUT'
                );

            if ($request->periodo) {
                $fecha = \DateTime::createFromFormat('Y-m', $request->periodo);
                $items = $items
                    ->whereYear('PERIODO', '=', $fecha->format('Y'))
                    ->whereMonth('PERIODO', '=', $fecha->format('m'));
            }

            if ($fechaDiff) {
                $items = $items->where('FECPROC', '>=', $request->fecha_desde);
                $items = $items->where('FECPROC', '<=', $request->fecha_hasta);
            }

            // FILTROS
            if ($request->cuil) {
                $items = $items->where('afip_detalle_nomina.CUIL', '=', $request->cuil);
            }
            if ($request->status == 'registrado') {
                $items = $items->where('afiliado.id', '!=', null);
            }
            if ($request->status == 'no_registrado') {
                $items = $items->where('afiliado.id', '=', null);
            }

            // EXPORTAR EXCEL
            if ($request->submit == 'exportar_todo') {

                ini_set('memory_limit', '-1');
                ini_set('max_execution_time', -1);

                $itemsExport = $items->get()->toArray();
                if (isset($itemsExport[0])) {
                    $columns = array_keys($itemsExport[0]);
                    array_unshift($itemsExport, $columns);
                    $export = new \App\Exports\InvoicesExport($itemsExport);

                    $fileName = $request->periodo ? $request->periodo . '_' : '';
                    $fileName = $fileName . ($request->cuil ? '_' . $request->cuil : '');
                    $fileName = $fileName . ($request->status == 'no_registrado' ? 'no_registrado_' : '');

                    return \Excel::download($export, $fileName . 'afip_nomina.xlsx');
                } else {
                    $messageBag->add('danger', 'Sin registros para los filtros seleccionados.');
                }
            }

            $items = $items
                ->addSelect('afiliado.id as afiliado_id')
                ->orderBy('afip_detalle_nomina.FECPROC', 'DESC')
                ->paginate(50);

            $filtros = $request->except(['_token', 'submit']);
        }

        $viewData = [
            'items' => $items,
            'filtros' => $filtros
        ];

        return view('App.Afip.Nominas.panel', ['viewData' => $viewData]);
    }

    public function ddjjNominasArchivos()
    {

        $items = Afip::select('id', 'path', 'name', 'fecha')
            ->where('tipo', '=', 'DDJJ-NOMINAS')
            ->orderBy('fecha', 'desc')
            ->paginate(15);

        $viewData = [
            'items' => $items,
            'tipo' => 'DDJJ-NOMINAS'
        ];

        return view('App.Afip.archivos', ['viewData' => $viewData]);
    }

    // DDJJ PADRON
    public function ddjjPadronPanel(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $total = null;
        $filtros = [];

        $items = AfipDetalleDDJJPadron::leftJoin('provincia_afip', 'provincia_afip.codigo', '=', 'afip_detalle_ddjj_padron.codigo_provincia')
            ->select(
                'cuit_empleador',
                'apellido_nombre',
                'direccion_calle',
                'direccion_numero',
                'direccion_piso_dpto',
                'localidad',
                'codigo_provincia',
                'provincia_afip.descripcion as provincia_descripcion',
                'codigo_postal'
            );

        // FILTROS
        if ($request->cuit_empleador) {
            $items = $items->where('afip_detalle_ddjj_padron.cuit_empleador', '=', $request->cuit_empleador);
        }

        if ($request->apellido_nombre) {
            $items = $items->where('afip_detalle_ddjj_padron.razon_social', 'like', '%' . $request->apellido_nombre . '%');
        }

        if ($request->codigo_postal) {
            $items = $items->where('afip_detalle_ddjj_padron.codigo_postal', '=', $request->codigo_postal);
        }

        if ($request->codigo_provincia) {
            $items = $items->where('afip_detalle_ddjj_padron.codigo_provincia', '=', $request->codigo_provincia);
        }

        // EXPORTAR EXCEL
        if ($request->submit == 'exportar_todo') {

            ini_set('memory_limit', '-1');
            ini_set('max_execution_time', -1);

            $itemsExport = array_merge($items->get()->toArray());
            if (isset($itemsExport[0])) {
                $columns = array_keys($itemsExport[0]);
                array_unshift($itemsExport, $columns);
                $export = new \App\Exports\InvoicesExport($itemsExport);

                $fileName = $request->cuit ? $request->cuit . '_' : '';

                return \Excel::download($export, $fileName . 'afip_ddjj_padron.xlsx');
            } else {
                $messageBag->add('danger', 'Sin registros para los filtros seleccionados.');
            }
        }

        $items = $items->paginate(50);
        $filtros = $request->except(['_token']);
        $total = $items->total();

        $viewData = [
            'items' => $items,
            'total' => $total,
            'filtros' => $filtros,
            'provincia_afip' => ProvinciaAfip::all(),
            'filial' => Filial::all(),
            'sub_grupo' => SubGrupo::all(),
            'campo' => isset($filtros['cuit_empleador']) ? \App\Models\EmpresaCampo::all() : []
        ];

        return view('App.Afip.DDJJPadron.panel', ['viewData' => $viewData]);
    }

    public function ddjjPadronPanelConvenio()
    {

        $items = Empresa::leftJoin('afip_detalle_ddjj_padron', 'afip_detalle_ddjj_padron.cuit_empleador', '=', 'empresa.cuit')
            ->leftJoin('empresa_campo', 'empresa_campo.codigo', '=', 'empresa.codigo_empresa_campo')
            ->select(
                //'empresa.id as id',
                'empresa.cuit',
                'empresa_campo.descripcion as campo',
                'empresa.denominacion',
                'empresa.calle',
                'empresa.numero_puerta',
                'empresa.piso',
                'empresa.departamento',
                'empresa.localidad',
                'empresa.codigo_postal',
                'empresa.observacion',
                'empresa.telefono',
                'empresa.fecha_alta',
                'empresa.fecha_baja',
                'empresa.codigo_filial',
                'empresa.correo',
                'empresa.codigo_sub_grupo',
                'afip_detalle_ddjj_padron.apellido_nombre as afip_apellido_nombre',
                'afip_detalle_ddjj_padron.direccion_calle as afip_direccion_calle',
                'afip_detalle_ddjj_padron.direccion_numero as afip_direccion_numero',
                'afip_detalle_ddjj_padron.direccion_piso_dpto as afip_direccion_piso_dpto',
                'afip_detalle_ddjj_padron.localidad as afip_localidad',
                'afip_detalle_ddjj_padron.codigo_provincia as afip_codigo_provincia',
                'afip_detalle_ddjj_padron.codigo_postal as afip_codigo_postal',
                'afip_detalle_ddjj_padron.codigo_os as afip_codigo_os'
            )
            ->whereNotNull('empresa.codigo_empresa_campo')
            ->paginate(50);

        $viewData = [
            'items' => $items
        ];

        return view('App.Afip.DDJJPadron.panel_convenio', ['viewData' => $viewData]);
    }

    public function ddjjPadronArchivos()
    {

        $items = Afip::select('id', 'path', 'name', 'fecha')
            ->where('tipo', '=', 'DDJJ-PADRON')
            ->orderBy('fecha', 'desc')
            ->paginate(15);

        $viewData = [
            'items' => $items,
            'tipo' => 'DDJJ-PADRON'
        ];

        return view('App.Afip.archivos', ['viewData' => $viewData]);
    }

    // TRANSFERENCIAS DIARIAS
    public function transferenciasDiariasPanel(Request $request)
    {

        //dd($request->all());
        /*
        if (str_contains($request->submit,'exportar')) {
            $request->request->add(session('afip_transferencias_diarias_filtros'));
        }
        */

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = false;
        $fechaDiff = null;
        $filtros = [];
        $totalImporte = 0;

        if ($request->fecha_desde && $request->fecha_hasta) {
            $fechaDiff = (new \DateTime($request->fecha_desde))->diff(new \DateTime($request->fecha_hasta));
        }

        if (!($request->PERIODO || $request->FECPROC || $request->tipo_beneficiario || $request->cuitapo || $request->status == 'no_registrado' || $fechaDiff)) {
            $messageBag->add('warning', 'AL MENOS UNO DE LOS SIGUIENTES FILTROS ES NECESARIO: PERIODO | FECPROC | CUITAPO | TIPO DE BENEFICIARIO | TRANS. SEGUN BENEFICIARIO');
        } /* else if ($fechaDiff && $fechaDiff->y >= 1) {
            $messageBag->add('warning', 'RANGO MAXIMO PERMITIDO FECPROC: 1 AÑO');
        }*/ else {

            $items = AfipDetalleTransDiarias::leftJoin('afiliado', function ($query) {
                $query->on('afiliado.cuil_titular', '=', 'afip_detalle_trans_diarias.CUITAPO');
                $query->on('afiliado.cuil', '=', 'afip_detalle_trans_diarias.CUITAPO');
            })
                ->leftJoin('afip_codigo_transferencia', 'afip_codigo_transferencia.codigo', '=', 'CODCONC')
                ->leftJoin('bancos', 'bancos.id_banco', '=', 'BANCO')
                ->select(
                    'afiliado.apellido_nombre',
                    'CUITAPO',
                    'ORGAN',
                    'CODCONC',
                    'afip_codigo_transferencia.descripcion as DESCRIPCION',
                    'IMPORTE',
                    'INDDBCR',
                    DB::raw("date_format(FECPROC, '%d/%m/%Y') as FECPROC"),
                    DB::raw("date_format(FECREC, '%d/%m/%Y') as FECREC"),
                    'CUITCONT',
                    'PERIODO',
                    'ID_TRANSFER',
                    'CUITAPO',
                    'BANCO',
                    'bancos.descripcion as DESCRIPCION',
                    'CODSUC',
                    'ZONA',
                    //'USOFUTURO1 ',
                    //'USOFUTURO2 ',
                    //'USOFUTURO3 ',
                    //'USOFUTURO4 ',
                    'TIPOPAGO',
                    'MARCAPR'
                );


            if ($request->FECPROC) {
                $fecha = \DateTime::createFromFormat('Y-m', $request->FECPROC);
                $items = $items
                    ->whereYear('FECPROC', '=', $fecha->format('Y'))
                    ->whereMonth('FECPROC', '=', $fecha->format('m'));
            }

            if ($request->PERIODO) {
                $fecha = \DateTime::createFromFormat('Y-m', $request->PERIODO);
                $items = $items
                    ->whereYear('PERIODO', '=', $fecha->format('Y'))
                    ->whereMonth('PERIODO', '=', $fecha->format('m'));
            }

            if ($fechaDiff) {
                $items = $items->where('FECPROC', '>=', $request->fecha_desde);
                $items = $items->where('FECPROC', '<=', $request->fecha_hasta);
            }

            // $this->impagos();
            if ($request->status == 'titular_sin_aportes') {
            }

            if ($request->tipo_beneficiario) {
                $items = HelperAfip::filterAfiliadoCodes($request->tipo_beneficiario, 'tipo_beneficiario', $items);
            }

            if ($request->cuitapo) {
                $items = $items->where('CUITAPO', '=', $request->cuitapo);
            }
            if ($request->status == 'registrado') {
                $items = $items->where('afiliado.id', '!=', null);
            }
            if ($request->status == 'no_registrado') {
                $items = $items->where('afiliado.id', '=', null);
                $items = $items->where('CUITAPO', '!=', '00000000000');
            }
            if ($request->status == 'activo' || $request->status == 'inactivo') {
                if ($request->periodo_desde && $request->periodo_hasta) {
                    $items = HelperAfiliado::leftJoinABMSistema(
                        $items,
                        $request->status,
                        $request->periodo_desde ? $request->periodo_desde . '-1' : null,
                        $request->periodo_hasta ? (\DateTime::createFromFormat('Y-m-d', $request->periodo_hasta . '-1'))->format('Y-m-t') : null,
                    );
                } else {
                    $items = HelperAfiliado::leftJoinABMSistema(
                        $items,
                        $request->status,
                        null,
                        null
                    );
                }
            }

            if ($request->CODCONC) {
                $items = $items->where('CODCONC', '=', $request->CODCONC);
            }
            if ($request->BANCO) {
                $items = $items->where('BANCO', '=', $request->BANCO);
            }

            // EXPORTAR EXCEL
            if ($request->submit == 'exportar_todo') {

                ini_set('memory_limit', '-1');
                ini_set('max_execution_time', -1);

                $itemsExport = $items
                    ->orderBy('afip_detalle_trans_diarias.FECPROC', 'DESC')
                    ->get()
                    ->toArray();

                if (isset($itemsExport[0])) {
                    $columns = array_keys($itemsExport[0]);
                    array_unshift($itemsExport, $columns);
                    $export = new \App\Exports\InvoicesExport($itemsExport);

                    $fileName = $request->FECPROC ? $request->FECPROC . '_' : '';
                    $fileName = $fileName . ($request->cuil ? '_' . $request->cuil : '');
                    $fileName = $fileName . ($request->status == 'no_registrado' ? 'no_registrado_' : '');
                    return \Excel::download($export, $fileName . 'afip_transferencias_diarias.xlsx');
                } else {
                    $messageBag->add('warning', 'Sin registros para los filtros seleccionados.');
                }
            }

            // EXPORTAR PDF - DEBITO CREIDTO
            if ($request->submit == 'exportar_debito_credito') {

                ini_set('memory_limit', '-1');
                ini_set('max_execution_time', -1);

                $itemsExport = $items
                    ->leftJoin('afip', 'afip.id', '=', 'afip_detalle_trans_diarias.file_id')
                    ->addSelect(
                        DB::raw("SUM(IF(INDDBCR = 'C',IMPORTE,0)) + afip.diferencia AS credito"),
                        DB::raw("SUM(IF(INDDBCR = 'D',IMPORTE,0)) AS debito")
                    )
                    ->groupBy('FECPROC')
                    ->orderBy('afip_detalle_trans_diarias.FECPROC', 'DESC')
                    ->get();

                if (isset($itemsExport[0])) {
                    $viewData = [
                        'items' => $itemsExport,
                        'diferencia' => 0,
                        'periodo' => $request->FECPROC
                    ];
                    return PDF::setOptions(['isPhpEnabled' => true])
                        ->loadView('App.Afip.TransferenciasDiarias.pdf', ['viewData' => $viewData])
                        ->setPaper('a4', 'landscape')
                        ->stream('archivo.pdf');
                } else {
                    $messageBag->add('warning', 'Sin registros para los filtros seleccionados.');
                }
            }

            if ($request->status == 'no_registrado') {
                $totalImporte = $items->sum('IMPORTE');
            }
            $items = $items->addSelect('afiliado.id as afiliado_id')
                ->orderBy('afip_detalle_trans_diarias.FECPROC', 'DESC')
                ->paginate(50);
            $filtros = $request->except(['_token', 'submit']);
        }

        //session(['afip_transferencias_diarias_filtros' => $request->except(['_token', 'submit'])]);

        $viewData = [
            'items' => $items,
            'filtros' => $filtros,
            'tipo_beneficiario' => \App\Models\TipoBeneficiario::select('codigo', 'descripcion')
                ->get()
                ->toArray(),
            'CODCONC' => AfipDetalleTransDiarias::leftJoin('afip_codigo_transferencia', 'afip_codigo_transferencia.codigo', '=', 'afip_detalle_trans_diarias.CODCONC')
                ->select('CODCONC', 'afip_codigo_transferencia.descripcion')
                ->distinct()
                ->get(),
            'BANCO' => AfipDetalleTransDiarias::leftJoin('bancos', 'bancos.id_banco', '=', 'afip_detalle_trans_diarias.BANCO')
                ->select('BANCO', 'bancos.descripcion')
                ->distinct()
                ->get(),
            'totalImporte' => $totalImporte
        ];
        return view('App.Afip.TransferenciasDiarias.panel', ['viewData' => $viewData]);
    }

    public function transferenciasDiariasArchivos()
    {

        $items = Afip::select('id', 'path', 'name', 'fecha')
            ->where('tipo', '=', 'HFTRANSF-DGI')
            ->whereNull('deleted_at')
            ->orderBy('fecha', 'desc')
            ->paginate(15);

        $viewData = [
            'items' => $items,
            'tipo' => 'HFTRANSF-DGI'
        ];

        return view('App.Afip.archivos', ['viewData' => $viewData]);
    }

    // TRANSFERENCIAS EXTERNAS
    public function transferenciasExternasPanel(Request $request)
    {

        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = false;
        $fechaDiff = null;
        $filtros = [];
        if ($request->fecha_desde && $request->fecha_hasta) {
            $fechaDiff = (new \DateTime($request->fecha_desde))->diff(new \DateTime($request->fecha_hasta));
        }

        if (!(count($request->all()) > 1)) {
            $messageBag->add('warning', 'AL MENOS UN FILTRO ES NECESARIO');
        } else if ($fechaDiff && $fechaDiff->y >= 1) {
            $messageBag->add('warning', 'RANGO MAXIMO PERMITIDO FECPROC: 1 AÑO');
        } else {

            $items = AfipDetalleTransExternas::query();

            if ($request->FECPROC) {
                $FECPROC = \DateTime::createFromFormat('Y-m', $request->FECPROC);
                $items = $items->whereMonth('FECPROC', '=', $FECPROC->format('m'));
            }

            if ($fechaDiff) {
                $items = $items->where('FECPROC', '>=', $request->fecha_desde);
                $items = $items->where('FECPROC', '<=', $request->fecha_hasta);
            }


            // EXPORTAR PDF - DEBITO CREIDTO
            if ($request->submit == 'exportar_debito_credito') {

                $items = $items->select(
                    DB::raw("date_format(FECPROC, '%d/%m/%Y') as FECPROC"),
                    'IMPORTE',
                    'IND_DBCR',
                    'PERIODO'
                );

                ini_set('memory_limit', '-1');
                ini_set('max_execution_time', -1);

                $itemsExport = $items
                    ->addSelect(
                        DB::raw("SUM(IF(IND_DBCR = 'D',IMPORTE,0)) AS debito"),
                        DB::raw("SUM(IF(IND_DBCR = 'C',IMPORTE,0)) AS credito")
                    )
                    ->groupBy('FECPROC')
                    ->orderBy('FECPROC', 'DESC')
                    ->get();

                if (isset($itemsExport[0])) {
                    $viewData = [
                        'items' => $itemsExport,
                        'periodo' => $request->FECPROC
                    ];
                    return PDF::setOptions(['isPhpEnabled' => true])
                        ->loadView('App.Afip.TransferenciasExternas.pdf', ['viewData' => $viewData])
                        ->setPaper('a4', 'landscape')
                        ->stream('archivo.pdf');
                } else {
                    $messageBag->add('warning', 'Sin registros para los filtros seleccionados.');
                }
            }

            // FILTROS
            if ($request->ORGANISMO) {
                $items = $items->where('ORGANISMO', '=', $request->ORGANISMO);
            }
            if ($request->NRO_EXPDTE) {
                $items = $items->where('NRO_EXPDTE', '=', $request->NRO_EXPDTE);
            }
            if ($request->COD_CLAS) {
                $items = $items->where('COD_CLAS', '=', $request->COD_CLAS);
            }
            if ($request->COD_HOSPIT) {
                $items = $items->where('COD_HOSPIT', '=', $request->COD_HOSPIT);
            }

            // EXPORTAR EXCEL
            if ($request->submit == 'exportar_todo') {

                $items = $items->select(
                    'COD_HOSPIT',
                    'AUTOS',
                    'REF_EXTERNA',
                    'PERIODO',
                    'NRO_CUOTA',
                    'DET_FACTURA',
                    'COD_CLAS',
                    DB::raw("date_format(FEC_TRANSF, '%d/%m/%Y') as FEC_TRANSF"),
                    'IMPORTE',
                    'TOT_EXPDTE'
                );

                ini_set('memory_limit', '-1');
                ini_set('max_execution_time', -1);

                $itemsExport = $items->get()->toArray();
                if (isset($itemsExport[0])) {
                    $columns = array_keys($itemsExport[0]);
                    array_unshift($itemsExport, $columns);
                    $export = new \App\Exports\InvoicesExport($itemsExport);

                    $fileName = $request->FECPROC ? $request->FECPROC . '_' : '';
                    return \Excel::download($export, $fileName . 'afip_transferencias_externas.xlsx');
                } else {
                    $messageBag->add('danger', 'Sin registros para los filtros seleccionados.');
                }
            } else {
                $items = $items->select(
                    'ORGANISMO',
                    'NRO_EXPDTE',
                    DB::raw("date_format(FECPROC, '%d/%m/%Y') as FECPROC"),
                    DB::raw("date_format(FEC_TRANSF, '%d/%m/%Y') as FEC_TRANSF"),
                    'COD_CLAS',
                    'TOT_EXPDTE',
                    'NRO_CUOTA',
                    'IMPORTE',
                    'IND_DBCR',
                    'PERIODO',
                    'NRO_EXPDTE_ORIGINAL',
                    'COD_HOSPIT',
                    'REF_EXTERNA',
                    'OBSERVAC',
                    'JUZGADO',
                    'SECRETARIA',
                    'AUTOS',
                    'DET_FACTURA'
                );
            }

            $items = $items->paginate(50);
            $filtros = $request->except(['_token', 'submit']);
        }

        $viewData = [
            'items' => $items,
            'filtros' => $filtros
        ];

        return view('App.Afip.TransferenciasExternas.panel', ['viewData' => $viewData]);
    }

    public function transferenciasExternasArchivos()
    {

        $items = Afip::select('id', 'path', 'name', 'fecha')
            ->where('tipo', '=', 'HFTEX')
            ->orderBy('fecha', 'desc')
            ->paginate(15);

        $viewData = [
            'items' => $items,
            'tipo' => 'HFTEX'
        ];

        return view('App.Afip.archivos', ['viewData' => $viewData]);
    }

    // EXTRACTO DIARIO
    public function extractoDiarioAbm()
    {

        $viewData = [
            'codigo' => \App\Models\AfipCodigoExtractoDiario::all()
        ];

        return view('App.Afip.ExtractoDiario.abm_codigo', ['viewData' => $viewData]);
    }

    public function extractoDiarioUpdate(Request $request)
    {

        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        if ($request->submit == 'eliminar') {
            $item = \App\Models\AfipCodigoExtractoDiario::find($request->id);
            $item->delete();

            $messageBag->add('success', 'Codigo eliminado con exito.');
        } else {
            $item = null;
            if ($request->id) {
                $item = \App\Models\AfipCodigoExtractoDiario::find($request->id);
                $messageBag->add('success', 'Codigo de extracto diario modificado con exito.');
            } else {
                $item = new \App\Models\AfipCodigoExtractoDiario();
                $messageBag->add('success', 'Codigo de extracto diario agregado con exito.');
            }

            $item->codigo = $request->codigo;
            $item->descripcion = $request->descripcion;
            $item->save();
        }

        return redirect()->route('afip.extracto-diario.abm');
    }

    public function extractoDiarioPanel(Request $request)
    {

        $items = false;
        $fechaDiff = null;
        $filtros = $request->except(['_token', 'submit']);

        $items = AfipDetalleExtractoDiario::leftJoin('afip_codigo_extracto_diario', 'afip_codigo_extracto_diario.codigo', '=', 'afip_detalle_extracto_diario.concepto')
            ->leftJoin('afip', 'afip.id', '=', 'afip_detalle_extracto_diario.file_id')
            ->select(
                'afip.fecha',
                'indicador_db_cr',
                'concepto',
                'afip_codigo_extracto_diario.descripcion as descripcion_concepto',
                'organismo',
                'transferencia',
                'error'
            );

        if ($request->indicador_db_cr) {
            $items = $items->where('indicador_db_cr', '=', $request->indicador_db_cr);
        }

        if ($request->concepto) {
            $items = $items->where('concepto', '=', $request->concepto);
        }

        if ($request->fecha_desde) {
            $items = $items->where('afip.fecha', '>=', $request->fecha_desde);
        }
        if ($request->fecha_hasta) {
            $items = $items->where('afip.fecha', '<=', $request->fecha_hasta);
        }

        $items = $items->orderBy('afip.fecha', 'desc');

        $items = $items->paginate(50);

        $viewData = [
            'items' => $items,
            'filtros' => $filtros
        ];

        return view('App.Afip.ExtractoDiario.panel', ['viewData' => $viewData]);
    }

    public function extractoDiarioPanel2(Request $request)
    {

        $items = false;
        $fechaDiff = null;
        $filtros = $request->except(['_token', 'submit']);

        if (!$request->fecha_desde) {
            $request->fecha_desde = '0000-00-00';
            $filtros['fecha_desde'] = $request->fecha_desde;
        }
        if (!$request->fecha_hasta) {
            $request->fecha_hasta = '0000-00-00';
            $filtros['fecha_hasta'] = $request->fecha_hasta;
        }

        $items = AfipDetalleExtractoDiario::leftJoin('afip_codigo_extracto_diario', 'afip_codigo_extracto_diario.codigo', '=', 'afip_detalle_extracto_diario.concepto')
            ->leftJoin('afip', 'afip.id', '=', 'afip_detalle_extracto_diario.file_id')
            ->select(
                'afip.fecha',
                'indicador_db_cr',
                'concepto',
                'afip_codigo_extracto_diario.descripcion as descripcion_concepto',
                'organismo',
                'transferencia',
                'error'
            );

        if ($request->indicador_db_cr) {
            $items = $items->where('indicador_db_cr', '=', $request->indicador_db_cr);
        }

        if ($request->concepto) {
            $items = $items->where('concepto', '=', $request->concepto);
        }

        if ($request->fecha_desde) {
            $items = $items->where('afip.fecha', '>=', $request->fecha_desde);
        }
        if ($request->fecha_hasta) {
            $items = $items->where('afip.fecha', '<=', $request->fecha_hasta);
        }

        $items = $items->orderBy('afip.fecha', 'desc');

        $items = $items->get();

        $itemsResult = [];

        $conceptos = \App\Models\AfipCodigoExtractoDiario::where('codigo', '=', '01')
            ->orWhere('codigo', '=', '02')
            ->orWhere('codigo', '=', '03')
            ->orWhere('codigo', '=', '06')
            ->orWhere('codigo', '=', '18')
            ->get()
            ->toArray();
        $conceptos[] = ['descripcion' => 'Neto'];
        $conceptos[] = ['descripcion' => 'Acreditado Banco'];

        // agrupo por fecha
        foreach ($items as $key => $tx) {
            if (!isset($itemsResult[$tx['fecha']])) {
                $itemsResult[$tx['fecha']] = [];
                foreach ($conceptos as $key => $concepto) {
                    $itemsResult[$tx['fecha']][$concepto['descripcion']] = 0;
                }
                $itemsResult[$tx['fecha']]['Neto'] = 0;
            }
            $tx['transferencia'] = floatval($tx['transferencia'] / 100);

            $itemsResult[$tx['fecha']][$tx['descripcion_concepto']] += $tx['indicador_db_cr'] == 'C' ? $tx['transferencia'] : -$tx['transferencia'];
            $itemsResult[$tx['fecha']]['Neto'] += $itemsResult[$tx['fecha']][$tx['descripcion_concepto']];
        }

        // agrego acreditacion banco y formato fecha
        foreach ($itemsResult as $key => $value) {
            /*
            foreach ($value as $key2 => $value2) {
                $itemsResult[$key][$key2] = number_format($itemsResult[$key][$key2],2,',','.');
            }
            */

            $acreditadoBanco = \App\Models\AfipExtractoDiarioAcreditacionBanco::where('fecha', '=', $key)->first();

            if ($acreditadoBanco) {
                $itemsResult[$key]['Acreditado Banco'] = $acreditadoBanco['acreditacion_banco'];
            }
        }

        if ($request->submit == 'exportar') {

            // pongo todo en un solo array
            $itemsResult2 = [];
            foreach ($itemsResult as $fecha => $tx) {
                $itemsResult2[] = [
                    'fecha' => $fecha
                ];

                foreach ($tx as $concepto => $value) {
                    $itemsResult2[count($itemsResult2) - 1][$concepto] = $value;
                }
            }

            $columns = array_keys($itemsResult2[0]);
            array_unshift($itemsResult2, $columns);
            $export = new \App\Exports\InvoicesExport($itemsResult2);

            return \Excel::download($export, 'extracto_diario.xlsx');
        }

        $viewData = [
            'items' => $items,
            'conceptos' => $conceptos,
            'filtros' => $filtros,
            'itemsResult' => $itemsResult
        ];

        return view('App.Afip.ExtractoDiario.panel2', ['viewData' => $viewData]);
    }

    function extractoDiarioPanel2InsertUpdateBanco(Request $request)
    {

        $item = \App\Models\AfipExtractoDiarioAcreditacionBanco::where('fecha', '=', $request->fecha)->first();

        if (!$item) {
            $item = new \App\Models\AfipExtractoDiarioAcreditacionBanco();
            $item->fecha = $request->fecha;
        }

        $item->acreditacion_banco = $request->acreditacionBanco;
        $item->save();

        return back();
    }

    public function extractoDiarioArchivos()
    {

        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $messageBag->add('warning', 'Maxima cantidad de archivos por importacion: 20');

        $items = Afip::select('id', 'path', 'name', 'fecha', 'tipo')
            ->where('tipo', '=', 'EXTRACTO-DIARIO')
            ->orWhere('tipo', '=', 'EXTRACTO-DIARIO-IMAGEN')
            ->orderBy('fecha', 'desc')
            ->paginate(15);

        $viewData = [
            'items' => $items,
            'tipo' => 'EXTRACTO-DIARIO'
        ];

        return view('App.Afip.archivos', ['viewData' => $viewData]);
    }

    public function extractoDiarioImportar(Request $request)
    {

        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        if (
            ($request->archivos && count($request->archivos) >= 20)
            || ($request->imagen && count($request->imagen) >= 20)
        ) {
            $messageBag->add('danger', 'Maxima cantidad de archivos por importacion: 20');
            return back();
        }

        $items = [];
        if ($request->imagen) {
            try {
                foreach ($request->imagen as $imagen) {
                    $newFile = new Afip();
                    $newFile->name = $imagen->getClientOriginalName();
                    $newFile->path = $imagen->store("afip");
                    $newFile->path = str_replace("afip/", '', $newFile->path);
                    $newFile->tipo = 'EXTRACTO-DIARIO-IMAGEN';
                    $newFile->fecha = date('Y-m-t', strtotime($request->fecha));
                    $newFile->save();

                    array_push($items, $newFile);
                }
            } catch (\Throwable $th) {
                foreach ($items as $item) {
                    $item->delete();
                }
                $messageBag->add('danger', 'Hubo un error en la importacion. Contacte con el area de sistemas.');

                return back();
            }
        }

        if ($request->archivos) {
            foreach ($request->archivos as $archivo) {
                try {


                    $newFile = new Afip();
                    $newFile->name = $archivo->getClientOriginalName();
                    $newFile->path = $archivo->store("afip");
                    $newFile->path = str_replace("afip/", '', $newFile->path);
                    $newFile->tipo = 'EXTRACTO-DIARIO';
                    $newFile->fecha = '';
                    $newFile->save();

                    array_push($items, $newFile);

                    $file = fopen(storage_path("app/afip/" . $newFile->path), "r");

                    $control = true;

                    // fgets dos veces para saltearse la primera linea
                    $rawRow = fgets($file);
                    if (Afip::where('fecha', '=', substr($rawRow, 10, 10))
                        ->where('tipo', '=', 'EXTRACTO-DIARIO')
                        ->first()
                    ) {
                        $messageBag->add('danger', 'El archivo ' . $newFile->name . ' no se importo debido a que ya existe un extracto diario con fecha ' . substr($rawRow, 10, 10));
                        $newFile->delete();
                    } else {
                        $newFile->fecha = substr($rawRow, 10, 10);
                        $newFile->save();

                        $rawRow = fgets($file);

                        while (!feof($file) && $control) {

                            $item = new AfipDetalleExtractoDiario();

                            $item['file_id'] =          $newFile->id;
                            $item['indicador_db_cr'] =  substr($rawRow, 0, 1);
                            $item['concepto'] =         substr($rawRow, 1, 2);
                            $item['organismo'] =        substr($rawRow, 3, 4);
                            $item['transferencia'] =    substr($rawRow, 7, 15);
                            $item['error'] =            substr($rawRow, 22, 15);

                            $item->save();

                            array_push($items, $item);
                            $rawRow = fgets($file);
                        }
                    }
                } catch (\Throwable $th) {
                    foreach ($items as $item) {
                        $item->delete();
                    }
                    $messageBag->add('danger', 'Hubo un error en la importacion. Contacte con el area de sistemas.');

                    return back();
                }
            }
        }

        $messageBag->add('success', 'Importacion exitosa');
        return back();
    }

    public function extractoDiarioCodigoPost(Request $request)
    {

        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        foreach ($request->codigo as $key => $value) {
            $item = new \App\Models\AfipCodigoExtractoDiario();
            $item->codigo = $request->codigo[$key];
            $item->descripcion = $request->descripcion[$key];
            $item->save();
        }

        $messageBag->add('success', 'Codigos agregados correctamente');

        return redirect()->route('afip.extracto-diario.archivos');
    }

    // REPORTE
    public function reportePanel(Request $request)
    {

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', -1);

        $year = substr($request->periodo, 0, 4);
        $month = substr($request->periodo, 5, 2);

        $itemsDiarias = AfipDetalleTransDiarias::leftJoin('afip', 'afip.id', '=', 'afip_detalle_trans_diarias.file_id')
            ->select(
                'FECPROC AS dia',
                DB::raw("SUM(IF(INDDBCR = 'C',IMPORTE,0)) + afip.diferencia AS credito"),
                DB::raw("SUM(IF(INDDBCR = 'D',IMPORTE,0)) AS debito")
            )
            ->whereYear('FECPROC', '=', $year)
            ->whereMonth('FECPROC', '=', $month)
            ->groupBy('FECPROC')
            ->orderBy('FECPROC', $request->reporteOrder ? $request->reporteOrder : 'asc')
            ->get();

        //dd($itemsDiarias);

        $itemsExternas = AfipDetalleTransExternas::select(
                'FECPROC AS dia',
                DB::raw("SUM(IF(IND_DBCR = 'D',IMPORTE,0)) AS debito_externo")
            )
            ->whereYear('FECPROC', '=', $year)
            ->whereMonth('FECPROC', '=', $month)
            ->groupBy('FECPROC')
            ->orderBy('FECPROC', $request->reporteOrder ? $request->reporteOrder : 'asc')
            ->get();

        $items = [];
        foreach ($itemsDiarias as $key => $value) {
            if (!isset($items[$value['dia']])) {
                $items[$value['dia']] = [
                    'debito' => 0,
                    'credito' => 0,
                    'debito_externo' => 0
                ];
            }
            $items[$value['dia']] = array_merge($items[$value['dia']], [
                'debito' => $value['debito'],
                'credito' => $value['credito']
            ]);
        }
        foreach ($itemsExternas as $key => $value) {
            if (!isset($items[$value['dia']])) {
                $items[$value['dia']] = [
                    'debito' => 0,
                    'credito' => 0,
                    'debito_externo' => 0
                ];
            }
            $items[$value['dia']] = array_merge($items[$value['dia']], [
                'debito_externo' => $value['debito_externo']
            ]);
        }

        $itemsExtracto = AfipDetalleExtractoDiario::leftJoin('afip_codigo_extracto_diario', 'afip_codigo_extracto_diario.codigo', '=', 'afip_detalle_extracto_diario.concepto')
            ->leftJoin('afip', 'afip.id', '=', 'afip_detalle_extracto_diario.file_id')
            ->select(
                'afip.fecha',
                'indicador_db_cr',
                'concepto',
                'afip_codigo_extracto_diario.descripcion as descripcion_concepto',
                'organismo',
                'transferencia',
                'error'
            )
            ->whereYear('afip.fecha', '=', $year)
            ->whereMonth('afip.fecha', '=', $month)
            ->orderBy('afip.fecha', $request->reporteOrder ? $request->reporteOrder : 'asc')
            ->get();

        $itemsResult = [];

        $conceptos = \App\Models\AfipCodigoExtractoDiario::where('codigo', '=', '01')
            ->orWhere('codigo', '=', '02')
            ->orWhere('codigo', '=', '03')
            ->orWhere('codigo', '=', '06')
            ->orWhere('codigo', '=', '18')
            ->get()
            ->toArray();
        $conceptos[] = ['descripcion' => 'Neto'];
        $conceptos[] = ['descripcion' => 'Acreditado Banco'];

        // agrupo por fecha
        foreach ($itemsExtracto as $key => $tx) {
            if (!isset($itemsResult[$tx['fecha']])) {
                $itemsResult[$tx['fecha']] = [];
                foreach ($conceptos as $key => $concepto) {
                    $itemsResult[$tx['fecha']][$concepto['descripcion']] = 0;
                }
                $itemsResult[$tx['fecha']]['Neto'] = 0;
            }
            $tx['transferencia'] = floatval($tx['transferencia'] / 100);

            $itemsResult[$tx['fecha']][$tx['descripcion_concepto']] += $tx['indicador_db_cr'] == 'C' ? $tx['transferencia'] : -$tx['transferencia'];
            $itemsResult[$tx['fecha']]['Neto'] += $itemsResult[$tx['fecha']][$tx['descripcion_concepto']];
        }

        // agrego acreditacion banco y formato fecha
        foreach ($itemsResult as $key => $value) {
            $acreditadoBanco = \App\Models\AfipExtractoDiarioAcreditacionBanco::where('fecha', '=', $key)->first();
            if ($acreditadoBanco) {
                $itemsResult[$key]['Acreditado Banco'] = $acreditadoBanco['acreditacion_banco'];
            }
            $items[$key]['extracto_neto'] = $value['Neto'];
        }

        foreach ($items as $key => $item) {
            $netoCorregido = \App\Models\ExtractoDiarioNeto::where('fecha', '=', $key)->first();
            if ($netoCorregido) {
                $items[$key]['neto_corregido'] = $netoCorregido->correcion_extracto_diario_neto;
            } else {
                $items[$key]['neto_corregido'] = '';
            }
        }

        $viewData = [
            'items' => $items,
            'periodo' => $request->periodo,
            'filtros' => $request->except(['_token', 'submit'])
        ];

        if ($request->submit == 'exportar') {

            return PDF::setOptions(['isPhpEnabled' => true])
                ->loadView('App.Afip.Reporte.pdf', ['viewData' => $viewData])
                ->setPaper('a4', 'landscape')
                ->stream('archivo.pdf');
        }

        return view('App.Afip.Reporte.panel', ['viewData' => $viewData]);
    }

    public function reporteExtractoDiarioNetoSotreUpdate(Request $request)
    {

        $item = \App\Models\ExtractoDiarioNeto::where('fecha', '=', $request->fecha)->first();

        if (!$item) {
            $item = new \App\Models\ExtractoDiarioNeto();
            $item->fecha = $request->fecha;
        }

        $item->correcion_extracto_diario_neto = $request->neto;
        $item->save();

        return back();
    }

    public function cuilPdf(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', -1);

        $desde = $request->desde . '-01';
        $hasta = date('Y-m-t', strtotime($request->hasta . '-01'));

        $afiliado = Afiliado::leftJoin('empresa', 'empresa.cuit', '=', 'afiliado.cuit_empleador')
            ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
            ->leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
            ->leftJoin('provincia', 'provincia.codigo', '=', 'afiliado.provincia_code')
            ->leftJoin('tipo_beneficiario', 'tipo_beneficiario.codigo', '=', 'afiliado.tipo_beneficiario_code')
            ->select(
                'afiliado.numero_documento',
                'afiliado.cuil_titular',
                'afiliado.apellido_nombre',
                'afiliado.cuit_empleador',
                'empresa.denominacion',
                'grupo.codigo as grupo_codigo',
                'grupo.descripcion as grupo_descripcion',
                'filial.codigo as filial_codigo',
                'filial.descripcion as filial_descripcion',
                'provincia.codigo as provincia_codigo',
                'provincia.descripcion as provincia_descripcion',
                'tipo_beneficiario.descripcion as tipo_beneficiario_descripcion'
            )
            ->where('cuil_titular', '=', $request->cuil)
            ->where('cuil', '=', $request->cuil)
            ->orderBy('afiliado.id', 'desc')
            ->first();

        if (!$afiliado) {
            //return response()->json(['Error' => "No existe un afiliado titular con el cuil " . $request->cuil], 404);
        }

        $nomenclaturaAfipDiarias = \App\Models\AportesNomenclatura::where('name', '=', 'Afip Tranferencias Diarias')->first();
        $nomenclaturaAfipNominas = \App\Models\AportesNomenclatura::where('name', '=', 'Afip Nominas DDJJ')->first();

        $itemsDiarias = AfipDetalleTransDiarias::leftJoin('afiliado', function ($query) {
            $query->on('afiliado.cuil_titular', '=', 'afip_detalle_trans_diarias.CUITAPO');
            $query->on('afiliado.cuil', '=', 'afip_detalle_trans_diarias.CUITAPO');
        })
            ->leftJoin('bancos', 'bancos.id_banco', 'afip_detalle_trans_diarias.BANCO')
            ->select(
                DB::raw("'afip' as tipo"),
                'afip_detalle_trans_diarias.PERIODO',
                'afip_detalle_trans_diarias.CUITCONT as cuit',
                'afip_detalle_trans_diarias.CODCONC',
                'afip_detalle_trans_diarias.FECPROC',
                'afip_detalle_trans_diarias.FECREC',
                'afip_detalle_trans_diarias.CUITAPO as cuil',
                'afip_detalle_trans_diarias.IMPORTE',
                'afiliado.apellido_nombre',
                'afip_detalle_trans_diarias.BANCO',
                'bancos.descripcion as banco_descripcion',
                DB::raw("'' as REMOSIMP"),
                DB::raw("'" . $nomenclaturaAfipDiarias->descripcion . "' as nomenclatura")
            )
            ->where('afip_detalle_trans_diarias.CUITAPO', '=', $request->cuil)
            ->where('afip_detalle_trans_diarias.PERIODO', '>=', $desde)
            ->where('afip_detalle_trans_diarias.PERIODO', '<=', $hasta);

        $itemsNominas = AfipDetalleNomina::leftJoin('afiliado', function ($query) {
            $query->on('afiliado.cuil_titular', '=', 'afip_detalle_nomina.CUIL');
            $query->on('afiliado.cuil', '=', 'afip_detalle_nomina.CUIL');
        })
            ->select(
                DB::raw("'afip' as tipo"),
                'afip_detalle_nomina.PERIODO',
                'afip_detalle_nomina.CUIT as cuit',
                DB::raw("'' as CODCONC"),
                'afip_detalle_nomina.FECPROC',
                DB::raw("'' as FECREC"),
                'afip_detalle_nomina.CUIL as cuil',
                DB::raw("'' as IMPORTE"),
                'afiliado.apellido_nombre',
                DB::raw("'' as BANCO"),
                DB::raw("'' as banco_descripcion"),
                'afip_detalle_nomina.REMOSIMP',
                DB::raw("'" . $nomenclaturaAfipNominas->descripcion . "' as nomenclatura")
            )
            ->where('afip_detalle_nomina.CUIL', '=', $request->cuil)
            ->where('afip_detalle_nomina.PERIODO', '>=', $desde)
            ->where('afip_detalle_nomina.PERIODO', '<=', $hasta);

        $items = $itemsDiarias;

        $items = $items->union($itemsNominas);
        $items = $items->orderBy('PERIODO', 'ASC')->get()->toArray();

        $nomenclaturaJustoDaract = \App\Models\AportesNomenclatura::where('name', '=', 'Justo Daract')->first();
        // JUSTO DARACT
        $itemsJustoDaract = \App\Models\AportesJustoDaractDetalle::leftJoin('aportes_justo_daract', 'aportes_justo_daract.id', '=', 'aportes_justo_daract_detalle.file_id')
            ->select(
                DB::raw("'noAfip' as tipo"),
                DB::raw('aportes_justo_daract.fecha as PERIODO'),
                DB::raw("'30999058775' as cuit"),
                DB::raw("'' as CODCONC"),
                DB::raw("aportes_justo_daract.created_at as FECPROC"),
                DB::raw("'' as FECREC"),
                'aportes_justo_daract_detalle.cuil as cuil',
                //DB::raw("'' as IMPORTE"),
                'aportes_justo_daract_detalle.aporte as IMPORTE',
                'aportes_justo_daract_detalle.apellido_nombre',
                DB::raw("'' as BANCO"),
                DB::raw("'' as banco_descripcion"),
                //DB::raw("'' as REMOSIMP"),
                'aportes_justo_daract_detalle.sueldo_bruto as REMOSIMP',

                'aportes_justo_daract_detalle.contribucion',
                DB::raw("'" . $nomenclaturaJustoDaract->descripcion . "' as nomenclatura")
            )
            ->where('aportes_justo_daract.fecha', '>=', $desde)
            ->where('aportes_justo_daract.fecha', '<=', $hasta)
            ->where('aportes_justo_daract_detalle.cuil', '=', $request->cuil)
            ->orderBy('aportes_justo_daract.fecha', 'asc')
            ->get()->toArray();
        //dd($itemsJustoDaract);

        if (count($itemsJustoDaract)) {
            $items = array_merge($items, $itemsJustoDaract);
        }

        // RIO IV
        $nomenclaturaRio4 = \App\Models\AportesNomenclatura::where('name', '=', 'Rio IV')->first();

        $itemsContribucionRio = \App\Models\AportesRio4EmosDetalle::leftJoin('aportes_rio_4_emos', 'aportes_rio_4_emos.id', '=', 'aportes_rio_4_emos_detalle.id_file')
            ->select(
                DB::raw("'noAfip' as tipo"),
                DB::raw('aportes_rio_4_emos.fecha as PERIODO'),
                DB::raw("'30999050685' as cuit"),
                DB::raw("'' as CODCONC"),
                DB::raw("aportes_rio_4_emos.created_at as FECPROC"),
                DB::raw("'' as FECREC"),
                DB::raw("'" . $request->cuil . "' as cuil"),
                DB::raw("'' as IMPORTE"),
                'aportes_rio_4_emos_detalle.apellido_nombre',
                DB::raw("'' as BANCO"),
                DB::raw("'' as banco_descripcion"),
                DB::raw("'' as REMOSIMP"),

                'aportes_rio_4_emos_detalle.monto as contribucion'
            )
            ->where('aportes_rio_4_emos.fecha', '>=', $desde)
            ->where('aportes_rio_4_emos.fecha', '<=', $hasta)
            ->where('aportes_rio_4_emos_detalle.numero_documento', '=', substr($request->cuil, 2, -1))
            ->where(function ($query) {
                $query->where('aportes_rio_4_emos.type', '=', '915 contribuciones');
                $query->orWhere('aportes_rio_4_emos.type', '=', 'SAC contribuciones');
            })
            ->orderBy('aportes_rio_4_emos.fecha', 'asc')
            ->get()
            ->toArray();

        $itemsAporteRio = \App\Models\AportesRio4EmosDetalle::leftJoin('aportes_rio_4_emos', 'aportes_rio_4_emos.id', '=', 'aportes_rio_4_emos_detalle.id_file')
            ->select(
                DB::raw("'noAfip' as tipo"),
                DB::raw('aportes_rio_4_emos.fecha as PERIODO'),
                DB::raw("'30999050685' as cuit"),
                DB::raw("'' as CODCONC"),
                DB::raw("aportes_rio_4_emos.created_at as FECPROC"),
                DB::raw("'' as FECREC"),
                DB::raw("'" . $request->cuil . "' as cuil"),
                'aportes_rio_4_emos_detalle.monto as IMPORTE',
                'aportes_rio_4_emos_detalle.apellido_nombre',
                DB::raw("'' as BANCO"),
                DB::raw("'' as banco_descripcion"),
                "aportes_rio_4_emos_detalle.total_sujeto_retencion as REMOSIMP",
                DB::raw("'" . $nomenclaturaRio4->descripcion . "' as nomenclatura")
            )
            ->where('aportes_rio_4_emos.fecha', '>=', $desde)
            ->where('aportes_rio_4_emos.fecha', '<=', $hasta)
            ->where('aportes_rio_4_emos_detalle.numero_documento', '=', substr($request->cuil, 2, -1))
            ->where(function ($query) {
                $query->where('aportes_rio_4_emos.type', '=', '892 aportes');
                $query->orWhere('aportes_rio_4_emos.type', '=', 'SAC aportes');
            })
            ->orderBy('aportes_rio_4_emos.fecha', 'asc')
            ->get()
            ->toArray();

        //dd($itemsAporteRio);

        $itemsFamiliarRio = \App\Models\AportesRio4EmosDetalle::leftJoin('aportes_rio_4_emos', 'aportes_rio_4_emos.id', '=', 'aportes_rio_4_emos_detalle.id_file')
            ->select(
                DB::raw("'noAfip' as tipo"),
                DB::raw('aportes_rio_4_emos.fecha as PERIODO'),
                DB::raw("'30999050685' as cuit"),
                DB::raw("'' as CODCONC"),
                DB::raw("aportes_rio_4_emos.created_at as FECPROC"),
                DB::raw("'' as FECREC"),
                DB::raw("'" . $request->cuil . "' as cuil"),
                DB::raw("'' as IMPORTE"),
                'aportes_rio_4_emos_detalle.apellido_nombre',
                DB::raw("'' as BANCO"),
                DB::raw("'' as banco_descripcion"),
                DB::raw("'' as REMOSIMP"),

                'aportes_rio_4_emos_detalle.monto as familiar',
                DB::raw("'" . $nomenclaturaRio4->descripcion . "' as nomenclatura")
            )
            ->where('aportes_rio_4_emos.fecha', '>=', $desde)
            ->where('aportes_rio_4_emos.fecha', '<=', $hasta)
            ->where('aportes_rio_4_emos_detalle.numero_documento', '=', substr($request->cuil, 2, -1))
            ->where('aportes_rio_4_emos.type', '=', '896 familiares a cargo')
            ->orderBy('aportes_rio_4_emos.fecha', 'asc')
            ->get()
            ->toArray();
        //dd($itemsFamiliarRio);

        /*
        if (count($itemsAporteRio)) {            
            foreach ($itemsAporteRio as $keyAporte => $aporte) {
                $keyFound = null;
                foreach ($itemsContribucionRio as $keyContribucion => $contribucion) {
                    if ($contribucion['PERIODO'] == $aporte['PERIODO']) {
                        $keyFound = $keyContribucion;
                    }
                }
                if ($keyFound !== null) {
                    $itemsContribucionRio[$keyFound]['REMOSIMP'] = $itemsAporteRio[$keyAporte]['REMOSIMP'];
                    $itemsContribucionRio[$keyFound]['IMPORTE'] = $itemsAporteRio[$keyAporte]['IMPORTE'];
                } else {                    
                    $itemsContribucionRio[] = $itemsAporteRio[$keyAporte];
                }
            }
        }

        if (count($itemsFamiliarRio)) {            
            foreach ($itemsFamiliarRio as $keyFamilia => $familia) {
                $keyFound = null;
                foreach ($itemsContribucionRio as $keyContribucion => $contribucion) {
                    if ($contribucion['PERIODO'] == $familia['PERIODO']) {
                        $keyFound = $keyContribucion;
                    }
                }
                if ($keyFound !== null) {
                    $itemsContribucionRio[$keyFound]['familiar'] = $itemsFamiliarRio[$keyFamilia]['familiar'];
                } else {                    
                    $itemsContribucionRio[] = $itemsFamiliarRio[$keyFamilia];
                }
            }
        }
        */

        //if (count($itemsContribucionRio)) {
        $items = array_merge($items, $itemsContribucionRio);
        $items = array_merge($items, $itemsFamiliarRio);
        $items = array_merge($items, $itemsAporteRio);
        //}

        // APORTES OSSE
        $nomenclaturaOsse = \App\Models\AportesNomenclatura::where('name', '=', 'OSSE')->first();

        $contribucionOsse = \App\Models\AportesOsseDetalle::leftJoin('aportes_osse', 'aportes_osse.id', '=', 'aportes_osse_detalle.file_id')
            ->leftJoin('afiliado', 'afiliado.id', '=', 'aportes_osse_detalle.afiliado_id')
            ->select(
                DB::raw("'noAfip' as tipo"),
                DB::raw('aportes_osse.fecha as PERIODO'),
                'afiliado.cuit_empleador as cuit',
                DB::raw("'' as CODCONC"),
                DB::raw("aportes_osse.created_at as FECPROC"),
                DB::raw("'' as FECREC"),
                DB::raw("'" . $request->cuil . "' as cuil"),
                DB::raw("'' as IMPORTE"),
                'aportes_osse_detalle.apellido_nombre',
                DB::raw("'' as BANCO"),
                DB::raw("'' as banco_descripcion"),
                DB::raw("'' as REMOSIMP"),

                'aportes_osse_detalle.hab_c_apor as contribucion'
                //' as familiar'
            )
            ->where('concepto', '=', 'OSFFENTOS APORTE PATRONAL')
            ->where('aportes_osse.fecha', '>=', $desde)
            ->where('aportes_osse.fecha', '<=', $hasta)
            ->where('afiliado.cuil_titular', '=', $request->cuil)
            ->where('afiliado.cuil', '=', $request->cuil)
            ->get()
            ->toArray();

        foreach ($contribucionOsse as $key => $value) {
            $contribucionOsse[$key]['REMOSIMP'] = (100 * $contribucionOsse[$key]['contribucion']) / 6;
        }


        $aportesOsse = \App\Models\AportesOsseDetalle::leftJoin('aportes_osse', 'aportes_osse.id', '=', 'aportes_osse_detalle.file_id')
            ->leftJoin('afiliado', 'afiliado.id', '=', 'aportes_osse_detalle.afiliado_id')
            ->select(
                DB::raw("'noAfip' as tipo"),
                DB::raw('aportes_osse.fecha as PERIODO'),
                'afiliado.cuit_empleador as cuit',
                DB::raw("'' as CODCONC"),
                DB::raw("aportes_osse.created_at as FECPROC"),
                DB::raw("'' as FECREC"),
                DB::raw("'" . $request->cuil . "' as cuil"),
                'aportes_osse_detalle.desc as IMPORTE',
                'aportes_osse_detalle.apellido_nombre',
                DB::raw("'' as BANCO"),
                DB::raw("'' as banco_descripcion"),
                DB::raw("'' as REMOSIMP"),
                DB::raw("'" . $nomenclaturaOsse->descripcion . "' as nomenclatura")

                //' as familiar'
            )
            ->where('concepto', '=', 'OSFFENTOS RETENCION')
            ->where('aportes_osse.fecha', '>=', $desde)
            ->where('aportes_osse.fecha', '<=', $hasta)
            ->where('afiliado.cuil_titular', '=', $request->cuil)
            ->where('afiliado.cuil', '=', $request->cuil)
            ->get()
            ->toArray();

        $aportes = [];
        foreach ($aportesOsse as $keyAporte => $value) {
            if (!isset($aportes[$value['PERIODO']])) {
                $aportes[$value['PERIODO']] = 0;
            }
            $aportes[$value['PERIODO']] += floatval($aportesOsse[$keyAporte]['IMPORTE']);
        }

        /*
        if (count($contribucionOsse)) {            
            foreach ($contribucionOsse as $keyFamilia => $familia) {
                $keyFound = null;
                foreach ($aportesOsse as $keyContribucion => $contribucion) {
                    if ($contribucion['PERIODO'] == $familia['PERIODO']) {
                        $keyFound = $keyContribucion;
                    }
                }
                if ($keyFound !== null) {
                    $aportesOsse[$keyFound]['contribucion'] = $contribucionOsse[$keyFamilia]['contribucion'];
                } else {                    
                    $aportesOsse[] = $contribucionOsse[$keyFamilia];
                }
            }
        }
        */

        //if (count($aportesOsse)) {
        $items = array_merge($items, $aportesOsse);
        $items = array_merge($items, $contribucionOsse);
        //}

        // VILLA MERCEDES
        $nomenclaturaVillaMercedes = \App\Models\AportesNomenclatura::where('name', '=', 'OSSE')->first();

        $aportesVillaMercedes = \App\Models\AportesVillaMercedesDetalle::leftJoin('aportes_villa_mercedes', 'aportes_villa_mercedes.id', '=', 'aportes_villa_mercedes_detalle.id_file')
            ->leftJoin('afiliado', function ($query) {
                $query->on('afiliado.cuil', '=', 'aportes_villa_mercedes_detalle.cuil');
                $query->on('afiliado.cuil_titular', '=', 'aportes_villa_mercedes_detalle.cuil');
            })
            ->select(
                DB::raw("'noAfip' as tipo"),
                DB::raw('aportes_villa_mercedes.fecha as PERIODO'),
                'afiliado.cuit_empleador as cuit',
                DB::raw("'' as CODCONC"),
                DB::raw("aportes_villa_mercedes.created_at as FECPROC"),
                DB::raw("'' as FECREC"),
                DB::raw("'" . $request->cuil . "' as cuil"),
                DB::raw("aportes_villa_mercedes_detalle.aportes as IMPORTE"),
                'aportes_villa_mercedes_detalle.apellido_nombre',
                DB::raw("'' as BANCO"),
                DB::raw("'' as banco_descripcion"),
                DB::raw("aportes_villa_mercedes_detalle.brutos as REMOSIMP"),

                'aportes_villa_mercedes_detalle.contribucion',
                'aportes_villa_mercedes_detalle.adicional_1_5 as familiar',
                DB::raw("'" . $nomenclaturaVillaMercedes->descripcion . "' as nomenclatura")
            )
            ->where('aportes_villa_mercedes.fecha', '>=', $desde)
            ->where('aportes_villa_mercedes.fecha', '<=', $hasta)
            ->where('afiliado.cuil_titular', '=', $request->cuil)
            ->where('afiliado.cuil', '=', $request->cuil)
            ->get()
            ->toArray();

        $items = array_merge($items, $aportesVillaMercedes);


        usort($items, function ($a, $b) {
            return $a['PERIODO'] <=> $b['PERIODO'];
        });

        $itemsResult = [];
        foreach ($items as $key => $item) {
            if (!isset($itemsResult[$item['cuit']])) {
                $itemsResult[$item['cuit']] = [];
            }
            $itemsResult[$item['cuit']][] = $item;
        }

        $cuitcontResult = [];
        foreach ($itemsResult as $key => $value) {
            $empresa = Empresa::where('cuit', '=', $key)->first();
            if ($empresa) {
                $cuitcontResult[$key] = ['denominacion' => $empresa['denominacion']];
            } else {
                $cuitcontResult[$key] = ['denominacion' => 'Sin datos'];
            }
        }

        if ($request->debug) {
            dd($itemsResult);
        }


        $viewData = [
            'items' => $itemsResult,
            'afiliado' => $afiliado,
            'empresas' => $cuitcontResult,
            'nomenclaturas' => \App\Models\AportesNomenclatura::all(),
            'desde' => $request->desde,
            'hasta' => $request->hasta,
            'origen' => 'cuil'
        ];

        //dd(count($viewData['items']));

        return PDF::setOptions(['isPhpEnabled' => true])
            ->loadView('App.Afip.pdf_cuil', ['viewData' => $viewData])
            ->setPaper('a4', 'landscape')
            ->stream('archivo.pdf');
    }

    public function cuitPdf(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', -1);

        $desde = $request->desde . '-01';
        $hasta = date('Y-m-t', strtotime($request->hasta . '-01'));

        $empresa = Empresa::where('cuit', '=', $request->cuit);

        if (!$empresa) {
            return response()->json(['Error' => "No existe una empresa con cuit " . $request->cuil], 404);
        }

        $nomenclaturaAfipDiarias = \App\Models\AportesNomenclatura::where('name', '=', 'Afip Tranferencias Diarias')->first();
        $nomenclaturaAfipNominas = \App\Models\AportesNomenclatura::where('name', '=', 'Afip Nominas DDJJ')->first();

        $itemsDiarias = AfipDetalleTransDiarias::leftJoin('empresa', function ($query) {
                $query->on('empresa.cuit', '=', 'afip_detalle_trans_diarias.CUITCONT');
            })
            ->leftJoin('bancos', 'bancos.id_banco', 'afip_detalle_trans_diarias.BANCO')
            ->select(
                DB::raw("'afip' as tipo"),
                'afip_detalle_trans_diarias.PERIODO',
                'afip_detalle_trans_diarias.CUITCONT as cuit',
                'afip_detalle_trans_diarias.CODCONC',
                'afip_detalle_trans_diarias.FECPROC',
                'afip_detalle_trans_diarias.FECREC',
                'afip_detalle_trans_diarias.CUITAPO as cuil',
                'afip_detalle_trans_diarias.IMPORTE',
                'empresa.denominacion',
                'afip_detalle_trans_diarias.BANCO',
                'bancos.descripcion as banco_descripcion',
                DB::raw("'' as REMOSIMP"),
                DB::raw("'" . $nomenclaturaAfipDiarias->descripcion . "' as nomenclatura")
            )
            ->where('afip_detalle_trans_diarias.CUITCONT', '=', $request->cuit)
            ->where('afip_detalle_trans_diarias.PERIODO', '>=', $desde)
            ->where('afip_detalle_trans_diarias.PERIODO', '<=', $hasta);

        //dd($itemsDiarias->get());

        $itemsNominas = AfipDetalleNomina::leftJoin('empresa', function ($query) {
                $query->on('empresa.cuit', '=', 'afip_detalle_nomina.CUIT');
            })
            ->select(
                DB::raw("'afip' as tipo"),
                'afip_detalle_nomina.PERIODO',
                'afip_detalle_nomina.CUIT as cuit',
                DB::raw("'' as CODCONC"),
                'afip_detalle_nomina.FECPROC',
                DB::raw("'' as FECREC"),
                'afip_detalle_nomina.CUIL as cuil',
                DB::raw("'' as IMPORTE"),
                'empresa.denominacion',
                DB::raw("'' as BANCO"),
                DB::raw("'' as banco_descripcion"),
                'afip_detalle_nomina.REMOSIMP',
                DB::raw("'" . $nomenclaturaAfipNominas->descripcion . "' as nomenclatura")
            )
            ->where('afip_detalle_nomina.CUIT', '=', $request->cuit)
            ->where('afip_detalle_nomina.PERIODO', '>=', $desde)
            ->where('afip_detalle_nomina.PERIODO', '<=', $hasta);

        $items = $itemsDiarias;

        $items = $items->union($itemsNominas);
        $items = $items->orderBy('PERIODO', 'ASC')->get()->toArray();

        if ($request->cuit == '30999058775') {
            // JUSTO DARACT
            $nomenclaturaJustoDaract = \App\Models\AportesNomenclatura::where('name', '=', 'Justo Daract')->first();
            $itemsJustoDaract = \App\Models\AportesJustoDaractDetalle::leftJoin('aportes_justo_daract', 'aportes_justo_daract.id', '=', 'aportes_justo_daract_detalle.file_id')
                ->select(
                    DB::raw("'noAfip' as tipo"),
                    DB::raw('aportes_justo_daract.fecha as PERIODO'),
                    DB::raw("'30999058775' as cuit"),
                    DB::raw("'' as CODCONC"),
                    DB::raw("aportes_justo_daract.created_at as FECPROC"),
                    DB::raw("'' as FECREC"),
                    'aportes_justo_daract_detalle.cuil as cuil',
                    //DB::raw("'' as IMPORTE"),
                    'aportes_justo_daract_detalle.aporte as IMPORTE',
                    'aportes_justo_daract_detalle.apellido_nombre',
                    DB::raw("'' as BANCO"),
                    DB::raw("'' as banco_descripcion"),
                    //DB::raw("'' as REMOSIMP"),
                    'aportes_justo_daract_detalle.sueldo_bruto as REMOSIMP',

                    'aportes_justo_daract_detalle.contribucion',
                    DB::raw("'" . $nomenclaturaJustoDaract->descripcion . "' as nomenclatura")
                )
                ->where('aportes_justo_daract.fecha', '>=', $desde)
                ->where('aportes_justo_daract.fecha', '<=', $hasta)
                ->where('aportes_justo_daract_detalle.cuil', '=', $request->cuil)
                ->orderBy('aportes_justo_daract.fecha', 'asc')
                ->get()->toArray();

            //dd($itemsJustoDaract);

            if (count($itemsJustoDaract)) {
                $items = array_merge($items, $itemsJustoDaract);
            }
        }

        if ($request->cuit == '30999050685') {
            // RIO IV
            $nomenclaturaRio4 = \App\Models\AportesNomenclatura::where('name', '=', 'Rio IV')->first();

            $itemsContribucionRio = \App\Models\AportesRio4EmosDetalle::leftJoin('aportes_rio_4_emos', 'aportes_rio_4_emos.id', '=', 'aportes_rio_4_emos_detalle.id_file')
                ->select(
                    DB::raw("'noAfip' as tipo"),
                    DB::raw('aportes_rio_4_emos.fecha as PERIODO'),
                    DB::raw("'30999050685' as cuit"),
                    DB::raw("'' as CODCONC"),
                    DB::raw("aportes_rio_4_emos.created_at as FECPROC"),
                    DB::raw("'' as FECREC"),
                    DB::raw("'' as cuil"),
                    DB::raw("'' as IMPORTE"),
                    'aportes_rio_4_emos_detalle.apellido_nombre',
                    DB::raw("'' as BANCO"),
                    DB::raw("'' as banco_descripcion"),
                    DB::raw("'' as REMOSIMP"),

                    'aportes_rio_4_emos_detalle.monto as contribucion'
                )
                ->where('aportes_rio_4_emos.fecha', '>=', $desde)
                ->where('aportes_rio_4_emos.fecha', '<=', $hasta)
                ->where(function ($query) {
                    $query->where('aportes_rio_4_emos.type', '=', '915 contribuciones');
                    $query->orWhere('aportes_rio_4_emos.type', '=', 'SAC contribuciones');
                })
                ->orderBy('aportes_rio_4_emos.fecha', 'asc')
                ->get()
                ->toArray();

            $itemsAporteRio = \App\Models\AportesRio4EmosDetalle::leftJoin('aportes_rio_4_emos', 'aportes_rio_4_emos.id', '=', 'aportes_rio_4_emos_detalle.id_file')
                ->select(
                    DB::raw("'noAfip' as tipo"),
                    DB::raw('aportes_rio_4_emos.fecha as PERIODO'),
                    DB::raw("'30999050685' as cuit"),
                    DB::raw("'' as CODCONC"),
                    DB::raw("aportes_rio_4_emos.created_at as FECPROC"),
                    DB::raw("'' as FECREC"),
                    DB::raw("'' as cuil"),
                    'aportes_rio_4_emos_detalle.monto as IMPORTE',
                    'aportes_rio_4_emos_detalle.apellido_nombre',
                    DB::raw("'' as BANCO"),
                    DB::raw("'' as banco_descripcion"),
                    "aportes_rio_4_emos_detalle.total_sujeto_retencion as REMOSIMP",
                    DB::raw("'" . $nomenclaturaRio4->descripcion . "' as nomenclatura")
                )
                ->where('aportes_rio_4_emos.fecha', '>=', $desde)
                ->where('aportes_rio_4_emos.fecha', '<=', $hasta)
                ->where(function ($query) {
                    $query->where('aportes_rio_4_emos.type', '=', '892 aportes');
                    $query->orWhere('aportes_rio_4_emos.type', '=', 'SAC aportes');
                })
                ->orderBy('aportes_rio_4_emos.fecha', 'asc')
                ->get()
                ->toArray();

            $itemsFamiliarRio = \App\Models\AportesRio4EmosDetalle::leftJoin('aportes_rio_4_emos', 'aportes_rio_4_emos.id', '=', 'aportes_rio_4_emos_detalle.id_file')
                ->select(
                    DB::raw("'noAfip' as tipo"),
                    DB::raw('aportes_rio_4_emos.fecha as PERIODO'),
                    DB::raw("'30999050685' as cuit"),
                    DB::raw("'' as CODCONC"),
                    DB::raw("aportes_rio_4_emos.created_at as FECPROC"),
                    DB::raw("'' as FECREC"),
                    DB::raw("'' as cuil"),
                    DB::raw("'' as IMPORTE"),
                    'aportes_rio_4_emos_detalle.apellido_nombre',
                    DB::raw("'' as BANCO"),
                    DB::raw("'' as banco_descripcion"),
                    DB::raw("'' as REMOSIMP"),

                    'aportes_rio_4_emos_detalle.monto as familiar',
                    DB::raw("'" . $nomenclaturaRio4->descripcion . "' as nomenclatura")
                )
                ->where('aportes_rio_4_emos.fecha', '>=', $desde)
                ->where('aportes_rio_4_emos.fecha', '<=', $hasta)
                ->where('aportes_rio_4_emos.type', '=', '896 familiares a cargo')
                ->orderBy('aportes_rio_4_emos.fecha', 'asc')
                ->get()
                ->toArray();

            $items = array_merge($items, $itemsContribucionRio);
            $items = array_merge($items, $itemsFamiliarRio);
            $items = array_merge($items, $itemsAporteRio);
        }

        if ($request->cuit == '') {
            // APORTES OSSE
            $nomenclaturaOsse = \App\Models\AportesNomenclatura::where('name', '=', 'OSSE')->first();
            $contribucionOsse = \App\Models\AportesOsseDetalle::leftJoin('aportes_osse', 'aportes_osse.id', '=', 'aportes_osse_detalle.file_id')
                ->leftJoin('afiliado', 'afiliado.id', '=', 'aportes_osse_detalle.afiliado_id')
                ->select(
                    DB::raw("'noAfip' as tipo"),
                    DB::raw('aportes_osse.fecha as PERIODO'),
                    'afiliado.cuit_empleador as cuit',
                    DB::raw("'' as CODCONC"),
                    DB::raw("aportes_osse.created_at as FECPROC"),
                    DB::raw("'' as FECREC"),
                    DB::raw("'' as cuil"),
                    DB::raw("'' as IMPORTE"),
                    'aportes_osse_detalle.apellido_nombre',
                    DB::raw("'' as BANCO"),
                    DB::raw("'' as banco_descripcion"),
                    DB::raw("'' as REMOSIMP"),

                    'aportes_osse_detalle.hab_c_apor as contribucion'
                )
                ->where('concepto', '=', 'OSFFENTOS APORTE PATRONAL')
                ->where('aportes_osse.fecha', '>=', $desde)
                ->where('aportes_osse.fecha', '<=', $hasta)
                ->get()
                ->toArray();

            foreach ($contribucionOsse as $key => $value) {
                $contribucionOsse[$key]['REMOSIMP'] = (100 * $contribucionOsse[$key]['contribucion']) / 6;
            }


            $aportesOsse = \App\Models\AportesOsseDetalle::leftJoin('aportes_osse', 'aportes_osse.id', '=', 'aportes_osse_detalle.file_id')
                ->leftJoin('afiliado', 'afiliado.id', '=', 'aportes_osse_detalle.afiliado_id')
                ->select(
                    DB::raw("'noAfip' as tipo"),
                    DB::raw('aportes_osse.fecha as PERIODO'),
                    'afiliado.cuit_empleador as cuit',
                    DB::raw("'' as CODCONC"),
                    DB::raw("aportes_osse.created_at as FECPROC"),
                    DB::raw("'' as FECREC"),
                    DB::raw("'' as cuil"),
                    'aportes_osse_detalle.desc as IMPORTE',
                    'aportes_osse_detalle.apellido_nombre',
                    DB::raw("'' as BANCO"),
                    DB::raw("'' as banco_descripcion"),
                    DB::raw("'' as REMOSIMP"),

                    DB::raw("'" . $nomenclaturaOsse->descripcion . "' as nomenclatura")
                )
                ->where('concepto', '=', 'OSFFENTOS RETENCION')
                ->where('aportes_osse.fecha', '>=', $desde)
                ->where('aportes_osse.fecha', '<=', $hasta)
                ->get()
                ->toArray();

            $aportes = [];
            foreach ($aportesOsse as $keyAporte => $value) {
                if (!isset($aportes[$value['PERIODO']])) {
                    $aportes[$value['PERIODO']] = 0;
                }
                $aportes[$value['PERIODO']] += floatval($aportesOsse[$keyAporte]['IMPORTE']);
            }

            $items = array_merge($items, $aportesOsse);
            $items = array_merge($items, $contribucionOsse);
        }

        if ($request->cuit == '') {
            // VILLA MERCEDES
            $nomenclaturaVillaMercedes = \App\Models\AportesNomenclatura::where('name', '=', 'OSSE')->first();
            $aportesVillaMercedes = \App\Models\AportesVillaMercedesDetalle::leftJoin('aportes_villa_mercedes', 'aportes_villa_mercedes.id', '=', 'aportes_villa_mercedes_detalle.id_file')
                ->leftJoin('afiliado', function ($query) {
                    $query->on('afiliado.cuil', '=', 'aportes_villa_mercedes_detalle.cuil');
                    $query->on('afiliado.cuil_titular', '=', 'aportes_villa_mercedes_detalle.cuil');
                })
                ->select(
                    DB::raw("'noAfip' as tipo"),
                    DB::raw('aportes_villa_mercedes.fecha as PERIODO'),
                    'afiliado.cuit_empleador as cuit',
                    DB::raw("'' as CODCONC"),
                    DB::raw("aportes_villa_mercedes.created_at as FECPROC"),
                    DB::raw("'' as FECREC"),
                    DB::raw("'' as cuil"),
                    DB::raw("aportes_villa_mercedes_detalle.aportes as IMPORTE"),
                    'aportes_villa_mercedes_detalle.apellido_nombre',
                    DB::raw("'' as BANCO"),
                    DB::raw("'' as banco_descripcion"),
                    DB::raw("aportes_villa_mercedes_detalle.brutos as REMOSIMP"),

                    'aportes_villa_mercedes_detalle.contribucion',
                    'aportes_villa_mercedes_detalle.adicional_1_5 as familiar',
                    DB::raw("'" . $nomenclaturaVillaMercedes->descripcion . "' as nomenclatura")
                )
                ->where('aportes_villa_mercedes.fecha', '>=', $desde)
                ->where('aportes_villa_mercedes.fecha', '<=', $hasta)
                ->get()
                ->toArray();

            $items = array_merge($items, $aportesVillaMercedes);
        }

        usort($items, function ($a, $b) {
            return $a['PERIODO'] <=> $b['PERIODO'];
        });

        $itemsResult = [];
        foreach ($items as $key => $item) {
            if (!isset($itemsResult[$item['cuit']])) {
                $itemsResult[$item['cuit']] = [];
            }
            $itemsResult[$item['cuit']][] = $item;
        }

        $cuitcontResult = [];
        foreach ($itemsResult as $key => $value) {
            $empresa = Empresa::where('cuit', '=', $key)->first();
            if ($empresa) {
                $cuitcontResult[$key] = ['denominacion' => $empresa['denominacion']];
            } else {
                $cuitcontResult[$key] = ['denominacion' => 'Sin datos'];
            }
        }

        if ($request->debug) {
            dd($itemsResult);
        }

        $viewData = [
            'items' => $itemsResult,
            'afiliado' => null,
            'empresas' => $cuitcontResult,
            'nomenclaturas' => \App\Models\AportesNomenclatura::all(),
            'desde' => $request->desde,
            'hasta' => $request->hasta,
            'origen' => 'cuit'
        ];

        return PDF::setOptions(['isPhpEnabled' => true])
            ->loadView('App.Afip.pdf_cuil', ['viewData' => $viewData])
            ->setPaper('a4', 'landscape')
            ->stream('archivo.pdf');
    }

    // EMPRESA
    public function panelEmpresa(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = [];

        $query = AportesEmpresa::query();

        if ($request->cuit) {
            $query = $query->where('cuit', '=', $request->cuit);
        }
        if ($request->cuil) {
            $query = $query->where('cuil', '=', $request->cuil);
        }
        if ($request->fecha_desde && $request->fecha_hasta) {
            $query = $query->where('fecha', '>=', $request->fecha_desde);
            $query = $query->where('fecha', '<=', $request->fecha_hasta);
        }

        if ($request->cuit || $request->cuil || ($request->fecha_desde && $request->fecha_hasta)) {
            $items = $query->paginate(50);
            if (count($items) == 0) {
                $messageBag->add('warning', 'Sin registros');
            }
        } else {
            $items = [];
        }

        $viewData = [
            "items" => $items,
            "request" => $request->all()
        ];

        //dd($items);

        return view('App.Afip.Empresa.panel', ['viewData' => $viewData]);
    }

    public function showInsertEmpresa()
    {

        $empresa = Empresa::select(
            'cuit',
            'denominacion'
        )
            ->where('no_afip', '=', true)
            ->get();

        $viewData = [
            'empresa' => $empresa
        ];

        return view('App.Afip.Empresa.insert', ['viewData' => $viewData]);
    }

    public function insertEmpresa(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $empresa = Empresa::where('cuit', '=', $request->cuit)->first();
        $empresa->no_afip = true;
        $empresa->save();

        foreach ($request->cuil as $key => $value) {
            $item = new AportesEmpresa();
            $item->cuit = $request->cuit;
            $item->denominacion = $empresa->denominacion;
            $item->cuil = $request->cuil[$key];
            $item->apellido_nombre = $request->apNom[$key];
            $item->fecha = $request->fecha;
            $item->aporte = $request->aporte[$key];
            $item->contribucion = $request->contribucion[$key];
            $item->nomina = $request->nomina[$key];
            $item->save();
        }

        $messageBag->add('success', 'Aporte cargado con exito.');

        return redirect()->route('aportes.no-afip.show-insert');
    }

    public function noAfipEmpresa()
    {

        $items = Empresa::select(
            'cuit',
            'denominacion'
        )
            ->where('no_afip', '=', true)
            ->paginate(50);

        $viewData = [
            'items' => $items
        ];

        return view('App.Afip.Empresa.no_afip', ['viewData' => $viewData]);
    }

    public function importacionCsv(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $newFile = new ArchivosAportes();
        $newFile->name = $request->aportesCsv->getClientOriginalName();
        $newFile->path = $request->aportesCsv->store("aportes");
        $newFile->save();

        $array = array_map(function ($v) {
            return str_getcsv($v, ',');
        }, file(storage_path('app/' . $newFile->path)));

        array_shift($array);

        $saved = [];

        try {
            for ($i = 0; $i < count($array); $i++) {
                $item = $array[$i];

                // TO NOT LOOSE SPECIAL CHARACTER
                for ($j = 0; $j < count($item); $j++) {
                    $item[$j] = utf8_encode($item[$j]);
                }

                $newAporte = new AportesEmpresa();
                $newAporte->cuit = $request->cuit;
                $newAporte->denominacion = $request->denominacion;
                $newAporte->cuil = $item[0];
                $newAporte->apellido_nombre = $item[1];
                $newAporte->fecha = (\DateTime::createFromFormat('d/m/Y', $item[2]))->format('Y-m-d');
                $newAporte->aporte = (float) str_replace(',', '.', $item[3]);
                $newAporte->contribucion = (float) str_replace(',', '.', $item[4]);
                $newAporte->nomina = (float) str_replace(',', '.', $item[5]);
                $newAporte->save();

                array_push($saved, $newAporte);
            }
        } catch (\Throwable $th) {

            for ($i = 0; $i < count($saved); $i++) {
                $saved[$i]->delete();
            }
            $newFile->delete();

            $messageBag->add('danger', 'Hubo un error en la importacion, contacte con el area de sistemas.');
            return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
        }

        $messageBag->add('success', 'Aportes importados con exito.');
        return redirect()->route('novedades.get-index', ['sub_page' => 'recibidas']);
    }

    // EXPORTACION APORTES
    public function excel(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', -1);

        /*
        $items = AfipDetalleTransDiarias::
            join('transferencias_osde',function($query){
                $query->on('transferencias_osde.cuil','=','afip_detalle_trans_diarias.CUITAPO');
                $query->orOn('transferencias_osde.cuil','=','afip_detalle_trans_diarias.CUITCONT');
            })
            ->select(
                'afip_detalle_trans_diarias.CUITCONT',
                'transferencias_osde.cuil',
                'transferencias_osde.apellido_nombre',
                'transferencias_osde.importe as osde',
                DB::raw("SUM(afip_detalle_trans_diarias.IMPORTE) as afip")
            )
            ->where('afip_detalle_trans_diarias.FECPROC','>=',$request->desde)
            ->where('afip_detalle_trans_diarias.FECPROC','<=',$request->hasta)
            ->where('transferencias_osde.periodo','>=',$request->desde)
            ->where('transferencias_osde.periodo','<=',$request->hasta)
            ->groupBy('transferencias_osde.cuil');
            //->where('transferencias_osde.cuil','!=',null);
            //->leftJoin('afiliado','afiliado.cuil','=','afip_transferencias_diarias_osde.cuil')
            //->leftJoin('empresa','empresa.cuit','=','afip_transferencias_diarias_osde.cuit')
            //->select('afip_transferencias_diarias_osde')
            
            //->where(function($query){
            //    $query->where('afiliado.sub_grupo_code','=','01');
            //    $query->orWhere('empresa.codigo_sub_grupo','=','01');
            //})
            //->where('afip_detalle_trans_diarias.INDDBCR','=','C')
            //->where('afip_detalle_trans_diarias.FECPROC','>=',$request->desde)
            //->where('afip_detalle_trans_diarias.FECPROC','<=',$request->hasta)
            //->where('archivos_osde.fecha','>=',$request->desde)
            //->where('archivos_osde.fecha','<=',$request->hasta)
            //->whereNull('archivos_osde.deleted_at')
            //->whereNUll('transferencias_osde.deleted_at')
            
            //->sum('importe');
        //dd($osde);
        */


        $items = AfipDetalleTransDiarias::leftJoin('empresa', 'empresa.cuit', '=', 'afip_detalle_trans_diarias.CUITCONT')
            ->leftJoin('afiliado', function ($query) {
                $query->on('afiliado.cuil_titular', '=', 'afip_detalle_trans_diarias.CUITAPO');
                $query->on('afiliado.cuil', '=', 'afip_detalle_trans_diarias.CUITAPO');
            })
            ->leftJoin('bancos', 'bancos.id_banco', '=', 'afip_detalle_trans_diarias.BANCO')
            ->leftJoin('banco_codigo', 'banco_codigo.codigo', '=', 'afip_detalle_trans_diarias.CODCONC')
            ->leftJoin('sub_grupo', function ($query) {
                $query->on('sub_grupo.codigo', '=', 'afiliado.sub_grupo_code');
                $query->where('afiliado.sub_grupo_code', '!=', '99');
            })
            ->leftJoin('provincia', 'provincia.codigo', '=', 'afiliado.provincia_code')
            ->leftJoin('afip_codigo_transferencia', 'afip_codigo_transferencia.codigo', '=', 'afip_detalle_trans_diarias.CODCONC')
            ->select(
                'afip_detalle_trans_diarias.PERIODO as periodo',
                'afip_detalle_trans_diarias.FECPROC as fecproc',
                'afip_detalle_trans_diarias.CUITCONT as cuitcont',
                'empresa.denominacion as razon',
                'empresa.localidad as localidad',
                'afip_detalle_trans_diarias.CUITAPO as cuitapo',
                'afiliado.apellido_nombre as apellido_nombre',
                'afip_detalle_trans_diarias.BANCO as id_banco',
                'bancos.descripcion as banco',
                'afip_detalle_trans_diarias.INDDBCR as inddbcr',
                'afip_detalle_trans_diarias.IMPORTE as importe',
                'afip_detalle_trans_diarias.CODCONC as codconc',
                'afip_codigo_transferencia.descripcion as coddenomina',
                'afiliado.sub_grupo_code as grupo',
                'sub_grupo.descripcion as grupo_descripcion'

                //'afiliado.provincia_code as codprovincia',
                //'provincia.descripcion as provinciadenomina',
                //'afiliado.activo'
            )
            ->where('FECPROC', '>=', $request->desde)
            ->where('FECPROC', '<=', $request->hasta)
            ->where('afip_detalle_trans_diarias.INDDBCR', '=', 'C')
            ->groupBy('afip_detalle_trans_diarias.id')
            ->orderBy('afiliado.sub_grupo_code', 'asc')
            ->orderBy('afip_detalle_trans_diarias.CUITCONT', 'asc')
            ->orderBy('afip_detalle_trans_diarias.CUITAPO', 'asc');

        if ($request->grupo) {
            $items = $items->where('afiliado.sub_grupo_code', '=', $request->grupo);
        }
        if ($request->provincia) {
            $items = $items->where('afiliado.provincia_code', '=', $request->provincia);
        }


        // EXPORTAR EXCEL
        $itemsExport = $items->get()->toArray();
        if (isset($itemsExport[0])) {
            $columns = array_keys($itemsExport[0]);
            array_unshift($itemsExport, $columns);
            $export = new \App\Exports\InvoicesExport($itemsExport);

            $fileName = $request->FECPROC ? $request->FECPROC . '_' : '';
            return \Excel::download($export, $fileName . 'afip_transferencias_diarias.xlsx');
        } else {
            $messageBag->add('danger', 'Sin registros.');
            return 'nada';
        }
    }

    public function deleteFile($id)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $file = Afip::find($id);
        $items = [];

        switch ($file['tipo']) {
            case 'DDJJ-NOMINAS':
                $items = AfipDetalleNomina::where('file_id', '=', $file['id'])->get();
                break;
            case 'DDJJ-PADRON':
                $items = AfipDetalleDDJJPadron::where('file_id', '=', $file['id'])->get();
                break;
            case 'HFTRANSF-DGI':
                $items = AfipDetalleTransDiarias::where('file_id', '=', $file['id'])->get();
                break;
            case 'HFTEX':
                $items = AfipDetalleTransExternas::where('file_id', '=', $file['id'])->get();
                break;
            case 'EXTRACTO-DIARIO':
                $items = AfipDetalleExtractoDiario::where('file_id', '=', $file['id'])->get();
                break;

            default:
                # code...
                break;
        }

        foreach ($items as $item) {
            $item->delete();
        }

        $file->delete();

        $messageBag->add('success', 'Archivo ' . $file['name'] . ' eliminado con exito.');

        return back();
    }

    public function liquidacionPdf(Request $request)
    {

        $items = Afiliado::leftJoin('afip_detalle_trans_diarias', 'afip_detalle_trans_diarias.CUITAPO', '=', 'afiliado.cuil')
            ->leftJoin('afip_codigo_transferencia', 'afip_codigo_transferencia.codigo', '=', 'afip_detalle_trans_diarias.CODCONC')
            ->select(
                'afip_detalle_trans_diarias.INDDBCR',
                'afip_detalle_trans_diarias.CODCONC',
                'afip_detalle_trans_diarias.IMPORTE',
                'afip_codigo_transferencia.descripcion'
            )
            ->where('afiliado.grupo_code', '=', $request->grupo)
            ->where('afip_detalle_trans_diarias.id', '!=', null)
            ->whereYear('afip_detalle_trans_diarias.FECPROC', '=', substr($request->periodo, 0, 4))
            ->whereMonth('afip_detalle_trans_diarias.FECPROC', '=', substr($request->periodo, 5, 2))
            ->groupBy('afip_detalle_trans_diarias.CODCONC')
            ->get();

        $grupo = \App\Models\Grupo::select('descripcion')->where('codigo', '=', $request->grupo)->first();

        $viewData = [
            'items' => $items,
            'grupo' => $grupo
        ];

        //dd($items);

        return PDF::setOptions(['isPhpEnabled' => true])
            ->loadView('App.Afip.pdf_liquidacion', ['viewData' => $viewData])
            ->setPaper('a4')
            ->stream('liquidacion.pdf');
    }

    public function impagos(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', -1);

        $filtros = $request->all();

        if (!isset($filtros['fecha'])) {
            $request->fecha = 'l1';
            $filtros['fecha'] = '4';
        } else {
            switch ($request->fecha) {
                case 'l1':
                    $filtros['fecha'] = '4';
                    break;
                case 'l2':
                    $filtros['fecha'] = '7';
                    break;
                case 'l3':
                    $filtros['fecha'] = '7';
                    break;
                default:
                    break;
            }
        }
        $filtros['months'] = $filtros['fecha'];
        if ($request->fecha == 'l3') {
            $filtros['tipo_beneficiario'] = ['00', '01'];
        } else {
            $filtros['tipo_beneficiario'] = ['00', '01', '04', '05', '07'];
        }

        $fechaLimite = date('Y-m-01', strtotime("-" . $filtros['fecha'] . " months"));

        //dd($fechaLimite, $lastMonth);

        $items = Afiliado::leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
            ->leftJoin('tipo_beneficiario', 'tipo_beneficiario.codigo', '=', 'afiliado.tipo_beneficiario_code')
            ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
            ->leftJoin('inspeccion_afip', function ($query) use ($request) {
                $query->on('inspeccion_afip.afiliado_id', '=', 'afiliado.id');
                $query->where('inspeccion_afip.listado', '=', $request->fecha);
            })
            ->leftJoin('empresa', 'empresa.cuit', '=', 'afiliado.cuit_empleador')
            ->select(
                'afiliado.id',
                'inspeccion_afip.checked as inspeccion',
                'inspeccion_afip.listado as inspeccion_listado',
                'afiliado.filial_code as filial_codigo',
                'filial.descripcion as filial',
                'afiliado.grupo_code as grupo_codigo',
                'grupo.descripcion as grupo',
                'afiliado.cuil_titular',
                'afiliado.apellido_nombre',
                'afiliado.alta',
                DB::raw('TIMESTAMPDIFF(YEAR, afiliado.fecha_nacimiento, CURDATE()) AS edad'),
                'afiliado.tipo_beneficiario_code as tipo_beneficiario_codigo',
                'tipo_beneficiario.descripcion as tipo_beneficiario',
                'afiliado.cuit_empleador as cuit',
                'empresa.denominacion as razon_social'
            )
            ->where('afiliado.activo', '=', true)
            ->where('afiliado.tipo_parentesco_code', '=', '00');

        if (str_contains($request->submit, ('exportar_inspeccion'))) {
            $items = $items->where('inspeccion_afip.checked', '=', true);
        }

        $items = $items->where(function ($query) use ($filtros) {
            $query->where('afiliado.tipo_beneficiario_code', '=', $filtros['tipo_beneficiario'][0]);
            for ($i = 1; $i < count($filtros['tipo_beneficiario']); $i++) {
                $query->orWhere('afiliado.tipo_beneficiario_code', '=', $filtros['tipo_beneficiario'][$i]);
            }
        });

        $items = $items->get()->toArray();

        $itemsResult = [];

        foreach ($items as $key => $item) {
            $items[$key]['afip_detalle_trans_diarias'] = AfipDetalleTransDiarias::select('afip_detalle_trans_diarias.PERIODO')
                ->where('afip_detalle_trans_diarias.CUITAPO', '=', $item['cuil_titular'])
                ->orderBy('afip_detalle_trans_diarias.PERIODO', 'DESC')
                ->get()
                ->toArray();

            $items[$key]['fecha_diaria_val'] = null;
            if (count($items[$key]['afip_detalle_trans_diarias'])) {
                $items[$key]['fecha_diaria_val'] = $items[$key]['afip_detalle_trans_diarias'][0]['PERIODO'];
            }

            $items[$key]['afip_detalle_nomina'] = AfipDetalleNomina::select('afip_detalle_nomina.PERIODO')
                ->where('afip_detalle_nomina.CUIL', '=', $item['cuil_titular'])
                ->orderBy('afip_detalle_nomina.PERIODO', 'DESC')
                ->get()
                ->toArray();

            $items[$key]['fecha_nomina_val'] = null;
            if (count($items[$key]['afip_detalle_nomina'])) {
                $items[$key]['fecha_nomina_val'] = $items[$key]['afip_detalle_nomina'][0]['PERIODO'];
            }

            // SIN APORTE NI DDJJ 3 MESES
            if ($request->fecha == 'l1') {
                $periodoBuscado = date('Y-m-01', strtotime(date('Y-m-d') . '-4 months'));
                if ($items[$key]['fecha_nomina_val'] < $periodoBuscado && $items[$key]['fecha_diaria_val'] < $periodoBuscado) {
                    $itemsResult[] = $items[$key];
                }
            }

            // SIN APORTE O DDJJ 6 meses
            if ($request->fecha == 'l2') {
                $periodoBuscado = date('Y-m-01', strtotime(date('Y-m-d') . '-7 months'));
                if (
                    $items[$key]['fecha_nomina_val'] < $periodoBuscado || $items[$key]['fecha_diaria_val'] < $periodoBuscado
                ) {
                    $itemsResult[] = $items[$key];
                }
            }

            // LISTADO INSPECCION CON DDJJ SIN APORTE
            if ($request->fecha == 'l3') {
                $periodoBuscado = date('Y-m', strtotime(date('Y-m-d') . '-7 months'));
                for ($i = 2; $i < count($items[$key]['afip_detalle_nomina']); $i++) {
                    $periodoNomina = substr($items[$key]['afip_detalle_nomina'][$i]['PERIODO'], 0, 7);
                    if ($periodoNomina >= $periodoBuscado) {
                        $found = false;
                        for ($x = 0; $x < count($items[$key]['afip_detalle_trans_diarias']) && !$found; $x++) {
                            $periodoDiaria = substr($items[$key]['afip_detalle_trans_diarias'][$x]['PERIODO'], 0, 7);
                            if ($periodoNomina == $periodoDiaria) {
                                $found = true;
                            }
                        }
                        if (!$found) {
                            $itemsResult[] = $items[$key];
                            break;
                        }
                    }
                }
            }
        }

        $fechaLimite = date('Y-m-01', strtotime("-" . $filtros['fecha'] . " months"));

        if (str_contains($request->submit, 'exportar')) {

            $itemsResultExportacion = [];

            foreach ($itemsResult as $key => $item) {
                $cuit = $item['cuit'];
                $razon = $item['razon_social'];
                array_shift($item);
                array_shift($item);
                array_shift($item);
                unset($item['afip_detalle_nomina']);
                unset($item['afip_detalle_trans_diarias']);
                unset($item['cuit']);
                unset($item['razon_social']);
                $item['cuit'] = $cuit;
                $item['razon_social'] = $razon;
                $itemsResultExportacion[] = $item;
            }

            if (count($itemsResultExportacion) == 0) {
                $messageBag->add('warning', 'Sin datos para exportar');
                return back();
            }

            $columns = array_keys($itemsResultExportacion[0]);
            array_unshift($itemsResultExportacion, $columns);

            $export = new InvoicesExport($itemsResultExportacion);
            return \Excel::download($export, 'aportes_no_registrados.xlsx');
        }

        $filtros['diffMonth'] = $this->diffMonth($filtros['fecha'], date('Y-m-d'));

        $filtros['fecha'] = $request->fecha;

        function mesEspañol($mes)
        {
            switch ($mes) {
                case '01':
                    return "Enero";
                    break;
                case '02':
                    return "Febrero";
                    break;
                case '03':
                    return "Marzo";
                    break;
                case '04':
                    return "Abril";
                    break;
                case '05':
                    return "Mayo";
                    break;
                case '06':
                    return "Junio";
                    break;
                case '07':
                    return "Julio";
                    break;
                case '08':
                    return "Agosto";
                    break;
                case '09':
                    return "Septiembre";
                    break;
                case '10':
                    return "Octubre";
                    break;
                case '11':
                    return "Novimebre";
                    break;
                case '12':
                    return "Diciembre";
                    break;
                default:
                    break;
            }
        }

        switch ($filtros['fecha']) {
            case 'l1':
                $month = mesEspañol(date('m', strtotime($fechaLimite)));
                $year = date('Y', strtotime($fechaLimite));
                $message = $month . " " . $year;
                $month = mesEspañol(date('m', strtotime($fechaLimite . '+ 1 month')));
                $year = date('Y', strtotime($fechaLimite . '+ 1 month'));
                $message = $message . ", " . $month . " " . $year;
                $month = mesEspañol(date('m', strtotime($fechaLimite . '+ 2 month')));
                $year = date('Y', strtotime($fechaLimite . '+ 2 month'));
                $message = $message .  ", " . $month . " " . $year;
                $messageBag->add('warning', 'Meses considerados: ' . $message);
                break;
            case 'l2':
                $month = mesEspañol(date('m', strtotime($fechaLimite)));
                $year = date('Y', strtotime($fechaLimite));
                $message = $month . " " . $year;
                $month = mesEspañol(date('m', strtotime($fechaLimite . '+ 1 month')));
                $year = date('Y', strtotime($fechaLimite . '+ 1 month'));
                $message = $message . ", " . $month . " " . $year;
                $month = mesEspañol(date('m', strtotime($fechaLimite . '+ 2 month')));
                $year = date('Y', strtotime($fechaLimite . '+ 2 month'));
                $message = $message .  ", " . $month . " " . $year;
                $month = mesEspañol(date('m', strtotime($fechaLimite . '+ 3 month')));
                $year = date('Y', strtotime($fechaLimite . '+ 3 month'));
                $message = $message .  ", " . $month . " " . $year;
                $month = mesEspañol(date('m', strtotime($fechaLimite . '+ 4 month')));
                $year = date('Y', strtotime($fechaLimite . '+ 4 month'));
                $message = $message .  ", " . $month . " " . $year;
                $month = mesEspañol(date('m', strtotime($fechaLimite . '+ 5 month')));
                $year = date('Y', strtotime($fechaLimite . '+ 5 month'));
                $message = $message .  ", " . $month . " " . $year;
                $messageBag->add('warning', 'Meses considerados: ' . $message);
                break;
            case 'l3':
                $month = mesEspañol(date('m', strtotime($fechaLimite)));
                $year = date('Y', strtotime($fechaLimite));
                $message = $month . " " . $year;
                $month = mesEspañol(date('m', strtotime($fechaLimite . '+ 1 month')));
                $year = date('Y', strtotime($fechaLimite . '+ 1 month'));
                $message = $message . ", " . $month . " " . $year;
                $month = mesEspañol(date('m', strtotime($fechaLimite . '+ 2 month')));
                $year = date('Y', strtotime($fechaLimite . '+ 2 month'));
                $message = $message .  ", " . $month . " " . $year;
                $month = mesEspañol(date('m', strtotime($fechaLimite . '+ 3 month')));
                $year = date('Y', strtotime($fechaLimite . '+ 3 month'));
                $message = $message .  ", " . $month . " " . $year;
                $month = mesEspañol(date('m', strtotime($fechaLimite . '+ 4 month')));
                $year = date('Y', strtotime($fechaLimite . '+ 4 month'));
                $message = $message .  ", " . $month . " " . $year;
                $month = mesEspañol(date('m', strtotime($fechaLimite . '+ 5 month')));
                $year = date('Y', strtotime($fechaLimite . '+ 5 month'));
                $message = $message .  ", " . $month . " " . $year;
                $messageBag->add('warning', 'Meses considerados: ' . $message);
                break;
            default:
                break;
        };


        $viewData = [
            'items' => $itemsResult,
            'tipo_beneficiario' => \App\Models\TipoBeneficiario::select('codigo', 'descripcion')->where('codigo', '!=', '99')->get(),
            'filtros' => $filtros,
            'fechaLimite' => $fechaLimite
        ];

        return view('App.Afip.impagos', ['viewData' => $viewData]);
    }

    function diffMonth($date1, $date2)
    {
        $ts1 = strtotime($date1);
        $ts2 = strtotime($date2);

        $year1 = date('Y', $ts1);
        $year2 = date('Y', $ts2);

        $month1 = date('m', $ts1);
        $month2 = date('m', $ts2);

        return (($year2 - $year1) * 12) + ($month2 - $month1);
    }

    public function inspeccion($afiliadoId, $listado)
    {

        $item = \App\Models\InspeccionAfip::where('afiliado_id', '=', $afiliadoId)->first();

        if (!$item) {
            $item = new \App\Models\InspeccionAfip();
        }

        $item->checked = !$item->checked;
        $item->afiliado_id = $afiliadoId;
        $item->listado = $listado;
        $item->save();

        return 200;
    }
}
