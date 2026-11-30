<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\FileSSSOpciones;
use App\Models\FileSSSDetalleOpciones;
use App\Models\Afiliado;
use App\Models\AfiliadoMovimiento;
use App\Models\Movimiento;
use App\Models\MovimientoUser;
use App\Models\AltaBajaAfiliadoSistema;
use App\Models\AltaBajaAfiliadoSSSRecive;
use App\Models\Empresa;

use App\Models\FileSSSDetalleOpcionesRGAltas;
use App\Models\FileSSSDetalleOpcionesRGBajas;
use App\Models\FileSSSDetalleOpcionesRGExpediente;
use App\Models\FileSSSDetalleOpcionesMAdhesionAfip;
use App\Models\FileSSSDetalleOpcionesMAltas;
use App\Models\FileSSSDetalleOpcionesMBajas;
use App\Models\FileSSSDetalleOpcionesMBajasAfip;
use App\Models\FileSSSDetalleOpcionesMEfectorSocial;
use App\Models\FileSSSDetalleOpcionesMFamiliar;

use App\Helpers\HelperFileSSSOpciones;
use App\Helpers\HelperAfiliadoForm;

class FileSSSOpcionesController extends Controller
{

    public function archivos()
    {

        $fileSSS = FileSSSOpciones::paginate(10);

        $viewData = [
            'file_sss' => $fileSSS,
        ];

        return view('App.FileSSSOpciones.archivos', ['viewData' => $viewData]);
    }

