<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\DB;

use App\Exports\AportesFueraSijipExport;

use App\Models\AportesRio4;
use App\Models\AportesRio4Detalle;
use App\Models\AportesRio4Emos;
use App\Models\AportesRio4EmosDetalle;
use App\Models\Afiliado;

class Rio4Controller extends Controller {

    public function panel(Request $request) {

        $items = AportesRio4EmosDetalle::
            leftJoin('aportes_rio_4_emos','aportes_rio_4_emos.id','=','aportes_rio_4_emos_detalle.id_file')
            ->leftJoin('afiliado',function($query) {
                $query->on('afiliado.numero_documento','=','aportes_rio_4_emos_detalle.numero_documento');
                $query->where('afiliado.tipo_parentesco_code','=','00');
            })
            ->select('aportes_rio_4_emos.type','aportes_rio_4_emos_detalle.*', 'afiliado.id as afiliado_id', 'aportes_rio_4_emos.fecha');
            

        if ($request->periodo) {
            $items = $items->where('fecha','=',date('Y-m-t', strtotime($request->periodo.'-01')));
        }
        if ($request->legajo) {
            $items = $items->where('aportes_rio_4_emos_detalle.legajo','like','%'.$request->legajo.'%');
        }
        if ($request->categoria) {
            $items = $items->where('aportes_rio_4_emos_detalle.categoria','like','%'.$request->categoria.'%');
        }
        if ($request->apellido_nombre) {
            $items = $items->where('aportes_rio_4_emos_detalle.apellido_nombre','like','%'.$request->apellido_nombre.'%');
        }
        if ($request->numero_documento) {
            $items = $items->where('aportes_rio_4_emos_detalle.numero_documento','like','%'.$request->numero_documento.'%');
        }

        $items = $items->paginate(50);

        $viewData = [
            'items' => $items,
            'filtros' => $request->except(['_token'])
        ];

        return view('App.Afip.Rio4.panel', ["viewData" => $viewData]);
    }
    
    public function importar(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $saved = [];

        $newFile = new AportesRio4();
        $newFile->name = $request->archivo->getClientOriginalName();
        $newFile->path = $request->archivo->store("aportes");
        $newFile->fecha = date('Y-m-t', strtotime($request->periodo.'-01'));
        $newFile->save();

        $saved[] = $newFile;

        $array = array_map(function ($v) {
            return str_getcsv($v, ',');
        }, file(storage_path('app/'.$newFile->path)));

        array_shift($array);

        try {
            for ($i=0; $i < count($array); $i++) { 
                $item = $array[$i];

                $newItem = new AportesRio4Detalle();

                $newItem->file_id = $newFile->id;
                $newItem->legajo = $item[0];
                $newItem->categoria = $item[1];
                $newItem->apellido_nombre = $item[2];
                $newItem->numero_documento = $item[3];
                $newItem->total_sujeto_retencion = $item[4];
                $newItem->monto = $item[5];
                $newItem->save();

                $saved[] = $newItem;
            }
        } catch (\Throwable $th) {

            foreach ($saved as $item) {
                $item->delete();
            }

            $messageBag->add('danger', 'Hubo un error en la importacion, contacte con el area de sistemas.');
        }

        return back();
    }

    public function importarEmos(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $saved = [];

        //dd($request->all());

        $newFile = new AportesRio4Emos();
        $newFile->type = $request->type;
        $newFile->name = $request->archivo->getClientOriginalName();
        $newFile->path = $request->archivo->store("aportes");
        $newFile->fecha = date('Y-m-t', strtotime($request->periodo.'-01'));
        $newFile->save();

        $saved[] = $newFile;

        $array = array_map(function ($v) {
            return str_getcsv($v, ';');
        }, file(storage_path('app/'.$newFile->path)));

        array_shift($array);

        $error = false;

        try {
            for ($i=0; $i < count($array); $i++) { 
                $item = $array[$i];

                $newItem = new AportesRio4EmosDetalle();

                $newItem->id_file = $newFile->id;
                
                $newItem->legajo = trim($item[0]);
                $newItem->categoria = trim($item[1]);
                $newItem->apellido_nombre = utf8_encode(trim($item[2]));
                $newItem->numero_documento = str_replace('.','',trim($item[3]));
                $newItem->cantidad = str_replace(',','.',str_replace('.','',trim($item[4])));
                $newItem->total_sujeto_retencion = str_replace(',','.',str_replace('.','',trim($item[5])));
                $newItem->monto = str_replace(',','.',str_replace('.','',trim($item[6])));
                
                $newItem->save();

                $saved[] = $newItem;
            }
        } catch (\Throwable $th) {

            foreach ($saved as $item) {
                $item->delete();
            }
            throw $th;

            $messageBag->add('danger', 'Hubo un error en la importacion, contacte con el area de sistemas.');
        }

        if (!$error) {
            $messageBag->add('success', 'Archivo importado exitosamente.');
        }

        return back();
    }

