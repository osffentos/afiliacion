<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;

use App\Models\FileSSSDesempleo;
use App\Models\FileSSSDesempleoAfiliado;
use App\Models\FileSSSDetalleDesempleo;
use App\Models\FileSSSDetalleDesempleoAfiliado;

class FileSSSDesempleoController extends Controller {

    public function archivos() {

        $archivos = FileSSSDesempleo::
            leftJoin('file_sss_desempleo_afiliado','file_sss_desempleo_afiliado.file_id','=','file_sss_desempleo.id')
            ->select(
                'file_sss_desempleo.*',
                'file_sss_desempleo_afiliado.path as file_sss_desempleo_afiliado_path',
                'file_sss_desempleo_afiliado.name as file_sss_desempleo_afiliado_name'
            )
            ->orderBy('periodo','desc')
            ->get();

        $viewData = [
            'archivos' => $archivos
        ];

        return view('App.FileSSSDesempleo.archivos',['viewData'=>$viewData]);
    }

    public function crear() {

        $viewData = [];

        return view('App.FileSSSDesempleo.crear_detalle',['viewData'=>$viewData]);
    }

    public function guardar(Request $request) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        // SAVE FILE
        $newFileMonto = new FileSSSDesempleo();
        $newFileMonto->name = $request->file_monto->getClientOriginalName();
        $newFileMonto->path = $request->file_monto->store('importSSS');
        $newFileMonto->tipo = $request->tipo;
        $newFileMonto->periodo = (\DateTime::createFromFormat('Y-m',$request->periodo))->format('Y-m-t');
        $newFileMonto->fecha = $request->fecha;
        $newFileMonto->pgm = $request->pgm;
        $newFileMonto->save();
        $newFileMontoPath = storage_path('app/'.$newFileMonto->path);

        // SAVE FILE
        $newFileAfiliado = new FileSSSDesempleoAfiliado();
        $newFileAfiliado->name = $request->file_afiliado->getClientOriginalName();
        $newFileAfiliado->path = $request->file_afiliado->store('importSSS');
        $newFileAfiliado->file_id = $newFileMonto->id;
        $newFileAfiliado->save();
        $newFileAfiliadoPath = storage_path('app/'.$newFileAfiliado->path);

        // VERIFY EXISTS
        $allFileMontoDBPath = FileSSSDesempleo::select('path')->where('id','!=',$newFileMonto->id)->get();
        foreach ($allFileMontoDBPath as $key => $fileDBPath) {
            $oldPath = storage_path('app/'.$fileDBPath->path);
            if (filesize($oldPath) == filesize($newFileMontoPath) && md5_file($oldPath) == md5_file($newFileMontoPath)) {
                $messageBag->add('danger', 'El archivo '.$newFileMonto->name.' ya existe en la base de datos');
                $newFileAfiliado->delete();
                $newFileMonto->delete();
                unlink($newFileMontoPath);
                unlink($newFileAfiliadoPath);
                return back()->withInput();
            }
        }

        // VERIFY EXISTS
        $allFileAfiliadoDBPath = FileSSSDesempleoAfiliado::select('path')->where('id','!=',$newFileAfiliado->id)->get();        
        foreach ($allFileAfiliadoDBPath as $key => $fileDBPath) {
            $oldPath = storage_path('app/'.$fileDBPath->path);
            if (filesize($oldPath) == filesize($newFileAfiliadoPath) && md5_file($oldPath) == md5_file($newFileAfiliadoPath)) {
                $messageBag->add('danger', 'El archivo '.$newFileAfiliado->name.' ya existe en la base de datos');
                $newFileAfiliado->delete();
                $newFileMonto->delete();
                unlink($newFileMontoPath);
                unlink($newFileAfiliadoPath);
                return back()->withInput();
            }
        }

        $fileAfiliado = fopen(storage_path("app/".$newFileAfiliado->path), "r");

        $row = fgets($fileAfiliado);
        $row = fgets($fileAfiliado);
            
        while(!feof($fileAfiliado)) {
            
            $afiliado = [];
            $afiliado['cuil'] = substr($row,9,11);
            $afiliado['fecha'] = substr($row,50,10);
            $afiliado['fecha'] = explode('.',$afiliado['fecha']);

            if  (    
                    !is_numeric($afiliado['cuil']) || 
                    !checkdate(
                        intval($afiliado['fecha'][1]),
                        intval($afiliado['fecha'][0]),
                        intval($afiliado['fecha'][2])
                    )
                ) {
                $newFileAfiliado->delete();
                $newFileMonto->delete();
                unlink($newFileMontoPath);
                unlink($newFileAfiliadoPath);
                $messageBag->add('danger', 'El archivo de afiliados no tiene el formato correcto.');
                return back()->withInput();
            }
            $row = fgets($fileAfiliado);
        }

        $fileAfiliado = fopen(storage_path("app/".$newFileAfiliado->path), "r");

        $row = fgets($fileAfiliado);
        $row = fgets($fileAfiliado);

