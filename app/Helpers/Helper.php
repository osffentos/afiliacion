<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use App\Models\Movimiento;
use App\Models\Afiliado;
use App\Models\AltaBajaAfiliadoSSS;
use App\Models\AltaBajaAfiliadoSSSRecive;
use App\Models\Entidad;
use App\Models\EntidadContacto;

class Helper extends Controller
{

    static public function searchAfiliadoDiscapacitado(Request $request)
    {
        try {
            Log::debug([$request->fecha, $request->cuil]);

            $afiliado = Afiliado::where('cuil', '=', $request->cuil)
                ->where('alta', '<=', $request->fecha)
                ->where(function ($query) use ($request) {
                    $query->where('baja', '>=', $request->fecha);
                    $query->orWhere('baja', '=', null);
                })
                ->first();

            if (!$afiliado) {
                return [
                    'status' => 'fail',
                    'message' => "No existe afiliado activo con ese cuil a fecha factura"
                ];
            } else if ($afiliado->tipo_incapacidad_code != '01') {
                return [
                    'status' => 'fail',
                    'message' => "El afiliado " . $afiliado->apellido_nombre . " con cuil " . $afiliado->cuil . " no tiene incapacidad"
                ];
            } else {
                return [
                    'status' => 'ok',
                    'message' => "Afiliado encotrado correctamente",
                    'apellido_nombre' => $afiliado->apellido_nombre
                ];
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    static public function checkRepeatedNumeroExpediente($numero_expediente)
    {
        if (Afiliado::where('numero_expediente', '=', $numero_expediente)->first()) {
            return true;
        } else {
            return false;
        }
    }

    static public function checkDocumento(Request $request)
    {

        if ($request->fechaPrestacion) {
            $afiliado = Afiliado::where('numero_documento', '=', $request->documento)
                /*
                Esta logica se pasa al js
                ->where('alta', '<', $request->fechaPrestacion)
                ->where(function ($query) use ($request) {
                    $query->where('baja', '>', $request->fechaPrestacion);
                    $query->orWhere('baja', '=', null);
                    $query->orWhere('baja', '=', '');
                })
                */
                ->first();

            //Log::debug([$afiliado, $request->fechaPrestacion]);
            if ($afiliado) {
                return $afiliado;
            } else {
                return false;
            }
        } else {
            $afiliado = Afiliado::where('numero_documento', 'like', '%' . $request->documento . '%')
                ->where('activo', '=', true)
                ->first();
            if ($afiliado) {
                return $afiliado;
            } else {
                return false;
            }
        }
    }

    static public function checkRepeatedCuil(Request $request)
    {
        if (Afiliado::where('cuil_titular', '=', $request->cuil_titular)
            ->where('cuil', '=', $request->cuil)
            ->first()
        ) {
            return true;
        } else {
            return false;
        }
    }

    static public function checkRepeatedNumeroDocumento(Request $request)
    {
        if (Afiliado::where('numero_documento', '=', $request->numero_documento)
            ->where('activo', '=', true)
            ->first()
        ) {
            return 'Ya existe un afiliado activo con el mismo numero de documento. Debe darlo de baja antes de enviar el formulario.';
        } else {
            return false;
        }
    }

    static public function checkRepeatedCuilTitular(Request $request)
    {
        if (Afiliado::where('cuil_titular', '=', $request->cuil_titular)
            ->first()
        ) {
            return true;
        } else {
            return false;
        }
    }

    static public function checkRepeatedApellidoNombreTitular(Request $request)
    {
        $afiliado = Afiliado::where('apellido_nombre', '=', $request->apellido_nombre)->first();

        if ($afiliado) {
            return $afiliado['id'];
        } else {
            return false;
        }
    }

    static public function searchEntidad($search)
    {
        if ($search == '$ALL') {
            $entidad = Entidad::leftJoin('entidad_tipo', 'entidad_tipo.id', '=', 'entidad.entidad_tipo_id')
                ->leftJoin('entidad_sub_tipo', 'entidad_sub_tipo.id', '=', 'entidad.entidad_sub_tipo_id')
                ->select(
                    'entidad.*',
                    'entidad_tipo.id as entidad_tipo_id',
                    'entidad_tipo.descripcion as entidad_tipo_descripcion',
                    'entidad_sub_tipo.id as entidad_sub_tipo_id',
                    'entidad_sub_tipo.descripcion as entidad_sub_tipo_descripcion'
                )
                ->whereNotNull('entidad_tipo_id')
                ->whereNotNull('entidad_sub_tipo_id')
                ->get();
        } else {
            $entidad = Entidad::leftJoin('entidad_tipo', 'entidad_tipo.id', '=', 'entidad.entidad_tipo_id')
                ->leftJoin('entidad_sub_tipo', 'entidad_sub_tipo.id', '=', 'entidad.entidad_sub_tipo_id')
                ->select(
                    'entidad.*',
                    'entidad_tipo.id as entidad_tipo_id',
                    'entidad_tipo.descripcion as entidad_tipo_descripcion',
                    'entidad_sub_tipo.id as entidad_sub_tipo_id',
                    'entidad_sub_tipo.descripcion as entidad_sub_tipo_descripcion'
                )
                ->whereNotNull('entidad_tipo_id')
                ->whereNotNull('entidad_sub_tipo_id')
                ->where(function ($query) use ($search) {
                    $query->where('numero_expediente', 'LIKE', '%' . $search . '%');
                    $query->orWhere('cuil_cuit', 'LIKE', '%' . $search . '%');
                    $query->orWhere('nombre', 'LIKE', '%' . $search . '%');
                })
                ->get();
        }

        return $entidad;
    }

    static public function getEntidadContacto($entidad_id)
    {

        $contacto = EntidadContacto::where('entidad_id', '=', $entidad_id)->get();

        return $contacto;
    }

    static public function CheckFilialPermission($filial_code)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $user = Auth::user();

        if ($user->role == 20 && $user->filial != $filial_code) {
            $messageBag->add('danger', 'No tiene suficientes permisos para realizar esta accion.');
            return false;
        } else {
            return true;
        }
    }

    static public function altaBajaAfiliadoSSSStoreApprove($data)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $lastAlta = AltaBajaAfiliadoSSS::where('tipo', '=', 'alta')
            ->where('afiliado_id', '=', $data['afiliado_id'])
            ->where('anulado', '!=', true)
            ->orderBy('fecha', 'desc')
            ->first();
        $lastBaja = AltaBajaAfiliadoSSS::where('tipo', '=', 'baja')
            ->where('afiliado_id', '=', $data['afiliado_id'])
            ->where('anulado', '!=', true)
            ->orderBy('fecha', 'desc')
            ->first();
        $lastModificacion = AltaBajaAfiliadoSSS::where('tipo', '=', 'modificacion')
            ->where('afiliado_id', '=', $data['afiliado_id'])
            ->where('anulado', '!=', true)
            ->orderBy('fecha', 'desc')
            ->first();

        if (
            (
                ($data['tipo'] == 'alta' || $data['tipo'] == 'baja')
                &&
                (
                    ($lastAlta && new \DateTime($data['fecha']) < new \DateTime($lastAlta->fecha)) ||
                    ($lastBaja && new \DateTime($data['fecha']) < new \DateTime($lastBaja->fecha))
                )
            )
            ||
            (
                $data['tipo'] == 'modificacion'
                &&
                ($lastModificacion && new \DateTime($data['fecha']) < new \DateTime($lastModificacion->fecha))
            )
        ) {
            /*
            $messageBag->add('danger', 'La fecha ingresada debe ser posterior a la ultima fecha existente.');
            return back()->withInput();
            */
        }

        $item = new AltaBajaAfiliadoSSS();

        $item->motivo = $data['motivo'];
        $item->tipo = $data['tipo'];
        $item->movimiento_id = $data['movimiento_id'];
        $item->status = 'aprobado';

        $item->afiliado_id = $data['afiliado_id'];
        $item->fecha = $data['fecha'];

        $item->save();

        $afiliado = Afiliado::find($data['afiliado_id']);
        if ($afiliado->tipo_parentesco_code == '00') {
            $adherentes = Afiliado::where('cuil_titular','=',$afiliado->cuil_titular)->where('tipo_parentesco_code','!=','00')->get();

            foreach ($adherentes as $key => $adherente) {
                if (
                    $data['tipo'] == 'alta'
                    && $adherente['baja'] < $data['fecha']
                    && !($adherente['alta'] > $adherente['baja'])
                ) {
                    continue;
                }
                

                $itemAdh = new AltaBajaAfiliadoSSS();
                
                $itemAdh->motivo = $data['motivo'];
                $itemAdh->tipo = $data['tipo'];
                $itemAdh->movimiento_id = $data['movimiento_id'];
                $itemAdh->status = 'aprobado';

                $itemAdh->afiliado_id = $adherente->id;
                $itemAdh->fecha = $data['fecha'];
                $itemAdh->save();
            }
        }

        return back();
    }

    static public function altaBajaAfiliadoSSSSReciveStoreApprove($data)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $lastAlta = AltaBajaAfiliadoSSSRecive::where('tipo', '=', 'alta')
            ->where('afiliado_id', '=', $data['afiliado_id'])
            ->orderBy('fecha', 'desc')
            ->first();
        $lastBaja = AltaBajaAfiliadoSSSRecive::where('tipo', '=', 'baja')
            ->where('afiliado_id', '=', $data['afiliado_id'])
            ->orderBy('fecha', 'desc')
            ->first();
        $lastModificacion = AltaBajaAfiliadoSSSRecive::where('tipo', '=', 'modificacion')
            ->where('afiliado_id', '=', $data['afiliado_id'])
            ->orderBy('fecha', 'desc')
            ->first();

        if (
            (
                ($data['tipo'] == 'alta' || $data['tipo'] == 'baja')
                &&
                (
                    ($lastAlta && new \DateTime($data['fecha']) < new \DateTime($lastAlta->fecha)) ||
                    ($lastBaja && new \DateTime($data['fecha']) < new \DateTime($lastBaja->fecha))
                )
            )
            ||
            (
                $data['tipo'] == 'modificacion'
                &&
                ($lastModificacion && new \DateTime($data['fecha']) < new \DateTime($lastModificacion->fecha))
            )
        ) {
            $messageBag->add('danger', 'La fecha ingresada debe ser posterior a la ultima fecha existente.');
            return back()->withInput();
        }

        $item = new AltaBajaAfiliadoSSSRecive();

        $item->motivo = $data['motivo'];
        $item->tipo = $data['tipo'];
        $item->status = 'aprobado';
        $item->movimiento_id = $data['movimiento_id'];

        $item->afiliado_id = $data['afiliado_id'];
        $item->fecha = $data['fecha'];

        $item->save();

        return back();
    }