    public function archivos() {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $next = date('2023-01-31');

        while ($next < date('Y-m-d')) {

            if (!AportesRio4::where('fecha','=',$next)->first()) {
                //dd(substr($next,5,2), $next);
                $messageBag->add('danger', 'Falta Periodo '. substr($next,5,2) . '-' . substr($next,0,4));
            }
            $next = date('Y-m-t', strtotime(substr($next,0,7) . '+1 month'));
        }

        $items = AportesRio4::
            orderBy('fecha')
            ->paginate('20');

        $viewData = [
            "items" => $items
        ];

        return view('App.Afip.Rio4.archivos', ['viewData' => $viewData]);
    }

    public function archivosEmos() {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $next = date('2023-01-31');

        while ($next < date('Y-m-d')) {

            if (!AportesRio4Emos::where('fecha','=',$next)->first()) {
                //dd(substr($next,5,2), $next);
                $messageBag->add('danger', 'Falta Periodo '. substr($next,5,2) . '-' . substr($next,0,4));
            }
            $next = date('Y-m-t', strtotime(substr($next,0,7) . '+1 month'));
        }

        $items = AportesRio4Emos::
            orderBy('fecha', 'desc')
            ->paginate('20');

        $viewData = [
            "items" => $items
        ];

        return view('App.Afip.Rio4.archivos-emos', ['viewData' => $viewData]);
    }

    public function openFile(Request $request) {

        $file = AportesRio4Emos::find($request->id);

        return response()->download(storage_path("app/".$file->path), $file->name);
    }

    public function deleteFile(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = AportesRio4Detalle::where('file_id','=',$request->id)->get();

        foreach ($items as $item) {
            $item->delete();
        }
        
        $file = AportesRio4::find($request->id);

        $file->delete();

        $messageBag->add('success', 'Archivo '.$file['name'].' eliminado con exito.');

        return back();
    }

    public function deleteFileEmos(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = AportesRio4EmosDetalle::where('id_file','=',$request->id)->get();

        foreach ($items as $item) {
            $item->delete();
        }
        
        $file = AportesRio4Emos::find($request->id);

        $file->delete();

        $messageBag->add('success', 'Archivo '.$file['name'].' eliminado con exito.');

        return back();
    }

