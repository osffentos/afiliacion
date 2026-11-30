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
use App\Models\AportesJustoDaract;
use App\Models\AportesJustoDaractDetalle;
use App\Models\Empresa;

class AportesJustoDaractController extends Controller
{

    public function panel(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = [];

        $query = AportesJustoDaractDetalle::
            leftJoin('aportes_justo_daract','aportes_justo_daract.id','=','aportes_justo_daract_detalle.file_id');

        if ($request->cuil) {
            $query = $query->where('aportes_justo_daract_detalle.cuil','like','%'.$request->cuil.'%');
        }
        if ($request->apellido_nombre) {
            $query = $query->where('aportes_justo_daract_detalle.apellido_nombre','like','%'.$request->apellido_nombre.'%');
        }

        if ($request->fecha_desde && $request->fecha_hasta) {
            $query = $query->where('aportes_justo_daract.fecha','>=',date('Y-m-t', strtotime($request->fecha_desde)));
            $query = $query->where('aportes_justo_daract.fecha','<=',date('Y-m-t', strtotime($request->fecha_hasta)));
        }

        if ($request->cuit || $request->cuil || $request->apellido_nombre || ($request->fecha_desde && $request->fecha_hasta)) {
            $items = $query->get()->toArray();
            if (count($items) == 0) {
                $messageBag->add('warning', 'Sin registros');
            } else {
                foreach ($items as $key => $item) {
                    $afiliado = Afiliado::
                        select('id')
                        ->where('cuil_titular','=',$item['cuil'])
                        ->where('cuil','=',$item['cuil'])
                        ->first();
                    if ($afiliado) {
                        $items[$key]['afiliado_id'] = $afiliado['id'];
                    }
                }
            }
        } else {
            $items = [];
        }

        $viewData= [
            "items" => $items,
            "request" => $request->all()
        ];

        //dd($items);

        return view('App.Afip.JustoDaract.panel',['viewData' => $viewData]);
    }

    public function importar(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $saved = [];

        try {

            $archivos = $request->archivos ? $request->archivos : $request->archivosSAC;
            $tipo = $request->archivos ? 'Aporte' : 'SAC';

            for ($i=0; $i < count($archivos); $i++) { 
                $archivo = $archivos[$i];
                $items = [];

                $doc = IOFactory::load($archivo);
                $sheet = $doc->getSheet(0);
                $rows = $sheet->getHighestDataRow();
                $lastColumn = $sheet->getHighestColumn();

                
                $fecha = date('Y-m-t', strtotime($request->fecha));                

                $newFile = new AportesJustoDaract();
                $newFile->name = $archivo->getClientOriginalName();
                $newFile->path = $archivo->store("aportes");
                $newFile->path = str_replace("aportes/",'',$newFile->path);
                $newFile->fecha = $fecha;
                $newFile->tipo = $tipo;
                $newFile->save();
                $saved[] = $newFile;


                for ($row=3; $row <= $rows ; $row++) {

                    if ($sheet->getCellByColumnAndRow(1, $row)->getValue()) {

                        $item = new AportesJustoDaractDetalle();
                        $item->file_id = $newFile->id;                        
                        $apellido_nombre = $sheet->getCellByColumnAndRow(1, $row)->getValue();
                        $cuil = $sheet->getCellByColumnAndRow(2, $row)->getValue();
                        $sueldo_bruto = $sheet->getCellByColumnAndRow(3, $row)->getValue();
                        $aporte = $sheet->getCellByColumnAndRow(4, $row)->getValue();
                        $contribucion = $sheet->getCellByColumnAndRow(6, $row)->getValue();

                        $cuil = str_replace('-',"",$cuil);
                        $sueldo_bruto = str_replace("$","",$sueldo_bruto);                        
                        //$sueldo_bruto = str_replace(".","",$sueldo_bruto);
                        $sueldo_bruto = str_replace(" ","",$sueldo_bruto);
                        //$sueldo_bruto = str_replace(",",".",$sueldo_bruto);
                        $sueldo_bruto = str_replace("\xc2\xa0","",$sueldo_bruto);
                        
                        $sueldo_bruto = floatval($sueldo_bruto);
                        $aporte = str_replace("$","",$aporte);
                        //$aporte = str_replace(".","",$aporte);
                        $aporte = str_replace(" ","",$aporte);
                        //$aporte = str_replace(",",".",$aporte);
                        $aporte = str_replace("\xc2\xa0","",$aporte);
                        $aporte = floatval($aporte);
                        
                        $contribucion = str_replace("$","",$contribucion);
                        //$contribucion = str_replace(".","",$contribucion);
                        $contribucion = str_replace(" ","",$contribucion);
                        //$contribucion = str_replace(",",".",$contribucion);
                        $contribucion = str_replace("\xc2\xa0","",$contribucion);
                        $contribucion = floatval($contribucion);

                        $item->apellido_nombre = $apellido_nombre;
                        $item->cuil = $cuil;
                        $item->sueldo_bruto = $sueldo_bruto;
                        $item->aporte = $aporte;
                        $item->contribucion = $contribucion;

                        $item->save();
                        $saved[]= $item;
                    }
                    
                }
            }
        } catch (\Throwable $th) {
            foreach ($saved as $item) {
                $item->delete();
            }
            $messageBag->add('danger', 'Hubo un error en la importacion.');
            $messageBag->add('danger', 'Intente volver a guardar el documento en Excel (en guardar como) asegurandose de crear un nuevo archivo, e importarlo otra vez.');
            $messageBag->add('danger', 'De persistir el error, contacte con el area de sistemas.');

            return back();
        }

        $messageBag->add('success', 'Importacion Exitosa');

        //$this->matchAfiliado();
        return back();
    }

