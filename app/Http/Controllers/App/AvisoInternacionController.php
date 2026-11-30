<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\AvisoInternacion;
use App\Models\FileAvisoInternacion;
use App\Models\TipoFile;

class AvisoInternacionController extends Controller {

    public function edit($id){

        $item = $items = AvisoInternacion::
        leftJoin('afiliado','afiliado.id','=','aviso_internacion.afiliado_id')
        ->select('aviso_internacion.*','afiliado.numero_documento as afiliado_numero_documento','afiliado.apellido_nombre as afiliado_apellido_nombre')
        ->find($id);

        $files = FileAvisoInternacion::
            where('aviso_internacion_id','=',$id)
            ->get();

        $item['files'] = $files;

        $viewData = [
            'item' => $item,
            'tipo_archivo' => TipoFile::where('formulario','=','aviso_internacion')->first()['id'],
        ];
        
        return view('App.AvisoInternacion.create_edit',['viewData'=>$viewData]);

    }

    public function create() {

        $viewData = [
            'tipo_archivo' => TipoFile::where('formulario','=','aviso_internacion')->first()['id'],
        ];

        return view('App.AvisoInternacion.create_edit',['viewData'=>$viewData]);
    }

    public function storeUpdate(Request $request){

        $user = Auth::user();
        
        if ($request->id) {
            $item = AvisoInternacion::find($request->id);
        } else {
            $item = new AvisoInternacion();
            $item->created_by_user_id = $user->id;
        }
        
        $item->afiliado_id = $request->afiliado_id;
        $item->afiliado_numero_documento = $request->afiliado_numero_documento;
        $item->fecha_mail = $request->fecha_mail;
        $item->fecha_internacion = $request->fecha_internacion;
        $item->detalle = $request->detalle;
        $item->save();

        $files = $request->file;
        $files_tipo_archivo = $request->files_tipo_archivo;

        if ($files) {
            foreach ($files as $key => $file) {
                $newFile = new FileAvisoInternacion();
                $newFile->afiliado_id = $request->afiliado_id;
                $newFile->tipo_file_id = $request->files_tipo_archivo[intval($key)];
                $newFile->aviso_internacion_id = $item->id;
                $newFile->file_name = $file->getClientOriginalName();
                $newFile->file_path = $file->store('documentos');
                $newFile->save();
            }
        }

        HelperNovedad::novedadStore([
            'afiliado_apellido_nombre' => '',
            'afiliado_filial_code' => '',
            'descripcion' => '',
            'table' => 'aviso-internacion',
            'reference_id' => $item->id,
            'users_id' => [],
            'status' => 'pendiente',
        ]);

        return 200;
        
    }

    public function list(Request $request) {

        $user = Auth::user();

        $items = AvisoInternacion::
            leftJoin('afiliado','afiliado.id','=','aviso_internacion.afiliado_id')
            ->select('aviso_internacion.*', 'afiliado.apellido_nombre as afiliado_apellido_nombre');
            

        if ($user->role == 20) {
            $items = $items->where('afiliado.filial_code','=',$user->filial);
        }

        if ($request->start && $request->end) {
            $items = $items
                ->whereDate('fecha_mail','>=',$request->start)
                ->whereDate('fecha_mail','<=',$request->end);
        }

        $items = $items->orderBy('id','DESC')->paginate(10);

        foreach ($items as $key => $value) {
            $factura = FileAvisoInternacion::
                where('file_aviso_internacion.aviso_internacion_id','=',$value['id'])
                ->first();
            $value['file'] = $factura;
        }

        //dd($items);

        $viewData = [
            'items' => $items,
            'start' => $request->start,
            'end' => $request->end,
        ];

        return view('App.AvisoInternacion.list',['viewData'=>$viewData]);
    }

    public function show($id) {

        $item = $items = AvisoInternacion::
        leftJoin('afiliado','afiliado.id','=','aviso_internacion.afiliado_id')
        ->select('aviso_internacion.*','afiliado.numero_documento as afiliado_numero_documento','afiliado.apellido_nombre as afiliado_apellido_nombre')
        ->find($id);

        $files = FileAvisoInternacion::
            where('aviso_internacion_id','=',$id)
            ->get();

        $item['files'] = $files;

        $viewData = [
            'item' => $item,
        ];
        
        return view('App.AvisoInternacion.show',['viewData'=>$viewData]);
        
    }
}
