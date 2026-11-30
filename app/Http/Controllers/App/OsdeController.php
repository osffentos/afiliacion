<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

use App\Models\ArchivosOsde;
use App\Models\TransferenciasOsde;
use App\Models\Afiliado;


class OsdeController extends Controller
{
    public function panel(Request $request) {

        $items = [];

        if ($request->tipo_table == 'totales') {
            $items = ArchivosOsde::
                select(
                    DB::raw('DATE_FORMAT(fecha, "%m-%Y") as fecha'),
                    'total',
                    'pago_efectuado',
                    'impuesto_cheque',
                    'saldo_subsidio_desempleo',
                    'saldo_subsidio_automatico'
                )
                ->where('tipo','=','dat')
                ->whereNull('deleted_at');

            if ($request->fecha_desde) {
                $items = $items->whereDate('fecha','>=',$request->fecha_desde);
            }
            if ($request->fecha_hasta) {
                $items = $items->whereDate('fecha','<=',$request->fecha_hasta);
            }
            if ($request->periodo) {
                $periodo = \DateTime::createFromFormat('Y-m-d',$request->periodo.'-01');
                $items = $items->whereYear('fecha','=',$periodo->format('Y'));
                $items = $items->whereMonth('fecha','=',$periodo->format('m'));
            }
            $items = $items->orderBy('fecha','desc')->paginate();
        }
        if ($request->tipo_table == 'detalle' || $request->submit == 'pdf' || $request->submit == 'excel') {

            $items = ArchivosOsde::
                leftJoin('transferencias_osde','transferencias_osde.file_id','=','archivos_osde.id')
                ->select(
                    'transferencias_osde.cuil',
                    'transferencias_osde.apellido_nombre',
                    DB::raw('DATE_FORMAT(transferencias_osde.periodo, "%m-%Y") as periodo'),
                    'transferencias_osde.importe'
                )
                ->where('transferencias_osde.id','!=',null);
                if ($request->fecha_desde) {
                    $items = $items->whereDate('archivos_osde.fecha','>=',$request->fecha_desde);
                }
                if ($request->fecha_hasta) {
                    $items = $items->whereDate('archivos_osde.fecha','<=',$request->fecha_hasta);
                }
                if ($request->periodo) {
                    $periodo = \DateTime::createFromFormat('Y-m-d',$request->periodo.'-01');
                    $items = $items->whereYear('archivos_osde.fecha','=',$periodo->format('Y'));
                    $items = $items->whereMonth('archivos_osde.fecha','=',$periodo->format('m'));
                }
                if ($request->cuil) {
                    $items = $items->where('cuil','=',$request->cuil);
                }
                if ($request->submit == 'excel') {
                    $itemsExport = $items->get()->toArray();
                    if (isset($itemsExport[0])) {
                        $columns = array_keys($itemsExport[0]);
                        array_unshift($itemsExport, $columns);
                        $export = new \App\Exports\InvoicesExport($itemsExport);

                        return \Excel::download($export, 'archivo.xlsx');
                    } else {
                        $messageBag->add('danger', 'Sin registros para los filtros seleccionados.');
                        return redirect()->route('osde.panel');
                    }
                }
                $items = $items->groupBy('transferencias_osde.id')->get();
                
                if ($request->submit == 'pdf') {
                    $periodo = \DateTime::createFromFormat('Y-m-d',$request->periodo.'-01');
                    $liquidacion = ArchivosOsde::select(
                        'total',
                        'pago_efectuado',
                        'impuesto_cheque',
                        'saldo_subsidio_desempleo',
                        'saldo_subsidio_automatico'
                    );
                    $liquidacion = $liquidacion->whereYear('archivos_osde.fecha','=',$periodo->format('Y'));
                    $liquidacion = $liquidacion->whereMonth('archivos_osde.fecha','=',$periodo->format('m'));
                    $liquidacion = $liquidacion->first();
                    
                    return PDF::
                        loadView('App.Afip.Osde.pdf', ['viewData' => [
                            'items' => $items,
                            'periodo' => $request->periodo,
                            'liquidacion' => $liquidacion
                        ]])
                        //->setPaper('a4', 'landscape')
                        ->stream('archivo.pdf');
                }
        }

        //dd($items);

        $viewData = [
            'items' => $items,
            'filtros' => $request->except(['_token', 'submit'])
        ];

        return view('App.Afip.Osde.panel', ['viewData' => $viewData]);
    }