    public function archivos() {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $next = date('2023-01-31');

        while ($next < date('Y-m-d')) {

            if (!AportesJustoDaract::where('fecha','=',$next)->first()) {
                //dd(substr($next,5,2), $next);
                $messageBag->add('danger', 'Falta Periodo '. substr($next,5,2) . '-' . substr($next,0,4));
            }
            $next = date('Y-m-t', strtotime(substr($next,0,7) . '+1 month'));
        }

        $items = AportesJustoDaract::
            select('id', 'path', 'name', 'fecha', 'tipo')
            ->orderBy('fecha', 'desc')
            ->paginate(15);

        $viewData = [
            'items' => $items,
            'tipo' => 'JUSTO-DARACT'
        ];

        return view('App.Afip.JustoDaract.archivos', ['viewData' => $viewData]);
    }

    public function openFile(Request $request) {
        $item = AportesJustoDaract::find($request->id);

        return response()->download(storage_path("app/aportes/".$item->path), $item->name);
    }

    public function deleteFile(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $file = AportesJustoDaract::find($request->id);
        $file->delete();
        $items = AportesJustoDaractDetalle::where('file_id','=',$request->id)->get();

        foreach ($items as $key => $item) {
            $item->delete();
        }

        $messageBag->add('success', 'Archivo '.$file['name'].' eliminado con exito.');

        return back();
    }

