<?php

namespace App\Helpers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Models\Afiliado;

class HelperAfiliado extends Controller
{

    static public function searchAfiliado(Request $request)
    {

        $items = Afiliado::where('cuil', '=', $request->search)
            ->orWhere('numero_documento', '=', $request->search)
            ->orWhere(DB::raw('lower(apellido_nombre)'), 'like', '%' . strtolower($request->search) . '%')
            ->get();

        return $items;
    }

    static public function searchAfiliadoEmpresa(Request $request)
    {

        $items = Afiliado::where('cuit_empleador', '=', $request->cuit)
            ->where('tipo_parentesco_code', '=', '00')
            ->where(DB::raw('lower(apellido_nombre)'), 'like', '%' . strtolower($request->search) . '%')
            ->orderBy('apellido_nombre')
            ->get();

        return $items;
    }

    static public function getAfiliado(Request $request)
    {

        $result = Afiliado::where('cuil', '=', $request->cuil)->orderBy('id', 'desc')->first();

        return $result;
    }

    static public function addFormInfo($query)
    {
        return $query->leftJoin('tipo_beneficiario', 'tipo_beneficiario.codigo', '=', 'afiliado.tipo_beneficiario_code')
            ->leftJoin('tipo_parentesco', 'tipo_parentesco.codigo', '=', 'afiliado.tipo_parentesco_code')
            ->leftJoin('tipo_situacion', 'tipo_situacion.codigo', '=', 'afiliado.tipo_situacion_code')
            ->leftJoin('afip_detalle_ddjj_padron', 'afip_detalle_ddjj_padron.cuit_empleador', '=', 'afiliado.cuit_empleador')
            ->leftJoin('empresa', 'empresa.cuit', '=', 'afiliado.cuit_empleador')
            ->leftJoin('tipo_documento', 'tipo_documento.codigo', '=', 'afiliado.tipo_documento_code')
            ->leftJoin('estado_civil', 'estado_civil.codigo', '=', 'afiliado.estado_civil_code')
            ->leftJoin('nacionalidad', 'nacionalidad.codigo', '=', 'afiliado.nacionalidad_code')
            ->leftJoin('tipo_sexo', 'tipo_sexo.codigo', '=', 'afiliado.tipo_sexo_code')
            ->leftJoin('provincia', 'provincia.codigo', '=', 'afiliado.provincia_code')
            ->leftJoin('tipo_domicilio', 'tipo_domicilio.codigo', '=', 'afiliado.tipo_domicilio_code')
            ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
            ->leftJoin('sub_grupo', 'sub_grupo.codigo', '=', 'afiliado.sub_grupo_code')
            ->leftJoin('tipo_incapacidad', 'tipo_incapacidad.codigo', '=', 'afiliado.tipo_incapacidad_code')
            ->leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
            ->addSelect(
                'tipo_parentesco.descripcion as tipo_parentesco',
                'tipo_beneficiario.descripcion as tipo_beneficiario',
                'tipo_situacion.descripcion as situacion_revista',
                DB::raw("(CASE WHEN denominacion != null and denominacion != '' THEN denominacion ELSE afip_detalle_ddjj_padron.apellido_nombre END) as descripcion"),
                'afiliado.cuit_empleador as cuit_empleador',
                'tipo_documento.descripcion as tipo_documento',
                'estado_civil.descripcion as estado_civil',
                'nacionalidad.descripcion as nacionalidad',
                'tipo_sexo.descripcion as sexo',
                'provincia.descripcion as provincia',
                'tipo_domicilio.descripcion as tipo_domicilio',
                'grupo.descripcion as grupo',
                'sub_grupo.descripcion as sub_grupo',
                'tipo_incapacidad.descripcion as tipo_incapacidad',
                'filial.descripcion as filial',
            );
    }

