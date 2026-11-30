<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Models\AltaBajaAfiliadoSistema;
use App\Models\Afiliado;

use App\Helpers\Helper;
use App\Http\Controllers\App\EmailController;

class HelperAltaBajaAfiliado extends Controller
{

    static public function checkActivoAfiliadoSistema($afiliado_id)
    {

        $fechaLastBaja = AltaBajaAfiliadoSistema::select('fecha')
            ->where('afiliado_id', '=', $afiliado_id)
            ->where('tipo', '=', 'baja')
            ->orderBy('fecha', 'desc')
            ->first()['fecha'];

        $fechaLastAlta = AltaBajaAfiliadoSistema::select('fecha')
            ->where('afiliado_id', '=', $afiliado_id)
            ->where('tipo', '=', 'alta')
            ->orderBy('fecha', 'desc')
            ->first()['fecha'];

        if (
            ($fechaLastAlta && $fechaLastBaja && new \DateTime($fechaLastAlta) >  new \DateTime($fechaLastBaja)) ||
            !$fechaLastBaja
        ) {
            $activo = true;
        } else {
            $activo = false;
        }

        return ['activo' => $activo, 'fechaLastBaja' => $fechaLastBaja];
    }

    static public function StoreApprove($data)
    {

        $item = null;
        $afiliado = Afiliado::find($data['afiliado_id']);
        $fecha = new \DateTime($data['fecha']);

        // (TABLA: ALTA BAJA AFILIADO SISTEMA)
        $item = new AltaBajaAfiliadoSistema();
        $item->motivo = $data['motivo'];
        $item->tipo = $data['tipo'];
        $item->status = $data['status'];
        $item->afiliado_id = $data['afiliado_id'];
        $item->fecha = $fecha->format('Y-m-d');
        $item->movimiento_id = $data['movimiento_id'];
        $item->save();

        if ($afiliado->tipo_parentesco_code != '00') {
            $afiliadoToSend = Afiliado::where('cuil_titular','=',$afiliado['cuil_titular'])->where('cuil','=',$afiliado['cuil_titular'])->first();
        } else {
            $afiliadoToSend = $afiliado;
        }



        if ($data['tipo'] == 'baja' && $afiliadoToSend) {
            $emailController = new EmailController();
            $emailController->send(new Request([
                'to' => $afiliadoToSend->correo,
                'subject' => 'Actualización de estado de afiliación',
                'message' => "
                    <h2>Hola {$afiliadoToSend->apellido_nombre},</h2>

                    <p>Te informamos que tu afiliación ha sido marcada como <strong>inactiva</strong>.</p>

                    <p>Si creés que se trata de un error o necesitás realizar alguna consulta, 
                    por favor comunicate con nuestro equipo de atención.</p>

                    <br>
                    <p>Saludos,<br>
                    Equipo de atención</p>
                "
            ]));
        }

        // FECHA PRESENTACION
        /*
        if (isset($data['crear_fecha_presentacion']) && $data['crear_fecha_presentacion']) {
            \App\Http\Controllers\App\FileSSSExportacion\FileSSSExportacionController::store(
                $data['afiliado_id'],
                $data['tipo'],
                ($fecha->modify('+3 months'))->format('Y-m-t')
            );
        }
        */

        \App\Helpers\HelperAltaBajaAfiliado::updateStatusActive($afiliado['id']);
        return $item;

        // ---
    }

