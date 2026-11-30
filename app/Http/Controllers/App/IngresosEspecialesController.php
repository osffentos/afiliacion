<?php

namespace App\Http\Controllers\App;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;

use App\Models\IngresosEspecialesArchivos;
use App\Models\IngresosEspecialesSumaDetalle;

class IngresosEspecialesController extends Controller
{
    public function panel(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $items = [];
        if ($request->tipo) {
            $items = \App\Models\IngresosEspecialesArchivos::query();

            if ($request->periodo) {
                $items = $items->where('ingresos_especiales_archivos','=',str_replace('-','',$request->periodo));
            }

            switch ($request->tipo) {
                case 'HFSUMA':
                    $items = \App\Models\IngresosEspecialesSumaDetalle::
                        leftJoin('ingresos_especiales_archivos','ingresos_especiales_archivos.id','=','ingresos_especiales_suma_detalle.id_file')
                        ->select(
                            'codigo_obra_social',
                            'periodo',
                            'cantidad_beneficiarios',
                            'importe_transferido',
                            'capita',
                            'articulo_2_inciso_a',
                            'articulo_2_inciso_b',
                            'articulo_2_inciso_c',
                            'articulo_3_ajuste',
                            'total_subsidio'
                        )
                        ->where('ingresos_especiales_archivos.type','=','HFSUMA')
                        ->get();
                    break;
                case 'HFSUMARTE':
                    $items = \App\Models\IngresosEspecialesSumarteDetalle::
                        leftJoin('ingresos_especiales_archivos','ingresos_especiales_archivos.id','=','ingresos_especiales_sumarte_detalle.id_file')
                        ->select(
                            'codigo_obra_social',
                            'periodo',
                            'cantidad_beneficiarios',
                            'area_reservada_1',
                            'total_subsidio',
                            'area_reservada_2'
                        )
                        ->where('ingresos_especiales_archivos.type','=','HFSUMARTE')
                        ->get();
                    break;
                case 'HFSUMA70':
                    $items = \App\Models\IngresosEspecialesSuma70Detalle::
                        leftJoin('ingresos_especiales_archivos','ingresos_especiales_archivos.id','=','ingresos_especiales_suma70_detalle.id_file')
                        ->select(
                            'codigo_obra_social',
                            'periodo',
                            'cantidad_beneficiarios',
                            'area_reservada_1',
                            'total_subsidio',
                            'area_reservada_2'
                        )
                        ->where('ingresos_especiales_archivos.type','=','HFSUMA70')
                        ->get();
                    break;
                
                default:
                    # code...
                    break;
            }                
        } else {
            $messageBag->add('warning', 'Debe seleccionar un tipo de archivo');
        }

        $viewData = [
            'items' => $items,
            'request' => $request->all()
        ];
        
        return view('App.IngresosEspeciales.panel', ['viewData' => $viewData]);
    }

    public function archivos()
    {

        $items = IngresosEspecialesArchivos::paginate(20);

        $viewData = [
            'items' => $items
        ];

        return view('App.IngresosEspeciales.archivos', ['viewData' => $viewData]);
    }