    static public function addAfiliadoInfo($query)
    {

        return $query
            ->leftJoin('tipo_beneficiario', 'tipo_beneficiario.codigo', '=', 'afiliado.tipo_beneficiario_code')
            ->leftJoin('tipo_parentesco', 'tipo_parentesco.codigo', '=', 'afiliado.tipo_parentesco_code')
            ->leftJoin('tipo_situacion', 'tipo_situacion.codigo', '=', 'afiliado.tipo_situacion_code')
            ->leftJoin('afip_detalle_ddjj_padron', 'afip_detalle_ddjj_padron.cuit_empleador', '=', 'afiliado.cuit_empleador')
            ->leftJoin('empresa', 'empresa.cuit', '=', 'afiliado.cuit_empleador')
            ->leftJoin('tipo_documento', 'tipo_documento.codigo', '=', 'afiliado.tipo_documento_code')
            ->leftJoin('estado_civil', 'estado_civil.codigo', '=', 'afiliado.estado_civil_code')
            ->leftJoin('nacionalidad', 'nacionalidad.codigo', '=', 'afiliado.nacionalidad_code')
            ->leftJoin('tipo_sexo', 'tipo_sexo.codigo', '=', 'afiliado.tipo_sexo_code')
            ->leftJoin('provincia', 'provincia.codigo', '=', 'afiliado.provincia_code')
            ->leftJoin('tipo_domicilio', 'tipo_domicilio.codigo', '=', 'afiliado.tipo_domicilio_code')
            ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
            ->leftJoin('sub_grupo', 'sub_grupo.codigo', '=', 'afiliado.sub_grupo_code')
            ->leftJoin('tipo_incapacidad', 'tipo_incapacidad.codigo', '=', 'afiliado.tipo_incapacidad_code')
            ->leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
            ->leftJoin('obra_social', 'obra_social.codigo', '=', 'afiliado.obra_social_code')
            ->leftJoin('users', 'users.filial', 'filial.codigo')
            ->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id')
            ->addSelect(
                'afiliado.*',
                'tipo_parentesco.descripcion as tipo_parentesco_descripcion',
                'tipo_beneficiario.descripcion as tipo_beneficiario_descripcion',
                'tipo_situacion.descripcion as tipo_situacion_descripcion',
                DB::raw("(CASE WHEN empresa.denominacion is not null AND empresa.denominacion != '' THEN empresa.denominacion ELSE afip_detalle_ddjj_padron.apellido_nombre END) as empresa_descripcion"),
                'tipo_documento.descripcion as tipo_documento_descripcion',
                'estado_civil.descripcion as estado_civil_descripcion',
                'nacionalidad.descripcion as nacionalidad_descripcion',
                'tipo_sexo.descripcion as tipo_sexo_descripcion',
                'provincia.descripcion as provincia_descripcion',
                'tipo_domicilio.descripcion as tipo_domicilio_descripcion',
                'grupo.descripcion as grupo_descripcion',
                'sub_grupo.descripcion as sub_grupo_descripcion',
                'tipo_incapacidad.descripcion as tipo_incapacidad_descripcion',
                'filial.descripcion as filial_descripcion',
                'obra_social.descripcion as obra_social_descripcion',
                'users.id as user_filial_id',
                'users.name as user_filial_name',
                'codigo_postal.localidad as localidad_nueva'
            );
    }

