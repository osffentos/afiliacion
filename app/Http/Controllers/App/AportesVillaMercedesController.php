<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;

use App\Exports\AportesFueraSijipExport;

use App\Models\AportesVillaMercedes;
use App\Models\AportesVillaMercedesDetalle;
use App\Models\Afiliado;
use App\Models\AltaBajaAfiliadoSistema;

class AportesVillaMercedesController extends Controller
{

    public function panel(Request $request) {

        $items = AportesVillaMercedesDetalle::
            leftJoin('aportes_villa_mercedes','aportes_villa_mercedes.id','=','aportes_villa_mercedes_detalle.id_file')
            ->leftJoin('afiliado', function($query) {
                $query->on('afiliado.cuil','=','aportes_villa_mercedes_detalle.cuil');
                $query->on('afiliado.cuil_titular','=','aportes_villa_mercedes_detalle.cuil');
            })
            ->select(
                'aportes_villa_mercedes_detalle.*',
                'aportes_villa_mercedes.fecha',
                'afiliado.id as afiliado_id'
            );

        
        if ($request->fecha) {
            $items = $items->where('fecha','=',date('Y-m-t', strtotime($request->fecha.'-01')));
        }
        if ($request->legajo) {
            $items = $items->where('legajo','like','%'.$request->legajo.'%');
        }
        if ($request->apellido_nombre) {
            $items = $items->where(function($query) use($request){
                $query->where('afiliado.apellido_nombre','like','%'.$request->apellido_nombre.'%');
                $query->orWhere('aportes_villa_mercedes_detalle.apellido_nombre','like','%'.$request->apellido_nombre.'%');
            });
        }
        if ($request->cuil) {
            $items = $items->where(function($query) use($request) {
                $query->where('afiliado.cuil','like','%'.$request->cuil.'%');
                $query->orWhere('aportes_villa_mercedes_detalle.cuil','like','%'.$request->cuil.'%');
            });
        }

        $items = $items->paginate(50);

        $viewData = [
            'items' => $items,
            'filtros' => $request->except(['_token'])
        ];

        return view('App.Aportes.VillaMercedes.panel', ["viewData" => $viewData]);
    }

    public function archivos()
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = AportesVillaMercedes::select('id', 'path', 'name', 'fecha')
            ->orderBy('fecha', 'desc')
            ->paginate(15);

        $viewData = [
            'items' => $items
        ];