        while(!feof($fileAfiliado)) {
            
            $afiliado = [];
            $afiliado['cuil'] = substr($row,9,11);
            $afiliado['nombre'] = substr($row,20,30);
            $afiliado['fecha'] = substr($row,50,10);
            $afiliado['fecha'] = explode('.',$afiliado['fecha']);
            $afiliado['fecha'] = $afiliado['fecha'][2] . '-' . $afiliado['fecha'][1] . '-' . $afiliado['fecha'][0];

            $newDesempleoDetalleAfiliado = new FileSSSDetalleDesempleoAfiliado();
            $newDesempleoDetalleAfiliado->file_id = $newFileAfiliado->id;
            $newDesempleoDetalleAfiliado->nombre = $afiliado['nombre'];
            $newDesempleoDetalleAfiliado->fecha = $afiliado['fecha'];
            $newDesempleoDetalleAfiliado->cuil = $afiliado['cuil'];
            $newDesempleoDetalleAfiliado->save();

            $row = fgets($fileAfiliado);
        }

        $tipos = ['00_14','15_49','50_64','65'];

        foreach ($tipos as $tipo) {
            $fCantidad = intval($request->input('f'.$tipo.'cantidad'));
            $fCapitas = floatval($request->input('f'.$tipo.'capitas'));
            $mCantidad = intval($request->input('m'.$tipo.'cantidad'));
            $mCapitas = floatval($request->input('m'.$tipo.'capitas'));
            if  (
                    ($fCantidad && $fCapitas) ||
                    ($mCantidad && $mCapitas)
                ) {
                $newDesempleoDetalle = new FileSSSDetalleDesempleo();
                $newDesempleoDetalle->file_id = $newFileMonto->id;
                $newDesempleoDetalle->tipo = $tipo;
                if ($mCantidad) $newDesempleoDetalle->masculino_cantidad = $mCantidad;
                if ($mCapitas) $newDesempleoDetalle->masculino_capitas = $mCapitas;
                if ($fCantidad) $newDesempleoDetalle->femenino_cantidad = $fCantidad;
                if ($fCapitas) $newDesempleoDetalle->femenino_capitas = $fCapitas;
                $newDesempleoDetalle->save();
            }
        }

        return redirect()->route('file-sss-desempleo.archivos');

    }

    public function detalle($file_id) {

        $item = FileSSSDesempleo::
            with(['file_sss_detalle_desempleo','file_sss_desempleo_afiliado','file_sss_detalle_desempleo_afiliado'])
            ->find($file_id);

        $viewData = [
            'item' => $item
        ];
        //dd($item);
        return view('App.FileSSSDesempleo.crear_detalle',['viewData'=>$viewData]);
    }

    public function panel(Request $request) {

        $items = FileSSSDesempleo::
            with(['file_sss_desempleo_afiliado','file_sss_detalle_desempleo_afiliado' => function ($query) use ($request) {
                $query->leftJoin('afiliado',function($join) {
                    $join->on('afiliado.cuil','=','file_sss_detalle_desempleo_afiliado.cuil');
                    $join->select('id as afiliado_id');
                });
                if ($request->nombre) {
                    $query->where('file_sss_detalle_desempleo_afiliado.nombre','like','%'.$request->nombre.'%');
                }
                if ($request->cuil) {
                    $query->where('file_sss_detalle_desempleo_afiliado.cuil','like','%'.$request->cuil.'%');
                }
                if ($request->afiliado_fecha) {
                    $query->where('file_sss_detalle_desempleo_afiliado.fecha','=',$request->afiliado_fecha);
                }
                if ($request->existente) {
                    if ($request->existente == 'si') {
                        $query = $query->where('afiliado.id','!=',null);
                    }
                    if ($request->existente == 'no') {
                        $query = $query->where('afiliado.id','=',null);
                    }
                    if ($request->existente == 'activo') {
                        $query = $query->where('afiliado.activo','=',true);
                    }
                    if ($request->existente == 'inactivo') {
                        $query = $query->where('afiliado.activo','=',false);
                    }
                }
                $query->select(
                    'file_sss_detalle_desempleo_afiliado.id',
                    'file_sss_detalle_desempleo_afiliado.status',
                    'file_sss_detalle_desempleo_afiliado.cuil',
                    'file_sss_detalle_desempleo_afiliado.nombre',
                    'file_sss_detalle_desempleo_afiliado.fecha',
                    'afiliado.id as afiliado_id'
                );
            }]);

        if ($request->periodo) {
            $items = $items->where('file_sss_desempleo.periodo','=',(\DateTime::createFromFormat('Y-m',$request->periodo))->format('Y-m-t') );
        }

        if ($request->fecha) {
            $items = $items->where('file_sss_desempleo.fecha','=',$request->fecha);
        }

        if ($request->tipo) {
            $items = $items->where('file_sss_desempleo.tipo','=',$request->tipo);
        }

        if ($request->pgm) {
            $items = $items->where('file_sss_desempleo.pgm','=',$request->pgm);
        }

        $items = $items->orderBy('periodo','desc')->get();

        $total = 0;
        foreach ($items as $key => $value) {
            $total += count($value['file_sss_detalle_desempleo_afiliado']);
        }

        $viewData = [
            'items' => $items,
            'filtros' => $request->all(),
            'total' => $total
        ];

        return view('App.FileSSSDesempleo.panel',['viewData'=>$viewData]);
    }
}