    public function control(Request $request) {

        $cuitJustoDaract = '30999058775';

        $items = [];

        if ($request->submit) {
            //$desde = date('Y-m-01',strtotime($request->desde));
            //$hasta = date('Y-m-t',strtotime($request->hasta));
            $fecha = date('Y-m-t',strtotime($request->fecha));
            if ($request->control == "1") {
                $items = AportesJustoDaractDetalle::
                    leftJoin('aportes_justo_daract','aportes_justo_daract.id','=','aportes_justo_daract_detalle.file_id')
                    ->leftJoin('afiliado', function($query) {
                        $query->on('afiliado.cuil_titular','=','aportes_justo_daract_detalle.cuil');
                        $query->on('afiliado.cuil','=','aportes_justo_daract_detalle.cuil');
                    })
                    ->select(
                        'afiliado.id as afiliado_id',
                        'aportes_justo_daract_detalle.cuil',
                        'aportes_justo_daract_detalle.apellido_nombre',
                        'afiliado.activo',
                        'afiliado.baja',
                        DB::raw('max(aportes_justo_daract.fecha) as fecha')
                    )
                    ->where('afiliado.activo','!=',true)
                    ->where('aportes_justo_daract.fecha','=',$fecha)
                    ->groupBy('aportes_justo_daract_detalle.cuil')
                    ->get()
                    ->toArray();

                if ($request->submit == 'exportar') {

                    $fecha = $request->desde == $request->hasta ? $request->desde : $request->desde . '_' . $request->hasta;

                    $fileName = 'Justo Daract';
                    $fileName = $fileName . ' Reporte con Aportes Inactivos ' . substr($request->fecha,0,7) . '.xlsx';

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
                    'filtros' => $request->except(['_token','submit'])
                ];
        
                //return view('App.Afip.Justo.control', ['viewData' => $viewData]);
            } else {
            
                $items = Afiliado::
                    leftJoin('tipo_beneficiario','tipo_beneficiario.codigo','=','afiliado.tipo_beneficiario_code')
                    ->select(
                        'afiliado.id as afiliado_id',
                        'afiliado.cuil_titular',
                        'afiliado.apellido_nombre',
                        'afiliado.tipo_beneficiario_code',
                        'tipo_beneficiario.descripcion'
                    )
                    ->where('afiliado.cuit_empleador','=',$cuitJustoDaract)
                    ->where('activo','=',true)
                    ->where('tipo_parentesco_code','=','00')
                    ->get()
                    ->toArray();
            
                $result = [];
                foreach ($items as $key => $value) {
                    $aportes = AportesJustoDaractDetalle::
                        leftJoin('aportes_justo_daract','aportes_justo_daract.id','=','aportes_justo_daract_detalle.file_id')
                        ->select('aportes_justo_daract.fecha')
                        ->where('aportes_justo_daract_detalle.cuil','=',$value['cuil_titular'])
                        ->groupBy('aportes_justo_daract.fecha')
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
                    
                    $fileName = 'Justo Daract';
                    $fileName = $fileName . ' Reporte sin Aportes Activos ' . substr($request->fecha,0,7) . '.xlsx';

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
                    'filtros' => $request->except(['_token','submit'])
                ];
        
                //return view('App.Afip.JustoDaract.control', ['viewData' => $viewData]);
            }
        }
        $viewData = [
            'items' => [],
            'filtros' => $request->except(['_token','submit'])
        ];
        //return view('App.Afip.JustoDaract.control', ['viewData' => $viewData]);
    }

    public function viewInsert()
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $next = date('2023-01');

        while ($next < date('Y-m')) {

            if (!AportesJustoDaract::where('periodo','=',$next)->first()) {
                $messageBag->add('danger', 'Falta Periodo '. substr($next,5,2) . '-' . substr($next,0,4));
            }
            $next = date('Y-m', strtotime(substr($next,0,7) . '+1 month'));
        }

        $empresa = Empresa::select(
                'cuit',
                'denominacion'
            )
            ->where('no_afip', '=', true)
            ->get();

        $viewData = [
            'empresa' => $empresa
        ];

        return view('App.Afip.JustoDaract.insert', ['viewData' => $viewData]);
    }

    public function insert(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        if (!$request->aporte) {
            $messageBag->add('warning', 'Al menos un periodo es necesario.');
            return back();
        }
        if (!$request->cuil) {
            $messageBag->add('warning', 'Al menos un afiliado es necesario.');
            return back();
        }

        $cuils = [];
        foreach ($request->cuil as $cuil) {
            $cuils[] = $cuil;
        }

        foreach ($request->periodo as $key => $value) {
            $item = new AportesJustoDaract();
            $item->cuils = json_encode($cuils);
            $item->periodo = $request->periodo[$key];
            $item->aporte = $request->aporte[$key];
            $item->contribucion = $request->contribucion[$key];
            $item->save();
        }

        $messageBag->add('success', 'Aportes cargado con exito.');

        return redirect()->route('aportes.justo-daract.view-insert');
    }
}