    public function control(Request $request) {
        
        $cuitRio4 = '30999050685';

        $items = [];

        if ($request->submit) {
            $desde = date('Y-m-01',strtotime($request->desde));
            $hasta = date('Y-m-t',strtotime($request->hasta));
            $fecha = date('Y-m-t',strtotime($request->fecha));
            if ($request->control == "1") {
                $items = AportesRio4Detalle::
                    leftJoin('aportes_rio_4','aportes_rio_4.id','=','aportes_rio_4_detalle.file_id')
                    ->leftJoin('afiliado','afiliado.numero_documento','=','aportes_rio_4_detalle.numero_documento')
                    ->select(
                        'afiliado.id as afiliado_id',
                        'afiliado.cuil',
                        'aportes_rio_4_detalle.apellido_nombre',
                        'aportes_rio_4_detalle.numero_documento',
                        'afiliado.activo',
                        'afiliado.baja',
                        DB::raw('max(aportes_rio_4.fecha) as aporte')
                    )
                    ->where(function($query) {
                        $query->where('afiliado.activo','!=',true);
                        $query->orWhere('afiliado.id','=',null);
                    })
                    ->where(function($query) {
                        $query->where('afiliado.tipo_parentesco_code','=','00');
                        $query->orWhere('afiliado.id','=',null);
                    })
                    //->where('aportes_rio_4.fecha','>=',$desde)
                    //->where('aportes_rio_4.fecha','<=',$hasta)
                    ->where('aportes_rio_4.fecha','=',$fecha)
                    ->groupBy('aportes_rio_4_detalle.apellido_nombre')
                    ->get()
                    ->toArray();

                if ($request->submit == 'exportar') {

                    $fecha = $request->desde == $request->hasta ? $request->desde : $request->desde . '_' . $request->hasta;

                    $fileName = 'Rio IV';
                    $fileName = $fileName . ' Reporte con Aportes Inactivos ' . substr($request->fecha,0,7) . '.xlsx';
                    foreach ($items as $key => $value) {
                        array_shift($items[$key]);
                        unset($items[$key]['cuil']);
                        unset($items[$key]['activo']);
                        if (!$items[$key]['baja']) {
                            $items[$key]['baja'] = 'sin registro en sistema';
                        }
                    }
                    
                    array_unshift($items, [
                        'apellido_nombre',
                        'numero_documento',
                        'baja',
                        'fecha'
                    ]);
            
                    $export = new AportesFueraSijipExport($items);
            
                    return \Excel::download($export, $fileName);
                }

                $viewData = [
                    'items' => $items,
                    'filtros' => $request->except(['_token','submit'])
                ];
        
                return view('App.Afip.Rio4.control', ['viewData' => $viewData]);
            } else {
            
                $items = Afiliado::
                    leftJoin('tipo_beneficiario','tipo_beneficiario.codigo','=','afiliado.tipo_beneficiario_code')
                    ->select(
                        'afiliado.id as afiliado_id',
                        'afiliado.numero_documento',
                        'afiliado.apellido_nombre',
                        'afiliado.tipo_beneficiario_code',
                        'afiliado.numero_documento',
                        'tipo_beneficiario.descripcion'
                    )
                    ->where('afiliado.cuit_empleador','=',$cuitRio4)
                    ->where('afiliado.activo','=',true)
                    ->where('afiliado.tipo_parentesco_code','=','00')
                    ->get()
                    ->toArray();

                $result = [];
            
                foreach ($items as $key => $value) {
                    $aportes = AportesRio4Detalle::
                        leftJoin('aportes_rio_4','aportes_rio_4.id','=','aportes_rio_4_detalle.file_id')
                        ->select('aportes_rio_4.fecha')
                        ->where('aportes_rio_4_detalle.numero_documento','=',$value['numero_documento'])
                        ->groupBy('aportes_rio_4.fecha')
                        ->get()
                        ->toArray();
                    
                    $tieneAporteEnFecha = false;
                    foreach ($aportes as $aporte) {
                        if ($aporte['fecha'] == $fecha) {
                            $tieneAporteEnFecha = true;
                        }
                    }

                    if (!$tieneAporteEnFecha) {
                        if (isset($aportes[0]) && !($aportes[0]['fecha'] >= $fecha)) {
                            $value['ultimo_aporte'] = $aportes[0]['fecha'];
                        } else if (!isset($lastAporte[0])) {
                            $value['ultimo_aporte'] = '';
                        }
                        $result[] = $value;
                    }
                }


        
                if ($request->submit == 'exportar') {

                    $fecha = $request->desde == $request->hasta ? $request->desde : $request->desde . '_' . $request->hasta;
                    
                    $fileName = 'Rio IV';
                    $fileName = $fileName . ' Reporte sin Aportes Activos ' . substr($request->fecha,0,7) . '.xlsx';

                    foreach ($result as $key => $value) {
                        array_shift($result[$key]);
                    }
                    
                    array_unshift($result, [
                        'numero_documento',
                        'apellido_nombre',
                        'tipo_beneficiario_code',
                        'descripcion',
                        'ultimo_aporte'
                    ]);
            
                    $export = new AportesFueraSijipExport($result);
            
                    return \Excel::download($export, $fileName);
                }
                $viewData = [
                    'items' => $result,
                    'filtros' => $request->except(['_token','submit'])
                ];

                return view('App.Afip.Rio4.control', ['viewData' => $viewData]);
            }
        }

        $viewData = [
            'items' => [],
            'filtros' => $request->except(['_token','submit'])
        ];
        return view('App.Afip.Rio4.control', ['viewData' => $viewData]);
    }