    public function archivo() {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $next = date('2023-01-01');

        while ($next < date('Y-m-d')) {

            if (!ArchivosOsde::where('fecha','=',$next)->first()) {
                //dd(substr($next,5,2), $next);
                $messageBag->add('danger', 'Falta Periodo '. substr($next,5,2) . '-' . substr($next,0,4));
            }
            $next = date('Y-m-01', strtotime(substr($next,0,7) . '+1 month'));
        }

        $items = ArchivosOsde::
            select(
                'fecha',
                'name',
                'path',
                DB::raw('DATE_FORMAT(fecha, "%m-%Y") as fecha'),
                'fecha as periodo'
            )
            ->whereNull('deleted_at')
            ->orderBy('archivos_osde.fecha','desc')
            ->paginate(20);

        $viewData = [
            'items' => $items
        ];

        return view('App.Afip.Osde.archivos', ['viewData' => $viewData]);
    }

    public function importarView() 
    {
        return view('App.Afip.Osde.importacion');
    }

    public function importar(Request $request) {

        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        if (ArchivosOsde::where('fecha','=',$request->periodo . '-01')->first()) {
            $messageBag->add('danger', 'Ya existen archivos para el periodo ' . $request->periodo . '. Ingrese otro periodo o edite el existente.');
            return back();
        }

        $inserted = [];

        $newFile = new ArchivosOsde();
        $newFile->tipo = 'dat';
        $newFile->name = $request->archivodat->getClientOriginalName();
        $newFile->path = $request->archivodat->store("osde");
        $newFile->pago_efectuado = -$request->pagoEfectuado;
        $newFile->impuesto_cheque = -$request->impuestoCheque;
        $newFile->saldo_subsidio_desempleo = $request->saldoSubsidioDesempleo;
        $newFile->saldo_subsidio_automatico = $request->saldoSubsidioAutomatico;
        $newFile->path = str_replace("osde/",'',$newFile->path);
        $newFile->fecha = $request->periodo . '-01';
        $newFile->save();

        array_push($inserted, $newFile);

        foreach ($request->archivos as $key => $value) {
            $item = new ArchivosOsde();
            $item->tipo = 'otro';
            $item->name = $value->getClientOriginalName();
            $item->path = $value->store("osde");
            $item->path = str_replace("osde/",'',$item->path);
            $item->fecha = $request->periodo . '-01';
            $item->pago_efectuado = 0;
            $item->impuesto_cheque = 0;
            $item->saldo_subsidio_desempleo = 0;
            $item->saldo_subsidio_automatico = 0;
            $item->save();
            array_push($inserted, $item);
        }

        $file = fopen(storage_path("app/osde/".$newFile->path), "r");
        $rawRow = fgets($file);
        $control = true;
        $total = 0;

        try {

            while(!feof($file) && $control) {

                if (strlen(preg_replace("/\r|\n/", "", $rawRow)) != 151) {
                    $control = false;
                    $messageBag->add('danger', 'Hubo un error al importar el archivo. Contactese con el administrador.');
                } else {
                    $item = new TransferenciasOsde();
                    $item->file_id = $newFile->id;
                    $item->cuit = trim(str_replace(" ", " ", substr($rawRow,0,22)));
                    $item->cuil = trim(str_replace(" ", " ", substr($rawRow,22,20)));
                    $item->apellido_nombre = utf8_encode(trim(str_replace(" ", " ", substr($rawRow,42,80))));
                    $item->periodo = (\DateTime::createFromFormat('Ym',substr($rawRow,122,6)))->format('Y-m-01');
                    $item->importe = (float) substr($rawRow,128,19);
                    if (substr($rawRow,147,1) == '-') {
                        $item->importe = -$item->importe;
                    }
                    $total += $item->importe;
                    
                    $item->save();
                    array_push($inserted,$item);
                    
                    $rawRow = fgets($file);
                }
                
            }
        } catch (\Throwable $th) {
            $messageBag->add('danger', 'Hubo un error al importar el archivo. Contactese con el administrador.');
            $control = false;
        }

        $newFile->total = $total;
        $newFile->save();

        if ($control) {
            $messageBag->add('success', 'Archivo cargado con exito.');
        } else {
            foreach ($inserted as $key => $value) {
                $value->delete();
            }
        }

        return redirect()->route('osde.archivo');
    }

    public function openFile($path) {
        return response()->file(storage_path("app/osde/".$path));
    }

