<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\DB;

use App\Exports\InvoicesExport;
use Illuminate\Support\MessageBag;

use App\Models\AltaBajaAfiliadoSSS;
use App\Models\AltaBajaAfiliadoSistema;
use App\Models\AltaBajaAfiliadoSSSRecive;
use App\Models\Afiliado;
use App\Models\AfiliadoMovimiento;
use App\Models\Archivo;
use App\Models\CertificadoDiscapacidad;
use App\Models\CertificadoEstudio;
use App\Models\Consulta;
use App\Models\FileSSSDetalle;
use App\Models\FileSSS;
use App\Models\FileSSSMovimiento;

use App\Helpers\HelperAfiliado;
use App\Models\AfiliadoPlan;
use App\Models\Cuit;
use App\Models\FileSSSDetalleAceptadoRechazado;
use App\Models\FileSssDetalleImportacionEnviado;
use App\Models\PlanSuperador;
use Illuminate\Support\Facades\Auth;

class AfiliadoController extends Controller
{

    public function show($afiliado_id)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $item = Afiliado::query();
        $item = HelperAfiliado::addAfiliadoInfo($item);
        $item = HelperAfiliado::addAfiliadoLastDates($item);
        $item = $item->find($afiliado_id);

        if (Auth::user()->role == 20) {
            $filial = Auth::user()->filial;
            $grupo = $item->grupo_code;

            // Reglas de delegaciones

            if (
                ($filial == '02' && !in_array($grupo, ['01', 'S'])) ||
                ($filial == '25' && !in_array($grupo, ['01', '02', 'S'])) ||
                ($filial == '09' && !in_array($grupo, ['D'])) ||
                ($filial == '15' && !in_array($grupo, ['01'])) ||
                ($filial == '25' && !in_array($grupo, ['01', '02', 'S'])) ||                
                ($filial == '30' && !in_array($grupo, ['01', 'S'])) || 
                ($filial == '07' && !in_array($grupo, ['01'])) || 
                ($filial == '12' && !in_array($grupo, ['01', 'S'])) || 
                ($filial == '27' && !in_array($grupo, ['01', 'S'])) || 
                ($filial == '20' && !in_array($grupo, ['01', 'D'])) || 
                ($filial == '29' && !in_array($grupo, ['01', 'S'])) || 
                ($filial == '14' && !in_array($grupo, ['01'])) || 
                ($filial == '05' && !in_array($grupo, ['01', 'S']))
            ) {
                $messageBag->add(
                    'danger',
                    'No tiene suficientes permisos para realizar esta acción.'
                );

                return back();
            }
        }

        if ($item['id_plan_superador']) {
            $cuit = Cuit::where('cuit', '=', $item['cuit_empleador'])->first();

            if ($cuit) {
                //$cuit['plan'] = PlanSuperador::find($cuit['id_plan_superador']);
                $item['cuit'] = $cuit;
                $item['plan'] = PlanSuperador::find($item['id_plan_superador']);
            }
        }

        $afiliadoCertificadoDiscapacidad = null;
        $afiliadoCertificadoEstudio = null;

        $itemAdherentes = [];
        $titularActivo = true;

        $afiliadoCertificadoDiscapacidad = CertificadoDiscapacidad::where('afiliado_id', '=', $item['id'])
            ->whereNull('deleted_at')
            ->where(function ($query) {
                $query->where('fecha_vencimiento', '=', '0000-00-00');
                $query->orWhere('fecha_vencimiento', '=', null);
            })
            ->orderBy('id', 'desc')
            ->first();

        if (!$afiliadoCertificadoDiscapacidad) {
            $afiliadoCertificadoDiscapacidad = CertificadoDiscapacidad::where('afiliado_id', '=', $item['id'])
                ->whereNull('deleted_at')
                ->orderBy('fecha_vencimiento', 'desc')
                ->first();
        }


        if ($item['tipo_incapacidad_code'] == '01' && $item['activo']) {

            if (!$afiliadoCertificadoDiscapacidad && $item['tipo_incapacidad_code'] == '01' && $item['activo']) {
                $messageBag->add('danger', 'Afiliado sin certificado de discapacidad.');
            } else  if ($afiliadoCertificadoDiscapacidad) {
                if ($afiliadoCertificadoDiscapacidad['fecha_vencimiento'] && $afiliadoCertificadoDiscapacidad['fecha_vencimiento'] != '0000-00-00') {
                    if (\DateTime::createFromFormat('Y-m-d', $afiliadoCertificadoDiscapacidad['fecha_vencimiento'])->format('Y-m-d') <= (new \DateTime())->format('Y-m-d')) {
                        $messageBag->add('danger', 'Afiliado: ' . $item['apellido_nombre'] . ' certificado de discapacidad vencido. Vencimiento: ' . \DateTime::createFromFormat('Y-m-d', $afiliadoCertificadoDiscapacidad['fecha_vencimiento'])->format('d-m-Y'));
                    }
                    if (\DateTime::createFromFormat('Y-m-d', $afiliadoCertificadoDiscapacidad['fecha_vencimiento'])->format('Y-m-d') > (new \DateTime())->format('Y-m-d')) {
                        $messageBag->add('success', 'Afiliado: ' . $item['apellido_nombre'] . ' certificado de discapacidad al dia. Vencimiento: ' . \DateTime::createFromFormat('Y-m-d', $afiliadoCertificadoDiscapacidad['fecha_vencimiento'])->format('d-m-Y'));
                    }
                }
            }
        }