    public function controlEmos(Request $request) {
        
        $cuitRio4 = '30999050685';

        $items = [];

        if ($request->submit) {
            $desde = date('Y-m-01',strtotime($request->desde));
            $hasta = date('Y-m-t',strtotime($request->hasta));
            $fecha = date('Y-m-t',strtotime($request->fecha));
            if ($request->control == "1") {
                $items = AportesRio4EmosDetalle::
                    leftJoin('aportes_rio_4_emos','aportes_rio_4_emos.id','=','aportes_rio_4_emos_detalle.id_file')
                    ->leftJoin('afiliado','afiliado.numero_documento','=','aportes_rio_4_emos_detalle.numero_documento')
                    ->select(
                        'afiliado.id as afiliado_id',
                        'afiliado.cuil',
                        'aportes_rio_4_emos_detalle.apellido_nombre',
                        'aportes_rio_4_emos_detalle.numero_documento',
                        'afiliado.activo',
                        'afiliado.baja',
                        DB::raw('max(aportes_rio_4_emos.fecha) as aporte')
                    )
                    ->where(function($query) {
                        $query->where('afiliado.activo','!=',true);
                        $query->orWhere('afiliado.id','=',null);
                    })
                    ->where(function($query) {
                        $query->where('afiliado.tipo_parentesco_code','=','00');
                        $query->orWhere('afiliado.id','=',null);
                    })
                    //->where('aportes_rio_4.fecha','>=',$desde)
                    //->where('aportes_rio_4.fecha','<=',$hasta)
                    ->where('aportes_rio_4_emos.fecha','=',$fecha)
                    ->groupBy('aportes_rio_4_emos_detalle.apellido_nombre')
                    ->get()
                    ->toArray();

                if ($request->submit == 'exportar') {

                    $fecha = $request->desde == $request->hasta ? $request->desde : $request->desde . '_' . $request->hasta;

                    $fileName = 'Rio IV EMOS';
                    $fileName = $fileName . ' Reporte con Aportes Inactivos ' . substr($request->fecha,0,7) . '.xlsx';
                    foreach ($items as $key => $value) {
                        array_shift($items[$key]);
                        unset($items[$key]['cuil']);
                        unset($items[$key]['activo']);
                        if (!$items[$key]['baja']) {
                            $items[$key]['baja'] = 'sin registro en sistema';
                        }
                    }
                    
                    array_unshift($items, [
                        'apellido_nombre',
                        'numero_documento',
                        'baja',
                        'fecha'
                    ]);
            
                    $export = new AportesFueraSijipExport($items);
            
                    return \Excel::download($export, $fileName);
                }

                $viewData = [
                    'items' => $items,
                    'filtros' => $request->except(['_token','submit'])
                ];
        
                return view('App.Afip.Rio4.control', ['viewData' => $viewData]);
            } else {
            
                $items = Afiliado::
                    leftJoin('tipo_beneficiario','tipo_beneficiario.codigo','=','afiliado.tipo_beneficiario_code')
                    ->select(
                        'afiliado.id as afiliado_id',
                        'afiliado.numero_documento',
                        'afiliado.apellido_nombre',
                        'afiliado.tipo_beneficiario_code',
                        'afiliado.numero_documento',
                        'tipo_beneficiario.descripcion'
                    )
                    ->where('afiliado.cuit_empleador','=',$cuitRio4)
                    ->where('afiliado.activo','=',true)
                    ->where('afiliado.tipo_parentesco_code','=','00')
                    ->get()
                    ->toArray();

                $result = [];
            
                foreach ($items as $key => $value) {
                    $aportes = AportesRio4EmosDetalle::
                        leftJoin('aportes_rio_4_emos','aportes_rio_4_emos.id','=','aportes_rio_4_emos_detalle.id_file')
                        ->select('aportes_rio_4_emos.fecha')
                        ->where('aportes_rio_4_emos_detalle.numero_documento','=',$value['numero_documento'])
                        ->groupBy('aportes_rio_4_emos.fecha')
                        ->get()
                        ->toArray();
                    
                    $tieneAporteEnFecha = false;
                    foreach ($aportes as $aporte) {
                        if ($aporte['fecha'] == $fecha) {
                            $tieneAporteEnFecha = true;
                        }
                    }

                    if (!$tieneAporteEnFecha) {
                        if (isset($aportes[0]) && !($aportes[0]['fecha'] >= $fecha)) {
                            $value['ultimo_aporte'] = $aportes[0]['fecha'];
                        } else if (!isset($lastAporte[0])) {
                            $value['ultimo_aporte'] = '';
                        }
                        $result[] = $value;
                    }
                }
        
                if ($request->submit == 'exportar') {

                    $fecha = $request->desde == $request->hasta ? $request->desde : $request->desde . '_' . $request->hasta;
                    
                    $fileName = 'Rio IV EMOS';
                    $fileName = $fileName . ' Reporte sin Aportes Activos ' . substr($request->fecha,0,7) . '.xlsx';

                    foreach ($result as $key => $value) {
                        array_shift($result[$key]);
                    }
                    
                    array_unshift($result, [
                        'numero_documento',
                        'apellido_nombre',
                        'tipo_beneficiario_code',
                        'descripcion',
                        'ultimo_aporte'
                    ]);
            
                    $export = new AportesFueraSijipExport($result);
            
                    return \Excel::download($export, $fileName);
                }
                $viewData = [
                    'items' => $result,
                    'filtros' => $request->except(['_token','submit'])
                ];

                return view('App.Afip.Rio4.control', ['viewData' => $viewData]);
            }
        }

        $viewData = [
            'items' => [],
            'filtros' => $request->except(['_token','submit'])
        ];
        return view('App.Afip.Rio4.control', ['viewData' => $viewData]);
    }
}
