<?php
$user = Illuminate\Support\Facades\Auth::user();
$havePermission = $user->role == 0 || $user->role == 10 || ($user->role == 20 && $filial_code == $user->filial) ? true : false;

$altaSistema = \App\Models\AltaBajaAfiliadoSistema::where('afiliado_id', '=', $afiliado_id)->where('tipo', '=', 'alta')->where('status', '=', 'aprobado')->where('anulado', '=', false)->orderBy('fecha', 'desc')->first();

$bajaSistema = \App\Models\AltaBajaAfiliadoSistema::where('afiliado_id', '=', $afiliado_id)->where('tipo', '=', 'baja')->where('status', '=', 'aprobado')->where('anulado', '=', false)->orderBy('fecha', 'desc')->first();

$activoSistema = null;
if (!$bajaSistema) {
    $activoSistema = true;
}

if ($bajaSistema && $bajaSistema['fecha'] > $altaSistema['fecha']) {
    $activoSistema = false;
}

if ($bajaSistema && $bajaSistema['fecha'] < $altaSistema['fecha']) {
    $activoSistema = true;
}

$altaSSS = \App\Models\AltaBajaAfiliadoSSSRecive::where('afiliado_id', '=', $afiliado_id)->where('tipo', '=', 'alta')->where('status', '=', 'aprobado')->where('anulado', '=', false)->orderBy('fecha', 'desc')->first();

$bajaSSS = \App\Models\AltaBajaAfiliadoSSSRecive::where('afiliado_id', '=', $afiliado_id)->where('tipo', '=', 'baja')->where('status', '=', 'aprobado')->where('anulado', '=', false)->orderBy('fecha', 'desc')->first();

//dd($activoSistema);

$activoSSS;
if (!$bajaSSS) {
    $activoSSS = true;
}

if ($bajaSSS && $bajaSSS['fecha'] > $altaSSS['fecha']) {
    //dd($bajaSSS);
    //dd($bajaSSS['fecha'] .' | '. $altaSSS['fecha']);
    $activoSSS = false;
}

if ($bajaSSS && $bajaSSS['fecha'] < $altaSSS['fecha']) {
    $activoSSS = true;
}
?>

<style>
    @media (min-width: 992px) {
        .dropdown-menu .dropdown-toggle:after {
            border-top: .3em solid transparent;
            border-right: 0;
            border-bottom: .3em solid transparent;
            border-left: .3em solid;
        }

        .dropdown-menu .dropdown-menu {
            margin-left: 0;
            margin-right: 0;
        }

        .dropdown-menu li {
            position: relative;
        }

        .nav-item .submenu {
            display: none;
            position: absolute;
            left: 100%;
            top: -7px;
        }

        .nav-item .submenu-left {
            right: 100%;
            left: auto;
        }

        .dropdown-menu>li:hover {
            background-color: #f1f1f1
        }

        .dropdown-menu>li:hover>.submenu {
            display: block;
        }
    }
</style>

