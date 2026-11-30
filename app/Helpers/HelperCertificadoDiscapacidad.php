<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;
use App\Models\CertificadoDiscapacidad;
use App\Models\Archivo;
use App\Models\TipoArchivo;

class HelperCertificadoDiscapacidad extends Controller
{

    static public function storeUpdate($data)
    {

        $item = null;
        $archivo = null;

        if (isset($data['id']) && $data['id']) {
            $item = CertificadoDiscapacidad::find($data['id']);
            if ($item['archivo_id']) {
                $archivo = Archivo::find($item['archivo_id']);
                if ($archivo) {
                    $archivo->delete();
                }
            }
        } else {
            $item = new CertificadoDiscapacidad();
            if (isset($data['movimiento_id']) && $data['movimiento_id']) $item->movimiento_id = $data['movimiento_id'];
        }

        $archivo = null;
        if (isset($data['archivo']) && $data['archivo']) {
            $archivo = new Archivo();
            $archivo->movimiento_id = $data['movimiento_id'];
            $archivo->item_table = 'certificado_discapacidad';
            $archivo->tipo_archivo_id = TipoArchivo::select('id')->where('formulario', '=', 'certificado_discapacidad')->first()['id'];
            $archivo->name = $data['archivo']->getClientOriginalName();
            $archivo->path = $data['archivo']->store('documentos');
            
        } else {
            $archivo = Archivo::
                where('movimiento_id','=',$data['movimiento_id'])
                ->where('item_table','=','certificado_discapacidad')
                ->first();
        }

        if (isset($data['afiliado_id']) && $data['afiliado_id']) $item->afiliado_id = $data['afiliado_id'];
        if (isset($data['fecha_emision']) && $data['fecha_emision']) $item->fecha_emision = $data['fecha_emision'];
        if (isset($data['fecha_carga']) && $data['fecha_carga']) $item->fecha_carga = $data['fecha_carga'];
        if (isset($data['fecha_vencimiento']) && $data['fecha_vencimiento']) $item->fecha_vencimiento = $data['fecha_vencimiento'];
        if ($archivo) {
            $archivo->status = isset($data['status']) && $data['status'] ? $data['status'] : 'aprobado';
            $archivo->save();

            $item->archivo_id = $archivo['id'];
            $item->save();

            $archivo->item_id = $item['id'];
            $archivo->save();
        }

        return $item->id;
    }
}
