<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Models\Movimiento;
use App\Models\MovimientoUser;
use App\Models\User;

use App\Models\AltaBajaAfiliadoSistema;

class HelperNovedad extends Controller
{

    static public function novedadStore($data)
    {

        $userLogged = Auth::user();

        $superAdmin = User::select('id')->where('role', '=', '0')->get();
        $adafis = User::select('id')->where('role', '=', '10')->orWhere('role', '=', "admin")->get();
        $delegaciones = User::select('id', 'filial')->where('role', '=', '20')->get();
        $auditoria = User::select('id')->where('role', '=', '30')->get();
        $contaduria = User::select('id')->where('role', '=', '50')->get();
        $tesoreria = User::select('id')->where('role', '=', '60')->get();
        $gerencia = User::select('id')->where('role', '=', '70')->get();
        $mesa_entrada = User::where('role', '=', '40')->get();

        $novedadUser = [];
        array_push($novedadUser, $userLogged->id);

        if ($data['movimiento_id']) {
            $movimiento = Movimiento::find($data['movimiento_id']);
        } else {
            $movimiento = new Movimiento();
            $movimiento->created_by = $userLogged->id;
        }

        $movimiento->updated_at = date('Y-m-d H:i:s');

        if (isset($data['updated_by']) && $data['updated_by'] == 'sistema') {
            $movimiento->updated_by = null;
        } else {
            $movimiento->updated_by = $userLogged->id;
        }

        if (isset($data['approved_by']) && $data['approved_by']) $movimiento->approved_by = $userLogged->id;
        if (isset($data['rejected_by']) && $data['rejected_by']) $movimiento->rejected_by = $userLogged->id;
        if (isset($data['item_table'])) $movimiento->item_table = $data['item_table'];
        if (isset($data['item_id'])) $movimiento->item_id = $data['item_id'];
        if (isset($data['descripcion'])) $movimiento->descripcion = $data['descripcion'];
        if (isset($data['observacion'])) $movimiento->observacion = $data['observacion'];
        if (isset($data['status'])) {
            $movimiento->status = $data['status'];
            if ($data['status'] == 'aprobado') {
                $movimiento->approved_by = $userLogged->id;
            }
        }
        $movimiento->save();

        // Asignar usuarios a la novedad (movimiento)
        if (
            $movimiento['item_table'] == 'alta_baja_afiliado_sistema' ||
            $movimiento['item_table'] == 'afiliado_movimiento' ||
            $movimiento['item_table'] == 'afiliado'
        ) {
            foreach ($adafis as $key => $user) {
                array_push($novedadUser, $user->id);
            }
            foreach ($delegaciones as $key => $user) {
                if ($data['filial_code'] == $user['filial']) {
                    array_push($novedadUser, $user->id);
                }
            }
        }

        if (
            ($movimiento['item_table'] == 'reintegro_afiliado_movimiento' ||
                $movimiento['item_table'] == 'reintegro_afiliado'
            ) &&
            $movimiento['status'] != 'pendiente-falta_nro_expediente' &&
            $movimiento['status'] != 'aprobado-falta_nro_expediente'
        ) {

            foreach ($delegaciones as $key => $user) {
                array_push($novedadUser, $user->id);
            }

            foreach ($auditoria as $key => $user) {
                array_push($novedadUser, $user->id);
            }

            if ($data['status'] == 'aprobado') {
                foreach ($contaduria as $key => $user) {
                    array_push($novedadUser, $user->id);
                }
            }

            if ($data['status'] == 'contabilizado') {
                foreach ($tesoreria as $key => $user) {
                    array_push($novedadUser, $user->id);
                }
            }

            // TODO: sacar a mesa de la novedad definitivamente
            foreach ($mesa_entrada as $user) {
                unset($novedadUser[array_search($user, $novedadUser)]);
            }
        }

        if (
            $movimiento['status'] == 'pendiente-falta_nro_expediente' ||
            $movimiento['status'] == 'aprobado-falta_nro_expediente'
        ) {

            foreach ($mesa_entrada as $key => $user) {
                array_push($novedadUser, $user->id);
            }
        }

        if ($movimiento['item_table'] == 'reintegro_afiliado' && $movimiento['status'] == 'aprobado') {
            foreach ($contaduria as $key => $user) {
                array_push($novedadUser, $user->id);
            }
        }

        if (
            ($movimiento['item_table'] == 'liquidacion' ||
                $movimiento['item_table'] == 'orden_pago'
            ) &&
            $movimiento['status'] == 'pendiente'
        ) {
            foreach ($contaduria as $key => $user) {
                array_push($novedadUser, $user->id);
            }
        }

        if ($movimiento['item_table'] == 'factura_hospital') {
            foreach ($auditoria as $key => $user) {
                array_push($novedadUser, $user->id);
            }
            if ($movimiento['status'] == 'aprobado') {
                foreach ($contaduria as $key => $user) {
                    array_push($novedadUser, $user->id);
                }
            }
            if ($movimiento['status'] == 'contabilizado') {
                foreach ($tesoreria as $key => $user) {
                    array_push($novedadUser, $user->id);
                }
            }

            if (isset($data['users'])) {
                if (isset($data['users']['adafi'])) {
                    foreach ($adafis as $key => $user) {
                        array_push(
                            $novedadUser,
                            [
                                'id' => $user->id,
                                'observacion' => $data['users']['adafi']
                            ]
                        );
                    }
                }
                if (isset($data['users']['mesa'])) {
                    foreach ($mesa_entrada as $key => $user) {
                        array_push(
                            $novedadUser,
                            [
                                'id' => $user->id,
                                'observacion' => $data['users']['mesa']
                            ]
                        );
                    }
                }
            }
        }

        if ($movimiento['item_table'] == 'entidad' && $movimiento['status'] == 'pendiente-falta_nro_expediente') {
            foreach ($mesa_entrada as $key => $user) {
                array_push($novedadUser, $user->id);
            }
        }

        if ($movimiento['item_table'] == 'certificado_estudio') {
            foreach ($adafis as $key => $user) {
                array_push(
                    $novedadUser,
                    [
                        'id' => $user->id
                    ]
                );
            }
        }



        /*
        if ($data['table'] == 'alta_baja_afiliado_sistema') {
            $users = User::select('id')->where('filial','=',$data['afiliado_filial_code'])->get();

            foreach ($users as $key => $user) {
                array_push($novedadUser,$user->id);
            }

            $users = User::select('id')->where('role','=',10)->get();

            foreach ($users as $key => $user) {
                array_push($novedadUser,$user->id);
            }
        }

        if ($data['table'] == 'afiliado_movimiento' || $data['table'] == 'file_afiliado') {
            foreach ($admins as $key => $user) {
                array_push($novedadUser,$user->id);
            }
        }

        if ($data['table'] == 'reintegro_movimiento' && $data['status'] != 'pendiente-falta_nro_expediente' && $data['status'] != 'aprobado-falta_nro_expediente') {

            $delegaciones = User::select('id')->where('filial','=',$data['afiliado_filial_code'])->get();

            foreach ($delegaciones as $key => $user) {
                array_push($novedadUser,$user->id);
            }

            foreach ($auditoria as $key => $user) {
                array_push($novedadUser,$user->id);
            }

            if ($data['status'] == 'aprobado') {
                foreach ($contaduria as $key => $user) {
                    array_push($novedadUser,$user->id);
                }
            }
            
            // TODO: Buscar los usuarios que sean mesa de entrada y sacarlos, ahora mesa es id 5
            unset($novedadUser[array_search(5,$novedadUser)]);

        }

        if ($data['status'] == 'pendiente-falta_nro_expediente' || $data['status'] == 'aprobado-falta_nro_expediente') {

            foreach ($mesa_entrada as $key => $user) {
                array_push($novedadUser,$user->id);
            }
        }

        if ($data['table'] == 'liquidacion' && $data['status'] == 'pendiente') {
            foreach ($contaduria as $key => $user) {
                array_push($novedadUser,$user->id);
            }
        }

        if (($data['table'] == 'liquidacion' || $data['table'] == 'liquidacion') && $data['status'] == 'contabilizado') {
            foreach ($tesoreria as $key => $user) {
                array_push($novedadUser,$user->id);
            }
        }

        if ($data['table'] == 'orden_pago' && $data['status'] == 'pendiente') {
            foreach ($contaduria as $key => $user) {
                array_push($novedadUser,$user->id);
            }
        }

        if ($data['table'] == 'orden_pago' && $data['status'] == 'contabilizado') {
            foreach ($tesoreria as $key => $user) {
                array_push($novedadUser,$user->id);
            }
            foreach ($gerencia as $key => $user) {
                array_push($novedadUser,$user->id);
            }
        }

        if ($data['table'] == 'factura-hospital' || $data['table'] == 'aviso-internacion') {
            foreach ($auditoria as $key => $user) {
                array_push($novedadUser,$user->id);
            }
        }

        // Destinatarios de novedad

        array_push($novedadUser,$user_logged->id);

        // Para no duplicar novedades.
        
        $novedadUser = array_unique($novedadUser);

        // Novedades dinamicas
        
        $novedad = Novedad::
                where('table','=',$data['table'])
                ->where('reference_id','=',$data['reference_id'])
                ->first();

        $newNovedad = null;
        if (!$novedad) {
            $newNovedad = new Novedad();
        } else {
            $newNovedad = $novedad;
        }
        */

        // si $novedadUser[x] contiene observaciones especificas para el usuario, se lo trata como un array
        // si no, contiene solamente el id

        //return $novedadUser;
        foreach ($novedadUser as $user) {

            if (is_array($user)) {
                $novedadUser = MovimientoUser::where('movimiento_id', '=', $movimiento['id'])
                    ->where('user_id', '=', $user['id'])
                    ->first();

                if (!$novedadUser) {
                    $novedadUser = new MovimientoUser();
                    $novedadUser->user_id = $user['id'];
                    $novedadUser->movimiento_id = $movimiento->id;
                }
                if (isset($user['observacion'])) $novedadUser->observacion = $user['observacion'];
                $novedadUser->save();
            } else {
                $existNovedadUser = MovimientoUser::where('movimiento_id', '=', $movimiento['id'])
                    ->where('user_id', '=', $user)
                    ->first();

                if (!$existNovedadUser) {
                    $newNovedadUser = new MovimientoUser();
                    $newNovedadUser->user_id = $user;
                    $newNovedadUser->movimiento_id = $movimiento->id;
                    $newNovedadUser->save();
                }
            }
        }
        return true;
    }
}
