<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Models\AfiliadoMovimiento;
use App\Models\Archivo;
use App\Models\Movimiento;

class HelperFormularioAfiliado extends Controller {

    static public function StoreFormAltaAfiliado($dataForm, $movimiento_id, $user_id) {

        $afiliado = [];
        $afiliado['action'] = $dataForm['action'];
        $afiliado['afiliado_id'] = isset($dataForm['afiliado_id']) ? $dataForm['afiliado_id'] : null;
        //$afiliado['titular_id'] = isset($dataForm['titular_id']) ? $dataForm['titular_id'] : null;
        //$afiliado['entidad_id'] = isset($dataForm['entidad_id']) ? $dataForm['entidad_id'] : null;
        $afiliado['sub_id'] = 0;

        $afiliado['obra_social_code'] =      $dataForm['obra_social_code'];
        $afiliado['cuit_empleador'] = $dataForm['cuit_empleador'];

        // Cuit Empleador DD JJ
        if ($dataForm['tipo_beneficiario_code'] == '00' || $dataForm['tipo_beneficiario_code'] == '01' || $dataForm['tipo_beneficiario_code'] == '12') {
            $afiliado['cuit_empleador'] = $dataForm['cuit_empleador'];
        }
        // ANSES
        if ($dataForm['tipo_beneficiario_code'] == '02' || $dataForm['tipo_beneficiario_code'] == '10' || $dataForm['tipo_beneficiario_code'] == '08') {
            $afiliado['cuit_empleador'] = '33637617449';
        }
        // Cuil Titular
        if ($dataForm['tipo_beneficiario_code'] == '04' || $dataForm['tipo_beneficiario_code'] == '05' || $dataForm['tipo_beneficiario_code'] == '07' || $dataForm['tipo_beneficiario_code'] == '11' || $dataForm['tipo_beneficiario_code'] == '03') {
            $afiliado['cuit_empleador'] = $dataForm['cuil_titular'];
        }
        // Jubilado Español
        if ( $dataForm['tipo_beneficiario_code'] == '06' && !($dataForm['tipo_situacion_code'] == '51' || $dataForm['tipo_situacion_code'] == '50' || $dataForm['tipo_situacion_code'] == '52' || $dataForm['tipo_situacion_code'] == '53') ) {
            return 400;
        }
        // Situacion Revista 51: SSSalud
        if ($dataForm['tipo_beneficiario_code'] == '06' && $dataForm['tipo_situacion_code'] == '51') {
            $afiliado['cuit_empleador'] = '33694407044';
        }
        // Situacion Revista 50, 52, 53: ANSES
        if ($dataForm['tipo_beneficiario_code'] == '06' && ($dataForm['tipo_situacion_code'] == '50' || $dataForm['tipo_situacion_code'] == '51' || $dataForm['tipo_situacion_code'] == '52' || $dataForm['tipo_situacion_code'] == '53') ) {
            $afiliado['cuit_empleador'] = '33637617449';
        }

        $afiliado['codigo_scis'] =           $dataForm['codigo_scis'];
        $afiliado['cuil_titular'] =          $dataForm['cuil_titular'];
        $afiliado['tipo_parentesco_code'] =  isset($dataForm['tipo_parentesco_code']) ? $dataForm['tipo_parentesco_code'] : '00';
        $afiliado['cuil'] =                  isset($dataForm['cuil']) ? $dataForm['cuil'] : $dataForm['cuil_titular'];
        $afiliado['tipo_documento_code'] =   $dataForm['tipo_documento_code'];
        $afiliado['numero_documento'] =      $dataForm['numero_documento'];
        $afiliado['apellido_nombre'] =       $dataForm['apellido_nombre'];
        //$afiliado['apellido_nombre_completo'] =$dataForm['apellido_nombre_completo'];
        $afiliado['tipo_sexo_code'] =        $dataForm['tipo_sexo_code'];
        $afiliado['estado_civil_code'] =     $dataForm['estado_civil_code'];
        $afiliado['fecha_nacimiento'] =      $dataForm['fecha_nacimiento'];
        $afiliado['nacionalidad_code'] =     $dataForm['nacionalidad_code'];

        $afiliado['calle'] =                 $dataForm['calle'];
        $afiliado['numero_puerta'] =         $dataForm['numero_puerta'];
        $afiliado['piso'] =                  $dataForm['piso'];
        $afiliado['departamento'] =          $dataForm['departamento'];
        //$afiliado['localidad'] =             $dataForm['localidad'];
        $afiliado['localidad_id'] =          $dataForm['localidad_id'];
        $afiliado['codigo_postal'] =         $dataForm['codigo_postal'];
        $afiliado['provincia_code'] =        $dataForm['provincia_code'];
        $afiliado['tipo_domicilio_code'] =   $dataForm['tipo_domicilio_code'];
        $afiliado['telefono'] =              $dataForm['telefono'];
        $afiliado['telefono_celular'] =      $dataForm['telefono_celular'];
        $afiliado['correo'] =                $dataForm['correo'];

        $afiliado['tipo_situacion_code'] =   $dataForm['tipo_situacion_code'];
        $afiliado['tipo_incapacidad_code'] = $dataForm['tipo_incapacidad_code'];
        $afiliado['tipo_beneficiario_code'] = $dataForm['tipo_beneficiario_code'];
        $afiliado['filial_code'] =           $dataForm['filial_code'];
        $afiliado['grupo_code'] =            $dataForm['grupo_code'];
        $afiliado['sub_grupo_code'] =        $dataForm['sub_grupo_code'];
        $afiliado['prejubilado'] =           isset($dataForm['prejubilado']) ? true : false;
        $afiliado['fallecido'] =             isset($dataForm['fallecido']) ? true : false;

        $afiliado['archivos'] =              isset($dataForm['archivos']) ? $dataForm['archivos'] : null;
        $afiliado['tipo_archivo'] =          isset($dataForm['archivos_tipo_archivo']) ? $dataForm['archivos_tipo_archivo'] : null;
        $afiliado['ficha_principal'] =       isset($dataForm['archivos_ficha_principal']) ? $dataForm['archivos_ficha_principal'] : null;

        $afiliado_stored = (new self)->StoreAfiliadoMovimiento(array_merge($afiliado,[
            'movimiento_id' => $movimiento_id,
            'user_id' => $user_id,
            'item_table' => isset($dataForm->item_table) ? $dataForm->item_table : null,
            'item_id' => isset($dataForm->item_id) ? $dataForm->item_id : null
        ]));

        return ['afiliadoMovimiento' => $afiliado_stored];
    }

