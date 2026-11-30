<span>
    <?php
    //dd(Auth::user()->id);
    $permisos = \App\Models\User::leftJoin('permiso_user', 'permiso_user.id_user', '=', 'users.id')
        ->leftJoin('permiso', 'permiso.codigo', '=', 'permiso_user.codigo_permiso')
        ->select('users.id', 'permiso.codigo', 'permiso.descripcion')
        ->where('users.id', '=', Auth::user()->id)
        ->whereNull('permiso_user.deleted_at')
        ->get()
        ->toArray();
    
    /*
        $needleValue = 1;
        $needleField = 'codigo';
        if (in_array($needleValue, array_column($permisos, $needleField))) {
            dd('Permiso Consedido');
        }
        */
    
    ?>
    <style>
        .dropdown-submenu {
            position: relative;
        }

        .dropdown-submenu {
            position: relative;
        }

        .dropdown-submenu>.dropdown-menu {
            top: 0;
            left: 100%;
        }

        @media (min-width: 992px) {
            .dropdown-menu {
                margin: 0px;
                padding: 0px;
            }
        }
    </style>
    <script type="text/javascript">
        $(function() {
            $("ul.dropdown-menu [data-toggle='dropdown']").on("click", function(event) {
                event.preventDefault();
                event.stopPropagation();

                //method 2: remove show from all siblings of all your parents
                $(this).parents('.dropdown-submenu').siblings().find('.show').removeClass("show");
                $(this).siblings().toggleClass("show");

                //collapse all after nav is closed
                $(this).parents('li.nav-item.dropdown.show').on('hidden.bs.dropdown', function(e) {
                    $('.dropdown-submenu .show').removeClass("show");
                });
            });
        });
    </script>
    <nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
        <!-- Primary Navigation Menu -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('dashboard') }}">
                            <img class="block h-9 w-auto" src="{{ asset('storage/images/logo-osffentos.jpg') }}" />
                        </a>
                    </div>
                    <nav class="navbar navbar-expand-lg navbar-light bg-light" style="z-index: 99;">
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse" id="navbarSupportedContent"
                            style="background-color: white; padding-left: 10px;">

                            <ul class="navbar-nav mr-auto">
                                <!-- Novedades -->
                                @if (Auth::user()->role != 'consulta_padron')
                                    @if (Auth::user() && Auth::user()->name != 'Mesa de Entrada')
                                        <li class="nav-item {{ request()->routeIs('novedades') ? 'active' : '' }}">
                                            <a class="nav-link"
                                                href="{{ route('novedades.get-index', ['sub_page' => 'recibidas']) }}">Novedades</a>
                                        </li>
                                    @else
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('dashboard') }}">Inicio</a>
                                        </li>
                                    @endif
                                @endif
                                @if (in_array('4', array_column($permisos, 'codigo')) || (Auth::user() && Auth::user()->role))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('afiliado.search-view') }}">Buscar
                                            Afiliado</a>
                                    </li>
                                @endif

                                @if (
                                    //Auth::user()->role == 20 ||
                                    Auth::user()->role == 30 ||
                                        Auth::user()->role == 40 ||
                                        Auth::user()->role == 50 ||
                                        Auth::user()->role == 60 ||
                                        Auth::user()->role == 70 ||
                                        Auth::user()->role == 80)
                                    <li class="nav-item dropdown">
                                        <a href="#" data-toggle="dropdown"
                                            class="nav-link dropdown-toggle">Formularios</a>
                                        <ul class="dropdown-menu">

                                            @if (Auth::user()->role == 30 ||
                                                    Auth::user()->role == 50 ||
                                                    Auth::user()->role == 60 ||
                                                    Auth::user()->role == 70 ||
                                                    Auth::user()->role == 80)
                                                <li><a class="dropdown-item"
                                                        href="{{ route('indexGet') }}">Estadisticas</a></li>
                                                <li><a class="dropdown-item"
                                                        href="{{ route('orden-pago.index', ['option' => 'todos']) }}">Ordenes
                                                        de Pago</a>
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">Liquidaciones</a>
                                                    <ul class="dropdown-menu">

                                                        <li class="dropdown-submenu">
                                                            <a href="#" role="button" data-toggle="dropdown"
                                                                class="dropdown-item dropdown-toggle">Reintegros</a>
                                                            <ul class="dropdown-menu">
                                                                <li><a class="dropdown-item"
                                                                        href="{{ route('liquidacion.reintegro.list') }}">Lista</a>
                                                                </li>
                                                                @if (Auth::user()->role == 60)
                                                                    <li><a class="dropdown-item"
                                                                            href="{{ route('tesoreria.liquidacion.reintegro.create') }}">Nueva</a>
                                                                    </li>
                                                                @endif
                                                            </ul>
                                                        </li>

                                                        <li class="dropdown-submenu">
                                                            <a href="#" role="button" data-toggle="dropdown"
                                                                class="dropdown-item dropdown-toggle">Factura
                                                                Hospital</a>
                                                            <ul class="dropdown-menu">
                                                                <li><a class="dropdown-item"
                                                                        href="{{ route('liquidacion.factura-hospital.list') }}">Lista</a>
                                                                </li>
                                                                @if (Auth::user()->role == 60)
                                                                    <li><a class="dropdown-item"
                                                                            href="{{ route('tesoreria.liquidacion.factura-hospital.crear') }}">Nueva</a>
                                                                    </li>
                                                                @endif
                                                            </ul>
                                                        </li>

                                                    </ul>
                                                </li>
                                            @endif
                                            @if (Auth::user()->role == 30 ||
                                                    Auth::user()->role == 40 ||
                                                    Auth::user()->role == 50 ||
                                                    Auth::user()->role == 60 ||
                                                    Auth::user()->role == 70 ||
                                                    Auth::user()->role == 80)
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">Facturas</a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('factura.get-lista') }}">Lista</a></li>
                                                        @if (Auth::user()->role == 40 || Auth::user()->role == 30)
                                                            <li><a class="dropdown-item"
                                                                    href="{{ route('factura.create-hospital') }}">Nueva
                                                                    - Hospital</a></li>
                                                        @endif
                                                    </ul>
                                                </li>
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">Internaciones</a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('aviso-internacion.list') }}">Lista</a>
                                                        </li>
                                                        @if (Auth::user()->role == 40 || Auth::user()->role == 30)
                                                            <li><a class="dropdown-item"
                                                                    href="{{ route('aviso-internacion.create') }}">Nueva</a>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </li>
                                            @endif
                                            @if (Auth::user()->role != 40)
                                                <li><a class="dropdown-item"
                                                        href="{{ route('reintegro.index', ['option' => 'todos']) }}">Reintegros</a>
                                                </li>
                                            @endif
                                        </ul>
                                    </li>
                                @endif

                                @if (Auth::user()->role == 'admin' || Auth::user()->email == 'afiliaciones')
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#"
                                            id="navbarDropdownAfiliaciones" role="button" data-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false">
                                            Afiliaciones
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="navbarDropdownAfiliaciones">
                                            <a class="dropdown-item"
                                                href="{{ route('afiliado-movimiento.create-titular') }}">Titular</a>
                                            @if (Auth::user()->email != 'afiliaciones' && false)
                                                <a class="dropdown-item">Beneficiario</a>
                                                <span title="En Desarrollo"
                                                    class="dropdown-item text-secondary">Recien
                                                    Nacido</span>
                                                <span title="En Desarrollo"
                                                    class="dropdown-item text-secondary">Prestador</span>
                                            @endif
                                        </div>
                                    </li>
                                @endif

                                @if (Auth::user()->role == 'admin' ||
                                        Auth::user()->role == 'delegacion' ||
                                        Auth::user()->email == 'delplata' ||
                                        Auth::user()->email == 'afiliaciones' ||
                                        Auth::user()->role == 'mesa_entrada' ||
                                        Auth::user()->role == 10 ||
                                        Auth::user()->role == 20 ||
                                        Auth::user()->role == 30 ||
                                        Auth::user()->role == 50 ||
                                        Auth::user()->role == 60 ||
                                        Auth::user()->role == 70 ||
                                        Auth::user()->role == 80)
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownSSS"
                                            role="button" data-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="false">
                                            Padron
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownSSS">
                                            @if (Auth::user()->role == 'admin' ||
                                                    Auth::user()->role == 'delegacion' ||
                                                    Auth::user()->email == 'delplata' ||
                                                    Auth::user()->role == 'mesa_entrada' ||
                                                    Auth::user()->email == 'afiliaciones' ||
                                                    Auth::user()->role == 20)
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('padron.panel') }}">Padron General</a>
                                                </li>
                                            @endif
                                            @if (Auth::user()->role == 'admin')
                                                <li><a class="dropdown-item"
                                                        href="{{ route('padron.panel-sss') }}">Padron SSS</a></li>
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">Padron SCIS</a>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('scis.panel') }}">
                                                                Importacion Semanal
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a target="_blank" class="dropdown-item"
                                                                href="{{ route('scis.panel-general') }}">
                                                                Importacion Padron Completo
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>

                                                <li><a class="dropdown-item"
                                                        href="{{ route('manage-grupo.index') }}">Grupo</a></li>
                                                <!--<li><a class="dropdown-item" href="{{ route('manage-sub-grupo.index') }}">Sub Grupo</a></li>-->
                                                <li><a class="dropdown-item"
                                                        href="{{ route('manage-filial.index') }}">Filial</a></li>
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">Piramide</a>
                                                    <ul class="dropdown-menu">
                                                        <li><a target="_blank" class="dropdown-item"
                                                                href="{{ route('padron.piramide-download-xlsx') }}">Excel</a>
                                                        </li>
                                                        <li><a target="_blank" class="dropdown-item"
                                                                href="{{ route('padron.piramide-download-pdf') }}">PDF</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            @endif
                                            @if (Auth::user()->role == 'admin' || Auth::user()->email == 'afiliaciones')
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">Estadisticas</a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('estadisticas.localidades-index') }}">General
                                                                (Provincia - Filial - Grupo)</a></li>
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('estadisticas.grupo-provincia-index') }}">Provincia
                                                                y Grupo</a></li>
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('estadisticas.grupo-filial-index') }}">Filial
                                                                y Grupo</a></li>
                                                        <li><a target="_blank" class="dropdown-item"
                                                                href="{{ route('estadisticas.tipo-beneficiario') }}">Tipo
                                                                Beneficiario</a></li>
                                                        <li><a target="_blank" class="dropdown-item"
                                                                href="{{ route('estadisticas.tipo-beneficiario-zona-geografica') }}">Tipo
                                                                Benef. Zona Geogafica</a></li>
                                                        <li><a target="_blank" class="dropdown-item"
                                                                href="{{ route('estadisticas.grupo') }}">Red de Salud
                                                                /
                                                                Prestadora</a></li>
                                                        <li><a target="_blank" class="dropdown-item"
                                                                href="{{ route('estadisticas.mensual') }}">Filial</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li><a class="dropdown-item"
                                                        href="{{ route('update-localidad.index') }}">Herramienta
                                                        Localidades</a></li>
                                            @endif
                                            @if (Auth::user()->role == 'admin')
                                                <li><a class="dropdown-item"
                                                        href="{{ route('padron.exportar-activos-verificacion') }}">Exportacion
                                                        Activos Verificacion</a></li>
                                                <li><a target="_blank" class="dropdown-item"
                                                        href="{{ route('manage-tipo-archivo.index') }}">Tipo
                                                        Archivo</a></li>
                                                <li><a class="dropdown-item" href="{{ route('cuit.index') }}">CUITs
                                                        con PLANES</a></li>
                                                {{-- <a target="_blank" class="dropdown-item" onclick="return confirm('Esta a punto de exportar todos los afiliados a excel. ¿Continuar?')" href="{{ route('exportacion-excel.index')}}">Exportar Afiliados</a> --}}
                                            @endif
                                        </ul>
                                    </li>
                                @endif

                                @if (Auth::user()->role == 'admin' ||
                                        Auth::user()->role == 10 ||
                                        Auth::user()->role == 90 ||
                                        Auth::user()->email == 'afiliaciones' ||
                                        in_array('1', array_column($permisos, 'codigo')))
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" role="button"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Aportes
                                        </a>
                                        <ul class="dropdown-menu">
                                            @if (Auth::user()->role == 'admin' ||
                                                    Auth::user()->role == 10 ||
                                                    Auth::user()->role == 90 ||
                                                    Auth::user()->email == 'afiliaciones')
                                                <li><a class="dropdown-item"
                                                        href="{{ route('afip.impagos.index') }}">Afi. sin Aportes ni
                                                        DDJJ</a></li>
                                            @endif
                                            @if (Auth::user()->role == 'admin')
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">Exportacion AFIP</a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('afip.reporte.panel') }}">Balance:
                                                                Extracto - Transf. Diaria - Transf. Externa</a></li>
                                                        <li><button class="dropdown-item" data-toggle="modal"
                                                                data-target="#modal_form_afip_liquidacion_pdf">Liquid.
                                                                Pestador PDF</button></li>
                                                        <li><button class="dropdown-item" data-toggle="modal"
                                                                data-target="#modal_form_afip_excel_grupo">Liquid.
                                                                Pestador Excel</button></li>
                                                    </ul>
                                                </li>
                                            @endif
                                            @if (Auth::user()->role == 'admin')
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">Transf. Diarias</a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('afip.transferencias-diarias.panel') }}">Panel</a>
                                                        </li>
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('afip.transferencias-diarias.archivos') }}">Importacion</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            @endif
                                            @if (Auth::user()->role == 'admin')
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">Transf. Externas</a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('afip.transferencias-externas.panel') }}">Panel
                                                                Hosp.</a></li>
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('afip.transferencias-externas.archivos') }}">Importacion</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            @endif
                                            @if (Auth::user()->role == 'admin')
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">DDJJ Nominas</a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('afip.ddjj-nominas.panel') }}">Panel</a>
                                                        </li>
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('afip.ddjj-nominas.archivos') }}">Importacion</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            @endif
                                            @if (Auth::user()->role == 'admin')
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">DDJJ Padron</a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('afip.ddjj-padron.panel') }}">Panel</a>
                                                        </li>
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('afip.ddjj-padron.panel-convenio') }}">Panel
                                                                Convenio</a></li>
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('afip.ddjj-padron.archivos') }}">Importacion</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            @endif
                                            @if (Auth::user()->role == 'admin')
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">Extracto Diario</a>
                                                    <ul class="dropdown-menu">
                                                        <!--
                                                <li><a class="dropdown-item" href="{{ route('afip.extracto-diario.panel') }}">Panel Detallado</a></li>
                                                <li><a class="dropdown-item" href="{{ route('afip.extracto-diario.panel-2') }}">Panel Resumen</a></li>
                                                -->
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('afip.extracto-diario.panel-2') }}">Ingresos
                                                                AFIP</a></li>
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('afip.extracto-diario.archivos') }}">Importacion</a>
                                                        </li>
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('afip.extracto-diario.abm') }}">Codigos</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            @endif
                                            @if (Auth::user()->role == 'admin')
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">Ingresos Especiales</a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('ingresos-especiales.archivos') }}">Importacion</a>
                                                        </li>
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('ingresos-especiales.panel') }}">Panel</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            @endif
                                            @if (Auth::user()->role == 'admin')
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">OSDE</a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('aportes.osde.archivo') }}">Importacion</a>
                                                        </li>
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('aportes.osde.panel') }}">Panel</a>
                                                        </li>
                                                        <!--<li><a class="dropdown-item" href="{{ route('aportes.osde.control') }}">Control</a></li>-->
                                                    </ul>
                                                </li>
                                            @endif
                                            @if (Auth::user()->role == 'admin' || Auth::user()->email == 'afiliaciones')
                                                <li class="dropdown-submenu">
                                                    <a href="#" role="button" data-toggle="dropdown"
                                                        class="dropdown-item dropdown-toggle">Verificacion Aportes</a>
                                                    <ul class="dropdown-menu">
                                                        <li><button class="dropdown-item" data-toggle="modal"
                                                                data-target="#modal_form_cuil_date_afip_cuil_pdf">Aportes
                                                                por CUIL</button></li>
                                                        <li><button class="dropdown-item" data-toggle="modal"
                                                                data-target="#modal_form_cuit_date_afip_cuit_pdf">Aportes
                                                                por CUIT</button></li>
                                                    </ul>
                                                </li>
                                                @if (Auth::user()->role == 'admin')
                                                    <li><a class="dropdown-item"
                                                            href="{{ route('aportes.nomenclatura.panel') }}">Nomenclaturas</a>
                                                    </li>
                                                @endif
                                                @if (Auth::user()->role == 'admin')
                                                    <li class="dropdown-submenu">
                                                        <a href="#" role="button" data-toggle="dropdown"
                                                            class="dropdown-item dropdown-toggle">DDJJ Empresa</a>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item"
                                                                    href="{{ route('afip.empresa-ddjj.panel') }}">Panel</a>
                                                            </li>
                                                            <li><a class="dropdown-item"
                                                                    href="{{ route('afip.empresa-ddjj.archivos') }}">Importacion</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                @endif
                                                <hr />
                                    </li>
                                @endif
                                @if (Auth::user()->role == 'admin' ||
                                        Auth::user()->role == 10 ||
                                        Auth::user()->role == 90 ||
                                        Auth::user()->email == 'afiliaciones' ||
                                        in_array('2', array_column($permisos, 'codigo')))
                                    <li class="dropdown-submenu">
                                        <a href="#" role="button" data-toggle="dropdown"
                                            class="dropdown-item dropdown-toggle">OSSE</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item"
                                                    href="{{ route('aportes.osse.archivos') }}">Importacion</a></li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('aportes.osse.panel') }}">Panel</a></li>
                                            <!--<li><a class="dropdown-item" href="{{ route('aportes.osse.control') }}">Control</a></li>-->
                                        </ul>
                                    </li>
                                    <li class="dropdown-submenu">
                                        <a href="#" role="button" data-toggle="dropdown"
                                            class="dropdown-item dropdown-toggle">Rio IV</a>
                                        <ul class="dropdown-menu">
                                            <!--<li><a class="dropdown-item" href="{{ route('aportes.rio4.archivos') }}">Importacion</a></li>-->
                                            <li><a class="dropdown-item"
                                                    href="{{ route('aportes.rio4.archivos-emos') }}">Importacion
                                                    EMOS</a></li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('aportes.rio4.panel') }}">Panel</a></li>
                                            <!--<li><a class="dropdown-item" href="{{ route('aportes.rio4.control') }}">Control</a></li>-->
                                        </ul>
                                    </li>
                                    <li class="dropdown-submenu">
                                        <a href="#" role="button" data-toggle="dropdown"
                                            class="dropdown-item dropdown-toggle">Justo Daract</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item"
                                                    href="{{ route('aportes.justo-daract.archivos') }}">Importacion</a>
                                            </li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('aportes.justo-daract.panel') }}">Panel</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown-submenu">
                                        <a href="#" role="button" data-toggle="dropdown"
                                            class="dropdown-item dropdown-toggle">Villa Mercedes</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item"
                                                    href="{{ route('aportes.villa-mercedes.archivos') }}">Importacion</a>
                                            </li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('aportes.villa-mercedes.panel') }}">Panel</a></li>
                                        </ul>
                                    </li>
                                @endif
                                @if (Auth::user()->role == 'admin' || Auth::user()->role == 10 || Auth::user()->role == 90)
                                    <!--
                                        <li class="dropdown-submenu">
                                            <a href="#" role="button" data-toggle="dropdown" class="dropdown-item dropdown-toggle">No Afip</a>
                                            <ul class="dropdown-menu">
                                                <li><button class="dropdown-item" data-toggle="modal" data-target="#importacionAportesNoAfipModal">Import. CSV</button></li>
                                                <li><a class="dropdown-item" href="{{ route('aportes.no-afip.show-insert') }}">Import. Manual</a></li>
                                                <li><a class="dropdown-item" href="{{ route('aportes.no-afip.panel') }}">Panel</a></li>
                                                <li><a class="dropdown-item" href="{{ route('aportes.no-afip.empresas') }}">Empresas</a></li>
                                            </ul>
                                        </li>
                                        -->
                                    <li>
                                        <hr />
                                    </li>
                                    <li class="dropdown-submenu">
                                        <a href="#" role="button" data-toggle="dropdown"
                                            class="dropdown-item dropdown-toggle">Banco Nacion</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item"
                                                    href="{{ route('aportes.banco-nacion.panel', ['type' => 1]) }}">Panel
                                                    Trasn. Mas.</a></li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('aportes.banco-nacion.panel', ['type' => 2]) }}">Panel
                                                    Trans. Mas. 2</a></li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('aportes.banco-nacion.camatran-v5-panel') }}">Tran.
                                                    Mas.</a></li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('aportes.banco-nacion.transferencia-masiva-2-panel') }}">Tran.
                                                    Mas. 2</a></li>
                                        </ul>
                                    </li>
                                    <!--
                                        <li class="dropdown-submenu">
                                            <a href="#" role="button" data-toggle="dropdown" class="dropdown-item dropdown-toggle">Banco Nacion<br/>Transferencias Masivas</a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="{{ route('aportes.banco-nacion.camatran-v5-panel') }}">Transferencias Masivas</a></li>
                                                <li><a class="dropdown-item" href="{{ route('aportes.banco-nacion.contactos-panel') }}">Cuentas Creditos</a></li>
                                                <li><a class="dropdown-item" href="{{ route('aportes.banco-nacion.camacred-panel') }}">Camacred</a></li>
                                            </ul>
                                        </li>
                                        -->
                                @endif
                            </ul>
                            </li>
                            @endif
                            @if (Auth::user()->role == 'admin' || Auth::user()->role == 10 || Auth::user()->email == 'afiliaciones')
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" role="button"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        SSS
                                    </a>

                                    <ul class="dropdown-menu">
                                        @if (Auth::user()->role == 'admin' || Auth::user()->role == 10)
                                            <li class="dropdown-submenu">
                                                <a href="#" role="button" data-toggle="dropdown"
                                                    class="dropdown-item dropdown-toggle">Novedades a la SSS</a>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item"
                                                            href="{{ route('file-sss-exportacion.index') }}">Export ->
                                                            Aplicativo Padron SSS</a>
                                                    </li>
                                                    <li><a class="dropdown-item"
                                                            href="{{ route('file-sss-exportacion.archivos-enviados') }}">Import
                                                            -> Sistema OSSFENTOS</a></li>

                                                </ul>
                                            </li>
                                            <li class="dropdown-submenu">
                                                <a href="#" role="button" data-toggle="dropdown"
                                                    class="dropdown-item dropdown-toggle">Aceptados Rechazados</a>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item"
                                                            href="{{ route('file-sss-aceptados-rechazados.panel') }}">Panel</a>
                                                    </li>
                                                    <li><a class="dropdown-item"
                                                            href="{{ route('file-sss-aceptados-rechazados.index') }}">Importacion</a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="{{ route('file-sss-exportacion.aceptados-rechazados-enviados') }}">Novedades
                                                    a la SSS Vs Aceptados Rechazados</a>
                                            </li>
                                            <li>
                                                <hr />
                                            </li>
                                        @endif
                                        <li class="dropdown-submenu">
                                            <a href="#" role="button" data-toggle="dropdown"
                                                class="dropdown-item dropdown-toggle">Novedades Recibidas SSS</a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item"
                                                        href="{{ route('file-sss.panel') }}">Panel</a></li>
                                                <li><a class="dropdown-item"
                                                        href="{{ route('file-sss.index') }}">Importacion</a></li>
                                            </ul>
                                        </li>
                                        <li class="dropdown-submenu">
                                            <a href="#" role="button" data-toggle="dropdown"
                                                class="dropdown-item dropdown-toggle">Opciones</a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item"
                                                        href="{{ route('file-sss-opciones.panel') }}">Panel</a></li>
                                                <li><a class="dropdown-item"
                                                        href="{{ route('file-sss-opciones.archivos') }}">Importacion</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="dropdown-submenu">
                                            <a href="#" role="button" data-toggle="dropdown"
                                                class="dropdown-item dropdown-toggle">Desempleo</a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item"
                                                        href="{{ route('file-sss-desempleo.panel') }}">Panel</a></li>
                                                <li><a class="dropdown-item"
                                                        href="{{ route('file-sss-desempleo.archivos') }}">Importacion</a>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                            @endif
                            @if (Auth::user()->role == 'admin' ||
                                    Auth::user()->role == 10 ||
                                    in_array('5', array_column($permisos, 'codigo')) ||
                                    in_array('6', array_column($permisos, 'codigo')))
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" role="button"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Cta. Cc.
                                    </a>
                                    <ul class="dropdown-menu">
                                        @if (in_array('5', array_column($permisos, 'codigo')) || Auth::user()->role == 'admin' || Auth::user()->role == 10)
                                            <li><a class="dropdown-item"
                                                    href="{{ route('cuenta-corriente.panel') }}">Panel Cta. Cc.</a>
                                            </li>
                                            <!--<li><a class="dropdown-item" href="{{ route('factura-hospital.panel-get') }}">Buscar Factura Hospital</a></li>-->
                                            <li><a class="dropdown-item"
                                                    href="{{ route('cuenta-corriente.create-document-get') }}">Ingresar
                                                    Documento</a></li>
                                        @endif
                                        @if (in_array('5', array_column($permisos, 'codigo')) ||
                                                in_array('6', array_column($permisos, 'codigo')) ||
                                                Auth::user()->role == 'admin' ||
                                                Auth::user()->role == 10)
                                            <li class="dropdown-submenu">
                                                <a href="#" role="button" data-toggle="dropdown"
                                                    class="dropdown-item dropdown-toggle">Emisor Factura</a>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item"
                                                            href="{{ route('hospital.create-institucion') }}">Nuevo</a>
                                                    </li>
                                                    <li><a class="dropdown-item"
                                                            href="{{ route('hospital.listado-institucion') }}">Listado</a>
                                                    </li>
                                                </ul>
                                            </li>
                                        @endif
                                    </ul>
                                </li>
                            @endif
                            @if (Auth::user()->role == 'admin' || Auth::user()->email == 'afiliaciones')
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" role="button"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Empresa
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('empresa-acta.nueva-acta') }}">
                                                Nueva Acta
                                            </a>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="{{ route('empresa.index', ['submit' => 'empresas-cargadas']) }}">CUIT</a>
                                        </li>
                                        <li><a class="dropdown-item " href="{{ route('empresa.create') }}">Agregar
                                                Empresa</a></li>
                                        <li>
                                            <button type="button" class="dropdown-item" data-toggle="modal"
                                                data-target="#exportar">
                                                Exp. Credenciales
                                            </button>
                                        </li>
                                        @if (Auth::user()->role == 'admin')
                                            <li><a class="dropdown-item"
                                                    href="{{ route('empresa.panel-campo') }}">Campo</a></li>
                                        @endif
                                        <li><a class="dropdown-item"
                                                href="{{ route('empresa.comparativo') }}">Comparativo AFIP /
                                                OSFFENTOS</a></li>
                                    </ul>
                                </li>
                            @endif
                            {{-- TABLAS  --}}
                            @if (false &&
                                    Auth::user() &&
                                    Auth::user()->role &&
                                    (Auth::user()->role == 0 ||
                                        Auth::user()->role == 30 ||
                                        Auth::user()->role == 40 ||
                                        Auth::user()->role == 'admin'))
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownTablas"
                                        role="button" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        Tablas
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="navbarDropdownTablas">
                                        @if (Auth::user()->role == 'admin')
                                            <!--
                                            <a class="dropdown-item" href="{{ route('manage-estado-civil.index') }}">Estado Civil</a>
                                            <a class="dropdown-item" href="{{ route('manage-nacionalidad.index') }}">Nacionalidad</a>
                                            <a class="dropdown-item" href="{{ route('manage-provincia.index') }}">Provincia</a>
                                            <a class="dropdown-item" href="{{ route('manage-localidad.index') }}">Localidad</a>
                                            <a class="dropdown-item" href="{{ route('manage-tipo-domicilio.index') }}">Tipo Domicilio</a>
                                            <a class="dropdown-item" href="{{ route('manage-tipo-situacion.index') }}">Tipo Situacion</a>
                                            <a class="dropdown-item" href="{{ route('manage-tipo-beneficiario.index') }}">Tipo Beneficiario</a>
                                            <a class="dropdown-item" href="{{ route('manage-tipo-incapacidad.index') }}">Tipo Discapacidad</a>
                                            <a class="dropdown-item" href="{{ route('manage-tipo-documento.index') }}">Tipo Documento</a>
                                            <a class="dropdown-item" href="{{ route('manage-tipo-parentesco.index') }}">Tipo Parentesco</a>
                                            <a class="dropdown-item" href="{{ route('manage-tipo-file.index') }}">Tipo Archivo</a>
                                            
                                            <a class="dropdown-item" href="{{ route('manage-obra-social.index') }}">Obra Social</a>
                                        -->

                                            <a class="dropdown-item"
                                                href="{{ route('manage-filial.index') }}">Filial</a>
                                            <a class="dropdown-item"
                                                href="{{ route('manage-grupo.index') }}">Grupo</a>
                                            <a class="dropdown-item"
                                                href="{{ route('manage-sub-grupo.index') }}">Sub Grupo</a>
                                            {{-- <a class="dropdown-item" href="{{ route('afip.manage-empresa.index') }}">Empresa</a> --}}
                                        @endif
                                        @if (Auth::user()->role == 0 || Auth::user()->role == 30 || Auth::user()->role == 40)
                                            <a class="dropdown-item"
                                                href="{{ route('manage-entidad.index') }}">Entidad</a>
                                            <a class="dropdown-item"
                                                href="{{ route('manage-entidad-tipo.index') }}">Entidad Categoria</a>
                                            <a class="dropdown-item"
                                                href="{{ route('manage-entidad-sub-tipo.index') }}">Entidad
                                                Sub-Categoria</a>
                                        @endif
                                    </div>
                                </li>
                            @endif
                            @if (Auth::user()->role === 0)
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('manage-user.index') }}">Usuarios</a>
                                </li>
                            @endif
                            </ul>

                        </div>
                    </nav>
                </div>

                <!-- Settings Dropdown -->
                <div class="hidden sm:flex sm:items-center sm:ml-6">
                    <x-jet-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <button
                                    class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition duration-150 ease-in-out">
                                    <img class="h-8 w-8 rounded-full object-cover"
                                        src="{{ Auth::user()->profile_photo_url }}"
                                        alt="{{ Auth::user()->name }}" />
                                </button>
                            @else
                                <button
                                    class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                    <div>{{ Auth::user()->name }}</div>

                                    <div class="ml-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            <!-- Account Management -->
                            <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ __('Manage Account') }}
                            </div>

                            <x-jet-dropdown-link href="{{ route('profile.show') }}">
                                {{ __('Perfil') }}
                            </x-jet-dropdown-link>

                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                <x-jet-dropdown-link href="{{ route('api-tokens.index') }}">
                                    {{ __('API Tokens') }}
                                </x-jet-dropdown-link>
                            @endif
                            <div class="border-t border-gray-100"></div>

                            <!-- Team Management -->
                            @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                                <div class="block px-4 py-2 text-xs text-gray-400">
                                    {{ __('Manage Team') }}
                                </div>

                                <!-- Team Settings -->
                                <x-jet-dropdown-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}">
                                    {{ __('Team Settings') }}
                                </x-jet-dropdown-link>

                                @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                                    <x-jet-dropdown-link href="{{ route('teams.create') }}">
                                        {{ __('Create New Team') }}
                                    </x-jet-dropdown-link>
                                @endcan

                                <div class="border-t border-gray-100"></div>

                                <!-- Team Switcher -->
                                <div class="block px-4 py-2 text-xs text-gray-400">
                                    {{ __('Switch Teams') }}
                                </div>

                                @foreach (Auth::user()->allTeams() as $team)
                                    <x-jet-switchable-team :team="$team" />
                                @endforeach

                                <div class="border-t border-gray-100"></div>
                            @endif

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-jet-dropdown-link href="{{ route('logout') }}"
                                    onclick="event.preventDefault();
                                                                this.closest('form').submit();">
                                    {{ __('Salir') }}
                                </x-jet-dropdown-link>
                            </form>
                        </x-slot>
                    </x-jet-dropdown>
                </div>

                <!-- Hamburger -->
                <div class="-mr-2 flex items-center sm:hidden">
                    <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Responsive Navigation Menu -->
        <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
            <div class="pt-2 pb-3 space-y-1">
                <x-jet-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-jet-responsive-nav-link>
            </div>

            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="flex items-center px-4">
                    <div class="flex-shrink-0">
                        <img class="h-10 w-10 rounded-full" src="{{ Auth::user()->profile_photo_url }}"
                            alt="{{ Auth::user()->name }}" />
                    </div>

                    <div class="ml-3">
                        <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <div class="mt-3 space-y-1">
                    <!-- Account Management -->
                    <x-jet-responsive-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
                        {{ __('Profile') }}
                    </x-jet-responsive-nav-link>

                    @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                        <x-jet-responsive-nav-link href="{{ route('api-tokens.index') }}" :active="request()->routeIs('api-tokens.index')">
                            {{ __('API Tokens') }}
                        </x-jet-responsive-nav-link>
                    @endif

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-jet-responsive-nav-link href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                            {{ __('Logout') }}
                        </x-jet-responsive-nav-link>
                    </form>

                    <!-- Team Management -->
                    @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                        <div class="border-t border-gray-200"></div>

                        <div class="block px-4 py-2 text-xs text-gray-400">
                            {{ __('Manage Team') }}
                        </div>

                        <!-- Team Settings -->
                        <x-jet-responsive-nav-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}"
                            :active="request()->routeIs('teams.show')">
                            {{ __('Team Settings') }}
                        </x-jet-responsive-nav-link>

                        <x-jet-responsive-nav-link href="{{ route('teams.create') }}" :active="request()->routeIs('teams.create')">
                            {{ __('Create New Team') }}
                        </x-jet-responsive-nav-link>

                        <div class="border-t border-gray-200"></div>

                        <!-- Team Switcher -->
                        <div class="block px-4 py-2 text-xs text-gray-400">
                            {{ __('Switch Teams') }}
                        </div>

                        @foreach (Auth::user()->allTeams() as $team)
                            <x-jet-switchable-team :team="$team" component="jet-responsive-nav-link" />
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </nav>
</span>