        $edad = $item['fecha_nacimiento'] ?  (new \DateTime())->diff(\DateTime::createFromFormat('Y-m-d', $item['fecha_nacimiento']))->y : 0;
        $afiliadoCertificadoEstudio = CertificadoEstudio::where('afiliado_id', '=', $item['id'])
            ->whereNull('deleted_at')
            ->orderBy('fecha_vencimiento', 'desc')
            ->first();
        if ($item['activo'] && $edad >= 21 && ($item['tipo_parentesco_code'] == '03' || $item['tipo_parentesco_code'] == '05')) {

            if (!$afiliadoCertificadoEstudio) {
                $messageBag->add('danger', 'Afiliado sin certificado de estudio.');
            } else {
                if (\DateTime::createFromFormat('Y-m-d', $afiliadoCertificadoEstudio['fecha_vencimiento'])->format('Y-m-d') <= (new \DateTime())->format('Y-m-d')) {
                    $messageBag->add('danger', 'Afiliado: ' . $item['apellido_nombre'] . ' certificado de estudio vencido. Vencimiento: ' . \DateTime::createFromFormat('Y-m-d', $afiliadoCertificadoEstudio['fecha_vencimiento'])->format('d-m-Y'));
                }
                if (\DateTime::createFromFormat('Y-m-d', $afiliadoCertificadoEstudio['fecha_vencimiento'])->format('Y-m-d') > (new \DateTime())->format('Y-m-d')) {
                    $messageBag->add('success', 'Afiliado: ' . $item['apellido_nombre'] . ' certificado de estudio al dia. Vencimiento: ' . \DateTime::createFromFormat('Y-m-d', $afiliadoCertificadoEstudio['fecha_vencimiento'])->format('d-m-Y'));
                }
            }
        }

        if ($item->tipo_parentesco_code == '00') {

            $itemAdherentes = Afiliado::query();
            $itemAdherentes = HelperAfiliado::addAfiliadoInfo($itemAdherentes);
            $itemAdherentes = HelperAfiliado::addAfiliadoLastDates($itemAdherentes);
            $itemAdherentes = $itemAdherentes
                ->where('cuil_titular', '=', $item->cuil)
                ->where('tipo_parentesco_code', '!=', '00')
                ->groupBy('cuil')
                ->get();

            foreach ($itemAdherentes as $key => $adherente) {

                if ($adherente['activo']) {
                    // Certificado de Estudio Vencido
                    $edad = (new \DateTime())->diff(\DateTime::createFromFormat('Y-m-d', $adherente['fecha_nacimiento']))->y;

                    if ($edad >= 21 && ($adherente['tipo_parentesco_code'] == '03' || $adherente['tipo_parentesco_code'] == '05')) {
                        $adherenteCertificadoEstudio = CertificadoEstudio::where('afiliado_id', '=', $adherente['id'])->orderBy('fecha_vencimiento')->first();

                        if (!$adherenteCertificadoEstudio) {
                            $messageBag->add('danger', 'IGF: ' . $adherente['apellido_nombre'] . ', con edad ' . $edad . ' sin certificado de estudio.');
                        } else   
                        if (\DateTime::createFromFormat('Y-m-d', $adherenteCertificadoEstudio['fecha_vencimiento']) < new \DateTime()) {
                            $messageBag->add('danger', 'IGF: ' . $adherente['apellido_nombre'] . ', con edad ' . $edad . ' certificado de estudio vencido.');
                        }
                    }

                    // Certificado de Discapacidad Vencido
                    if ($adherente['tipo_incapacidad_code'] == '01') {
                        $adherenteCertificadoDiscapacidad = CertificadoDiscapacidad::where('afiliado_id', '=', $adherente['id'])
                            ->orderBy('fecha_vencimiento', 'desc')
                            ->first();

                        if (!$adherenteCertificadoDiscapacidad) {
                            $messageBag->add('danger', 'IGF: ' . $adherente['apellido_nombre'] . ' sin certificado de discapacidad.');
                        } else     
                        if (\DateTime::createFromFormat('Y-m-d', $adherenteCertificadoDiscapacidad['fecha_vencimiento']) < new \DateTime()) {
                            $messageBag->add('danger', 'IGF: ' . $item['apellido_nombre'] . ' certificado de discapacidad vencido.');
                        }
                    }
                }
            }
        } else {
            $titular = Afiliado::select('afiliado.id', 'afiliado.apellido_nombre', 'activo')
                ->where('cuil_titular', '=', $item['cuil_titular'])
                ->where('cuil', '=', $item['cuil_titular']);
            $titular = HelperAfiliado::addAfiliadoLastDates($titular);
            $titular = $titular->first();

            if ($titular) {
                $item['titular_apellido_nombre'] = $titular['apellido_nombre'];
                $item['titular_id'] = $titular['id'];

                $titularActivo = $titular['activo'];
            }
        }

        $itemConsultas = Consulta::leftJoin('users as userName', 'userName.id', '=', 'consulta.user_id')
            ->select('consulta.created_at', 'name', 'descripcion', 'user_id')
            ->where('item_table', '=', 'afiliado')
            ->where('item_id', '=', $item->id)
            ->get();