@if ($action == 'afiliado-show')

    <div style="margin-bottom: -3px;">
        @if ($activoSSS)
            <div class="float-right rounded-pill ml-2"
                style="background-color: green; color: white; padding: 5px 8px; font-size: 14px;">
                <b>ALTA SSS</b>
            </div>
        @else
            <div class="float-right rounded-pill ml-2"
                style="background-color: red; color: white; padding: 5px 8px; font-size: 14px;">
                <b>BAJA SSS</b>
            </div>
        @endif

        @if ($activoSistema)
            <div class="float-right rounded-pill"
                style="background-color: green; color: white; padding: 5px 8px; font-size: 14px;">
                <b>ALTA SISTEMA</b>
            </div>
        @else
            <div class="float-right rounded-pill"
                style="background-color: red; color: white; padding: 5px 8px; font-size: 14px;">
                <b>BAJA SISTEMA</b>
            </div>
        @endif
    </div>
    <ul class="nav nav-tabs">
        @if (
            $user->role == 'admin' ||
                $user->role == 60 ||
                $user->role == 50 ||
                $user->role == 40 ||
                $user->role == 30 ||
                $user->role == 20 ||
                $user->role == 10 ||
                $user->role == 0)
            <li class="nav-item">
                <a class="nav-link {{ $active == 'afiliado' ? 'active' : '' }}"
                    href="{{ route('afiliado.show', ['afiliado_id' => $afiliado_id]) }}">Afiliado</a>
            </li>
        @endif
        @if ($user->role != 'consulta_padron')
            @if (/*$user->role == 20 ||*/ $user->role == 30 || $user->role == 'admin')
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ $active == 'formularios' ? 'active' : '' }}" href=""
                        data-toggle="dropdown">Formularios</a>
                    <ul class="dropdown-menu">
                        <li title="En Desarrollo"><a class="dropdown-item text-secondary">Facturacion</a></li>
                        <li><a class="dropdown-item text-secondary" href="">Auditoria Medica &raquo</a>
                            <ul class="submenu dropdown-menu">
                                {{-- href="{{route('afiliado.formularios.reintegro.create',['afiliado_id'=>$afiliado_id])}}" --}}
                                <li><span class="dropdown-item text-secondary">Reintegros</li>
                                <li><span class="dropdown-item text-secondary">Autorizaciones</span></li>
                            </ul>
                        </li>
                        {{-- {{route('afiliado.certificado-estudio.create',['afiliado_id'=>$afiliado_id])}} --}}
                        <li><a class="dropdown-item"
                                href="{{ route('afiliado.certificado-estudio.create', ['afiliado_id' => $afiliado_id]) }}">Certificado
                                de Estudio</a></li>
                        <li><a class="dropdown-item"
                                href="{{ route('afiliado.certificado-discapacidad.create', ['afiliado_id' => $afiliado_id]) }}">Certificado
                                de Discapacidad</a></li>
                    </ul>
                </li>
            @endif
            {{--
                @if ($user->role == 'admin' || $user->role == 10)
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{$active == 'formularios' ? 'active' : ''}}" href="" data-toggle="dropdown">Formularios</a>
                    <ul class="dropdown-menu">
                        <li title="En Desarrollo"><a class="dropdown-item text-secondary">Facturacion</a></li>
                        <li title="En Desarrollo"><a class="dropdown-item text-secondary">Auditoria Medica</a></li>
                        <li title="En Desarrollo"><a class="dropdown-item" href="">Auditoria Medica &raquo</a>
                            
                            <ul class="submenu dropdown-menu">
                                <li><a class="dropdown-item text-secondary">Reintegros</a></li>
                                <li><a class="dropdown-item text-secondary">Discapacidad</a></li>
                                <li><a class="dropdown-item text-secondary">Autorizaciones</a></li>
                            </ul>
                        
                        </li>
                        <li>
                            <a 
                                class="dropdown-item text-secondary" 
                                href="{{route('afiliado.certificado-estudio.create',['afiliado_id'=>$afiliado_id])}}">
                                    Certificado de Estudio
                            </a>
                        </li>
                        <li>
                            <a 
                                class="dropdown-item" 
                                href="{{route('afiliado.certificado-discapacidad.create',['afiliado_id'=>$afiliado_id])}}">
                                    Certificado de Discapacidad
                            </a>
                        </li>
                    </ul>
                </li>
                @endif
            --}}
            @if (
                $user->role == 'admin' ||
                    $user->role == 60 ||
                    $user->role == 50 ||
                    $user->role == 40 ||
                    $user->role == 30 ||
                    //$user->role == 20 ||
                    $user->role == 10 ||
                    $user->role == 0)
                <li class="nav-item">
                    <a class="nav-link {{ $active == 'expediente' ? 'active' : '' }}"
                        href="{{ route('afiliado.expediente', ['afiliado_id' => $afiliado_id, 'orden' => 'fecha']) }}">
                        Expediente
                    </a>
                </li>
            @endif
            @if ($user->role == 'admin')
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ $active == 'historial-a/b' ? 'active' : '' }}"
                        data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                        Historial
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item"
                            href="{{ route('afiliado.historial', ['afiliado_id' => $afiliado_id]) }}">General</a>
                        <a class="dropdown-item"
                            href="{{ route('afiliado.alta-baja-afiliado-sistema.panel', ['afiliado_id' => $afiliado_id, 'tipo' => 'historial']) }}">Sistema</a>
                        <a class="dropdown-item"
                            href="{{ route('afiliado.alta-baja-afiliado-sss.panel', ['afiliado_id' => $afiliado_id, 'tipo' => 'historial']) }}">SSS
                            Presentacion</a>
                        <a class="dropdown-item"
                            href="{{ route('afiliado.alta-baja-afiliado-sss-recive.panel', ['afiliado_id' => $afiliado_id, 'tipo' => 'historial']) }}">SSS
                            Confirmacion</a>
                    </div>
                </li>
            @endif
            {{--
            @if ($user->role == 20 || $user->role == 10 || $user->role == 0)
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle {{$active == 'sss' ? 'active' : ''}}" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Novedades S. S. Salud</a>
                <div class="dropdown-menu">                  
                    <a class="dropdown-item" href="{{ route('afiliado.file-sss.index-afiliado',['afiliado_id'=>$afiliado_id])}}">Importaciones</a>
                    <a class="dropdown-item">Exportaciones</a>
                </div>
            </li>
            @endif
            --}}
            @if ($user->role != 20)
                <li class="nav-item">
                    <a class="nav-link {{ $active == 'datos-complementarios' ? 'active' : '' }}"
                        href="{{ route('afiliado.datos-complementarios.index', ['afiliado_id' => $afiliado_id]) }}">Observaciones</a>
                </li>
            @endif
        @endif
    </ul>
@else
    <h2 class="font-semibold text-xl text-gray-800 leading-tight d-inline">

        {{ $viewData['action'] == 'mov-alta-titular' ? 'Formulario Alta Titular' : '' }}
        {{ $viewData['action'] == 'mov-alta-adhere' ? 'Formulario Alta Int. Grup. Fam.' : '' }}
        {{ $viewData['action'] == 'mov-modificacion' ? 'Formulario Modificacion' : '' }}
        @if ($origen)
            {{ $origen == 'novedades' ? ' - Novedades SSS' : '' }}
            {{ $origen == 'opciones' ? ' - Opciones SSS' : '' }}
        @endif
    </h2>
    <span>{{ $action == 'mov-show' ? ' | Ultima Actualizacion ' . Datetime::createFromFormat('Y-m-d H:i:s', $updated_at)->format('d-m-Y H:i') . ' | ' : '' }}</span>
@endif

<script type="text/javascript">
    // Prevent closing from click inside dropdown
    $(document).on('click', '.dropdown-menu', function(e) {
        e.stopPropagation();
    });

    // make it as accordion for smaller screens
    if ($(window).width() < 992) {
        $('.dropdown-menu a').click(function(e) {
            e.preventDefault();
            if ($(this).next('.submenu').length) {
                $(this).next('.submenu').toggle();
            }
            $('.dropdown').on('hide.bs.dropdown', function() {
                $(this).find('.submenu').hide();
            })
        });
    }
</script>