    public static function StoreAfiliadoMovimiento($data) {

        $afiliadoMovimiento = AfiliadoMovimiento::
                where('movimiento_id','=',$data['movimiento_id'])
                ->where('sub_id','=',$data['sub_id'])
                ->first();

        if (!$afiliadoMovimiento) {
            $afiliadoMovimiento = new AfiliadoMovimiento();
        }

        $afiliadoMovimiento->item_table = $data['item_table'];
        $afiliadoMovimiento->item_id = $data['item_id'];

        $afiliadoMovimiento->tipo = $data['action'];
        //$afiliadoMovimiento->entidad_id = isset($data['entidad_id']) ? $data['entidad_id'] : null;

        $afiliadoMovimiento->afiliado_id = $data['afiliado_id'];
        $afiliadoMovimiento->sub_id = $data['sub_id'];
        $afiliadoMovimiento->movimiento_id = $data['movimiento_id'];
        //$afiliadoMovimiento->titular_id = $data['titular_id'];
        //$afiliadoMovimiento['cuil_titular_cuil'] = $data['cuil_titular'].$data['cuil'];
        
        $afiliadoMovimiento->obra_social_code = $data['obra_social_code'];

        $afiliadoMovimiento->codigo_scis = $data['codigo_scis'];
        $afiliadoMovimiento->cuit_empleador = $data['cuit_empleador'];
        $afiliadoMovimiento->cuil_titular = $data['cuil_titular'];
        $afiliadoMovimiento->tipo_parentesco_code = $data['tipo_parentesco_code'];
        $afiliadoMovimiento->cuil = $data['cuil'];

        $afiliadoMovimiento->tipo_documento_code = $data['tipo_documento_code'];
        $afiliadoMovimiento->numero_documento = $data['numero_documento'];
        $afiliadoMovimiento->apellido_nombre = mb_strtoupper($data['apellido_nombre']);
        //$afiliadoMovimiento->apellido_nombre_completo = mb_strtoupper($data['apellido_nombre_completo']);
        $afiliadoMovimiento->tipo_sexo_code = $data['tipo_sexo_code'];
        $afiliadoMovimiento->estado_civil_code = $data['estado_civil_code'];
        $afiliadoMovimiento->fecha_nacimiento = $data['fecha_nacimiento'];
        $afiliadoMovimiento->nacionalidad_code = $data['nacionalidad_code'];
        $afiliadoMovimiento->calle = $data['calle'];
        $afiliadoMovimiento->numero_puerta = $data['numero_puerta'];
        $afiliadoMovimiento->piso = $data['piso'];
        $afiliadoMovimiento->departamento = $data['departamento'];
        //$afiliadoMovimiento->localidad = $data['localidad'];
        $afiliadoMovimiento->localidad_id = $data['localidad_id'];
        $afiliadoMovimiento->codigo_postal = $data['codigo_postal'];
        $afiliadoMovimiento->provincia_code = $data['provincia_code'];
        $afiliadoMovimiento->tipo_domicilio_code = $data['tipo_domicilio_code'];
        $afiliadoMovimiento->telefono = $data['telefono'];
        $afiliadoMovimiento->telefono_celular = $data['telefono_celular'];
        $afiliadoMovimiento->correo = $data['correo'];

        $afiliadoMovimiento->tipo_situacion_code = $data['tipo_situacion_code'];
        $afiliadoMovimiento->tipo_incapacidad_code = $data['tipo_incapacidad_code'];
        $afiliadoMovimiento->tipo_beneficiario_code = $data['tipo_beneficiario_code'];

        $afiliadoMovimiento->filial_code = $data['filial_code'];
        $afiliadoMovimiento->grupo_code = $data['grupo_code'];
        $afiliadoMovimiento->sub_grupo_code = $data['sub_grupo_code'];

        $afiliadoMovimiento->prejubilado = $data['prejubilado'];
        $afiliadoMovimiento->fallecido = $data['fallecido'];
        
        $afiliadoMovimiento->save();

        if ($data['sub_id'] == 0) {
            $movimiento = Movimiento::find($data['movimiento_id']);
            $movimiento->item_id = $afiliadoMovimiento->id;
            $movimiento->save();
        }

        // Archivos
        if (isset($data['archivos'])) {
            $archivos = $data['archivos'];
            foreach ($archivos as $key => $archivo) {
                $newArchivo = new Archivo();
                $newArchivo->status = true;
                $newArchivo->movimiento_id = $data['movimiento_id'];
                $newArchivo->item_table = 'afiliado_movimiento';
                $newArchivo->item_id = $afiliadoMovimiento->id;
                $newArchivo->tipo = $data['action'];
                $newArchivo->tipo_archivo_id = $data['tipo_archivo'][$key];
                $newArchivo->name = $archivo->getClientOriginalName();
                $newArchivo->path = $archivo->store('documentos');
                $newArchivo->ficha_principal = $data['ficha_principal'][$key];
                $newArchivo->save();
            }
        }

        return $afiliadoMovimiento;
    }
}