    public function editarView(Request $request) {

        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $messageBag->add('warning', 'Si necesita volver a subir el archivo .dat debe "Eliminar Todo" y volver a cargar el periodo.');

        $archivosOtros = ArchivosOsde::
            where('fecha','=',$request->periodo)
            ->where('tipo','=','otro')
            ->get();
        $archivoDat = ArchivosOsde::
            where('fecha','=',$request->periodo)
            ->where('tipo','=','dat')
            ->first();

        $viewData = [
            'archivosOtros' => $archivosOtros,
            'archivoDat' => $archivoDat
        ];

        return view('App.Afip.Osde.importacion', ['viewData' => $viewData]);
    }

    public function editar(Request $request) {

        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        if (ArchivosOsde::where('fecha','=',$request->periodo . '-01')->first() && ($request->periodo.'-01') != $request->oldPeriodo) {
            $messageBag->add('danger', 'Ya existen archivos para el periodo ' . $request->periodo . '. Ingrese otro periodo o edite el existente.');
            return back()->withInput();
        }

        $archivos = ArchivosOsde::where('fecha','=',$request->oldPeriodo)->get();

        foreach ($archivos as $key => $value) {
            $value->fecha = $request->periodo . '-01';
            $value->save();
        }

        if ($request->archivos) {
            foreach ($request->archivos as $key => $value) {
                $item = new ArchivosOsde();
                $item->tipo = 'otro';
                $item->name = $value->getClientOriginalName();
                $item->path = $value->store("osde");
                $item->path = str_replace("osde/",'',$item->path);
                $item->fecha = $request->periodo . '-01';
                $item->pago_efectuado = 0;
                $item->impuesto_cheque = 0;
                $item->saldo_subsidio_desempleo = 0;
                $item->saldo_subsidio_automatico = 0;
                $item->save();
            }
        }

        if ($request->eliminar) {
            foreach ($request->eliminar as $key => $value) {
                $item = ArchivosOsde::find($value);
                $item ->delete();
            }
        }

        $item = ArchivosOsde::find($request->datId);
        $item->pago_efectuado = -$request->pagoEfectuado;
        $item->impuesto_cheque = -$request->impuestoCheque;
        $item->saldo_subsidio_desempleo = $request->saldoSubsidioDesempleo;
        $item->saldo_subsidio_automatico = $request->saldoSubsidioAutomatico;
        $item->save();

        $messageBag->add('success', 'Archivos actualizados con exito');

        return redirect()->route('osde.archivo');
    }

    public function eliminar(Request $request) {

        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $archivosOtros = ArchivosOsde::
            where('fecha','=',$request->periodo)
            ->where('tipo','=','otro')
            ->get();
        foreach ($archivosOtros as $key => $value) {
            $value->delete();
        }

        $archivoDat = ArchivosOsde::
            where('fecha','=',$request->periodo)
            ->where('tipo','=','dat')
            ->first();

        $transferencias = TransferenciasOsde::where('file_id','=',$archivoDat['id'])->get();
        foreach ($transferencias as $key => $value) {
            $value->delete();
        }
        $archivoDat->delete();

        $messageBag->add('success', 'Archivos eliminados con exito');

        return redirect()->route('osde.archivo');
    }