    static public function queryActive($query, $status)
    {

        $query = $query
            ->with([
                'alta_baja_afiliado_sistema' => function ($query) {
                    $query->select('afiliado_id', DB::raw('MAX(fecha) as fecha'), 'tipo');
                    $query->where('anulado', '=', FALSE);
                    $query->where('status', '=', 'aprobado');
                    $query->where(function ($query) {
                        $query->where('tipo', '=', 'alta');
                        $query->orWhere('tipo', '=', 'baja');
                    });
                }
            ])
            ->leftJoin('alta_baja_afiliado_sistema as abas_alta', function ($query) {
                $query->on('abas_alta.afiliado_id', '=', 'afiliado.id');
                $query->where('abas_alta.tipo', '=', 'alta');
            })
            ->leftJoin('alta_baja_afiliado_sistema as abas_baja', function ($query) {
                $query->on('abas_baja.afiliado_id', '=', 'afiliado.id');
                $query->where('abas_baja.tipo', '=', 'baja');
            })
            ->addSelect(
                'abas_alta.id as alta_baja_afiliado_sistema_id_alta',
                'abas_alta.fecha as alta_fecha',
                'abas_baja.id as alta_baja_afiliado_sistema_id_baja',
                'abas_baja.fecha as baja_fecha'
            );

        if (!$status || $status == 'activo') {
            $query = $query->where('abas_alta.fecha', '!=', null)
                ->where(function ($query) {
                    $query->where('abas_baja.fecha', '=', null);
                    $query->orWhere('abas_alta.fecha', '>', DB::raw('abas_baja.fecha'));
                });
        }
        if ($status == 'inactivo') {
            $query = $query
                ->where('abas_alta.fecha', '!=', null)
                ->where('abas_baja.fecha', '!=', null)
                ->where('abas_baja.fecha', '>', DB::raw('abas_alta.fecha'));
        }
        return $query;
    }

    static public function leftJoinABMSistema($query, $status, $desde, $hasta)
    {

        $query = $query
            ->leftJoin('alta_baja_afiliado_sistema as abas_alta', function ($query) use ($desde, $hasta, $status) {
                $query->on('abas_alta.afiliado_id', '=', 'afiliado.id');
                $query->where('abas_alta.tipo', '=', 'alta');
                if ($desde) {
                    $query->where('abas_alta.fecha', '<=', $desde);
                }
                if ($hasta) {
                    $query->where('abas_alta.fecha', '<=', $hasta);
                }
            })
            ->leftJoin('alta_baja_afiliado_sistema as abas_baja', function ($query) use ($desde, $hasta, $status) {
                $query->on('abas_baja.afiliado_id', '=', 'afiliado.id');
                $query->where('abas_baja.tipo', '=', 'baja');
                if ($desde) {
                    $query->where('abas_baja.fecha', '<=', $desde);
                }
                if ($hasta) {
                    $query->where('abas_baja.fecha', '<=', $hasta);
                }
            })
            ->addSelect(
                'abas_baja.fecha as ultima_baja',
                'abas_alta.fecha as ultima_alta',
            );
        if (!$status || $status == 'activo') {
            $query = $query->where('abas_alta.fecha', '!=', null)
                ->where(function ($query) {
                    $query->where('abas_baja.fecha', '=', null);
                    $query->orWhere('abas_alta.fecha', '>', DB::raw('abas_baja.fecha'));
                });
        }
        if ($status == 'inactivo') {
            $query = $query
                ->where('abas_alta.fecha', '!=', null)
                ->where('abas_baja.fecha', '!=', null)
                ->where('abas_baja.fecha', '>', DB::raw('abas_alta.fecha'));
        }
        return $query;
    }