    static public function altaBajaAfiliadoReplicate($data)
    {

        $titular = Afiliado::find($data['afiliado_id']);

        if ($titular->tipo_parentesco_code == '00') {
            // INTEGRANTES GRUPO FAMILIAR NO TITULAR
            $igfs = Afiliado::select('id', 'apellido_nombre', 'filial_code', 'activo', 'cuil', 'cuil_titular')
                ->where('cuil_titular', '=', $titular->cuil)
                ->where('cuil', '!=', $titular->cuil)
                ->get();

            foreach ($igfs as $key => $igf) {
                // igf ACTIVO Y ES BAJA REPLICA
                // MODIFICACION REPLICA SIEMPRE

                if (($data['tipo'] == 'baja' && $igf->activo) || $data['tipo'] == 'modificacion') {
                    HelperAltaBajaAfiliado::StoreApprove([
                        'motivo' => $data['motivo'],
                        'tipo' => $data['tipo'],
                        'afiliado_id' => $igf->id,
                        'fecha' => $data['fecha'],
                        'movimiento_id' => $data['movimiento_id'],
                        'status' => 'aprobado',
                        'crear_fecha_presentacion' => isset($data['crear_fecha_presentacion']) ? $data['crear_fecha_presentacion'] : null
                    ]);
                }
            }
        }
    }

