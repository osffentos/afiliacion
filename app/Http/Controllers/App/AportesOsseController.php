<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

use App\Exports\AportesFueraSijipExport;

use App\Models\Afiliado;
use App\Models\AportesOsse;
use App\Models\AportesOsseDetalle;

class AportesOsseController extends Controller
{

    public function panel(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = AportesOsseDetalle::where('afiliado_id', '=', null)->get();

        if (count($items)) {
            $messageBag->add('danger', 'Existen ' . count($items) . ' aportes que no estan con su respectiva ficha de afiliado');
        }

        $items = AportesOsseDetalle::leftJoin('aportes_osse', 'aportes_osse.id', '=', 'aportes_osse_detalle.file_id')
            ->select(
                'aportes_osse.fecha',
                'aportes_osse_detalle.afiliado_id',
                'aportes_osse_detalle.concepto',
                'aportes_osse_detalle.c_i',
                'aportes_osse_detalle.apellido_nombre',
                'aportes_osse_detalle.funcion',
                'aportes_osse_detalle.clases',
                'aportes_osse_detalle.oficina',
                'aportes_osse_detalle.cantidad',
                'aportes_osse_detalle.hab_c_apor',
                'aportes_osse_detalle.s_apor',
                'aportes_osse_detalle.desc',
                'aportes_osse_detalle.aportes'
            );

        if ($request->apellido_nombre) {
            $items = $items->where('apellido_nombre', 'like', '%' . $request->apellido_nombre . '%');
        }
        if ($request->fecha_desde) {
            $items = $items->where('aportes_osse.fecha', '>=', $request->fecha_desde);
        }
        if ($request->fecha_hasta) {
            $items = $items->where('aportes_osse.fecha', '<=', $request->fecha_hasta);
        }
        if ($request->vinculo == 'sin') {
            $items = $items->where('aportes_osse_detalle.afiliado_id', '=', null);
        }
        if ($request->vinculo == 'con') {
            $items = $items->where('aportes_osse_detalle.afiliado_id', '!=', null);
        }

        $items = $items->orderBy('aportes_osse.fecha', 'desc')->paginate(50);


        $viewData = [
            'items' => $items,
            'filtros' => $request->except(['_token', 'submit'])
        ];

        return view('App.Afip.Osse.panel', ['viewData' => $viewData]);
    }

    public function archivos()
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $next = date('2023-01-31');

        while ($next < date('Y-m-d')) {

            if (!AportesOsse::where('fecha', '=', $next)->first()) {
                //dd(substr($next,5,2), $next);
                $messageBag->add('danger', 'Falta Periodo ' . substr($next, 5, 2) . '-' . substr($next, 0, 4));
            }
            $next = date('Y-m-t', strtotime(substr($next, 0, 7) . '+1 month'));
        }

        $items = AportesOsse::select('id', 'path', 'name', 'fecha')
            ->where('tipo', '=', 'OSSE')
            ->orderBy('fecha', 'desc')
            ->paginate(15);

        $viewData = [
            'items' => $items,
            'tipo' => 'OSSE'
        ];