        $item->files = Archivo::leftJoin('tipo_archivo', 'tipo_archivo.id', '=', 'archivo.tipo_archivo_id')
            ->select('archivo.id', 'archivo.item_id', 'archivo.name', 'archivo.path', 'tipo_archivo.descripcion')
            ->where('archivo.ficha_principal', '=', true)
            ->where('archivo.item_id', '=', $afiliado_id)
            ->where(function ($query) {
                $query->where('archivo.item_table', '=', 'afiliado')
                    ->orWhere('archivo.item_table', '=', 'abas-alta')
                    ->orWhere('archivo.item_table', '=', 'abas-baja');
            })
            ->get();


        // HISTORIAL SSS

        $itemsSinrespuesta = FileSssDetalleImportacionEnviado::leftJoin('file_sss_detalle_aceptado_rechazado', function ($join) {
            // CUIL
            $join->whereRaw("
                        TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil))
                        LIKE
                        CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil)), '%')
                    ");

            // CUIL titular
            $join->whereRaw("
                        TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil_titular))
                        LIKE
                        CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil_titular)), '%')
                    ");

            // Fecha
            $join->on(
                DB::raw("DATE_FORMAT(STR_TO_DATE(file_sss_detalle_importacion_enviado.fecha_cierre, '%d%m%Y'), '%Y-%m')"),
                '=',
                DB::raw("DATE_FORMAT(file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion, '%Y-%m')")
            );

            // No eliminados
            $join->whereNull('file_sss_detalle_aceptado_rechazado.deleted_at');

            // Movimiento
            $join->on(
                'file_sss_detalle_importacion_enviado.tipo',
                '=',
                'file_sss_detalle_aceptado_rechazado.codigo_movimiento'
            );
        })
            ->whereRaw("
                TRIM(LEADING '0' FROM LTRIM(" . $item->cuil . ")) 
                LIKE 
                CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil)), '%')
            ")
            ->select([
                DB::raw("DATE_FORMAT(STR_TO_DATE(file_sss_detalle_importacion_enviado.fecha_cierre, '%d%m%Y'), '%Y-%m-%d') as fecha_cierre_presentacion"),
                DB::raw("'sin_resupuesta' as codigo_error"),
                'tipo',
            ])
            ->whereNull('file_sss_detalle_aceptado_rechazado.id');

        $itemsAceptadosRechazados = FileSSSDetalleAceptadoRechazado::leftJoin('file_sss_detalle_importacion_enviado', function ($join) {
            // CUIL
            $join->whereRaw("
                    TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil))
                    LIKE
                    CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil)), '%')
                ");

            // CUIL titular
            $join->whereRaw("
                    TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_importacion_enviado.cuil_titular))
                    LIKE
                    CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil_titular)), '%')
                ");

            // Fecha
            $join->on(
                DB::raw("DATE_FORMAT(STR_TO_DATE(file_sss_detalle_importacion_enviado.fecha_cierre, '%d%m%Y'), '%Y-%m')"),
                '=',
                DB::raw("DATE_FORMAT(file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion, '%Y-%m')")
            );

            // Movimiento
            $join->on(
                'file_sss_detalle_importacion_enviado.tipo',
                '=',
                'file_sss_detalle_aceptado_rechazado.codigo_movimiento'
            );
        })
            ->leftJoin('file_sss_aceptado_rechazado', 'file_sss_aceptado_rechazado.id', '=', 'file_sss_detalle_aceptado_rechazado.file_id')
            ->whereRaw("
                TRIM(LEADING '0' FROM LTRIM(" . $item->cuil . "))
                LIKE
                CONCAT(TRIM(LEADING '0' FROM LTRIM(file_sss_detalle_aceptado_rechazado.cuil)), '%')
            ")
            ->select([
                'file_sss_detalle_aceptado_rechazado.fecha_cierre_prestacion as fecha_cierre_presentacion',
                'file_sss_detalle_aceptado_rechazado.codigo_error',
                'file_sss_detalle_aceptado_rechazado.codigo_movimiento as tipo'
            ])
            ->whereNull('file_sss_aceptado_rechazado.deleted_at');

        $itemsSss = $itemsSinrespuesta->union($itemsAceptadosRechazados);
        $itemsSss = $itemsSss->orderBy('fecha_cierre_presentacion', 'desc')->get()->toArray();

        $itemCartaCompromiso = AfiliadoPlan::where('id_afiliado', '=', $item->id)
            ->where('fecha_final', '=', null)
            ->orderBy('created_at', 'desc')
            ->first();

        $viewData = array_merge([
            'item' => $item,
            'itemsSss' => $itemsSss,
            'itemAdherentes' => $itemAdherentes,
            'itemConsultas' => $itemConsultas,
            'itemCertificadoDiscapacidad' => $afiliadoCertificadoDiscapacidad,
            'itemCertificadoEstudio' => $afiliadoCertificadoEstudio,
            'action' => 'afiliado-show',
            'titularActivo' => $titularActivo,
            'tipo_archivo' => \App\Models\TipoArchivo::all(),
            'user' => \App\Models\User::all(),
            'adafis' => \App\Models\User::where('role', '=', 10)->get(),
            'itemCartaCompromiso' => $itemCartaCompromiso
        ], HelperAfiliado::getAdditionalViewData());

        return view('App.Afiliado.form', ['viewData' => $viewData]);
    }

    function afiliadoSearchView()
    {
        $viewData = [
            'filiales' => \App\Models\Filial::all(),
            'provincias' => \App\Models\Provincia::all(),
            'grupos' => \App\Models\Grupo::all()
        ];

        return view('App.Afiliado.afiliado-search', ['viewData' => $viewData]);
    }

    function afiliadoSearchResult(Request $request)
    {

        $query = Afiliado::leftJoin('tipo_parentesco', 'tipo_parentesco.codigo', '=', 'afiliado.tipo_parentesco_code')
            ->leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
            ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
            ->leftJoin('tipo_beneficiario', 'tipo_beneficiario.codigo', '=', 'afiliado.tipo_beneficiario_code')
            ->select(
                'afiliado.id',
                'afiliado.activo',
                'afiliado.cuil_titular',
                'afiliado.numero_documento',
                'afiliado.apellido_nombre',
                'afiliado.tipo_parentesco_code',
                'tipo_parentesco.descripcion as tipo_parentesco',
                'filial.descripcion as filial',
                'grupo.descripcion as grupo',
                'tipo_beneficiario.descripcion as tipo_beneficiario',
                'tipo_incapacidad_code',
                'alta as fecha_alta_sistema',
                'baja as fecha_baja_sistema'
            );

        // Reglas de delegaciones

        if (Auth::user()->filial == '02') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
                $queryGrupo->orWhere('grupo_code', '=', 'S');
            });
        }
        if (Auth::user()->filial == '25') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
                $queryGrupo->orWhere('grupo_code', '=', '02');
                $queryGrupo->orWhere('grupo_code', '=', 'S');
            });
        }
        if (Auth::user()->filial == '09') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', 'D');
            });
        }
        if (Auth::user()->filial == '15') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
            });
        }
        if (Auth::user()->filial == '30') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
                $queryGrupo->orWhere('grupo_code', '=', 'S');
            });
        }
        if (Auth::user()->filial == '25') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
                $queryGrupo->orWhere('grupo_code', '=', '02');
                $queryGrupo->orWhere('grupo_code', '=', 'S');
            });
        }
        if (Auth::user()->filial == '05') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
                $queryGrupo->orWhere('grupo_code', '=', 'S');
            });
        }
        if (Auth::user()->filial == '07') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
            });
        }
        if (Auth::user()->filial == '12') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
                $queryGrupo->orWhere('grupo_code', '=', 'S');
            });
        }
        if (Auth::user()->filial == '27') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
                $queryGrupo->orWhere('grupo_code', '=', 'S');
            });
        }
        if (Auth::user()->filial == '20') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
            });
        }
        if (Auth::user()->filial == '29') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
                $queryGrupo->orWhere('grupo_code', '=', 'S');
            });
        }
        if (Auth::user()->filial == '14') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
            });
        }
        if (Auth::user()->filial == '18') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
            });
        }
        if (Auth::user()->filial == '04') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
                $queryGrupo->orWhere('grupo_code', '=', 'S');
            });
        }
        if (Auth::user()->filial == '08') {
            $query->where(function ($queryGrupo) {
                $queryGrupo->where('grupo_code', '=', '01');
            });
        }

        if ($request->filial) {
            $query = $query->where('afiliado.filial_code', '=', $request->filial);
        }

        if ($request->provincia) {
            $query = $query->where('afiliado.provincia_code', '=', $request->provincia);
        }

        if ($request->grupo) {
            $query = $query->where('afiliado.grupo_code', '=', $request->grupo);
        }

        $afiliados = $query
            ->where(function ($query) use ($request) {
                $query->where('afiliado.cuil', 'LIKE', '%' . $request->search . '%');
                $query->orWhere('afiliado.numero_documento', 'LIKE', '%' . $request->search . '%');
                $query->orWhere('afiliado.apellido_nombre', 'LIKE', '%' . $request->search . '%');
            })
            ->orderBy('afiliado.apellido_nombre', 'asc')
            ->limit(500)
            ->get();

        foreach ($afiliados as $key => $afiliado) {
            $idTitular = Afiliado::select('id as id_titular')
                ->where('cuil_titular', '=', $afiliado->cuil_titular)
                ->first();
            $afiliados[$key]['id_titular'] = $idTitular->id_titular;

            // Busqueda solo titulares
            if ($request->solo_titular) {
                // verificar si tiene adherentes
                $tieneAdherentes = Afiliado::where('cuil_titular', $afiliado->cuil)
                    ->where('tipo_parentesco_code', '!=', '00')
                    ->where('activo', '=', true)
                    ->exists();

                if (!$afiliado->activo || ($afiliado->tipo_parentesco_code != '00' || $tieneAdherentes)) {
                    unset($afiliados[$key]);
                }
            }
        }

        $viewData = [
            'items' => $afiliados,
            'search' => $request->search
        ];

        return view('App.Afiliado.afiliado-search-result', ['viewData' => $viewData]);
    }

    public function generatePDF($afiliado_id)
    {

        $afiliadoTitular = Afiliado::leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
            ->leftJoin('provincia', 'provincia.codigo', '=', 'afiliado.provincia_code')
            ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
            ->leftJoin('empresa', 'empresa.cuit', '=', 'afiliado.cuit_empleador')
            ->leftJoin('tipo_parentesco', 'tipo_parentesco.codigo', '=', 'afiliado.tipo_parentesco_code')
            ->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id')
            ->select(
                'afiliado.codigo_scis',

                'afiliado.cuit_empleador',
                'empresa.denominacion',
                'empresa.localidad',

                'afiliado.calle',
                'afiliado.numero_puerta',
                'afiliado.codigo_postal',
                //'afiliado.localidad',
                'codigo_postal.localidad',
                'afiliado.telefono',
                'afiliado.telefono_celular',
                'afiliado.correo',
                'provincia.descripcion as provincia',
                'grupo.descripcion as grupo',
                'filial.descripcion as filial',

                'afiliado.cuil',
                'afiliado.tipo_parentesco_code',
                'afiliado.apellido_nombre',
                'afiliado.numero_documento',
                'afiliado.fecha_nacimiento',
                'afiliado.tipo_incapacidad_code',
                'afiliado.alta',
                'afiliado.baja',
                'afiliado.activo',

                'afiliado.tipo_parentesco_code',
                'tipo_parentesco.descripcion as parentesco'
            )
            ->find($afiliado_id);

        $afiliadosAdherentes = Afiliado::leftJoin('tipo_parentesco', 'tipo_parentesco.codigo', '=', 'afiliado.tipo_parentesco_code')
            ->leftJoin('tipo_beneficiario', 'tipo_beneficiario.id', 'afiliado.tipo_beneficiario_code')
            ->select(
                'afiliado.codigo_scis',
                'afiliado.cuil',
                'afiliado.apellido_nombre',
                'afiliado.numero_documento',
                'afiliado.fecha_nacimiento',
                'afiliado.tipo_incapacidad_code',
                'afiliado.alta',
                'afiliado.baja',
                'afiliado.activo',

                'afiliado.tipo_parentesco_code',
                'tipo_parentesco.descripcion as parentesco'
            )
            ->where('cuil_titular', '=', $afiliadoTitular->cuil)
            ->where('tipo_parentesco_code', '!=', '00')
            ->get();

        $viewData = [
            'titular' => $afiliadoTitular,
            'adherente' => $afiliadosAdherentes,
        ];

        return PDF::loadView('App.Afiliado.pdf', ['viewData' => $viewData])
            ->setPaper('a4', 'landscape')
            ->stream('archivo.pdf');
    }

    public function historial(Request $request)
    {

        $afiliado = Afiliado::find($request->afiliado_id);

        $abas = AltaBajaAfiliadoSistema::leftJoin('movimiento', 'movimiento.id', '=', 'alta_baja_afiliado_sistema.movimiento_id')
            ->leftJoin('users', 'users.id', '=', 'movimiento.created_by')
            ->select(
                'alta_baja_afiliado_sistema.id',
                DB::raw("(CASE 
                    WHEN tipo = 'alta' THEN 'Alta Sistema'
                    WHEN tipo = 'baja' THEN 'Baja Sistema'
                    WHEN tipo = 'modificacion' THEN 'Modificacion Sistema' END) as tipo"),
                'motivo',
                'fecha',
                DB::raw("IF (anulado = true,'anulado',movimiento.status) as status"),
                'users.name as created_by'
            )
            ->where('afiliado_id', '=', $request->afiliado_id)
            //->where('tipo', '!=', 'modificacion')
            ->whereNull('alta_baja_afiliado_sistema.deleted_at');

        $abasss = AltaBajaAfiliadoSSS::leftJoin('movimiento', 'movimiento.id', '=', 'alta_baja_afiliado_sss.movimiento_id')
            ->leftJoin('users', 'users.id', '=', 'movimiento.created_by')
            ->select(
                'alta_baja_afiliado_sss.id',
                DB::raw("(CASE 
                    WHEN tipo = 'alta' THEN 'Alta Presentacion SSS'
                    WHEN tipo = 'baja' THEN 'Baja Presentacion SSS'
                    WHEN tipo = 'modificacion' THEN 'Modificacion Presentacion SSS' END) as tipo"),
                'motivo',
                'fecha',
                DB::raw("'' as status"),
                'users.name as created_by'
            )
            ->where('afiliado_id', '=', $request->afiliado_id)
            ->whereNull('alta_baja_afiliado_sss.deleted_at');

        $abasssrecive = AltaBajaAfiliadoSSSRecive::leftJoin('movimiento', 'movimiento.id', '=', 'alta_baja_afiliado_sss_recive.movimiento_id')
            ->leftJoin('users', 'users.id', '=', 'movimiento.created_by')
            ->select(
                'alta_baja_afiliado_sss_recive.id',
                DB::raw("(CASE 
                    WHEN tipo = 'alta' THEN 'Alta Aceptado SSS'
                    WHEN tipo = 'baja' THEN 'Baja Aceptado SSS'
                    WHEN tipo = 'modificacion' THEN 'Modificacion Aceptado SSS' END) as tipo"),
                'motivo',
                'fecha',
                "alta_baja_afiliado_sss_recive.status",
                'users.name as created_by'
            )
            ->where('afiliado_id', '=', $request->afiliado_id)
            ->whereNull('alta_baja_afiliado_sss_recive.deleted_at');

        /*
        $modificaciones = AfiliadoMovimiento::leftJoin('movimiento', 'movimiento.id', '=', 'afiliado_movimiento.movimiento_id')
            ->leftJoin('users', 'users.id', '=', 'movimiento.created_by')
            ->select(
                'afiliado_movimiento.id',
                DB::raw("'Modificacion Sistema' as tipo"),
                DB::raw("'' as motivo"),
                'movimiento.updated_at as fecha',
                'movimiento.status',
                'users.name as created_by'
            )
            ->where('tipo','!=','mov-alta-titular')
            ->where('afiliado_id', '=', $request->afiliado_id)
            ->where('created_by', '!=', 9)
            ->whereNull('afiliado_movimiento.deleted_at');
        */

        $aceptadosRechazados = FileSSSDetalleAceptadoRechazado::where('cuil', '=', $afiliado->cuil)
            ->where('cuil_titular', '=', $afiliado->cuil_titular)
            ->where('codigo_error', '=', '0')
            ->select(
                "id",
                DB::raw("'Confirmacion SSS' as tipo"),
                DB::raw("'' as motivo"),
                'fecha_cierre_prestacion as fecha',
                'status',
                DB::raw("'' as created_by"),
            );

        $items = $abas->union($abasss);
        $items = $items->union($abasssrecive);
        //$items = $items->union($modificaciones);
        $items = $items->union($aceptadosRechazados);
        $items = $items->orderBy('fecha', 'desc')->orderBy('tipo', 'desc')->get();


        $afiliado = Afiliado::select('id', 'filial_code', 'apellido_nombre', 'cuil')->find($request->afiliado_id);

        $viewData = [
            'items' => $items,
            'afiliado' => $afiliado
        ];

        return view('App.Afiliado.historial', ['viewData' => $viewData]);
    }

    public function exportacionExcelController()
    {

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', -1);

        $altaSistema = Afiliado::leftJoin('alta_baja_afiliado_sistema', 'alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id')
            ->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id')
            ->select(DB::raw('MAX(fecha) as fecha_alta'), 'afiliado_id')
            ->where('tipo', '=', 'alta')
            ->where('status', '=', 'aprobado')
            ->where('anulado', '=', false)
            ->groupBy('afiliado_id');

        $altaSSS = Afiliado::leftJoin('alta_baja_afiliado_sistema', 'alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id')
            ->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id')
            ->select(DB::raw('MAX(fecha) as fechaaltasss'), 'afiliado_id')
            ->where('tipo', '=', 'alta')
            ->where('status', '=', 'aprobado')
            ->where('anulado', '=', false)
            ->groupBy('afiliado_id');

        $certificadoEstudio = Afiliado::leftJoin('certificado_estudio', 'certificado_estudio.afiliado_id', '=', 'afiliado.id')
            ->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id')
            ->leftJoin('movimiento', 'movimiento.id', '=', 'certificado_estudio.movimiento_id')
            ->select(DB::raw('MAX(fecha_vencimiento) as fe_est'), 'afiliado_id')
            ->where('movimiento.status', '=', 'aprobado')
            ->groupBy('afiliado_id');

        $rows = Afiliado::joinSub($altaSistema, 'alta_baja_afiliado_sistema', function ($join) {
            $join->on('alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id');
        })
            ->joinSub($altaSSS, 'alta_baja_afiliado_sss', function ($join) {
                $join->on('alta_baja_afiliado_sss.afiliado_id', '=', 'afiliado.id');
            })
            ->leftJoinSub($certificadoEstudio, 'certificado_estudio', function ($join) {
                $join->on('certificado_estudio.afiliado_id', '=', 'afiliado.id');
            })
            ->select(
                'afiliado.cuit_empleador',
                'cuil_titular',
                'tipo_parentesco_code',
                'cuil',
                'tipo_documento_code',
                'numero_documento',
                'apellido_nombre',
                'tipo_sexo_code',
                'estado_civil_code',
                'fecha_nacimiento',
                'nacionalidad_code',
                'calle',
                'numero_puerta',
                'piso',
                'departamento',
                //'localidad',
                'codigo_postal.localidad',
                'codigo_postal',
                'provincia_code',
                'tipo_domicilio_code',
                'telefono',
                'tipo_situacion_code',
                'tipo_incapacidad_code',
                'tipo_beneficiario_code',
                'fecha_alta',
                'fechaaltasss',
                'filial_code',
                'grupo_code',
                'prejubilado',
                'certificado_estudio.fe_est',
                DB::raw("'' as observaf"),
                DB::raw("'' as motivo"),
                DB::raw("TIMESTAMPDIFF(YEAR, DATE(fecha_nacimiento), current_date) AS edad"),
                'sub_grupo_code',
                'telefono_celular',
                'correo',
                DB::raw("'' as motivo1"),
                DB::raw("'' as motivo2"),
                DB::raw("'125301' as codigo"),
            )
            ->get()
            ->toArray();

        array_unshift($rows, [
            'cuit',
            'cuil_tit',
            'cod_parent',
            'cuil',
            'tipo_doc',
            'nro_doc',
            'ape_nom',
            'sexo',
            'est_civ',
            'fecha_nam',
            'nacional',
            'calle',
            'nro_puerta',
            'piso',
            'departam',
            'localidad',
            'cod_pos',
            'cod_prov',
            'tipo_dom',
            'telefono',
            'situacion',
            'incapac',
            'tipo_ben_t',
            'fecha_alta',
            'fechaaltasss',
            'id_filial',
            'id_grupo',
            'prejubilado',
            'fe_est',
            'observaf',
            'motivo',
            'edad',
            'id_subgrupo',
            'celular',
            'correo',
            'motivo1',
            'motivo2',
            'codigo',
        ]);

        $export = new InvoicesExport($rows);

        return \Excel::download($export, 'osafil.xlsx');
    }

    function afiliadoNovedadesSSS($afiliado_id)
    {

        $afiliado = Afiliado::select('id', 'filial_code', 'cuil', 'cuil_titular')->find($afiliado_id);

        $items = FileSSS::leftJoin('file_sss_detalle', 'file_sss_detalle.file_id', '=', 'file_sss.id')
            ->select('file_sss.fecha', 'file_sss.name', 'file_sss.id as file_sss_id')
            ->where('file_sss_detalle.cuil', '=', $afiliado->cuil)
            ->where('file_sss_detalle.cuil_titular', '=', $afiliado->cuil_titular)
            ->groupBy('file_sss_id')
            ->get();

        $viewData = [
            'action' => 'afiliado-sss-file',
            'file_sss' => $items,
            'afiliado' => $afiliado,
        ];
        return view('App.FileSSS.index-afiliado', ['viewData' => $viewData]);
    }

    function afiliadoNovedadesSSSDetalle($afiliado_id, $file_sss_id)
    {

        $afiliado = Afiliado::select('id', 'filial_code', 'cuil_titular', 'cuil')
            ->find($afiliado_id);

        $items = FileSSSDetalle::where('file_id', '=', $file_sss_id)
            ->where('cuil_titular', '=', $afiliado->cuil_titular)
            ->where('cuil', '=', $afiliado->cuil)
            ->paginate(5);

        $file = FileSSS::find($file_sss_id);
        $movimiento = FileSSSMovimiento::all();

        $viewData = [
            'items' => $items,
            'file' => $file,
            'movimiento' => $movimiento,
            'afiliado' => $afiliado,
        ];

        return view('App.FileSSS.detalle-afiliado', ['viewData' => $viewData]);
    }

    public function modificar(Request $request, $afiliado_id)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        $entidad_id = Afiliado::select('entidad_id')->find($afiliado_id)['entidad_id'];

        $entidad = Entidad::find($entidad_id);

        $entidad->numero_expediente = $request->numero_expediente;
        $entidad->save();

        $messageBag->add('success', 'Numero de expediente modificado con exito.');

        // Continuar con los formularios que quedaron en pausa
        HelperContinuarMovimiento::continuarReintegro($afiliado_id);
        HelperContinuarMovimiento::continuarFacturaHospital($entidad_id);

        return redirect()->route('afiliado.show', ['afiliado_id' => $afiliado_id]);
    }

    public function deleteArchivo($afiliado_id, $archivo_id)
    {

        // Create a new MessageBag instance flashed to the session.
        $messageBag = session()->get('messageBag') ?? new MessageBag;
        request()->session()->flash('messageBag', $messageBag);

        Archivo::where('id', '=', $archivo_id)
            ->where('item_table', '=', 'afiliado')
            ->where('item_id', '=', $afiliado_id)
            ->first()
            ->delete();
        $messageBag->add('warning', 'Archivo eliminado con exito.');

        return back();
    }

    public function updateLocalidadView()
    {

        $faltantes = Afiliado::select(
            'id',
            'cuil',
            'apellido_nombre',
            'localidad',
            'codigo_postal'
        )
            ->where('activo', '=', true)
            ->where('localidad_id', '=', null)
            //->where('tipo_parentesco_code', '=', '00')
            ->count();

        $afiliados = Afiliado::select(
            'afiliado.id',
            'cuil',
            'apellido_nombre',
            'localidad',
            'codigo_postal',
            'provincia_code'
        )
            ->where('activo', '=', true)
            ->where('localidad_id', '=', null)
            //->where('tipo_parentesco_code', '=', '00')
            ->orderBy('afiliado.localidad')
            ->take(10)
            ->get();

        foreach ($afiliados as $afiliado) {
            $codigoPostal = \App\Models\CodigoPostal::where('codigo', '=', $afiliado['codigo_postal'])->get();
            $afiliado['localidades'] = $codigoPostal;
        }

        $localidades = \App\Models\CodigoPostal::select('id', 'codigo', 'localidad', 'provincia_codigo', 'provincia')
            ->where('provincia_codigo', '!=', null)
            ->orderBy('codigo')
            ->get()
            ->groupBy('codigo');

        //dd($localidades);

        $viewData = [
            'afiliados' => $afiliados,
            'faltantes' => $faltantes,
            'localidades' => $localidades,
            'provincias' => \App\Models\Provincia::select('codigo', 'descripcion')->limit(24)->get()
        ];

        return view('App.Afiliado.update-localidad', ['viewData' => $viewData]);
    }

    public function updateLocalidadStore(Request $request)
    {


        if ($request->afiliadoId) {
            for ($i = 0; $i < count($request->afiliadoId); $i++) {
                $afiliadoId = $request->afiliadoId[$i];
                $localidadId = $request->localidadId[$i];

                $afiliado = Afiliado::find($afiliadoId);

                $afiliado->codigo_postal = $request->codigoPostal[$i];
                $afiliado->provincia_code = $request->provincia[$i];

                $afiliado->save();

                if (!is_numeric($localidadId)) {
                    $provincia = \App\Models\Provincia::where('codigo', '=', $request->provincia[$i])->first();
                    $newLocalidad = new \App\Models\CodigoPostal();
                    $newLocalidad->codigo = $request->codigoPostal[$i];
                    $newLocalidad->localidad = $localidadId;
                    $newLocalidad->provincia = $provincia->descripcion;
                    $newLocalidad->provincia_codigo = $request->provincia[$i];
                    $newLocalidad->distrito = '';
                    $newLocalidad->save();
                    $localidadId = $newLocalidad->id;
                }

                $afiliado->localidad_id = $localidadId;
                $afiliado->save();

                $integrantes = Afiliado::where('cuil_titular', '=', $afiliado->cuil)
                    ->where('tipo_parentesco_code', '!=', '00')
                    ->get();

                foreach ($integrantes as $integrante) {
                    $integrante->codigo_postal = $request->codigoPostal[$i];
                    $integrante->provincia_code = $request->provincia[$i];
                    $integrante->localidad_id = $localidadId;
                    $integrante->save();
                }
            }
        }


        return redirect()->route('update-localidad.index');
    }

    /*
    public function codigoPostalImport() {

        if (!\App\Models\CodigoPostal::first()) {

            ini_set('memory_limit', '-1');
            ini_set('max_execution_time', 0);

            $array = array_map(function ($v) {
                return str_getcsv($v, ',');
            }, file(storage_path('data/localidades.csv')));

            array_shift($array);

            foreach ($array as $value) {

                // TO NOT LOOSE SPECIAL CHARACTER
                foreach ($value as $key => $valueAux) {
                    $value[$key] = utf8_encode($value[$key]);
                }

                $item = new \App\Models\CodigoPostal();

                switch ($value[3]) {
                    
                    case "CIUDAD AUTÓNOMA DE BUENOS AIRES": $item->provincia_codigo = '01'; break;
                    case "BUENOS AIRES": $item->provincia_codigo = '02'; break;
                    case "CATAMARCA": $item->provincia_codigo = '03'; break;
                    case "CÓRDOBA": $item->provincia_codigo = '04'; break;
                    case "CORRIENTES": $item->provincia_codigo = '05'; break;
                    case "ENTRE RÍOS": $item->provincia_codigo = '06'; break;
                    case "JUJUY": $item->provincia_codigo = '07'; break;
                    case "LA RIOJA": $item->provincia_codigo = '08'; break;
                    case "MENDOZA": $item->provincia_codigo = '09'; break;
                    case "SALTA": $item->provincia_codigo = '10'; break;
                    case "SAN JUAN": $item->provincia_codigo = '11'; break;
                    case "SAN LUIS": $item->provincia_codigo = '12'; break;
                    case "SANTA FE": $item->provincia_codigo = '13'; break;
                    case "SANTIAGO DEL ESTERO": $item->provincia_codigo = '14'; break;
                    case "TUCUMÁN": $item->provincia_codigo = '15'; break;
                    case "CHACO": $item->provincia_codigo = '16'; break;
                    case "CHUBUT": $item->provincia_codigo = '17'; break;
                    case "FORMOSA": $item->provincia_codigo = '18'; break;
                    case "LA PAMPA": $item->provincia_codigo = '19'; break;
                    case "MISIONES": $item->provincia_codigo = '20'; break;
                    case "NEUQUÉN": $item->provincia_codigo = '21'; break;
                    case "RÍO NEGRO": $item->provincia_codigo = '22'; break;
                    case "SANTA CRUZ": $item->provincia_codigo = '23'; break;
                    case "TIERRA DEL FUEGO": $item->provincia_codigo = '24'; break;
                    default: $item->provincia_codigo = null; break;
                }

                $item->codigo = $value[0];
                $item->localidad = $value[1];
                $item->distrito = $value[2];
                $item->provincia = $value[3];
                $item->save();
            }
        }
        return 200;
    }
    */

    public function codigoPostalImport()
    {

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', -1);

        $afiliados = Afiliado::where('localidad_id', '=', null)->get();

        foreach ($afiliados as $afiliado) {

            $localidad = \App\Models\CodigoPostal::where('codigo', '=', $afiliado['codigo_postal'])
                ->where('localidad', '=', $afiliado['localidad'])
                ->first();

            if ($localidad) {
                $afiliado->localidad_id = $localidad->id;
                $afiliado->save();
            }
        }

        return 200;
    }

    public function codigoPostalImport2()
    {

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        $array = array_map(function ($v) {
            return str_getcsv($v, ',');
        }, file(storage_path('data/localidades2.csv')));

        array_shift($array);

        foreach ($array as $value) {

            // TO NOT LOOSE SPECIAL CHARACTER
            foreach ($value as $key => $valueAux) {
                $value[$key] = utf8_encode($value[$key]);
            }

            if ($value[0] > 1001 && $value[0] < 1500) {
                $item = new \App\Models\CodigoPostal();
                $item->codigo = $value[0];
                $item->distrito = '';
                $item->provincia = 'CIUDAD AUTÓNOMA DE BUENOS AIRES';
                $item->provincia_codigo = '01';
                if (str_contains($value[2], 'CABA - ')) {
                    $item->localidad = substr($value[2], 7, strlen($value[2]));
                } else {
                    $item->localidad = $value[2];
                }
                $item->save();
            }
        }

        return 200;
    }

    public function updateLocalidadAgregar(Request $request)
    {

        $item = new \App\Models\CodigoPostal;

        $item->provincia_codigo = $request->provincia_code;
        $item->localidad = $request->localidad;
        $item->codigo = $request->codigoPostal;
        $item->distrito = '';
        $item->save();

        return redirect()->route('update-localidad.index');
    }
}
