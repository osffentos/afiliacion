<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\MessageBag;

use App\Models\Afiliado;
use App\Models\TipoArchivo;
use App\Models\Archivo;
use App\Models\Movimiento;
use App\Models\CertificadoEstudio;

use App\Helpers\HelperNovedad;
use App\Helpers\HelperCertificadoEstudio;

class CertificadoEstudioController extends Controller {

    public function showCreate(Request $request) {

        $item = null;
        $archivo = null;
        if ($request->certificado_estudio_id) {
            $item = CertificadoEstudio::
                leftJoin('movimiento','movimiento.id','=','certificado_estudio.movimiento_id')
                ->select('certificado_estudio.*','movimiento.status')
                ->find($request->certificado_estudio_id);

            if ($item['archivo_id']) {
                $archivo = Archivo::find($item['archivo_id']);
            }
        }

        $afiliado = Afiliado::select('id','filial_code','apellido_nombre')
            ->find($item ? $item['afiliado_id'] : $request->afiliado_id);

        $viewData = [
            'afiliado' => $afiliado,
            'item' => $item,
            'archivo' => $archivo
        ];

        return view('App.Afiliado.CertificadoEstudio.form',['viewData'=>$viewData]);
    }

    public function storeUpdate(Request $request) {


        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();

        if ($request->item_id) {
            $item = CertificadoEstudio::find($request->item_id);
            $movimiento = Movimiento::find($item['movimiento_id']);
        } else {
            $movimiento = new Movimiento();
            $movimiento->created_by = $user->id;
            $movimiento->save();
        }
        
        $item['id'] = HelperCertificadoEstudio::storeUpdate([
            'id' => $request->item_id ? $request->item_id : '',
            'afiliado_id' => $request->afiliado_id,
            'movimiento_id' => $movimiento['id'],
            'fecha_emision' => $request->fecha_emision,
            'fecha_carga' => $request->fecha_carga,
            'fecha_vencimiento' => $request->fecha_vencimiento,
            'archivo' => $request->file('archivo'),
            'status' => $user->role == "admin" || $user->role == 10 ? true : false
        ]);

        HelperNovedad::novedadStore([
            'movimiento_id' => $movimiento->id,
            'status' => $user->role == 10 || $user->role == "admin" ? 'aprobado' : 'pendiente',
            'descripcion' => 'certificado-estudio',
            'item_table' => 'certificado_estudio',
            'item_id' => $item['id']
        ]);

        $messageBag->add('success', $user->role == 10 || $user->role == "admin" ? 'Certificado de Estudio aprobado con exito.' : 'Formulario Certificado de Estudio enviado con exito.');

        return redirect()->route('afiliado.show',['afiliado_id'=>$request->afiliado_id]);
    }

    public function resolver($certificado_estudio_id, $status) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = CertificadoEstudio::select('movimiento_id','afiliado_id')->find($certificado_estudio_id);
        $movimiento = Movimiento::find($item['movimiento_id']);
        $movimiento->status = $status;
        $movimiento->save();

        HelperNovedad::novedadStore([
            'movimiento_id' => $movimiento->id,
            'status' => $status,
        ]);

        if ($movimiento->status == 'aprobado') {
            $messageBag->add('success', 'Certificado de Estudio aprobado con exito.');
        }
        if ($movimiento->status == 'rechazado') {
            $messageBag->add('danger', 'Certificado de Estudio rechazado con exito.');
        }
        

        return redirect()->route('novedades.get-index',['sub_page'=>'recibidas']);
    }

    public function delete($afiliado_id, $certificado_estudio_id) {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $certificadEstudio = CertificadoEstudio::find($certificado_estudio_id);
        if ($certificadEstudio) {
            $certificadEstudio->delete();
        }

        $messageBag->add('warning', 'Certificado de Estudio eliminado con exito.');

        return redirect()->route('afiliado.show',['afiliado_id'=>$afiliado_id]);
    }
}