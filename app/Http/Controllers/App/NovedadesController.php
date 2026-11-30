<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\Movimiento;
use App\Models\MovimientoUser;
use App\Models\Afiliado;
use App\Models\AfiliadoMovimiento;
use App\Models\AltaBajaAfiliadoSistema;
use App\Models\ReintegroAfiliado;
use App\Models\ReintegroAfiliadoMovimiento;
use App\Models\Liquidacion;
use App\Models\OrdenPago;
use App\Models\ConsultaUser;

class NovedadesController extends Controller
{

    public function index(Request $request, $sub_page)
    {

        $user = Auth::user();

        if ($sub_page == 'consulta') {
            $items = ConsultaUser::leftJoin('consulta', 'consulta.id', '=', 'consulta_user.consulta_id')
                ->leftJoin('users', 'users.id', '=', 'consulta.user_id')
                ->select(
                    'consulta.updated_at',
                    'consulta.descripcion as observacion',
                    'consulta.item_table',
                    'consulta.item_id',
                    'consulta.user_id',
                    'users.name as area'
                )
                ->where('consulta_user.user_id', '=', $user->id);
        } else {
            $items = MovimientoUser::leftJoin('movimiento', 'movimiento.id', '=', 'movimiento_user.movimiento_id')
                ->leftJoin('users', 'movimiento.updated_by', '=', 'users.id')
                ->select(
                    'movimiento.*',
                    'movimiento_user.observacion as mu_observacion',
                    'movimiento_user.user_id',
                    'movimiento_user.ok',
                    'movimiento_user.id as mu_id',
                    'users.name as area',
                )
                ->where('user_id', '=', $user->id)
                ->where('movimiento.status', '!=', 'creacion');

            if ($request->movimiento) {
                /*
                    alta
                    formulario-alta-adherente
                    formulario-alta-titular

                    baja

                    certificado-discapacidad
                    certificado-estudio
                    
                    formulario-modificacion-afiliado
                    modificacion
                */
                //dd($request->movimiento);
                switch ($request->movimiento) {
                    case 'alta':
                        $items = $items->where(function ($query) {
                            $query->where('descripcion', '=', 'alta');
                            $query->orWhere('descripcion', '=', 'formulario-alta-adherente');
                            $query->orWhere('descripcion', '=', 'formulario-alta-titular');
                        });
                        break;
                    case 'baja':
                        $items->where('descripcion', '=', 'baja');
                        break;
                    case 'modificacion':
                        $items = $items->where(function ($query) {
                            $query->where('descripcion', '=', 'formulario-modificacion-afiliado');
                            $query->orWhere('descripcion', '=', 'modificacion');
                        });
                        break;
                    case 'certificado-discapacidad':
                        $items = $items->leftJoin('certificado_discapacidad', 'certificado_discapacidad.movimiento_id', '=', 'movimiento.id');
                        $items = $items->where(function ($query) {
                            $query->where('descripcion', '=', 'certificado-discapacidad');
                            $query->orWhere('certificado_discapacidad.id', '!=', null);
                        });
                        break;
                    case 'certificado-estudio':
                        $items = $items->leftJoin('certificado_estudio', 'certificado_estudio.movimiento_id', '=', 'movimiento.id');
                        $items = $items->where(function ($query) {
                            $query->where('descripcion', '=', 'certificado-estudio');
                            $query->orWhere('certificado_estudio.id', '!=', null);
                        });
                        break;
                    default:
                        break;
                }
            }

            if ($request->date_desde) {
                $items = $items->where(function ($query) use ($request) {
                    $query->whereDate('movimiento_user.created_at', '>=', $request->date_desde)
                        ->orWhereDate('movimiento_user.updated_at', '>=', $request->date_desde);
                });
            }

            if ($request->date_hasta) {
                $items = $items->where(function ($query) use ($request) {
                    $query->whereDate('movimiento_user.created_at', '<=', $request->date_hasta)
                        ->orWhereDate('movimiento_user.updated_at', '<=', $request->date_hasta);
                });
            }

            if ($sub_page == 'recibidas') {
                $items = $items
                    ->where(function ($query) use ($user) {
                        $query
                            ->where('movimiento.updated_by', '!=', $user->id)
                            ->orWhere('movimiento.updated_by', '=', null);
                    })
                    ->where('movimiento_user.ok', '=', false);
            }
            if ($sub_page == 'enviadas') {
                $items = $items
                    ->where('movimiento.updated_by', '=', $user->id)
                    ->where('movimiento_user.ok', '=', false);
            }
            if ($sub_page == 'archivadas') {
                $items = $items->where('movimiento_user.ok', '=', true);
            }
        }

        /*
        if ($request->afiliado) {
            $items = $items->where('afiliado_apellido_nombre','LIKE', '%' . $request->afiliado . '%');
        }
        */

        if ($request->area) {
            $items = $items->where('updated_by', '=', $request->area);
        }

        if ($request->date_desde) {
            $items = $items->where('movimiento.updated_at', '>=', $request->date_desde);
        }

        if ($request->date_hasta) {
            $fecha = new \DateTime($request->date_hasta);
            $fecha->add(new \DateInterval('P1D'));
            $items = $items->where('movimiento.updated_at', '<=', $fecha);
        }

        $items = $items
            ->orderBy('updated_at', 'desc')
            ->paginate(50);

        $collection = $items->getCollection()
            ->map(function ($item) {

                /* =========================
                    AFILIADO MOVIMIENTO
                ========================= */
                if ($item['item_table'] == 'afiliado_movimiento') {

                    // Reglas de delegaciones

                    $aux = AfiliadoMovimiento::query();

                    if (Auth::user()->filial == '02') {
                        $aux->whereIn('grupo_code', ['01', 'S']);
                    }
                    if (Auth::user()->filial == '25') {
                        $aux->whereIn('grupo_code', ['01', '02', 'S']);
                    }
                    if (Auth::user()->filial == '09') {
                        $aux->whereIn('grupo_code', ['D']);
                    }
                    if (Auth::user()->filial == '15') {
                        $aux->whereIn('grupo_code', ['01']);
                    }
                    if (Auth::user()->filial == '30') {
                        $aux->whereIn('grupo_code', ['01', 'S']);
                    }
                    if (Auth::user()->filial == '25') {
                        $aux->whereIn('grupo_code', ['01', '02', 'S']);
                    }
                    if (Auth::user()->filial == '05') {
                        $aux->whereIn('grupo_code', ['01', 'S']);
                    }
                    if (Auth::user()->filial == '07') {
                        $aux->whereIn('grupo_code', ['01']);
                    }
                    if (Auth::user()->filial == '12') {
                        $aux->whereIn('grupo_code', ['01', 'S']);
                    }
                    if (Auth::user()->filial == '27') {
                        $aux->whereIn('grupo_code', ['01', 'S']);
                    }
                    if (Auth::user()->filial == '20') {
                        $aux->whereIn('grupo_code', ['01']);
                    }
                    if (Auth::user()->filial == '29') {
                        $aux->whereIn('grupo_code', ['01', 'S']);
                    }
                    if (Auth::user()->filial == '14') {
                        $aux->whereIn('grupo_code', ['01']);
                    }
                    if (Auth::user()->filial == '18') {
                        $aux->whereIn('grupo_code', ['01']);
                    }
                    if (Auth::user()->filial == '04') {
                        $aux->whereIn('grupo_code', ['01', 'S']);
                    }
                    if (Auth::user()->filial == '08') {
                        $aux->whereIn('grupo_code', ['01']);
                    }
                    $afiliado = $aux->find($item['item_id']);
                    if (!$afiliado) return null;

                    $item['afiliado_apellido_nombre'] = $afiliado->apellido_nombre;
                }

                /* =========================
                    AFILIADO
                ========================= */
                if ($item['item_table'] == 'afiliado') {

                    $aux = Afiliado::query();

                    if (Auth::user()->filial == 02) {
                        $aux->whereIn('grupo_code', ['01', 'S']);
                    }

                    //$afiliado = $aux->find($item['item_id']);
                    $afiliado = $aux->find($item['item_id']);
                    if (!$afiliado) return null;


                    $item['afiliado_apellido_nombre'] = $afiliado->apellido_nombre;
                }

                /* =========================
                    ALTA / BAJA
                ========================= */
                if ($item['item_table'] == 'alta_baja_afiliado_sistema') {

                    $afiliado = Movimiento::leftJoin(
                        'alta_baja_afiliado_sistema',
                        'alta_baja_afiliado_sistema.id',
                        '=',
                        'movimiento.item_id'
                    )
                        ->leftJoin('afiliado', function ($join) {

                            $join->on('afiliado.id', '=', 'alta_baja_afiliado_sistema.afiliado_id');

                            if (Auth::user()->filial == 02) {
                                $join->whereIn('afiliado.grupo_code', ['01', 'S']);
                            }
                        })
                        ->select('afiliado.id as afiliado_id', 'afiliado.apellido_nombre')
                        ->where('movimiento.id', $item['id'])
                        ->first();

                    if (!$afiliado->afiliado_id) return null;

                    $item['afiliado_id'] = $afiliado->afiliado_id;
                    $item['afiliado_apellido_nombre'] = $afiliado->apellido_nombre;
                }

                /* =========================
                    REINTEGRO MOVIMIENTO
                ========================= */
                if ($item['item_table'] == 'reintegro_afiliado_movimiento') {

                    $afiliado = ReintegroAfiliadoMovimiento::leftJoin(
                        'afiliado',
                        'afiliado.id',
                        '=',
                        'reintegro_afiliado_movimiento.afiliado_id'
                    )
                        ->select('afiliado.apellido_nombre', 'afiliado.id')
                        ->find($item['item_id']);

                    if (!$afiliado) return null;

                    $item['afiliado_apellido_nombre'] = $afiliado->apellido_nombre;
                    $item['afiliado_id'] = $afiliado->id;

                    if (in_array($item['status'], [
                        'pendiente-falta_nro_expediente',
                        'aprobado-falta_nro_expediente'
                    ])) {
                        $item['item_table'] = 'afiliado';
                        $item['item_id'] = $afiliado->id;
                    }
                }

                /* =========================
                    REINTEGRO
                ========================= */
                if ($item['item_table'] == 'reintegro_afiliado') {

                    $afiliado = ReintegroAfiliado::leftJoin(
                        'afiliado',
                        'afiliado.id',
                        '=',
                        'reintegro_afiliado.afiliado_id'
                    )
                        ->select('afiliado.apellido_nombre', 'afiliado.id')
                        ->find($item['item_id']);

                    if (!$afiliado) return null;

                    $item['afiliado_apellido_nombre'] = $afiliado->apellido_nombre;
                    $item['afiliado_id'] = $afiliado->id;
                }

                /* =========================
                    LIQUIDACION
                ========================= */
                if ($item['item_table'] == 'liquidacion') {

                    $liq = Liquidacion::select('tipo')->find($item['item_id']);
                    if ($liq) $item['sub_item_table'] = $liq->tipo;
                }

                /* =========================
                    ORDEN PAGO
                ========================= */
                if ($item['item_table'] == 'orden_pago') {

                    $orden = OrdenPago::select('liquidacion_id')->find($item['item_id']);

                    if ($orden) {
                        $liq = Liquidacion::select('tipo')->find($orden->liquidacion_id);
                        if ($liq) $item['sub_item_table'] = $liq->tipo;
                    }
                }

                /* =========================
                    CERTIFICADO
                ========================= */
                if ($item['item_table'] == 'certificado_estudio') {

                    $cert = \App\Models\CertificadoEstudio::find($item['item_id']);

                    if ($cert) {
                        $af = Afiliado::find($cert->afiliado_id);

                        if ($af) {
                            $item['afiliado_id'] = $af->id;
                            $item['afiliado_apellido_nombre'] = $af->apellido_nombre;
                        }
                    }
                }

                return $item;
            })
            ->filter(); // elimina nulls

        $items = $items->setCollection($collection->values());


        /*

        $items = $items
            ->orderBy('fecha','desc')
            ->paginate(20);

        foreach ($items as $item) {
            $item->area = User::find($item->creator_user_id)['name'];
            if ($item->table == 'afiliado_movimiento') {
                $movimiento = Movimiento::select('tipo','status')->find($item->reference_id);
                $item->origen = 'formulario-'.$movimiento->tipo;
                $item->sub_status = $movimiento->status;
                if ($movimiento->status == 'aprobado') {
                    $item->reference_id = AfiliadoMovimiento::
                        where('id_movimiento','=',$item->reference_id)
                        ->where('sub_id','=',0)
                        ->first()['afiliado_id'];
                }
            }

            if ($item->table == 'consulta') {
                $consulta = Consulta::find($item->reference_id);
                $item->sub_origen = $consulta->table;
                if ($consulta->table == 'movimiento') {
                    // TODO $item->sub_origen = $consulta->table; = $movimiento->tipo
                    $movimiento = Movimiento::select('tipo','status')->find($consulta->owner_id);
                    $item->origen = 'mensaje <br/> formulario-'. $movimiento->tipo;
                    $item->reference_id = $consulta->owner_id;
                }
                if ($consulta->table == 'afiliado') {
                    $item->origen = 'mensaje <br/> afiliado';
                    $item->reference_id = $consulta->owner_id;
                }
                if ($consulta->table == 'reintegro') {
                    $item->origen = 'mensaje <br/> reintegro';
                    $afiliado_id = Reintegro::select('afiliado_id')->find($consulta->owner_id)['afiliado_id'];
                    $item->reference_id = $consulta->owner_id;
                    $item->afiliado_id = $afiliado_id;
                }
                if ($consulta->table == 'reintegro_movimiento') {
                    $item->origen = 'mensaje <br/> reintegro';
                    $afiliado_id = ReintegroMovimiento::select('afiliado_id','reintegro_id')->find($consulta->owner_id)['afiliado_id'];
                    $item->reference_id = $consulta->owner_id;
                    $item->afiliado_id = $afiliado_id;
                }
            }

            if ($item->table == 'alta_baja_afiliado_sistema') {
                $altaBaja = AltaBajaAfiliadoSistema::find($item->reference_id);
                if ($altaBaja->tipo_code == 'alta') {
                    $item->origen = 'fecha: solicitud-alta-sistema';
                }
                if ($altaBaja->tipo_code == 'baja') {
                    $item->origen = 'fecha: solicitud-baja-sistema';
                }
                if ($altaBaja->tipo_code == 'modi') {
                    $item->origen = 'fecha: solicitud-modificacion-sistema';
                }
                $item->reference_id = $altaBaja->afiliado_id;
            }

            if ($item->table == 'alta_baja_afiliado_sss') {
                dd($item);
                $altaBaja = AltaBajaAfiliadoSSS::find($item->reference_id);
                if ($altaBaja->tipo_code == 'alta') {
                    $item->origen = 'fecha: alta-sss-envio';
                }
                if ($altaBaja->tipo_code == 'baja') {
                    $item->origen = 'fecha: baja-sss-envio';
                }
                if ($altaBaja->tipo_code == 'modi') {
                    $item->origen = 'fecha: modificacion-sss-envio';
                }
                $item->reference_id = $altaBaja->afiliado_id;
            }

            if ($item->table == 'alta_baja_afiliado_sss_recive') {
                $altaBaja = AltaBajaAfiliadoSSSRecive::find($item->reference_id);
                if ($altaBaja->tipo_code == 'alta') {
                    $item->origen = 'fecha: alta-sss';
                }
                if ($altaBaja->tipo_code == 'baja') {
                    $item->origen = 'fecha: baja-sss';
                }
                if ($altaBaja->tipo_code == 'modi') {
                    $item->origen = 'fecha: modificacion-sss';
                }
                $item->reference_id = $altaBaja->afiliado_id;
            }

            if ($item->table == 'file_afiliado') {
                $file = FileAfiliado::find($item->reference_id);
                $item->origen = 'expediente';
                $item->reference_id = $file->afiliado_id;
            }

            if ($item->table == 'reintegro_movimiento') {
                $item->origen = 'reintegro_movimiento';
                $movimiento = Movimiento::find($item->reference_id);
                $reintegroMovimiento = ReintegroMovimiento::where('movimiento_id','=',$item->reference_id)->first();
                $item->sub_status = $movimiento->status;
                $item->afiliado_id = $reintegroMovimiento->afiliado_id;
                if ($movimiento->status == 'aprobado') {
                    $item->reference_id = $reintegroMovimiento->reintegro_id;
                } else {
                    $item->reference_id = $reintegroMovimiento->id;
                }
            }

            if ($item->table == 'orden_pago') {
                $item->origen = 'formulario-orden-pago';
            }

            if ($item->table == 'liquidacion') {
                $item->origen = 'formulario-liquidacion';
            }

            if ($item->table == 'factura') {
                $factura = Factura::find($item->reference_id);
                if ($factura['tipo'] == 'hospital') {
                    $item->origen = 'Factura Hospital';
                }
                
            }

            if ($item->table == 'aviso-internacion') {
                $item->origen =  'Aviso Internacion';
            }

        }

        */

        $areas = User::all();

        $viewData = [
            'items' => $items,
            'sub_page' => $sub_page,
            'areas' => $areas,
            'request' => $request->all(),
        ];

        return view('App.Novedades.index', ['viewData' => $viewData]);
    }