        return view('App.Aportes.VillaMercedes.archivos', ['viewData' => $viewData]);
    }

    public function importar(Request $request)
    {

        try {

            // Create a new MessageBag instance flashed to the session.
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);

            $newFile = new AportesVillaMercedes();
            $newFile->name = $request->archivo->getClientOriginalName();
            $newFile->path = $request->archivo->store("aportes/villaMercedes");
            $newFile->fecha = date('Y-m-t', strtotime($request->periodo . '-01'));
            $newFile->save();

            $saved[] = $newFile;

            $array = array_map(function ($v) {
                return str_getcsv($v, ';');
            }, file(storage_path('app/' . $newFile->path)));

            array_shift($array);
            
            for ($i = 0; $i < count($array); $i++) {
                $item = $array[$i];
                
                $newItem = new AportesVillaMercedesDetalle();

                $newItem->id_file = $newFile->id;
                $newItem->legajo = trim($item[0]);
                $newItem->apellido_nombre = utf8_encode(trim($item[1]));
                $newItem->cuil = str_replace("-", "", trim($item[2]));
                $brutos = str_replace('.','',trim($item[3]));
                $brutos = str_replace(',','.',$brutos);
                $brutos = str_replace('*','',$brutos);
                $aportes = str_replace('.','',trim($item[4]));
                $aportes = str_replace(',','.',$aportes);
                $aportes = str_replace('*','',$aportes);
                $contribucion = str_replace('.','',trim($item[5]));
                $contribucion = str_replace(',','.',$contribucion);
                $adicional_1_5 = str_replace('.','',trim($item[6]));
                $adicional_1_5 = str_replace(',','.',$adicional_1_5);
                $s_soc_mutual = str_replace('.','',trim($item[7]));
                $s_soc_mutual = str_replace(',','.',$s_soc_mutual);
                $prest_turismo = str_replace('.','',trim($item[8]));
                $prest_turismo = str_replace(',','.',$prest_turismo);
                $total = str_replace('.','',trim($item[9]));
                $total = str_replace(',','.',$total);
                $newItem->brutos = $brutos;
                $newItem->aportes = $aportes;
                $newItem->contribucion = $contribucion;
                $newItem->adicional_1_5 = $adicional_1_5;
                $newItem->s_soc_mutual = $s_soc_mutual;
                $newItem->prest_turismo = $prest_turismo;
                $newItem->total = $total;
                $newItem->save();

                $saved[] = $newItem;
            }
        } catch (\Exception $ex) {

            Log::error($ex);

            foreach ($saved as $item) {
                $item->delete();
            }

            $messageBag->add('danger', 'Hubo un error en la importacion, contacte con el area de sistemas.');
        }

        $messageBag->add('success', 'Importacion exitosa!.');

        return back();
    }

    public function openFile(Request $request)
    {

        $file = AportesVillaMercedes::find($request->id);

        return response()->download(storage_path("app/" . $file->path), $file->name);
    }

    public function deleteFile(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = AportesVillaMercedesDetalle::where('id_file', '=', $request->id)->get();

        foreach ($items as $item) {
            $item->delete();
        }

        $file = AportesVillaMercedes::find($request->id);

        $file->delete();

        $messageBag->add('success', 'Archivo ' . $file['name'] . ' eliminado con exito.');

        return back();
    }

    public function control(Request $request)
    {

        $cuitVillaMercedes = '30642630721';

        $items = [];

        if ($request->submit) {
            $desde = date('Y-m-01', strtotime($request->desde));
            $hasta = date('Y-m-t', strtotime($request->hasta));
            $fecha = date('Y-m-t', strtotime($request->fecha));

            if ($request->control == "3") {
                $items = Afiliado::
                    select('id','cuil','apellido_nombre')
                    ->where('cuit_empleador','=',$cuitVillaMercedes)
                    ->where('tipo_parentesco_code','=','00')
                    ->get()
                    ->toArray();

                $result = [];

                foreach ($items as $key => $afiliado) {
                    $alta = AltaBajaAfiliadoSistema::
                        where('afiliado_id','=',$afiliado['id'])
                        ->where('tipo','=','alta')
                        ->whereYear('fecha','<=',substr($fecha,0,4))
                        ->whereMonth('fecha','<=',substr($fecha,5,2))
                        ->orderBy('fecha','desc')
                        ->first();

                    if ($alta) {
                        $baja = AltaBajaAfiliadoSistema::
                            where('afiliado_id','=',$afiliado['id'])
                            ->where('tipo','=','baja')
                            ->whereYear('fecha','<=',substr($fecha,0,4))
                            ->whereMonth('fecha','<=',substr($fecha,5,2))
                            ->where('fecha','>=',$alta['fecha'])
                            ->orderBy('fecha','desc')
                            ->first();

                        if (!$baja) {
                            unset($items[$key]['id']);
                            $items[$key]['alta'] = $alta['fecha'];
                            $result[] = $items[$key];
                        }                        
                    }                    
                }

                array_unshift($result, [
                    'cuil',
                    'apellido_nombre',
                    'alta'
                ]);

                foreach ($items as $key => $value) {
                    array_shift($items[$key]);
                }

                $fileName = 'Villa Mercedes';
                $fileName = $fileName . 'Afiliados Activos ' . substr($request->fecha, 0, 7) . '.xlsx';

                $export = new AportesFueraSijipExport($result);

                return \Excel::download($export, $fileName);
            }
            if ($request->control == "1") {
                $items = AportesVillaMercedesDetalle::leftJoin('aportes_villa_mercedes', 'aportes_villa_mercedes.id', '=', 'aportes_villa_mercedes_detalle.id_file')
                    ->leftJoin('afiliado', 'afiliado.cuil_titular', '=', 'aportes_villa_mercedes_detalle.cuil')
                    ->select(
                        'afiliado.id as afiliado_id',
                        'afiliado.cuil',
                        'aportes_villa_mercedes_detalle.apellido_nombre',
                        'aportes_villa_mercedes_detalle.cuil',
                        'afiliado.activo',
                        'afiliado.baja',
                        DB::raw('max(aportes_villa_mercedes.fecha) as aporte')
                    )
                    ->where('afiliado.baja','<',$fecha)
                    //->where('aportes_villa_mercedes.fecha','>=',$desde)
                    //->where('aportes_villa_mercedes.fecha','<=',$hasta)
                    ->where('aportes_villa_mercedes.fecha', '=', $fecha)
                    ->where('afiliado.tipo_parentesco_code', '=', '00')
                    ->where('aportes_villa_mercedes_detalle.cuil','!=','')
                    ->groupBy('aportes_villa_mercedes_detalle.apellido_nombre')
                    ->get()
                    ->toArray();

                if ($request->submit == 'exportar') {

                    $fecha = $request->desde == $request->hasta ? $request->desde : $request->desde . '_' . $request->hasta;

                    $fileName = 'Villa Mercedes';
                    $fileName = $fileName . ' Reporte con Aportes Inactivos ' . substr($request->fecha, 0, 7) . '.xlsx';
                    foreach ($items as $key => $value) {
                        array_shift($items[$key]);
                        //unset($items[$key]['cuil']);
                        unset($items[$key]['activo']);
                        if (!$items[$key]['baja']) {
                            $items[$key]['baja'] = 'sin registro en sistema';
                        }
                    }

                    array_unshift($items, [
                        'cuil',
                        'apellido_nombre',
                        'baja',
                        'fecha'
                    ]);

                    $export = new AportesFueraSijipExport($items);

                    return \Excel::download($export, $fileName);
                }

                $viewData = [
                    'items' => $items,
                    'filtros' => $request->except(['_token', 'submit'])
                ];

                return back();
            } else {

                $items = Afiliado::leftJoin('tipo_beneficiario', 'tipo_beneficiario.codigo', '=', 'afiliado.tipo_beneficiario_code')
                    ->select(
                        'afiliado.id as afiliado_id',
                        'afiliado.cuil',
                        'afiliado.apellido_nombre',
                        'afiliado.tipo_beneficiario_code',
                        'tipo_beneficiario.descripcion'
                    )
                    ->where('afiliado.cuit_empleador', '=', $cuitVillaMercedes)
                    ->where(function ($query) use ($fecha) {
                        $query->where('baja', '>', $fecha);
                        $query->orWhere('baja', '=', null);
                    })
                    ->where('afiliado.tipo_parentesco_code', '=', '00')
                    ->get()
                    ->toArray();

                foreach ($items as $key => $value) {
                    $aportes = AportesVillaMercedesDetalle::leftJoin('aportes_villa_mercedes', 'aportes_villa_mercedes.id', '=', 'aportes_villa_mercedes_detalle.id_file')
                        ->select('aportes_villa_mercedes.fecha')
                        ->where('aportes_villa_mercedes_detalle.cuil', '=', $value['cuil'])
                        ->groupBy('aportes_villa_mercedes.fecha')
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

                    $fileName = 'Villa Mercedes';
                    $fileName = $fileName . ' Reporte sin Aportes Activos ' . substr($request->fecha, 0, 7) . '.xlsx';

                    foreach ($result as $key => $value) {
                        array_shift($result[$key]);
                    }

                    array_unshift($result, [
                        'cuil',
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
                    'filtros' => $request->except(['_token', 'submit'])
                ];

                return back();
            }
        }


        $viewData = [
            'items' => [],
            'filtros' => $request->except(['_token', 'submit'])
        ];

        return back();
    }
}