    public function panel(Request $request)
    {

        switch ($request->tipo) {
            case 'rg_a': $items = FileSSSDetalleOpcionesRGAltas::
                leftJoin('file_sss_opciones', 'file_sss_opciones.id', '=', 'file_sss_detalle_opciones_rg_altas.file_id')
                ->leftJoin('afiliado','afiliado.cuil','=','file_sss_detalle_opciones_rg_altas.cuil_titular')
                ->select('file_sss_detalle_opciones_rg_altas.*','afiliado.id as afiliado_id');
                if ($request->apellido_nombre) {
                    $items = $items->where('file_sss_detalle_opciones_rg_altas.apellido_nombre','like','%'.$request->apellido_nombre.'%');
                }
                if ($request->cuil) {
                    $items = $items->where('file_sss_detalle_opciones_rg_altas.cuil_titular','=',$request->cuil);
                }
                break;
            case 'rg_b': $items = FileSSSDetalleOpcionesRGBajas::
                leftJoin('file_sss_opciones', 'file_sss_opciones.id', '=', 'file_sss_detalle_opciones_rg_bajas.file_id')
                ->leftJoin('afiliado','afiliado.cuil','=','file_sss_detalle_opciones_rg_bajas.cuil_titular')
                ->select('file_sss_detalle_opciones_rg_bajas.*','afiliado.id as afiliado_id');
                if ($request->apellido_nombre) {
                    $items = $items->where('file_sss_detalle_opciones_rg_bajas.apellido_nombre','like','%'.$request->apellido_nombre.'%');
                }
                if ($request->cuil) {
                    $items = $items->where('file_sss_detalle_opciones_rg_bajas.cuil_titular','=',$request->cuil);
                }
                break;
            case 'rg_e': $items = FileSSSDetalleOpcionesRGExpediente::
                leftJoin('file_sss_opciones', 'file_sss_opciones.id', '=', 'file_sss_detalle_opciones_rg_expediente.file_id')
                ->leftJoin('afiliado','afiliado.cuil','=','file_sss_detalle_opciones_rg_expediente.cuil_titular')
                ->select('file_sss_detalle_opciones_rg_expediente.*','afiliado.id as afiliado_id');
                if ($request->apellido_nombre) {
                    $items = $items->where('file_sss_detalle_opciones_rg_expediente.apellido_nombre','like','%'.$request->apellido_nombre.'%');
                }
                if ($request->cuil) {
                    $items = $items->where('file_sss_detalle_opciones_rg_expediente.cuil_titular','=',$request->cuil);
                }
                break;
            case 'm_a': $items = FileSSSDetalleOpcionesMAltas::
                leftJoin('file_sss_opciones', 'file_sss_opciones.id', '=', 'file_sss_detalle_opciones_m_altas.file_id')
                ->leftJoin('afiliado','afiliado.cuil','=','file_sss_detalle_opciones_m_altas.cuil_titular')
                ->select('file_sss_detalle_opciones_m_altas.*','afiliado.id as afiliado_id');
                if ($request->apellido_nombre) {
                    $items = $items->where('file_sss_detalle_opciones_m_altas.apellido_nombre','like','%'.$request->apellido_nombre.'%');
                }
                if ($request->cuil) {
                    $items = $items->where('file_sss_detalle_opciones_m_altas.cuil_titular','=',$request->cuil);
                }
                break;
            case 'm_b15': $items = FileSSSDetalleOpcionesMBajasAfip::
                leftJoin('file_sss_opciones', 'file_sss_opciones.id', '=', 'file_sss_detalle_opciones_m_bajas_afip.file_id')
                ->leftJoin('afiliado','afiliado.cuil','=','file_sss_detalle_opciones_m_bajas_afip.cuit_titular')
                ->select('file_sss_detalle_opciones_m_bajas_afip.*','afiliado.id as afiliado_id');
                if ($request->apellido_nombre) {
                    $items = $items->where('file_sss_detalle_opciones_m_bajas_afip.apellido_nombre','like','%'.$request->apellido_nombre.'%');
                }
                if ($request->cuil) {
                    $items = $items->where('file_sss_detalle_opciones_m_bajas_afip.cuit_titular','=',$request->cuil);
                }
                break;
            case 'm_b': $items = FileSSSDetalleOpcionesMBajas::
                leftJoin('file_sss_opciones', 'file_sss_opciones.id', '=', 'file_sss_detalle_opciones_m_bajas.file_id')
                ->leftJoin('afiliado','afiliado.cuil','=','file_sss_detalle_opciones_m_bajas.cuil_titular')
                ->select('file_sss_detalle_opciones_m_bajas.*','afiliado.id as afiliado_id');
                if ($request->apellido_nombre) {
                    $items = $items->where('file_sss_detalle_opciones_m_bajas.apellido_nombre','like','%'.$request->apellido_nombre.'%');
                }
                if ($request->cuil) {
                    $items = $items->where('file_sss_detalle_opciones_m_bajas.cuil_titular','=',$request->cuil);
                }
                break;
            case 'm_n': $items = FileSSSDetalleOpcionesMAdhesionAfip::
                leftJoin('file_sss_opciones', 'file_sss_opciones.id', '=', 'file_sss_detalle_opciones_m_adhesion_afip.file_id')
                ->leftJoin('afiliado','afiliado.cuil','=','file_sss_detalle_opciones_m_adhesion_afip.cuit_titular')
                ->select('file_sss_detalle_opciones_m_adhesion_afip.*','afiliado.id as afiliado_id');
                if ($request->apellido_nombre) {
                    $items = $items->where('file_sss_detalle_opciones_m_adhesion_afip.apellido_nombre','like','%'.$request->apellido_nombre.'%');
                }
                if ($request->cuil) {
                    $items = $items->where('file_sss_detalle_opciones_m_adhesion_afip.cuit_titular','=',$request->cuil);
                }
                break;
            case 'm_ef': $items = FileSSSDetalleOpcionesMEfectorSocial::
                leftJoin('file_sss_opciones', 'file_sss_opciones.id', '=', 'file_sss_detalle_opciones_m_efector_social.file_id')
                ->leftJoin('afiliado','afiliado.cuil','=','file_sss_detalle_opciones_m_efector_social.cuil_titular')
                ->select('file_sss_detalle_opciones_m_efector_social.*','afiliado.id as afiliado_id');
                if ($request->apellido_nombre) {
                    $items = $items->where('file_sss_detalle_opciones_m_efector_social.apellido_nombre','like','%'.$request->apellido_nombre.'%');
                }
                if ($request->cuil) {
                    $items = $items->where('file_sss_detalle_opciones_m_efector_social.cuil_titular','=',$request->cuil);
                }
                break;
            case 'm_fa': $items = FileSSSDetalleOpcionesMFamiliar::
                leftJoin('file_sss_opciones', 'file_sss_opciones.id', '=', 'file_sss_detalle_opciones_m_familiar.file_id')
                ->leftJoin('afiliado','afiliado.cuil','=','file_sss_detalle_opciones_m_familiar.cuit_titular')
                ->select('file_sss_detalle_opciones_m_familiar.*','afiliado.id as afiliado_id');
                if ($request->apellido_nombre) {
                    $items = $items->where(function($query) use($request) {
                        $query->where('file_sss_detalle_opciones_m_familiar.nombre_adherente','like','%'.$request->apellido_nombre.'%');
                        $query->orWhere('file_sss_detalle_opciones_m_familiar.apellido_adherente','like','%'.$request->apellido_nombre);
                    });
                }
                if ($request->cuil) {
                    $items = $items->where('file_sss_detalle_opciones_m_familiar.cuit_titular','=',$request->cuil);
                }
                break;
            default: $items = FileSSSDetalleOpcionesRGAltas::
                leftJoin('file_sss_opciones', 'file_sss_opciones.id', '=', 'file_sss_detalle_opciones_rg_altas.file_id')
                ->leftJoin('afiliado','afiliado.cuil','=','file_sss_detalle_opciones_rg_altas.cuil_titular')
                ->select('file_sss_detalle_opciones_rg_altas.*','afiliado.id as afiliado_id');
                break;
        }

        if ($request->periodo) {
            $fecha = new \DateTime($request->periodo);
            $items = $items
                ->whereYear('file_sss_opciones.fecha', '=', $fecha->format('Y'))
                ->whereMonth('file_sss_opciones.fecha', '=', $fecha->format('m'));
        }
        if ($request->status) {
            $items = $items->where('status', '=', $request->status);
        }

        $items = $items->paginate(20);

        $viewData = [
            'items' => $items,
            'filtros' => $request->all()
        ];

        return view('App.FileSSSOpciones.panel', ['viewData' => $viewData]);
    }