    public function control(Request $request) {

        $cuitObrasSanitarias = '30630467620';

        $items = [];

        if ($request->submit) {
            //$desde = date('Y-m-01',strtotime($request->desde));
            //$hasta = date('Y-m-t',strtotime($request->hasta));
            $fecha = date('Y-m-t',strtotime($request->fecha));
            if ($request->control == "1") {
                $items = TransferenciasOsde::
                    leftJoin('afiliado','afiliado.cuil_titular','=','transferencias_osde.cuil')
                    ->select(
                        'afiliado.id as afiliado_id',
                        'afiliado.cuil',
                        'transferencias_osde.apellido_nombre',
                        'afiliado.activo',
                        'afiliado.baja',
                        DB::raw('max(transferencias_osde.periodo) as fecha')
                    )
                    ->where(function($query) {
                        $query->where('afiliado.activo','!=',true);
                        $query->where('afiliado.tipo_parentesco_code','=','00');
                        $query->orWhere('afiliado.id','=',null);
                    })
                    //->where('transferencias_osde.periodo','>=',$desde)
                    //->where('transferencias_osde.periodo','<=',$hasta)
                    ->where('transferencias_osde.periodo','=',$fecha)
                    ->groupBy('transferencias_osde.apellido_nombre')
                    ->get()
                    ->toArray();

                if ($request->submit == 'exportar') {

                    $fecha = $request->desde == $request->hasta ? $request->desde : $request->desde . '_' . $request->hasta;

                    $fileName = 'OSDE';
                    $fileName = $fileName . ' Reporte con Aportes Inactivos ' . substr($request->fecha,0,7) . '.csv';
                    $path = '/aportesOsse' . '/' . $fileName;
            
                    Storage::disk('local')->put($path, '');
            
                    $stringFile = 'cuil,apellido_nombre,periodo_aporte,descripcion';
            
                    Storage::disk('local')->append($path, $stringFile, null);
            
                    foreach ($items as $key => $item) {
            
                        $stringFile = $item['cuil'] . ',"' . $item['apellido_nombre'] . '",' . substr($item['fecha'],0,7) . ',' . (($item['cuil'] && !$item['activo']) ? 'inactivo' : 'sin registro en sistema');
                        $stringFile = mb_convert_encoding($stringFile, "Windows-1252");
                        Storage::disk('local')->append($path, chr(13).$stringFile, null);
                    }
            
                    return Response::download(storage_path('app' . $path), $fileName);
                }

                $viewData = [
                    'items' => $items,
                    'filtros' => $request->except(['_token','submit'])
                ];
        
                return view('App.Afip.Osde.control', ['viewData' => $viewData]);
            } else {
            
                $items = Afiliado::
                    leftJoin('tipo_beneficiario','tipo_beneficiario.codigo','=','afiliado.tipo_beneficiario_code')
                    ->select(
                        'afiliado.id as afiliado_id',
                        'afiliado.cuil',
                        'afiliado.cuil_titular',
                        'afiliado.apellido_nombre',
                        'afiliado.tipo_beneficiario_code',
                        'afiliado.alta',
                        'tipo_beneficiario.descripcion'
                    )
                    ->where('afiliado.grupo_code','=','03')
                    ->where('afiliado.tipo_parentesco_code','=','00')
                    ->where('activo','=',true)
                    ->get()
                    ->toArray();
            
                foreach ($items as $key => $value) {
                    $aportes = TransferenciasOsde::
                        select('transferencias_osde.periodo')
                        ->where('transferencias_osde.cuil','=',$value['cuil_titular'])
                        ->groupBy('transferencias_osde.periodo')
                        ->get()
                        ->toArray();
                    
                    
                    $tieneAporteEnFecha = false;
                    foreach ($aportes as $aporte) {                        
                        if ($aporte['periodo'] == $fecha) {
                            $tieneAporteEnFecha = true;
                        }
                    }

                    if (!$tieneAporteEnFecha) {
                        if (isset($aportes[0]) && !($aportes[0]['periodo'] >= $fecha)) {
                            $value['ultimo_aporte'] = $aportes[0]['fecha'];
                        } else if (!isset($lastAporte[0])) {
                            $value['ultimo_aporte'] = '';
                        }
                        $result[] = $value;
                    }
                }
        
                if ($request->submit == 'exportar') {

                    $fecha = $request->desde == $request->hasta ? $request->desde : $request->desde . '_' . $request->hasta;
                    
                    $fileName = 'OSDE';
                    $fileName = $fileName . ' Reporte sin Aportes Activos ' . substr($request->fecha,0,7) . '.csv';
                    $path = '/aportesOsse' . '/' . $fileName;
        
                    Storage::disk('local')->put($path, '');
        
                    $stringFile = 'cuil,apellido_nombre,tipo_beneficiario,ultimo_aporte,alta';
        
                    Storage::disk('local')->append($path, $stringFile, null);
        
                    foreach ($result as $key => $item) {
        
                        $stringFile = $item['cuil'] . ',"' . $item['apellido_nombre'] . '",' . $item['tipo_beneficiario_code'] . ' - ' . $item['descripcion'] . ',' .  substr($item['ultimo_aporte'],0,7) . ',' . date('d/m/Y', strtotime($item['alta']));
                        $stringFile = mb_convert_encoding($stringFile, "Windows-1252");
                        Storage::disk('local')->append($path, chr(13).$stringFile, null);
                    }
        
                    return Response::download(storage_path('app' . $path), $fileName);
                }
                $viewData = [
                    'items' => $result,
                    'filtros' => $request->except(['_token','submit'])
                ];
        
                return view('App.Afip.Osde.control', ['viewData' => $viewData]);
            }
        }
        $viewData = [
            'items' => [],
            'filtros' => $request->except(['_token','submit'])
        ];
        return view('App.Afip.Osde.control', ['viewData' => $viewData]);
    }
}