        return view('App.Afip.Osse.archivos', ['viewData' => $viewData]);
    }

    public function openFile(Request $request)
    {
        $item = AportesOsse::find($request->id);
        return response()->download(storage_path("app/aportes/" . $item->path), $item->name);
    }

    public function importar(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $saved = [];

        try {
            for ($i = 0; $i < count($request->archivos); $i++) {
                $archivo = $request->archivos[$i];
                $items = [];

                $doc = IOFactory::load($archivo);
                $sheet = $doc->getSheet(0);
                $rows = $sheet->getHighestDataRow();
                $lastColumn = $sheet->getHighestColumn();

                $fecha = $sheet->getCellByColumnAndRow(1, 6)->getValue();
                $year = substr($fecha, 10, 4);
                $month = substr($fecha, 15, 2);
                $month = str_replace('-', '', $month);

                $fecha = \DateTime::createFromFormat('Y-m', $year . '-' . $month);

                $fecha = $fecha->format('Y-m-t');

                $newFile = new AportesOsse();
                $newFile->name = $archivo->getClientOriginalName();
                $newFile->path = $archivo->store("aportes");
                $newFile->path = str_replace("aportes/", '', $newFile->path);
                $newFile->tipo = 'OSSE';
                $newFile->fecha = $fecha;
                $newFile->save();
                $saved[] = $newFile;

                $concepto = null;

                for ($row = 1; $row <= $rows; $row++) {

                    if (str_contains($sheet->getCellByColumnAndRow(1, $row)->getValue(), 'Totales del Concepto:')) {
                        $concepto = null;
                    }

                    if ($concepto && $sheet->getCellByColumnAndRow(1, $row)->getValue()) {

                        $item = new AportesOsseDetalle();
                        $item->file_id = $newFile->id;
                        $item->concepto = $concepto;
                        $item->c_i = $sheet->getCellByColumnAndRow(1, $row)->getValue();
                        $item->apellido_nombre = $sheet->getCellByColumnAndRow(2, $row)->getValue();
                        $item->funcion = $sheet->getCellByColumnAndRow(3, $row)->getValue();
                        $item->clases = $sheet->getCellByColumnAndRow(4, $row)->getValue();
                        $item->oficina = $sheet->getCellByColumnAndRow(5, $row)->getValue();
                        $item->cantidad = $sheet->getCellByColumnAndRow(6, $row)->getValue();
                        $item->hab_c_apor = $sheet->getCellByColumnAndRow(7, $row)->getValue();
                        $item->s_apor = $sheet->getCellByColumnAndRow(8, $row)->getValue();
                        $item->desc = $sheet->getCellByColumnAndRow(9, $row)->getValue();
                        $item->aportes = $sheet->getCellByColumnAndRow(10, $row)->getValue();
                        $item->save();
                        $saved[] = $item;
                    }

                    if (str_contains($sheet->getCellByColumnAndRow(1, $row)->getValue(), 'CONCEPTO')) {
                        $concepto = $sheet->getCellByColumnAndRow(3, $row);
                    }
                }
            }
        } catch (\Throwable $th) {

            foreach ($saved as $item) {
                $item->delete();
            }
            //throw $th;
            $messageBag->add('danger', 'Hubo un error en la importacion.');
            $messageBag->add('danger', 'Intente volver a guardar el documento en Excel (en guardar como) asegurandose de crear un nuevo archivo, e importarlo otra vez.');
            $messageBag->add('danger', 'De persistir el error, contacte con el area de sistemas.');

            return back();
        }

        $messageBag->add('success', 'Importacion Exitosa');

        $this->matchAfiliado();
        return back();
    }

    public function deleteFile(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $file = AportesOsse::find($request->id);
        $file->delete();
        $items = AportesOsseDetalle::where('file_id', '=', $request->id)->get();

        foreach ($items as $key => $item) {
            $item->delete();
        }

        $messageBag->add('success', 'Archivo ' . $file['name'] . ' eliminado con exito.');

        return back();
    }

    public function matchAfiliado()
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $cuitObrasSanitarias = '30630467620';

        $items = AportesOsseDetalle::
            leftJoin('aportes_osse','aportes_osse.id','=','aportes_osse_detalle.file_id')
            ->select('aportes_osse_detalle.*','aportes_osse.fecha')
            ->where('afiliado_id', '=', null)
            ->get();

        $countNull = 0;
        if ($items) {
            foreach ($items as $key => $item) {

                $saved = false;

                $found = Afiliado::select(
                    'id',
                    'apellido_nombre',
                    DB::raw('MATCH (apellido_nombre) AGAINST ("' . $item->apellido_nombre . ' IN NATURAL LANGUAGE MODE") AS relevancia')
                )
                    ->where('cuit_empleador', '=', $cuitObrasSanitarias)
                    ->where('afiliado.tipo_parentesco_code', '=', '00')
                    ->where('afiliado.alta','<=',$item['fecha'])
                    ->where(function ($query) use($item) {
                        //$query->where('afiliado.activo', '!=', true);                        
                        $query->where('afiliado.baja','>',$item['fecha']);
                        $query->orWhere('afiliado.baja','=',null);
                        
                    })
                    //->where('activo', '=', true)
                    ->orderBy('relevancia', 'desc')
                    ->limit(4)
                    ->get();

                if (count($found)) {
                    $percentage = null;
                    similar_text($found[0]['apellido_nombre'], $item['apellido_nombre'], $percentage);
                    $bestFound = $found[0];
                    for ($i = 1; $i < count($found); $i++) {
                        $newPercentage = null;
                        similar_text($found[$i]['apellido_nombre'], $item['apellido_nombre'], $newPercentage);
                        if ($newPercentage > $percentage) {
                            $percentage = $newPercentage;
                            $bestFound = $found[$i];
                        }
                    }

                    if ($percentage > 95) {
                        $item->afiliado_id = $bestFound->id;
                        $saved = true;
                    } else {
                        $countNull += 1;
                        $item->afiliado_id = null;
                    }
                    $item->save();
                }
                if (!$saved) {
                    $found = Afiliado::select(
                        'id',
                        'apellido_nombre',
                        DB::raw('MATCH (apellido_nombre) AGAINST ("' . $item->apellido_nombre . ' IN NATURAL LANGUAGE MODE") AS relevancia')
                    )
                        ->where('cuit_empleador', '=', $cuitObrasSanitarias)
                        ->where('afiliado.tipo_parentesco_code', '=', '00')
                        ->where('afiliado.baja','<=',$item['fecha'])
                        ->orderBy('relevancia', 'desc')
                        ->limit(4)
                        ->get();

                    if (count($found)) {
                        $percentage = null;
                        similar_text($found[0]['apellido_nombre'], $item['apellido_nombre'], $percentage);
                        $bestFound = $found[0];
                        for ($i = 1; $i < count($found); $i++) {
                            $newPercentage = null;
                            similar_text($found[$i]['apellido_nombre'], $item['apellido_nombre'], $newPercentage);
                            if ($newPercentage > $percentage) {
                                $percentage = $newPercentage;
                                $bestFound = $found[$i];
                            }
                        }

                        if ($percentage > 95) {
                            $item->afiliado_id = $bestFound->id;
                        } else {
                            $countNull += 1;
                            $item->afiliado_id = null;
                        }
                        $item->save();
                    }
                }
            }

            if ($countNull) {
                //$messageBag->add('danger', $countNull . ' aportes sin vinculo.');
            }
        }

        //return response()->json(['$countNull: ' => $countNull], 200);
        //return redirect()->route('aportes.osse.panel');
        return back();
    }

    public function control(Request $request)
    {

        $cuitObrasSanitarias = '30630467620';

        $items = [];

        if ($request->submit) {
            //$desde = date('Y-m-01',strtotime($request->desde));
            //$hasta = date('Y-m-t',strtotime($request->hasta));
            $fecha = date('Y-m-t', strtotime($request->fecha));
            if ($request->control == "3") {
                $items = Afiliado::
                    select('id','cuil','apellido_nombre')
                    ->where('cuit_empleador','=',$cuitObrasSanitarias)
                    ->where('tipo_parentesco_code','=','00')
                    ->get()
                    ->toArray();

                $result = [];

                foreach ($items as $key => $afiliado) {
                    $alta = \App\Models\AltaBajaAfiliadoSistema::
                        where('afiliado_id','=',$afiliado['id'])
                        ->where('tipo','=','alta')
                        ->whereYear('fecha','<=',substr($fecha,0,4))
                        ->whereMonth('fecha','<=',substr($fecha,5,2))
                        ->orderBy('fecha','desc')
                        ->first();

                    if ($alta) {
                        $baja = \App\Models\AltaBajaAfiliadoSistema::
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

                $fileName = 'OSSE ';
                $fileName = $fileName . 'Afiliados Activos ' . substr($request->fecha, 0, 7) . '.xlsx';

                $export = new AportesFueraSijipExport($result);

                return \Excel::download($export, $fileName);
            }
            if ($request->control == "1") {
                $items = AportesOsseDetalle::leftJoin('aportes_osse', 'aportes_osse.id', '=', 'aportes_osse_detalle.file_id')
                    ->leftJoin('afiliado', 'afiliado.id', '=', 'aportes_osse_detalle.afiliado_id')
                    ->select(
                        'afiliado.id as afiliado_id',
                        'afiliado.cuil',
                        'aportes_osse_detalle.apellido_nombre',
                        'afiliado.activo',
                        'afiliado.baja',
                        DB::raw('max(aportes_osse.fecha) as aporte')
                    )
                    //->where('afiliado.baja','>',$request->fecha)
                    ->where(function($query) use($request) {
                        $query->where('afiliado.alta','<',$request->fecha);

                        $query->whereYear('afiliado.baja','<',substr($request->fecha,0,4));
                        $query->whereMonth('afiliado.baja','<',substr($request->fecha,5,2));

                        $query->orWhere('aportes_osse_detalle.afiliado_id', '=', null);
                        $query->orWhere('afiliado.alta','=',null);
                    })
                    //->where('aportes_osse.fecha','>=',$desde)
                    //->where('aportes_osse.fecha','<=',$hasta)
                    ->where('aportes_osse.fecha', '=', $fecha)
                    ->groupBy('aportes_osse_detalle.apellido_nombre')
                    ->get()
                    ->toArray();

                //dd($items);

                if ($request->submit == 'exportar') {

                    $fecha = $request->desde == $request->hasta ? $request->desde : $request->desde . '_' . $request->hasta;

                    $fileName = 'OSSE';
                    $fileName = $fileName . ' Reporte - Aportes sin afiliado activo ' . substr($request->fecha, 0, 7) . '.xlsx';

                    foreach ($items as $key => $value) {
                        array_shift($items[$key]);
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

                return view('App.Afip.Osse.control', ['viewData' => $viewData]);
            } else {

                $items = Afiliado::leftJoin('tipo_beneficiario', 'tipo_beneficiario.codigo', '=', 'afiliado.tipo_beneficiario_code')
                    ->select(
                        'afiliado.id as afiliado_id',
                        'afiliado.cuil',
                        'afiliado.apellido_nombre',
                        'afiliado.tipo_beneficiario_code',
                        'tipo_beneficiario.descripcion'
                    )
                    ->where('afiliado.cuit_empleador', '=', $cuitObrasSanitarias)
                    ->where('activo', '=', true)
                    ->where('tipo_parentesco_code', '=', '00')
                    ->where('alta', '<=', date('Y-m-01', strtotime($fecha)))
                    ->where(function ($query) use ($fecha) {
                        $query->where('baja', '>', $fecha);
                        $query->orWhere('baja', '=', null);
                    })
                    ->get()
                    ->toArray();

                $result = [];
                foreach ($items as $key => $value) {

                    $aportes = AportesOsseDetalle::leftJoin('aportes_osse', 'aportes_osse.id', '=', 'aportes_osse_detalle.file_id')
                        ->select('aportes_osse.fecha')
                        ->where('aportes_osse_detalle.afiliado_id', '=', $value['afiliado_id'])
                        ->groupBy('aportes_osse.fecha')
                        ->orderBy('aportes_osse.fecha','desc')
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

                    $fileName = 'OSSE';
                    $fileName = $fileName . ' Reporte - afiliado sin Aportes activo en sistema ' . substr($request->fecha, 0, 7) . '.xlsx';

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

                return view('App.Afip.Osse.control', ['viewData' => $viewData]);
            }
        }
        $viewData = [
            'items' => [],
            'filtros' => $request->except(['_token', 'submit'])
        ];
        return view('App.Afip.Osse.control', ['viewData' => $viewData]);
    }
}