    public function importar(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $files = $request->archivos;
        for ($i = 0; $i < count($files); $i++) {

            try {
                
                $file = $files[$i];

                $newFile = new IngresosEspecialesArchivos();
                $newFile->name = $file->getClientOriginalName();
                $newFile->path = $file->store("ingresosEspeciales");
                $newFile->path = str_replace("ingresosEspeciales/", '', $newFile->path);
                $newFile->save();
                $savedFile = $newFile;

                $file = fopen(storage_path("app/ingresosEspeciales/" . $newFile['path']), "r");
                $rawRow = fgets($file);

                $newFile->fecha = substr($rawRow, 10, 10);
                $savedItems = [];               
                
                switch (true) {
                    
                    case str_starts_with($rawRow, 'HFSUMA70'):
                        $newFile->type = 'HFSUMA70';

                        while (!feof($file)) {            
                            $rawRow = fgets($file);

                            if (strlen($rawRow) == 152) {
                                $item = new \App\Models\IngresosEspecialesSuma70Detalle();
                                $item->id_file = $newFile->id;
    
                                $item->codigo_obra_social = substr($rawRow,0,6);
                                $item->periodo = substr($rawRow,6,6);
                                $item->cantidad_beneficiarios = substr($rawRow,12,7);
                                $item->area_reservada_1 = substr($rawRow,19,91);
                                $item->total_subsidio = substr($rawRow,110,15);
                                $item->area_reservada_2 = substr($rawRow,125,26);                            
                                $item->save();
                                $savedItems[] = $item;
                            }
        
                        }
                        break;
                    case str_starts_with($rawRow, 'HFSUMARTE'):
                        $newFile->type = 'HFSUMARTE';

                        while (!feof($file)) {
                            $rawRow = fgets($file);

                            if (strlen($rawRow) == 152) {

                                $item = new \App\Models\IngresosEspecialesSumarteDetalle();
                                $item->id_file = $newFile->id;

                                $item->codigo_obra_social = substr($rawRow,0,6);
                                $item->periodo = substr($rawRow,6,6);
                                $item->cantidad_beneficiarios = substr($rawRow,12,7);
                                $item->area_reservada_1 = substr($rawRow,19,91);
                                $item->total_subsidio = substr($rawRow,110,15);
                                $item->area_reservada_2 = substr($rawRow,125,26);                            
                                $item->save();
                                $savedItems[] = $item;    
                            }                        

                        }
                        break;
                        case str_starts_with($rawRow, 'HFSUMA'):
                            $newFile->type = 'HFSUMA';
    
                            while (!feof($file)) {
                                $rawRow = fgets($file);

                                if (strlen($rawRow) == 152) {
            
                                    $item = new \App\Models\IngresosEspecialesSumaDetalle();
                                    $item->id_file = $newFile->id;
        
                                    $item->codigo_obra_social = substr($rawRow,0,6);
                                    $item->periodo = substr($rawRow,6,6);
                                    $item->cantidad_beneficiarios = substr($rawRow,12,7);
                                    $item->importe_transferido = substr($rawRow,19,15);
                                    $item->capita = substr($rawRow,34,15);
                                    $item->articulo_2_inciso_a = substr($rawRow,49,15);
                                    $item->articulo_2_inciso_b = substr($rawRow,64,15);
                                    $item->articulo_2_inciso_c = substr($rawRow,79,15);
                                    $item->articulo_3_ajuste = substr($rawRow,94,16);
                                    $item->total_subsidio = substr($rawRow,110,15);
                                    $item->save();
                                    $savedItems[] = $item;
                                }
            
                            }
                            break;
                    default:
                        break;
                }
                $newFile->save();

                $messageBag->add('success', 'Archivo ' . $newFile->name . ' cargado con exito');
                
            } catch (\Throwable $th) {
                
                $savedFile->delete();
                foreach ($savedItems as $key => $item) {
                    $item->delete();
                }

                //throw $th;

                return back();
                $messageBag->add('danger', 'Hubo un error con la carge del archivo ' . $newFile->name);


            }

            
        }
        return back();
    }

    public function openFile(Request $request)
    {
        $item = \App\Models\IngresosEspecialesArchivos::find($request->id);

        return response()->download(storage_path("app/ingresosEspeciales/".$item->path), $item->name);
    }

    public function deleteFile(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        try {
            
            $file = \App\Models\IngresosEspecialesArchivos::find($request->id);

            $items = [];
            switch ($file->type) {
                case 'HFSUMA':
                    $items = \App\Models\IngresosEspecialesSumaDetalle::where('id_file','=',$file->id)->get();
                    break;
                case 'HFSUMARTE':
                    $items = \App\Models\IngresosEspecialesSumarteDetalle::where('id_file','=',$file->id)->get();
                    break;
                case 'HFSUMA70':
                    $items = \App\Models\IngresosEspecialesSuma70Detalle::where('id_file','=',$file->id)->get();
                    break;
                default:
                    # code...
                    break;
            }

            foreach ($items as $key => $item) {
                $item->delete();
            }

            $file->delete();
            
            $messageBag->add('success', 'Archivo ' . $file->name . ' cargado con exito');

            return back();
        } catch (\Throwable $th) {
            //throw $th;
            $messageBag->add('success', 'Hubo un error borrando el archivo');
            return back();
        }
    }
}