    public function novedadOk($id)
    {

        $novedad_user = MovimientoUser::find($id);
        $novedad_user->ok = true;
        $novedad_user->save();

        return back();
    }

    public function novedadUp($id)
    {

        $novedad_user = MovimientoUser::find($id);
        $novedad_user->ok = false;
        $novedad_user->save();

        return back();
    }

    public function indexAbm()
    {
        try {

            ini_set('memory_limit', '512M');

            $items = AltaBajaAfiliadoSistema::leftJoin('users', 'alta_baja_afiliado_sistema.id_user', '=', 'users.id')
                ->leftJoin('afiliado', 'alta_baja_afiliado_sistema.afiliado_id', '=', 'afiliado.id')
                ->select(
                    'alta_baja_afiliado_sistema.*',
                    'alta_baja_afiliado_sistema.created_at',
                    'alta_baja_afiliado_sistema.updated_at',
                    'afiliado.apellido_nombre',
                    'users.name'
                )
                ->orderBy('alta_baja_afiliado_sistema.updated_at', 'desc')
                ->paginate(30);

            $viewData = [
                'items' => $items,
                'sub_page' => 'abm',
            ];

            return view('App.Novedades.index_abm', compact('viewData'));
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function testEmail() {
        try {
        
            $emailController = new EmailController();
            $emailController->send(new Request([
                //'to' => $afiliadoToSend->correo,
                'subject' => 'Actualización de estado de afiliación',
                'message' => "
                    <h2>Hola Testing</h2>

                    <p>Te informamos que tu afiliación ha sido marcada como <strong>inactiva</strong>.</p>

                    <p>Si creés que se trata de un error o necesitás realizar alguna consulta, 
                    por favor comunicate con nuestro equipo de atención.</p>

                    <br>
                    <p>Saludos,<br>
                    Equipo de atención</p>
                "
            ]));

            return response()->json(['message' => 'Enviado'], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