    static public function queryLastCertificadoEstudio($query, $status)
    {
        // 🔎 Verificar si el join ya existe para no duplicarlo
        $alreadyJoined = false;

        if (!empty($query->getQuery()->joins)) {
            foreach ($query->getQuery()->joins as $join) {
                if (str_contains($join->table, 'certificado_estudio')) {
                    $alreadyJoined = true;
                    break;
                }
            }
        }

        // 👉 Solo hacer el join si NO existe
        if (!$alreadyJoined) {
            $query->leftJoin('certificado_estudio as certificado_estudio', function ($q) {
                $q->on('certificado_estudio.afiliado_id', '=', 'afiliado.id')
                    ->where('certificado_estudio.fecha_vencimiento', '=', DB::raw("
                (select max(fecha_vencimiento)
                 from certificado_estudio
                 where afiliado_id = afiliado.id)
              "));
            });

            $query->addSelect(
                DB::raw('DATE_FORMAT(certificado_estudio.fecha_vencimiento, "%d-%m-%Y") as certificado_estudio_fecha_vencimiento')
            );
        }

        // 🎯 Filtros según estado
        if (in_array($status, ['con-certificado', 'aprobado', 'rechazado', 'pendiente', 'certificado-vencido'])) {
            $query->whereNotNull('certificado_estudio.id');
        }

        if ($status == 'sin-certificado') {
            $query->whereNull('certificado_estudio.id');
        }

        if ($status == 'certificado-vencido') {
            $query->where('certificado_estudio.fecha_vencimiento', '<', date('Y-m-d'));
        }

        if ($status == 'certificado-sin-archivo') {
            $query->whereNotNull('certificado_estudio.id')
                ->whereNull('certificado_estudio.archivo_id');
        }

        return $query;
    }

    static public function queryCertificadoDiscapacidad($query, $status, $date = null)
    {

        //dd($status);
        $query = $query
            //->where('afiliado.tipo_incapacidad_code','=','01')
            ->leftJoin('certificado_discapacidad', function ($query) {
                $query
                    ->on('certificado_discapacidad.afiliado_id', '=', 'afiliado.id')
                    ->whereRaw("
                        certificado_discapacidad.id = (
                            select cd.id
                            from certificado_discapacidad cd
                            where cd.afiliado_id = afiliado.id
                            order by 
                                cd.fecha_vencimiento is null asc, /* sin fecha de vencimiento, o prioriza con fecha */
                                cd.fecha_vencimiento desc
                            limit 1
                        )
                    ");
            })

            ->addSelect('certificado_discapacidad.fecha_vencimiento as certificado_estudio_fecha_vencimiento');

        if ($status == 'con-certificado' || $status == 'aprobado' || $status == 'rechazado' || $status == 'pendiente' || $status == 'certificado-vencido') {
            $query = $query->where('certificado_discapacidad.id', '!=', null);
        }
        if ($status == 'sin-certificado') {
            $query = $query->where('certificado_discapacidad.id', '=', null);
        }
        if ($status == 'certificado-vencido') {
            $query = $query->where('certificado_discapacidad.fecha_vencimiento', '<', date('Y-m-d'));
        }
        if ($status == 'certificado-sin-archivo') {
            $query = $query->where('certificado_discapacidad.id', '!=', null);
            $query = $query->where('certificado_discapacidad.archivo_id', '=', null);
        };
        if ($status == 'sin-fecha-vencimiento') {
            $query = $query->where('certificado_discapacidad.id', '!=', null);
            $query = $query->whereNull('certificado_discapacidad.fecha_vencimiento');
        }
        if ($date) {
            $query = $query->whereYear('certificado_discapacidad.fecha_vencimiento', '=', $date);
        }
        return $query;
    }

    static public function addAfiliadoLastDates($afiliado)
    {

        return $afiliado
            // alta_baja_afiliado_sistema
            ->leftJoin('alta_baja_afiliado_sistema as lastAltaSistema', function ($query) {
                $query->on('lastAltaSistema.afiliado_id', '=', 'afiliado.id');
                //$query->where('lastAltaSistema.anulado','=',FALSE);
                $query->where('lastAltaSistema.status', '=', 'aprobado');
                $query->where('lastAltaSistema.deleted_at', '=', null);
                $query->where('lastAltaSistema.tipo', '=', 'alta');
            })
            ->leftJoin('alta_baja_afiliado_sistema as lastBajaSistema', function ($query) {
                $query->on('lastBajaSistema.afiliado_id', '=', 'afiliado.id');
                //$query->where('lastBajaSistema.anulado','=',FALSE);
                $query->where('lastBajaSistema.status', '=', 'aprobado');
                $query->where('lastBajaSistema.deleted_at', '=', null);
                $query->where('lastBajaSistema.tipo', '=', 'baja');
            })
            ->leftJoin('alta_baja_afiliado_sistema as lastModificacionSistema', function ($query) {
                $query->on('lastModificacionSistema.afiliado_id', '=', 'afiliado.id');
                $query->where('lastModificacionSistema.anulado', '=', FALSE);
                $query->where('lastModificacionSistema.status', '=', 'aprobado');
                $query->where('lastModificacionSistema.deleted_at', '=', null);
                $query->where('lastModificacionSistema.tipo', '=', 'modificacion');
            })
            // alta_baja_afiliado_sss
            ->leftJoin('alta_baja_afiliado_sss as lastAltaSss', function ($query) {
                $query->on('lastAltaSss.afiliado_id', '=', 'afiliado.id');
                //$query->where('lastAltaSss.anulado','=',FALSE);
                $query->where('lastAltaSss.status', '=', 'aprobado');
                $query->where('lastAltaSss.deleted_at', '=', null);
                $query->where('lastAltaSss.tipo', '=', 'alta');
            })
            ->leftJoin('alta_baja_afiliado_sss as lastBajaSss', function ($query) {
                $query->on('lastBajaSss.afiliado_id', '=', 'afiliado.id');
                //$query->where('lastBajaSss.anulado','=',FALSE);
                $query->where('lastBajaSss.status', '=', 'aprobado');
                $query->where('lastBajaSss.deleted_at', '=', null);
                $query->where('lastBajaSss.tipo', '=', 'baja');
            })
            ->leftJoin('alta_baja_afiliado_sss as lastModificacionSss', function ($query) {
                $query->on('lastModificacionSss.afiliado_id', '=', 'afiliado.id');
                //$query->where('lastModificacionSss.anulado','=',FALSE);
                $query->where('lastModificacionSss.status', '=', 'aprobado');
                $query->where('lastModificacionSss.deleted_at', '=', null);
                $query->where('lastModificacionSss.tipo', '=', 'modificacion');
            })
            // alta_baja_afiliado_sss_recive
            ->leftJoin('alta_baja_afiliado_sss_recive as lastAltaSssRecive', function ($query) {
                $query->on('lastAltaSssRecive.afiliado_id', '=', 'afiliado.id');
                //$query->where('lastAltaSssRecive.anulado','=',FALSE);
                $query->where('lastAltaSssRecive.status', '=', 'aprobado');
                $query->where('lastAltaSssRecive.deleted_at', '=', null);
                $query->where('lastAltaSssRecive.tipo', '=', 'alta');
            })
            ->leftJoin('alta_baja_afiliado_sss_recive as lastBajaSssRecive', function ($query) {
                $query->on('lastBajaSssRecive.afiliado_id', '=', 'afiliado.id');
                //$query->where('lastBajaSssRecive.anulado','=',FALSE);
                $query->where('lastBajaSssRecive.status', '=', 'aprobado');
                $query->where('lastBajaSssRecive.deleted_at', '=', null);
                $query->where('lastBajaSssRecive.tipo', '=', 'baja');
            })
            ->leftJoin('alta_baja_afiliado_sss_recive as lastModificacionSssRecive', function ($query) {
                $query->on('lastModificacionSssRecive.afiliado_id', '=', 'afiliado.id');
                //$query->where('lastModificacionSssRecive.anulado','=',FALSE);
                $query->where('lastModificacionSssRecive.status', '=', 'aprobado');
                $query->where('lastModificacionSssRecive.deleted_at', '=', null);
                $query->where('lastModificacionSssRecive.tipo', '=', 'modificacion');
            })

            ->addSelect(
                DB::raw("MAX(lastAltaSistema.fecha) as lastAltaSistema"),
                //DB::raw("if(afiliado.activo = false,MAX(lastBajaSistema.fecha),null) as lastBajaSistema"),
                DB::raw("MAX(lastBajaSistema.fecha) as lastBajaSistema"),
                DB::raw("(SELECT b.motivo FROM alta_baja_afiliado_sistema b WHERE b.afiliado_id = afiliado.id AND b.status = 'aprobado' AND b.deleted_at IS NULL AND b.tipo = 'baja' ORDER BY b.fecha DESC, b.id DESC LIMIT 1) as lastBajaSistemaMotivo"),
                DB::raw("MAX(lastModificacionSistema.fecha) as lastModificacionSistema"),
                DB::raw("MAX(lastAltaSss.fecha) as lastAltaSss"),
                //DB::raw("if(afiliado.activo = false,MAX(lastBajaSss.fecha),null) as lastBajaSss"),
                DB::raw("MAX(lastBajaSss.fecha) as lastBajaSss"),
                DB::raw("MAX(lastModificacionSss.fecha) as lastModificacionSss"),
                DB::raw("MAX(lastAltaSssRecive.fecha) as lastAltaSssRecive"),
                //DB::raw("if(afiliado.activo = false,MAX(lastBajaSssRecive.fecha),null) as lastBajaSssRecive"),
                DB::raw("MAX(lastBajaSssRecive.fecha) as lastBajaSssRecive"),
                DB::raw("MAX(lastModificacionSssRecive.fecha) as lastModificacionSssRecive")
            );
    }

    static public function getAdditionalViewData()
    {

        // Remove Tipo Parentesco Titular (00)
        $tipo_parentesco = \App\Models\TipoParentesco::all()->toArray();
        array_splice($tipo_parentesco, 0, 1);

        $estado_civil = \App\Models\EstadoCivil::orderBy('codigo', 'asc')->get();
        $nacionalidad = \App\Models\Nacionalidad::orderBy('codigo', 'asc')->get();
        $tipo_domicilio = \App\Models\TipoDomicilio::orderBy('codigo', 'asc')->get();
        $localidad = \App\Models\Localidad::orderBy('codigo', 'asc')->get();
        $provincia = \App\Models\Provincia::orderBy('codigo', 'asc')->get();
        $tipo_situacion = \App\Models\TipoSituacion::orderBy('codigo', 'asc')->get();
        $tipo_beneficiario = \App\Models\TipoBeneficiario::orderBy('codigo', 'asc')->get();
        $tipo_incapacidad = \App\Models\TipoIncapacidad::orderBy('codigo', 'asc')->get();
        $filial = \App\Models\Filial::orderBy('codigo', 'asc')->get();
        $obra_social = \App\Models\ObraSocial::orderBy('codigo', 'asc')->get();
        $grupo = \App\Models\Grupo::orderBy('codigo', 'asc')->get();
        $sub_grupo = \App\Models\SubGrupo::orderBy('codigo', 'asc')->get();
        $tipo_documento = \App\Models\TipoDocumento::orderBy('codigo', 'asc')->get();
        $sexo = \App\Models\TipoSexo::orderBy('codigo', 'asc')->get();
        $codigo_postal = \App\Models\CodigoPostal::select('id', 'codigo', 'localidad', 'provincia_codigo')->orderBy('codigo', 'asc')->get()->groupBy(['provincia_codigo', 'codigo']);
        return ([
            'estado_civil' => $estado_civil,
            'nacionalidad' => $nacionalidad,
            'tipo_domicilio' => $tipo_domicilio,
            'localidad' => $localidad,
            'provincia' => $provincia,
            'tipo_situacion_code' => $tipo_situacion,
            'tipo_beneficiario' => $tipo_beneficiario,
            'tipo_incapacidad' => $tipo_incapacidad,
            'filial' => $filial,
            'obra_social' => $obra_social,
            'grupo' => $grupo,
            'sub_grupo' => $sub_grupo,
            'tipo_documento' => $tipo_documento,
            'sexo' => $sexo,
            'tipo_parentesco' => $tipo_parentesco,
            'tipo_archivo' => \App\Models\TipoArchivo::where('formulario', '=', 'normal')->orWhere('formulario', '=', 'todos')->get(),
            'user' => \App\Models\User::all(),
            'codigo_postal' => $codigo_postal
        ]);
    }
}