    public static function redirectAfterSSS($data)
    {

        $item_table;
        switch ($data['origen']) {
            case 'novedades':
                $item_table = 'file_sss_detalle';
                break;
            case 'desempleo':
                $item_table = 'file_sss_detalle_desempleo_afiliado';
                break;
            case 'opciones':
                $item_table = 'file_sss_detalle_opciones';
                break;
            default:
                break;
        }

        DB::table($item_table)
            ->where('id', $data['item_id'])
            ->update([
                'status' => $data['status'],
                'item_table' => $data['item_table'],
                'item_table_id' => $data['item_table_id']
            ]);

        $tipo;
        if ($data['status'] == 'alta-t-a' || $data['status'] == 'alta-i-a' || $data['status'] == 'alta-a') {
            $tipo = 'alta';
        }
        if ($data['status'] == 'baja-a') {
            $tipo = 'baja';
        }
        if ($data['status'] == 'modi-a') {
            $tipo = 'modificacion';
        }

        \App\Helpers\HelperAltaBajaAfiliadoSSSRecive::store([
            'fecha' => $data['confirmacion_sss'],
            'status' => 'aprobado',
            'tipo' => $tipo,
            'movimiento_id' => $data['movimiento_id'],
            'afiliado_id' => $data['afiliado_id']
        ]);

        return session('referer');
    }

