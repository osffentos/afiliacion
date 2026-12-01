<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Support\MessageBag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;

use App\Exports\InvoicesExport;
use App\Exports\Piramide\ExcelPiramide;

use App\Models\Afiliado;
use App\Models\Provincia;

use App\Helpers\HelperAfiliado;
use App\Helpers\HelperPiramide;
use App\Models\CodigoPostal;
use App\Models\Filial;
use App\Models\User;

class PadronController extends Controller
{

    public function panel(Request $request)
    {

        try {

            //dd($request->all());

            // Create a new MessageBag instance flashed to the session.
            $messageBag = session()->get('messageBag') ?? new MessageBag;
            request()->session()->flash('messageBag', $messageBag);

            ini_set('memory_limit', '-1');
            ini_set('max_execution_time', -1);

            $user = Auth::user();
            if ($user->name == 'afiaportes') $user->role = 10;

            $items = [];
            $total = false;

            $padronScis = $this->padronScis();
            $padronScisCount = $padronScis->get()->count();


            $padronActivoCount = Afiliado::where('activo', '=', true);
            if (Auth::user()->role == 20) {
                $padronActivoCount->where('afiliado.filial_code', '=', Auth::user()->filial);
            }
            $padronActivoCount = $padronActivoCount->count();


            $padronInactivoCount = Afiliado::where('activo', '=', false);
            if (Auth::user()->role == 20) {
                $padronInactivoCount->where('afiliado.filial_code', '=', Auth::user()->filial);
            }
            $padronInactivoCount = $padronInactivoCount->count();


            $padronCount = Afiliado::query();
            if (Auth::user()->role == 20) {
                $padronCount->where('afiliado.filial_code', '=', Auth::user()->filial);
            }
            $padronCount = $padronCount->count();

            if (count($request->all()) > 0) {

                if ($request->submit == 'exportar_padron_scis') {

                    $items = $padronScis->get()->toArray();
                    if (isset($items[0])) {

                        $columns = array_keys($items[0]);
                        array_unshift($items, $columns);

                        $callback = function () use ($items, $columns) {
                            $file = fopen('php://output', 'w');

                            foreach ($items as $item) {
                                $line = implode(';', $item);
                                fwrite($file, $line . PHP_EOL);
                                //fputcsv($file,$item,';','');
                            }

                            fclose($file);
                        };

                        return response()->streamDownload($callback, 'padron_scis.csv');
                    } else {
                        $messageBag->add('warning', 'SIN REGISTROS!');
                    }
                } else {

                    $query = Afiliado::query();

                    // Reglas de delegaciones

                    if (Auth::user()->role == '20') {
                        $query = $query->where('afiliado.filial_code', '=', Auth::user()->filial);
                    }
                    if (Auth::user()->filial == '02') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                            $queryAdentro->orWhere('afiliado.grupo_code', '=', 'S');
                        });
                    }
                    if (Auth::user()->filial == '25') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                            $queryAdentro->orWhere('afiliado.grupo_code', '=', '02');
                            $queryAdentro->orWhere('afiliado.grupo_code', '=', 'S');
                        });
                    }
                    if (Auth::user()->filial == '09') {
                        $query = $query->where(function ($queryAdentro) {
                            //$queryAdentro->where('afiliado.grupo_code', '=', 'S');
                            $queryAdentro->where('afiliado.grupo_code', '=', 'D');
                        });
                    }
                    if (Auth::user()->filial == '15') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                        });
                    }
                    if (Auth::user()->filial == '30') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                            $queryAdentro->orWhere('afiliado.grupo_code', '=', 'S');
                        });
                    }
                    if (Auth::user()->filial == '25') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                            $queryAdentro->orWhere('afiliado.grupo_code', '=', '02');
                            $queryAdentro->orWhere('afiliado.grupo_code', '=', 'S');
                        });
                    }
                    if (Auth::user()->filial == '05') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                            $queryAdentro->orWhere('afiliado.grupo_code', '=', 'S');
                        });
                    }
                    if (Auth::user()->filial == '07') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                        });
                    }
                    if (Auth::user()->filial == '12') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                            $queryAdentro->orWhere('afiliado.grupo_code', '=', 'S');
                        });
                    }
                    if (Auth::user()->filial == '27') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                            $queryAdentro->orWhere('afiliado.grupo_code', '=', 'S');
                        });
                    }
                    if (Auth::user()->filial == '20') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                        });
                    }
                    if (Auth::user()->filial == '29') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                            $queryAdentro->orWhere('afiliado.grupo_code', '=', 'S');
                        });
                    }
                    if (Auth::user()->filial == '14') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                        });
                    }
                    if (Auth::user()->filial == '18') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                        });
                    }
                    if (Auth::user()->filial == '04') {
                        $query = $query->where(function ($queryAdentro) {
                            $queryAdentro->where('afiliado.grupo_code', '=', '01');
                            $queryAdentro->orWhere('afiliado.grupo_code', '=', 'S');
                        });
                    }

                    if ($request->solo_titular) {
                        $query = $query->when($request->solo_titular, function ($query) {
                            $query->where('afiliado.activo', true)
                                ->where('afiliado.tipo_parentesco_code', '00')
                                ->whereNotExists(function ($q) {
                                    $q->select(DB::raw(1))
                                        ->from('afiliado as a2')
                                        ->whereColumn('a2.cuil_titular', 'afiliado.cuil')
                                        ->where('a2.tipo_parentesco_code', '!=', '00')
                                        ->where('a2.activo', true);
                                });
                        });
                    }

                    if ($request->cuit_empleador) {
                        $query = $query->where('afiliado.cuit_empleador', '=', $request->cuit_empleador);
                    }

                    if ($request->status == 'activo') {
                        $query = $query->where('afiliado.activo', '=', true);
                    }

                    if ($request->status == 'inactivo') {
                        $query = $query->where('afiliado.activo', '=', false);
                    }

                    if ($request->certificado_discapacidad_status || $request->certificado_discapacidad_date) {
                        $query = HelperAfiliado::queryCertificadoDiscapacidad($query, $request->certificado_discapacidad_status, $request->certificado_discapacidad_date);
                    }

                    if ($request->certificado_estudio_status) {
                        $query = HelperAfiliado::queryLastCertificadoEstudio($query, $request->certificado_estudio_status);
                    }

                    if ($request->cumplenEdad && $request->cumplenHasta) {
                        $cumplenHasta = new \DateTime($request->cumplenHasta);
                        $query = $query
                            ->where(DB::raw('TIMESTAMPDIFF(YEAR, afiliado.fecha_nacimiento, \'' . $cumplenHasta->modify('-1 day')->format('Y-m-d') . '\')'), '=', $request->cumplenEdad);
                        //->whereMonth('afiliado.fecha_nacimiento','<=',$cumplenHasta->format('m'));
                    }

                    if ($request->edad_mayor) {
                        $query = $query->where(DB::raw('TIMESTAMPDIFF(YEAR, afiliado.fecha_nacimiento, CURDATE())'), '>=', $request->edad_mayor);
                    }

                    if ($request->edad_menor) {
                        $query = $query->where(DB::raw('TIMESTAMPDIFF(YEAR, afiliado.fecha_nacimiento, CURDATE())'), '<', $request->edad_menor);
                    }

                    if ($request->apellido_nombre) {
                        $query = $query
                            ->where(function ($query) use ($request) {
                                $query->where('afiliado.apellido_nombre', 'LIKE', '%' . $request->apellido_nombre . '%');
                                $query->orWhere('titular.apellido_nombre', 'LIKE', '%' . $request->apellido_nombre . '%');
                            });
                    }

                    if ($request->cuil) {
                        $query = $query
                            ->where(function ($query) use ($request) {
                                $query->where('afiliado.cuil', '=', $request->cuil);
                                $query->orWhere('afiliado.cuil_titular', '=', $request->cuil);
                            });
                    }

                    if ($request->nacionalidad) $query = $query->where('afiliado.nacionalidad_code', '=', $request->nacionalidad);

                    if ($request->tipo_incapacidad) $query = $this->filter($request->tipo_incapacidad, 'tipo_incapacidad', $query);
                    if ($request->grupo) $query = $this->filter($request->grupo, 'grupo', $query);
                    if ($request->tipo_parentesco) $query = $this->filter($request->tipo_parentesco, 'tipo_parentesco', $query);
                    if ($request->filial) $query = $this->filter($request->filial, 'filial', $query);
                    if ($request->estado_civil) $query = $this->filter($request->estado_civil, 'estado_civil', $query);
                    if ($request->tipo_domicilio) $query = $this->filter($request->tipo_domicilio, 'tipo_domicilio', $query);
                    //dd($request->localidad);
                    //if ($request->localidad) $query = $this->filter($request->localidad, 'localidad', $query);
                    if ($request->provincia) $query = $this->filter($request->provincia, 'provincia', $query);
                    if ($request->tipo_situacion) $query = $this->filter($request->tipo_situacion, 'tipo_situacion', $query);
                    if ($request->tipo_beneficiario) $query = $this->filter($request->tipo_beneficiario, 'tipo_beneficiario', $query);
                    if ($request->tipo_documento) $query = $this->filter($request->tipo_documento, 'tipo_documento', $query);
                    if ($request->tipo_sexo) $query = $this->filter($request->tipo_sexo, 'tipo_sexo', $query);

                    // FILTER LOCALIDAD
                    //dd($request->localidad);
                    if ($request->localidad) {
                        $query = $query->where(function ($q) use ($request) {

                            foreach ($request->localidad as $key => $localidad) {

                                if ($key == 0) {
                                    $q->where('afiliado.localidad_id', $localidad);
                                } else {
                                    $q->orWhere('afiliado.localidad_id', $localidad);
                                }
                            }
                        });
                        //$query = $query->where('afiliado.localidad_id', '=', $request->localidad);
                    }

                    if ($request->fecha_desde && $request->fecha_hasta) {
                        switch ($request->fecha_abm) {
                            case 'alta':
                                $query = $query->where('afiliado.alta', '>=', $request->fecha_desde);
                                $query = $query->where('afiliado.alta', '<=', $request->fecha_hasta);
                                break;
                            case 'baja':
                                $query = $query->where('afiliado.baja', '>=', $request->fecha_desde);
                                $query = $query->where('afiliado.baja', '<=', $request->fecha_hasta);
                                break;
                            case 'modificacion':
                                $query = $query->where('afiliado.modificacion', '>=', $request->fecha_desde);
                                $query = $query->where('afiliado.modificacion', '<=', $request->fecha_hasta);
                                break;
                            default:
                                break;
                        }
                    }

                    foreach (['alta_baja_afiliado_sistema', 'alta_baja_afiliado_sss', 'alta_baja_afiliado_sss_recive'] as $key => $table) {
                        foreach (['alta', 'baja', 'modificacion'] as $key => $abm) {
                            foreach (['desde', 'hasta'] as $key => $fecha) {
                                $input = $fecha . '_' . $abm . '-' . $table;
                                if ($request->input($input)) {
                                    $query = $query->leftJoin($table . ' as ' . $input, function ($query) use ($table, $abm, $fecha, $input) {
                                        $query->on($input . '.afiliado_id', '=', 'afiliado.id');
                                        $query->where($input . '.anulado', '=', FALSE);
                                        $query->where($input . '.status', '=', 'aprobado');
                                        $query->where($input . '.tipo', '=', $abm);
                                        $query->where($input . '.deleted_at', '=', null);
                                        $query->select(DB::raw('MAX(' . $input . '.fecha) as fecha'));
                                    });
                                    if ($fecha == 'desde') {
                                        $query = $query->where($input . '.fecha', '>=', $request->input($input));
                                    }
                                    if ($fecha == 'hasta') {
                                        $query = $query->where($input . '.fecha', '<=', $request->input($input));
                                    }
                                }
                            }
                        }
                    }

                    if ($request->certificado_estudio_status) {
                        $query = HelperAfiliado::queryLastCertificadoEstudio($query, $request->certificado_estudio_status);
                    }

                    $query = $query->orderBy('afiliado.cuil_titular', 'asc');
                    $query = $query->orderBy('afiliado.tipo_parentesco_code', 'asc');

                    if ($request->fecha_desde && $request->fecha_hasta) {
                        switch ($request->fecha_abm) {
                            case 'alta':
                                //$query = $query->orderBy('afiliado.alta');
                                break;
                            case 'baja':
                                //$query = $query->orderBy('afiliado.baja');
                                break;
                            case 'modificacion':
                                //$query = $query->orderBy('afiliado.modificacion');
                                break;
                            default:
                                break;
                        }

                        $query = $query
                            ->leftJoin('tipo_parentesco', 'tipo_parentesco.codigo', 'afiliado.tipo_parentesco_code')
                            ->leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
                            ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
                            ->leftJoin('provincia', 'provincia.codigo', '=', 'afiliado.provincia_code')
                            ->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id');

                        $query = $query->addSelect(
                            'afiliado.id as afiliado_id',
                            'afiliado.cuil_titular as cuil',
                            'afiliado.tipo_parentesco_code as parentesco_codigo',
                            'tipo_parentesco.descripcion as tipo_parentesco_descripcion',
                            'afiliado.numero_documento',
                            'afiliado.apellido_nombre as apellido_nombre_afiliado',
                            DB::raw('DATE_FORMAT(afiliado.fecha_nacimiento, "%d/%m/%Y") as fecha_nacimiento'),
                            'afiliado.tipo_incapacidad_code as incapacidad',
                            //'afiliado.localidad',
                            'codigo_postal.localidad',
                            'provincia.descripcion as provincia',
                            'filial.descripcion as filial',
                            'grupo.descripcion as grupo',
                            DB::raw('DATE_FORMAT(afiliado.alta, "%d/%m/%Y") as fecha_alta')
                        );

                        switch ($request->fecha_abm) {
                            case 'baja':
                                $query = $query->addSelect(DB::raw('DATE_FORMAT(afiliado.baja, "%d/%m/%Y") as fecha_baja'));
                                $query = $query->leftJoin('alta_baja_afiliado_sistema', function ($query) {
                                    $query->on('alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id');
                                    $query->on('alta_baja_afiliado_sistema.fecha', '=', 'afiliado.baja');
                                    $query->where('alta_baja_afiliado_sistema.tipo', '=', 'baja');
                                });
                                $query = $query->addSelect('alta_baja_afiliado_sistema.motivo');
                                $query = $query->groupBy('afiliado.id');
                                break;
                            case 'modificacion':
                                $query = $query->addSelect(DB::raw('DATE_FORMAT(afiliado.modificacion, "%d/%m/%Y") as fecha_modificacion'));
                                $query = $query->leftJoin('alta_baja_afiliado_sistema', function ($query) {
                                    $query->on('alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id');
                                    $query->on('alta_baja_afiliado_sistema.fecha', '=', 'afiliado.modificacion');
                                    $query->where('alta_baja_afiliado_sistema.tipo', '=', 'modificacion');
                                });
                                $query = $query->addSelect('alta_baja_afiliado_sistema.motivo as modificado');
                                $query = $query->groupBy('afiliado.id');
                                break;
                            default:
                                break;
                        }

                        if ($request->submit == 'exportar_totales') {

                            $queryBase = clone $query;

                            $titulares = (clone $queryBase)
                                ->where('afiliado.tipo_parentesco_code', '00')
                                ->count();

                            $familiares = (clone $queryBase)
                                ->where('afiliado.tipo_parentesco_code', '<>', '00')
                                ->count();

                            $total = $titulares + $familiares;

                            $titularesSinGrupo = (clone $queryBase)
                                ->where('afiliado.tipo_parentesco_code', '00')
                                ->whereNotExists(function ($q) {
                                    $q->select(DB::raw(1))
                                        ->from('afiliado as a2')
                                        ->whereColumn('a2.cuil_titular', 'afiliado.cuil')
                                        ->where('a2.tipo_parentesco_code', '<>', '00');
                                })
                                ->count();

                            $titularesConGrupo = (clone $queryBase)
                                ->where('afiliado.tipo_parentesco_code', '00')
                                ->whereExists(function ($q) {
                                    $q->select(DB::raw(1))
                                        ->from('afiliado as a2')
                                        ->whereColumn('a2.cuil_titular', 'afiliado.cuil')
                                        ->where('a2.tipo_parentesco_code', '<>', '00');
                                })
                                ->count();

                            $familiaresConGrupo = (clone $queryBase)
                                ->where('afiliado.tipo_parentesco_code', '<>', '00')
                                ->count();

                            $totalConGrupo = $titularesConGrupo + $familiaresConGrupo;

                            $items = [];

                            if ($request->cuit_empleador) {
                                $items[] = ['CUIT EMPLEADOR: ' . $request->cuit_empleador];
                            }

                            if ($request->filial) {
                                $filiales = 'FILIAL: ';
                                foreach ($request->filial as $key => $value) {
                                    $filial = Filial::where('codigo', $value)->first();

                                    $filiales .= '(' . $value . ') ' . $filial['descripcion'];

                                    if ($key < count($request->filial) - 1) {
                                        $filiales .= ' - ';
                                    }
                                }
                                $items[] = [$filiales];
                            }

                            if (Auth::user()->role == 20) {
                                $filial = Filial::where('codigo', Auth::user()->filial)->first();
                                $items[] = ['FILIAL: ' . $filial['descripcion']];
                            }

                            if ($request->cuit_empleador || ($request->filial && Auth::user()->role != 20)) {
                                $items[] = [];
                            }

                            $items[] = ['TITULARES', 'FAMILIARES', 'TOTAL'];
                            $items[] = [$titulares, $familiares, $total];

                            $items[] = [];

                            $items[] = ['TITULARES SIN GRUPO FAMILIAR','', 'SUBTOTAL'];
                            $items[] = [$titularesSinGrupo, '', $titularesSinGrupo];

                            $items[] = [];

                            $items[] = ['TITULARES CON GRUPO FAMILIAR', 'FAMILIARES', 'SUBTOTAL'];
                            $items[] = [$titularesConGrupo, $familiaresConGrupo, $totalConGrupo];

                            $export = new InvoicesExport($items);

                            dd('asd');

                            return \Excel::download($export, 'padron_totales.xlsx');
                        }

                        if ($request->submit == 'exportar_pdf') {

                            $items = $query->get()->toArray();

                            if (!isset($items[0])) {
                                $messageBag->add('warning', 'SIN REGISTROS!');
                                return redirect('padron');
                            }

                            $tipo = 'archivo';
                            switch ($request->fecha_abm) {
                                case 'alta':
                                    $tipo = 'Altas';
                                    break;
                                case 'baja':
                                    $tipo = 'Bajas';
                                    break;
                                case 'modificacion':
                                    $tipo = 'Modificaciones';
                                    break;
                                default:
                                    break;
                            }

                            return PDF::loadView('App.Padron.pdf', [
                                'items' => $items,
                                'tipo' => $tipo,
                                'total' => $total,
                                'fecha_desde' => $request->fecha_desde,
                                'fecha_hasta' => $request->fecha_hasta
                            ])
                                ->setPaper('a4', 'landscape')
                                ->stream($tipo . '.pdf');
                        }

                        if ($request->submit == 'exportar') {

                            if (Auth::user()->role == 20) {
                                $query = $query->where('afiliado.filial_code', '=', Auth::user()->filial);
                            }

                            $items = $query->get()->toArray();

                            if (!isset($items[0])) {
                                $messageBag->add('warning', 'SIN REGISTROS!');
                                return redirect('padron');
                            }

                            $columns = array_keys($items[0]);
                            array_unshift($items, $columns);

                            $export = new InvoicesExport($items);
                            return \Excel::download($export, 'padron.xlsx');
                        }

                        $items = $query->paginate(50);
                        $total = $items->total();

                        if ($total == 0) {
                            $messageBag->add('warning', 'SIN REGISTROS!');
                            return redirect('padron');
                        }
                    } else {

                        if ($request->submit == 'exportar_totales') {

                            $queryBase = clone $query;

                            $titulares = (clone $queryBase)
                                ->where('afiliado.tipo_parentesco_code', '00')
                                ->count();

                            $familiares = (clone $queryBase)
                                ->where('afiliado.tipo_parentesco_code', '<>', '00')
                                ->count();

                            $total = $titulares + $familiares;

                            $titularesSinGrupo = (clone $queryBase)
                                ->where('afiliado.tipo_parentesco_code', '00')
                                ->whereNotExists(function ($q) {
                                    $q->select(DB::raw(1))
                                        ->from('afiliado as a2')
                                        ->whereColumn('a2.cuil_titular', 'afiliado.cuil')
                                        ->where('a2.tipo_parentesco_code', '<>', '00');
                                })
                                ->count();

                            $titularesConGrupo = (clone $queryBase)
                                ->where('afiliado.tipo_parentesco_code', '00')
                                ->whereExists(function ($q) {
                                    $q->select(DB::raw(1))
                                        ->from('afiliado as a2')
                                        ->whereColumn('a2.cuil_titular', 'afiliado.cuil')
                                        ->where('a2.tipo_parentesco_code', '<>', '00');
                                })
                                ->count();

                            $familiaresConGrupo = (clone $queryBase)
                                ->where('afiliado.tipo_parentesco_code', '<>', '00')
                                ->count();

                            $totalConGrupo = $titularesConGrupo + $familiaresConGrupo;

                            $items = [];

                            if ($request->cuit_empleador) {
                                $items[] = ['CUIT EMPLEADOR: ' . $request->cuit_empleador];
                            }

                            if ($request->filial) {
                                $filiales = 'FILIAL: ';

                                foreach ($request->filial as $key => $value) {
                                    $filial = Filial::where('codigo', $value)->first();

                                    $filiales .= '(' . $value . ') ' . $filial['descripcion'];

                                    if ($key < count($request->filial) - 1) {
                                        $filiales .= ' - ';
                                    }
                                }
                                $items[] = [$filiales];
                            }

                            if (Auth::user()->role == 20) {
                                $filial = Filial::where('codigo', Auth::user()->filial)->first();
                                $items[] = ['FILIAL: ' . $filial['descripcion']];
                            }

                            if ($request->cuit_empleador || ($request->filial && Auth::user()->role != 20)) {
                                $items[] = [];
                            }


                            $items[] = ['TITULARES', 'FAMILIARES', 'TOTAL'];
                            $items[] = [$titulares, $familiares, $total];

                            $items[] = [];

                            $items[] = ['TITULARES SIN GRUPO FAMILIAR','', 'SUBTOTAL'];
                            $items[] = [$titularesSinGrupo, '', $titularesSinGrupo];

                            $items[] = [];

                            $items[] = ['TITULARES CON GRUPO FAMILIAR', 'FAMILIARES', 'SUBTOTAL'];
                            $items[] = [$titularesConGrupo, $familiaresConGrupo, $totalConGrupo];

                            $export = new InvoicesExport($items);

                            return \Excel::download($export, 'padron_totales.xlsx');
                        }

                        if ($request->submit == 'exportar') {

                            $query = $query
                                ->leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
                                ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
                                ->leftJoin('afiliado as titular', function ($query) {
                                    $query->on('titular.cuil', '=', 'afiliado.cuil_titular');
                                    $query->on('titular.cuil_titular', '=', 'afiliado.cuil_titular');
                                })
                                ->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id');

                            $query = $query->addSelect(
                                'filial.descripcion as Filial',
                                'grupo.descripcion as Grupo',
                                'afiliado.cuit_empleador as CUIT',
                                'afiliado.cuil_titular as Cuil Titular',
                                'afiliado.tipo_parentesco_code as Parentesco Codigo',
                                'titular.apellido_nombre as Apellido Nombre Titular',
                                'afiliado.cuil as Cuil Afiliado',                                
                                'afiliado.numero_documento as Numero Documento',
                                'afiliado.apellido_nombre as Apellido Nombre Afiliado',
                                'codigo_postal.localidad as Localidad',
                                'codigo_postal.provincia as Provincia',
                                'afiliado.tipo_incapacidad_code as Incapacidad',                                
                                DB::raw('DATE_FORMAT(afiliado.alta, "%d/%m/%Y") as `Fecha Alta`'),
                                DB::raw('CASE WHEN afiliado.baja < afiliado.alta THEN "" ELSE DATE_FORMAT(afiliado.baja, "%d/%m/%Y") END as `Fecha Baja`'),
                                DB::raw('DATE_FORMAT(afiliado.fecha_nacimiento, "%d/%m/%Y") as `Fecha Nacimiento`'),
                                DB::raw('TIMESTAMPDIFF(YEAR, afiliado.fecha_nacimiento, CURDATE()) AS Edad'),
                                'afiliado.telefono_celular as Tel. Celular',
                                'afiliado.correo as Email'
                            );

                            $items = $query->get()->toArray();

                            if (!isset($items[0])) {
                                $messageBag->add('warning', 'SIN REGISTROS!');
                                return redirect('padron');
                            }

                            $columns = array_keys($items[0]);
                            array_unshift($items, $columns);

                            $export = new InvoicesExport($items);
                            return \Excel::download($export, 'padron.xlsx');
                        } else {

                            $query = $query
                                ->leftJoin('filial', 'filial.codigo', '=', 'afiliado.filial_code')
                                ->leftJoin('grupo', 'grupo.codigo', '=', 'afiliado.grupo_code')
                                ->leftJoin('afiliado as titular', function ($query) {
                                    $query->on('titular.cuil', '=', 'afiliado.cuil_titular');
                                    $query->on('titular.cuil_titular', '=', 'afiliado.cuil_titular');
                                })
                                ->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id');

                            $query = $query->addSelect(
                                'afiliado.id as afiliado_id',
                                'titular.id as titular_id',
                                'filial.descripcion as filial',
                                'grupo.descripcion as grupo',
                                'afiliado.cuil as cuil_afiliado',
                                'afiliado.numero_documento',
                                'afiliado.tipo_incapacidad_code as incapacidad',
                                'afiliado.apellido_nombre as apellido_nombre_afiliado',
                                'afiliado.cuil_titular',
                                //'afiliado.localidad',
                                'codigo_postal.localidad',
                                'titular.apellido_nombre as apellido_nombre_titular',
                                'afiliado.tipo_parentesco_code as parentesco_codigo',
                                DB::raw('DATE_FORMAT(afiliado.alta, "%d/%m/%Y") as fecha_alta'),
                                DB::raw('DATE_FORMAT(afiliado.baja, "%d/%m/%Y") as fecha_baja'),
                                DB::raw('DATE_FORMAT(afiliado.fecha_nacimiento, "%d/%m/%Y") as fecha_nacimiento'),
                                DB::raw('TIMESTAMPDIFF(YEAR, afiliado.fecha_nacimiento, CURDATE()) AS edad')
                            );

                            //$query = $query->orderBy('afiliado.filial_code', 'asc');
                            //$query = $query->orderBy('afiliado.fecha_nacimiento', 'desc');

                            //dd($query->toSql());

                            $items = $query->paginate(50);
                            $total = $items->total();


                            if ($total == 0) {
                                $messageBag->add('warning', 'SIN REGISTROS!');
                                return redirect('padron');
                            }
                        }
                    }
                }
            }

            /*
            $localidades = \App\Models\CodigoPostal::select(
                'localidad as descripcion',
                'localidad as codigo',
                'provincia_codigo'
            )
                ->distinct()
                ->orderBy('localidad')
                ->get()
                ->toArray();
            */

            if (Auth::user()->role == 20) {
                $localidades = Afiliado::leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id')
                    ->select(
                        // esto es para estandarizar front
                        'codigo_postal.localidad as descripcion',
                        'codigo_postal.id as codigo',
                        'provincia_codigo',
                        // esto es para estandarizar front
                        // esto no sirve pero lo mando igual
                        //'codigo_postal.id',
                        //'codigo_postal.id_filial'
                    )
                    ->whereNotNull('afiliado.localidad_id')
                    ->where('afiliado.filial_code', '=', Auth::user()->filial)
                    ->whereNotNull('afiliado.localidad_id')
                    ->distinct('afiliado.localidad_id')
                    ->get();
            } else {
                $localidades = Afiliado::leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id')
                    ->select(
                        // esto es para estandarizar front
                        'codigo_postal.localidad as descripcion',
                        'codigo_postal.id as codigo',
                        'codigo_postal.id',
                        // esto es para estandarizar front
                        // esto no sirve pero lo mando igual
                        //'codigo_postal.provincia',
                        //'codigo_postal.id_filial'
                    )
                    ->whereNotNull('afiliado.localidad_id')
                    //->where('afiliado.filial_code', '=', Auth::user()->filial)
                    ->whereNotNull('afiliado.localidad_id')
                    ->where('afiliado.activo', '=', 1)
                    ->orderBy('codigo_postal.localidad')
                    ->distinct('afiliado.localidad_id')
                    ->get();
            }

            $viewData = [
                'padronActivoCount' => $padronActivoCount,
                'padronInactivoCount' => $padronInactivoCount,
                'padronCount' => $padronCount,
                'padronScisCount' => $padronScisCount,
                'items' => $items,
                'total' => $total,
                'filtros' => $request->except(['_token']),
                'tipo_parentesco' => \App\Models\TipoParentesco::select('codigo', 'descripcion')->get()->toArray(),
                'tipo_incapacidad' => \App\Models\TipoIncapacidad::select('codigo', 'descripcion')->get()->toArray(),
                'grupo' => \App\Models\Grupo::select('codigo', 'descripcion')->get()->toArray(),
                'filial' => \App\Models\Filial::select('descripcion', 'codigo')->get()->toArray(),
                'estado_civil' => \App\Models\EstadoCivil::select('codigo', 'descripcion')->get()->toArray(),
                'nacionalidad' => \App\Models\Nacionalidad::select('codigo', 'descripcion')->get()->toArray(),
                'tipo_domicilio' => \App\Models\TipoDomicilio::select('codigo', 'descripcion')->get()->toArray(),
                'provincia' => \App\Models\Provincia::select('codigo', 'descripcion')->get()->toArray(),
                'tipo_situacion' => \App\Models\TipoSituacion::select('codigo', 'descripcion')->get()->toArray(),
                'tipo_beneficiario' => \App\Models\TipoBeneficiario::select('codigo', 'descripcion')->get()->toArray(),
                'sub_grupo' => \App\Models\SubGrupo::select('codigo', 'descripcion')->get()->toArray(),
                'tipo_documento' => \App\Models\TipoDocumento::select('codigo', 'descripcion')->get()->toArray(),
                'tipo_sexo' => \App\Models\TipoSexo::select('codigo', 'descripcion')->get()->toArray(),
                'localidades' => $localidades,
            ];

            return view('App.Padron.panel', ['viewData' => $viewData]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function piramideDownloadXlsx()
    {

        return (new ExcelPiramide())->download('piramide_' . date('Y_m_d') . '.xlsx');
    }

    public function piramideDownloadPdf()
    {

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', -1);

        $provincias = Provincia::all();

        for ($indexProvincias = 0; $indexProvincias < count($provincias); $indexProvincias++) {
            $items[] = [
                $provincias[$indexProvincias]['descripcion'],
                HelperPiramide::hoja($provincias[$indexProvincias]['codigo'])
            ];
        }

        return PDF::loadView('App.Piramide.pdf', ['items' => $items])
            ->stream('Piramide.pdf');
    }

    function filter($items, $column, $query)
    {

        return $query->where(function ($query) use ($items, $column) {
            $query->where('afiliado.' . $column . '_code', '=', $items[0]);
            for ($i = 1; $i < count($items); $i++) {
                $value = $items[$i];
                $query->orWhere('afiliado.' . $column . '_code', '=', $value);
            }
        });
    }

    function padronScis()
    {
        $query = Afiliado::query();
        $query = $query->leftJoin('tipo_beneficiario', 'tipo_beneficiario.codigo', '=', 'afiliado.tipo_beneficiario_code');
        $query = $query->leftJoin('provincia', 'provincia.codigo', '=', 'afiliado.provincia_code');
        $query = $query->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id');
        $query = $query->select(
            'cuil_titular as CUILTIT',
            'tipo_parentesco_code as PARENTESCO',
            'numero_documento as DOCUMENTO',
            'apellido_nombre as APELLIDO, NOMBRE',
            DB::raw('DATE_FORMAT(fecha_nacimiento, "%d/%m/%Y") as FECHANAC'),
            'afiliado.tipo_sexo_code as SEXO',
            //'localidad as LOCALIDAD',
            'codigo_postal.localidad as LOCALIDAD',
            'afiliado.codigo_postal as CODPOS',
            'provincia_code as PR',
            DB::raw('DATE_FORMAT(alta, "%d/%m/%Y") as FEINGOS'),
            DB::raw('DATE_FORMAT(baja, "%d/%m/%Y") as FECBAJOS'),
            'afiliado.cuit_empleador as CUIT',
            'tipo_beneficiario_code as TIPOBENEF',
            'grupo_code as ID1',
            'sub_grupo_code AS ID2',
            'provincia.descripcion as PROVINCIA'
        );
        $query = $query->where('afiliado.activo', '=', true);
        $query = $query->where(function ($query) {
            $query->where('afiliado.grupo_code', '=', 'S');
            $query->orWhere('afiliado.grupo_code', '=', '01');
            $query->orWhere('afiliado.grupo_code', '=', '06');
        });

        return $query;
    }

    function padronCredenciales($fechaDesde, $fechaHasta)
    {

        $query = Afiliado::query();
        $query = $query->leftJoin('tipo_parentesco', 'tipo_parentesco.codigo', '=', 'afiliado.tipo_parentesco_code');
        $query = $query->leftJoin('tipo_beneficiario', 'tipo_beneficiario.codigo', '=', 'afiliado.tipo_beneficiario_code');
        $query = $query->leftJoin('provincia', 'provincia.codigo', '=', 'afiliado.provincia_code');
        $query = $query->leftJoin('empresa', 'empresa.cuit', '=', 'afiliado.cuit_empleador');
        $query = $query->leftJoin('codigo_postal', 'codigo_postal.id', '=', 'afiliado.localidad_id');
        $query = $query->select(
            'cuil_titular as ccuil_tit',
            'tipo_parentesco_code as ccod_parent',
            'tipo_parentesco.descripcion as cdescrip',
            'numero_documento as cnro_doc',
            'apellido_nombre as cape_nom',
            DB::raw('DATE_FORMAT(fecha_nacimiento, "%d-%b-%Y") as cfecha_nam'),
            //'localidad as clocalidad',
            'codigo_postal.localidad as clocalidad',
            'provincia_code as ccod_prov',
            'provincia.descripcion as cdeno_prov',
            DB::raw('DATE_FORMAT(alta, "%d-%b-%Y") as cfecha_alta'),
            DB::raw('"  -   -" as cfe_baja'),
            'afiliado.filial_code as cid_filial',
            DB::raw("'' as cmotivo"),
            DB::raw("'' as cmotivo1"),
            DB::raw("'' as cmotivo2"),
            'afiliado.tipo_incapacidad_code as cincapac',
            DB::raw("(CASE
                WHEN empresa_campo.descripcion = '250' THEN '2'
                WHEN empresa_campo.descripcion = '300' THEN '3'
                ELSE '1' END) as CAMPO")
        );

        $query = $query->where('afiliado.activo', '=', true);
        if (!$fechaDesde && !$fechaHasta) {
            $actualDate = new \DateTime();
            $query = $query->where('afiliado.alta', '>=', $actualDate->format('Y-m-01'));
            $query = $query->where('afiliado.alta', '<=', $actualDate->format('Y-m-d'));
        }
        if ($fechaDesde) {
            $query = $query->where('afiliado.alta', '>=', $fechaDesde);
        }
        if ($fechaHasta) {
            $query = $query->where('afiliado.alta', '<=', $fechaHasta);
        }

        $query = $query->where('grupo_code', '=', '01');

        return $query;
    }

    function exportarActivosVerificacion()
    {

        try {

            ini_set('memory_limit', '-1');

            // Subconsulta para obtener el certificado de estudio con la fecha de vencimiento más actual
            $latestCertificadoEstudio = DB::table('certificado_estudio')
                ->select('afiliado_id', 'fecha_emision', 'fecha_carga', 'fecha_vencimiento')
                ->whereIn('id', function ($query) {
                    $query->select(DB::raw('MAX(id)'))
                        ->from('certificado_estudio')
                        ->groupBy('afiliado_id');
                });

            // Subconsulta para obtener el certificado de discapacidad con la fecha de vencimiento más actual
            $latestCertificadoDiscapacidad = DB::table('certificado_discapacidad')
                ->select('afiliado_id', 'fecha_emision', 'fecha_carga', 'fecha_vencimiento')
                ->whereIn('id', function ($query) {
                    $query->select(DB::raw('MAX(id)'))
                        ->from('certificado_discapacidad')
                        ->groupBy('afiliado_id');
                });

            $items = Afiliado::leftJoinSub($latestCertificadoEstudio, 'latest_certificado_estudio', function ($join) {
                $join->on('afiliado.id', '=', 'latest_certificado_estudio.afiliado_id');
            })
                ->leftJoinSub($latestCertificadoDiscapacidad, 'latest_certificado_discapacidad', function ($join) {
                    $join->on('afiliado.id', '=', 'latest_certificado_discapacidad.afiliado_id');
                })
                ->select(
                    'cuit_empleador',
                    'cuil_titular as cuil_tit',
                    'tipo_parentesco_code as cod_parent',
                    'cuil',
                    'tipo_documento_code as tipo_doc',
                    'numero_documento as nro_doc',
                    'apellido_nombre as ape_nom',
                    'tipo_sexo_code as sexo',
                    'estado_civil_code as est_civ',
                    DB::raw('DATE_FORMAT(fecha_nacimiento, "%d-%m-%Y") as fecha_nam'),
                    'nacionalidad_code as nacionalidad',
                    'calle',
                    'numero_puerta as nro_puerta',
                    'piso',
                    'departamento as departam',
                    'localidad',
                    'codigo_postal as cod_pos',
                    'provincia_code as cod_prov',
                    'tipo_domicilio_code as tipo_dom',
                    'telefono as telefono',
                    'telefono_celular as celular',
                    'correo as mail',
                    'tipo_situacion_code as situacion de revista',
                    'tipo_incapacidad_code as tipo_discapacidad',
                    'tipo_beneficiario_code as tipo_beneficiario',
                    DB::raw('DATE_FORMAT(alta, "%d-%m-%Y") as fecha_alta'),
                    DB::raw('DATE_FORMAT(baja, "%d-%m-%Y") as fe_baja'),
                    'filial_code as id_filial',
                    'grupo_code as id_grupo',
                    DB::raw('DATE_FORMAT(latest_certificado_estudio.fecha_emision, "%d-%m-%Y") as fe_cert_est_emision'),
                    DB::raw('DATE_FORMAT(latest_certificado_estudio.fecha_carga, "%d-%m-%Y") as fe_cert_est_carga'),
                    DB::raw('DATE_FORMAT(latest_certificado_estudio.fecha_vencimiento, "%d-%m-%Y") as fe_cert_est_vencimiento'),
                    DB::raw('DATE_FORMAT(latest_certificado_discapacidad.fecha_emision, "%d-%m-%Y") as fe_cert_disc_emision'),
                    DB::raw('DATE_FORMAT(latest_certificado_discapacidad.fecha_carga, "%d-%m-%Y") as fe_cert_disc_carga'),
                    DB::raw('DATE_FORMAT(latest_certificado_discapacidad.fecha_vencimiento, "%d-%m-%Y") as fe_cert_disc_vencimiento'),
                    DB::raw('TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) AS edad'),
                    'sub_grupo_code as id_subgrupo',
                )
                ->where('activo', '=', true)
                ->orderBy('cuil_titular')
                ->orderBy('tipo_parentesco_code')
                ->get()
                ->toArray();

            array_unshift($items, [
                'cuit_empleador',
                'cuil_tit',
                'cod_parent',
                'cuil',
                'tipo_doc',
                'nro_doc',
                'ape_nom',
                'sexo',
                'est_civ',
                'fecha_nam',
                'nacionalidad',
                'calle',
                'nro_puerta',
                'piso',
                'departam',
                'localidad',
                'cod_pos',
                'cod_prov',
                'tipo_dom',
                'telefono',
                'celular',
                'mail',
                'revista',
                'tipo_discapacidad',
                'tipo_beneficiario',
                'fecha_alta',
                'fe_baja',
                'id_filial',
                'id_grupo',
                'fe_cert_est_emision',
                'fe_cert_est_carga',
                'fe_cert_est_vencimiento',
                'fe_cert_disc_emision',
                'fe_cert_disc_carga',
                'fe_cert_disc_vencimiento',
                'edad',
                'id_subgrupo'
            ]);

            $export = new InvoicesExport($items);

            return \Excel::download($export, 'afiliados.xlsx');
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    // LOCALIDAD - DELEGACIONES
    public function delegacionLocalidadView()
    {
        try {

            $codigoPostal = CodigoPostal::leftJoin(
                'filial',
                'filial.id',
                '=',
                'codigo_postal.id_filial'
            )
                ->select(
                    'codigo_postal.id',
                    'codigo_postal.localidad',
                    'codigo_postal.provincia',
                    'codigo_postal.id_filial',
                    'filial.descripcion as filial_descripcion'
                )
                ->orderBy('codigo_postal.provincia')
                ->orderBy('codigo_postal.id_filial')
                ->get()
                ->groupBy('provincia');

            $delegaciones = Filial::select(
                'id',
                'descripcion'
            )
                ->orderBy('descripcion')
                ->get();

            return view(
                'App.Padron.localidad_user',
                [
                    'viewData' => [
                        'codigoPostal' => $codigoPostal,
                        'delegaciones' => $delegaciones
                    ]
                ]
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function delegacionLocalidadAsignar(Request $request)
    {
        try {

            $request->validate([
                'idFilial' => 'nullable|exists:filial,id',
                'idLocalidad' => 'required|exists:codigo_postal,id'
            ]);

            $codigoPostal = CodigoPostal::findOrFail(
                $request->idLocalidad
            );

            $codigoPostal->id_filial = $request->idFilial;

            $codigoPostal->save();

            return redirect()
                ->back()
                ->with(
                    'success',
                    'Delegación asignada correctamente'
                );
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