    static public function delete($id)
    {

        $abas = AltaBajaAfiliadoSistema::find($id);
        $abas->delete();

        $previous = AltaBajaAfiliadoSistema::where('afiliado_id', '=', $abas['afiliado_id'])
            ->where('id', '!=', $id)
            ->where('tipo', '=', $abas['tipo'])
            ->orderBy('fecha', 'desc')
            ->first();

        // TODO modificaciones
        $afiliado = Afiliado::find($abas['afiliado_id']);
        if ($abas['tipo'] == 'alta' && $previous) {
            if ($previous) {
                $afiliado->alta = $previous['fecha'];
            } else {
                $afiliado->alta = null;
            }
        }
        if ($abas['tipo'] == 'baja') {
            if ($previous) {
                $afiliado->baja = $previous['fecha'];
            } else {
                $afiliado->baja = null;
            }
        }

        $abas = AltaBajaAfiliadoSistema::where('afiliado_id', '=', $afiliado['id'])
            ->where('tipo', '!=', 'modificacion')
            ->orderBy('fecha', 'desc')
            ->first();

        if ($abas && $abas['tipo'] == 'alta') {
            $afiliado->activo = true;
        } else {
            $afiliado->activo = false;

            if ($afiliado->tipo_parentesco_code != '00') {
                $afiliadoToSend = Afiliado::where('cuil_titular', '=', $afiliado['cuil_titular'])->where('cuil', '=', $afiliado['cuil_titular'])->first();
            } else {
                $afiliadoToSend = $afiliado;
            }

            if ($afiliadoToSend && $afiliadoToSend->correo) {
                $emailController = new EmailController();
                $emailController->send(new Request([
                    'to' => $afiliadoToSend->correo,
                    'subject' => 'Actualización de estado de afiliación',
                    'message' => "
                            <h2>Hola {$afiliadoToSend->apellido_nombre},</h2>

                            <p>Te informamos que tu afiliación ha sido marcada como <strong>inactiva</strong>.</p>

                            <p>Si creés que se trata de un error o necesitás realizar alguna consulta, 
                            por favor comunicate con nuestro equipo de atención.</p>

                            <br>
                            <p>Saludos,<br>
                            Equipo de atención</p>
                        "
                ]));
            }
        }
        $afiliado->save();
    }

    static public function updateStatusActive($afiliado_id)
    {

        $afiliado = Afiliado::find($afiliado_id);

        $fechaLastBaja = AltaBajaAfiliadoSistema::select('id', 'fecha')
            ->where('afiliado_id', '=', $afiliado_id)
            ->where('tipo', '=', 'baja')
            ->where('anulado', '!=', true)
            ->orderBy('fecha', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        $fechaLastAlta = AltaBajaAfiliadoSistema::select('id', 'fecha')
            ->where('afiliado_id', '=', $afiliado_id)
            ->where('tipo', '=', 'alta')
            ->where('anulado', '!=', true)
            ->orderBy('fecha', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        $fechaLastModificacion = AltaBajaAfiliadoSistema::select('id', 'fecha')
            ->where('afiliado_id', '=', $afiliado_id)
            ->where('tipo', '=', 'modificacion')
            ->where('anulado', '!=', true)
            ->orderBy('fecha', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        if (
            (
                ($fechaLastAlta && $fechaLastBaja) &&
                (
                    new \DateTime($fechaLastAlta['fecha']) > new \DateTime($fechaLastBaja['fecha']) ||
                    (new \DateTime($fechaLastAlta['fecha']) == new \DateTime($fechaLastBaja['fecha']) && $fechaLastAlta['id'] > $fechaLastBaja['id'])
                )
            ) ||
            !$fechaLastBaja
        ) {
            $afiliado->activo = true;
        } else {
            $afiliado->activo = false;

            if ($afiliado->tipo_parentesco_code != '00') {
                $afiliadoToSend = Afiliado::where('cuil_titular', '=', $afiliado['cuil_titular'])->where('cuil', '=', $afiliado['cuil_titular'])->first();
            } else {
                $afiliadoToSend = $afiliado;
            }

            if ($afiliadoToSend /* && $afiliadoToSend->correo */) {
                $emailController = new EmailController();
                $emailController->send(new Request([
                    'to' => $afiliadoToSend->correo,
                    'subject' => 'Actualización de estado de afiliación',
                    'message' => "
                            <h2>Hola {$afiliadoToSend->apellido_nombre},</h2>

                            <p>Te informamos que tu afiliación ha sido marcada como <strong>inactiva</strong>.</p>

                            <p>Si creés que se trata de un error o necesitás realizar alguna consulta, 
                            por favor comunicate con nuestro equipo de atención.</p>

                            <br>
                            <p>Saludos,<br>
                            OSSFENTOS</p>
                        "
                ]));
            }
        }
        $afiliado->baja = $fechaLastBaja ? $fechaLastBaja['fecha'] : null;
        $afiliado->alta = $fechaLastAlta ? $fechaLastAlta['fecha'] : null;
        $afiliado->modificacion = $fechaLastModificacion ? $fechaLastModificacion['fecha'] : null;
        $afiliado->save();

        return;
    }
}