    public static function updateStatusSssDetalle(Request $request)
    {

        $item_table;
        switch ($request->origen) {
            case 'novedades':
                $item_table = 'file_sss_detalle';
                break;
            case 'opciones':
                $item_table = 'file_sss_detalle_opciones';
                break;
            case 'desempleo':
                $item_table = 'file_sss_detalle_desempleo_afiliado';
                break;
            default:
                break;
        }

        DB::table($item_table)->where('id', $request->item_id)->update(['status' => $request->status]);

        $url = session('referer');

        if ($request->confirmacion_sss && $request->afiliado_id) {

            $user = Auth::user();
            $movimiento = new Movimiento();

            $movimiento->item_table = $item_table;
            $movimiento->item_id = $request->item_id;
            $movimiento->created_by = $user->id;
            $movimiento->status = 'aprobado';
            $movimiento->save();

            $tipo;
            if ($request->status == 'alta-t-a' || $request->status == 'alta-i-a' || $request->status == 'alta-a') {
                $tipo = 'alta';
            }
            if ($request->status == 'baja-a') {
                $tipo = 'baja';
            }
            if ($request->status == 'modi-a') {
                $tipo = 'modificacion';
            }

            \App\Helpers\HelperAltaBajaAfiliadoSSSRecive::store([
                'fecha' => $request->confirmacion_sss,
                'status' => 'aprobado',
                'tipo' => $tipo,
                'movimiento_id' => $movimiento->id,
                'afiliado_id' => $request->afiliado_id
            ]);
        }
        return redirect()->to($url);;
    }

    static function mb_str_pad($str, $pad_len, $pad_str = ' ', $dir = STR_PAD_RIGHT)
    {
        $str_len = mb_strlen($str);
        $pad_str_len = mb_strlen($pad_str);
        if (!$str_len && ($dir == STR_PAD_RIGHT || $dir == STR_PAD_LEFT)) {
            $str_len = 1; // @debug
        }
        if (!$pad_len || !$pad_str_len || $pad_len <= $str_len) {
            return $str;
        }

        $result = null;
        $repeat = ceil($str_len - $pad_str_len + $pad_len);
        if ($dir == STR_PAD_RIGHT) {
            $result = $str . str_repeat($pad_str, $repeat);
            $result = mb_substr($result, 0, $pad_len);
        } else if ($dir == STR_PAD_LEFT) {
            $result = str_repeat($pad_str, $repeat) . $str;
            $result = mb_substr($result, -$pad_len);
        } else if ($dir == STR_PAD_BOTH) {
            $length = ($pad_len - $str_len) / 2;
            $repeat = ceil($length / $pad_str_len);
            $result = mb_substr(str_repeat($pad_str, $repeat), 0, floor($length))
                . $str
                . mb_substr(str_repeat($pad_str, $repeat), 0, ceil($length));
        }

        return $result;
    }
}