    public function detalle($file_sss_id)
    {

        $file = FileSSSOpciones::find($file_sss_id);

        $items = FileSSSDetalleOpciones::leftJoin('afiliado', function ($join) {
                $join->on('afiliado.cuil_titular', '=', 'file_sss_detalle_opciones.cuil_titular');
                $join->on('afiliado.cuil', '=', 'file_sss_detalle_opciones.cuil_titular');
            })
            ->select('file_sss_detalle_opciones.*', 'afiliado.id as afiliado_id')
            ->where('file_id', '=', $file_sss_id)
            ->get();

        $viewData = [
            'file' => $file,
            'items' => $items
        ];

        return view('App.FileSSSOpciones.detalle', ['viewData' => $viewData]);
    }

    public function import(Request $request)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $type = $request->tipo;
        $name = $request->input_file_import_sss_opciones->getClientOriginalName();

        if ($type) {

            $newFileSSS = new FileSSSOpciones();

            $newFileSSS->name = $name;
            $newFileSSS->path = $request->input_file_import_sss_opciones->store('importSSS/opciones');
            $newFileSSS->fecha = (new \DateTime($request->fecha))->format('Y-m-t');
            $newFileSSS->tipo = $type;

            $newFileSSS->save();
            
            $result = HelperFileSSSOpciones::processFileSSSOpciones($newFileSSS->id, $type);
            if ($result) {
                $messageBag->add('success', 'Importacion exitosa!');
            } else {
                $messageBag->add('danger', 'Error en la importacion, contacte con el area de sistemas');
            }

        } else {
            $messageBag->add('danger', 'Nombre de archivo incorrecto.');
        }

        return redirect()->route('file-sss-opciones.archivos');
    }

    public function updateStatus(Request $request)
    {
        switch ($request->origen) {
            case 'rg_a': $item = FileSSSDetalleOpcionesRGAltas::find($request->itemId); break;
            case 'rg_b': $item = FileSSSDetalleOpcionesRGBajas::find($request->itemId); break;
            case 'rg_e': $item = FileSSSDetalleOpcionesRGExpediente::find($request->itemId); break;
            case 'm_a': $item = FileSSSDetalleOpcionesMAltas::find($request->itemId); break;
            case 'm_b': $item = FileSSSDetalleOpcionesMBajas::find($request->itemId); break;
            case 'm_n': $item = FileSSSDetalleOpcionesMAdhesionAfip::find($request->itemId); break;
            case 'm_b15': $item = FileSSSDetalleOpcionesMBajasAfip::find($request->itemId); break;
            case 'm_ef': $item = FileSSSDetalleOpcionesMEfectorSocial::find($request->itemId); break;
            case 'm_fa': $item = FileSSSDetalleOpcionesMFamiliar::find($request->itemId); break;
            default: break;
        }

        $item->status = $request->status;
        $item->save();

        return back();
    }

    public function afiliadoTitularMovimientoCreate($FileSSSDetalleOpcionesId)
    {

        $user = Auth::user();

        $movimiento = new Movimiento();
        $movimiento->descripcion = 'formulario-alta-titular';
        $movimiento->item_table = 'afiliado_movimiento';
        $movimiento->created_by = $user->id;
        $movimiento->status = 'creacion';
        $movimiento->save();

        $data = FileSSSDetalleOpciones::find($FileSSSDetalleOpcionesId);

        $empresa = Empresa::where('cuit', '=', $data['cuit_empleador'])->first();

        if (!$empresa) {
            $empresa = new Empresa();
            $empresa->cuit = trim($data['cuit_empleador']);
            $empresa->descripcion = trim($data['razon_social_empleador']);
            $empresa->save();
        }

        $item = new AfiliadoMovimiento();
        $item['tipo_parentesco_code'] =  '00';
        $item['cuil_titular'] = trim($data['cuil_titular']);
        $item['apellido_nombre'] = trim($data['apellido_nombre']);
        $item['telefono'] = trim($data['telefono_laboral']);
        $item['telefono_celular'] = trim($data['telefono_contacto']);
        $item['calle'] = trim($data['calle']);
        $item['numero_puerta'] = trim($data['numero_puerta']);
        $item['piso'] = trim($data['piso']);
        $item['departamento'] = trim($data['departamento']);
        $item['codigo_postal'] = trim($data['codigo_postal']);
        $item['cuit_empleador'] = trim($data['cuit_empleador']);
        $item['correo'] = trim($data['correo_electronico']);
        $item['tipo'] = '';
        $item['id'] = '';

        $viewData = array_merge([
            'action' => 'mov-alta-titular',
            'movimiento_id' => $movimiento->id,
            'item' => $item,
        ], HelperAfiliadoForm::getAdditionalViewData());

        return view('App.Afiliado.form', ['viewData' => $viewData]);
    }

    public function revertir($item_id)
    {

        $item = FileSSSDetalleOpciones::find($item_id);

        if ($item['status'] == 'alta-t-a' || $item['status'] == 'alta-i-a') {

            $afiliadoMovimiento = AfiliadoMovimiento::find($item['item_table_id']);
            $afiliado = Afiliado::find($afiliadoMovimiento['afiliado_id']);
            $movimientoId = $afiliadoMovimiento['movimiento_id'];

            $afiliado->delete();
            $afiliadoMovimiento->delete();
        }
        if ($item['item_table'] == 'alta_baja_afiliado_sistema') {

            $abas = AltaBajaAfiliadoSistema::find($item['item_table_id']);
            $movimientoId = $abas['movimiento_id'];
        }

        $movimiento = Movimiento::find($movimientoId);
        $movimientouser = MovimientoUser::where('movimiento_id', '=', $movimientoId);
        $abas = AltaBajaAfiliadoSistema::where('movimiento_id', '=', $movimientoId);
        $abaSSSRecive = AltaBajaAfiliadoSSSRecive::where('movimiento_id', '=', $movimientoId);

        $abasAux = $abas->get();

        $abas->delete();
        $abaSSSRecive->delete();
        $movimientouser->delete();
        $movimiento->delete();

        foreach ($abasAux as $key => $value) {
            \App\Helpers\HelperAltaBajaAfiliado::updateStatusActive($value['afiliado_id']);
        }

        $item->status = 'pendiente';
        $item->save();

        return back();
    }
}
