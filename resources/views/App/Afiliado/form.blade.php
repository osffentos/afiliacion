<x-app-layout>
    <?php
    //dd($viewData);
    //dd($viewData['codigo_postal']);
    $user = Illuminate\Support\Facades\Auth::user();
    
    $keyFiles = 0;
    $isOwner = false;
    $isAdafi = false;
    $isCreating = false;
    $movIsTitular = false;
    $movIsAdherente = false;
    $movIsModifyTitular = false;
    $movIsModifyAdherente = false;
    $isAdherente = false;
    $editing = false;
    $havePermission = true;
    $par0305 = isset($viewData['item']['tipo_parentesco_code']) && ($viewData['item']['tipo_parentesco_code'] == '03' || $viewData['item']['tipo_parentesco_code'] == '05') ? true : false;
    $incap01 = isset($viewData['item']['tipo_incapacidad_code']) && $viewData['item']['tipo_incapacidad_code'] == '01' ? true : false;
    
    if (!isset($viewData['itemConsultas'])) {
        $viewData['itemConsultas'] = false;
    }
    if (!isset($viewData['entidad'])) {
        $viewData['entidad'] = false;
    }
    if (!isset($viewData['item'])) {
        $viewData['item'] = false;
    } else {
        if (!isset($viewData['item']['tipo'])) {
            $viewData['item']['tipo'] = false;
        }
        if (!isset($viewData['item']['created_by'])) {
            $viewData['item']['created_by'] = false;
        }
        if (!isset($viewData['item']['origen'])) {
            $viewData['item']['origen'] = false;
        }
        if (!isset($viewData['item']['item_id'])) {
            $viewData['item']['item_id'] = false;
        }
        if (!isset($viewData['item']['movimiento_id'])) {
            $viewData['item']['movimiento_id'] = false;
        }
        if (!isset($viewData['item']['numero_expediente'])) {
            $viewData['item']['numero_expediente'] = false;
        }
        if (!isset($viewData['item']['lastAltaSistema'])) {
            $viewData['item']['lastAltaSistema'] = false;
        }
        if (!isset($viewData['item']['lastBajaSistema'])) {
            $viewData['item']['lastBajaSistema'] = false;
        }
        if (!isset($viewData['item']['lastModificacionSistema'])) {
            $viewData['item']['lastModificacionSistema'] = false;
        }
        if (!isset($viewData['item']['lastAltaSss'])) {
            $viewData['item']['lastAltaSss'] = false;
        }
        if (!isset($viewData['item']['lastBajaSss'])) {
            $viewData['item']['lastBajaSss'] = false;
        }
        if (!isset($viewData['item']['lastModificacionSss'])) {
            $viewData['item']['lastModificacionSss'] = false;
        }
        if (!isset($viewData['item']['lastAltaSssRecive'])) {
            $viewData['item']['lastAltaSssRecive'] = false;
        }
        if (!isset($viewData['item']['lastBajaSssRecive'])) {
            $viewData['item']['lastBajaSssRecive'] = false;
        }
        if (!isset($viewData['item']['lastModificacionSssRecive'])) {
            $viewData['item']['lastModificacionSssRecive'] = false;
        }
    }
    if (!isset($viewData['itemMovimiento'])) {
        $viewData['itemMovimiento'] = false;
    }
    if (!isset($viewData['oldAfiliado'])) {
        $viewData['oldAfiliado'] = false;
    }
    if ($user->name == 'afiaportes') {
        $user->role = 10;
    }
    if ($viewData['itemMovimiento'] && $viewData['itemMovimiento']['created_by'] == $user->id) {
        $isOwner = true;
    }
    if ($user->role == 10 || $user->role == 'admin') {
        $isAdafi = true;
    }
    if ($viewData['action'] == 'mov-alta-titular' || $viewData['action'] == 'mov-alta-adherente' || ($viewData['itemMovimiento'] && $viewData['itemMovimiento']['status'] == 'creacion')) {
        $isCreating = true;
        if ($viewData['action'] == 'mov-alta-adherente') {
            $movIsAdherente = true;
        }
        if ($viewData['action'] == 'mov-alta-titular') {
            $movIsTitular = true;
        }
    }
    if ($viewData['action'] == 'mov-show') {
        if ($viewData['action'] == 'mov-alta-titular' || $viewData['item']['tipo'] == 'mov-alta-titular') {
            $movIsTitular = true;
        }
        if ($viewData['action'] == 'mov-alta-adherente' || $viewData['item']['tipo'] == 'mov-alta-adherente') {
            $movIsAdherente = true;
        }
        if ($viewData['action'] == 'mov-modificacion' || ($viewData['item']['tipo'] == 'mov-modificacion' && $viewData['item']['tipo_parentesco_code'] == '00')) {
            $movIsModifyTitular = true;
        }
        if ($viewData['action'] == 'mov-modificacion' || ($viewData['item']['tipo'] == 'mov-modificacion' && $viewData['item']['tipo_parentesco_code'] != '00')) {
            $movIsModifyAdherente = true;
        }
    }
    if ($viewData['action'] == 'mov-alta-adherente' || ($viewData['item']['tipo_parentesco_code'] && $viewData['item']['tipo_parentesco_code'] != '00')) {
        $isAdherente = true;
    }
    if ($viewData['action'] == 'mov-alta-titular' || $viewData['action'] == 'mov-alta-adherente' || $viewData['action'] == 'mov-modificacion' || ($viewData['itemMovimiento'] && $viewData['itemMovimiento']['status'] != 'rechazado' && $viewData['itemMovimiento']['status'] != 'aprobado')) {
        $editing = true;
    }
    if ($user->role == 10 || !$viewData['item'] || ($user->role == 20 && $viewData['item']['filial_code'] == $user->filial)) {
        $havePermission = true;
    }
    if ($viewData['action'] == 'mov-modificacion') {
        if ($viewData['item']['tipo_parentesco_code'] == '00') {
            $movIsModifyTitular = true;
        } else {
            $movIsModifyAdherente = true;
        }
    }
    
    ?>
    <script type="text/javascript">
        jQuery(document).ready(function() {
            jQuery('#form-alta-afiliado input, #form-alta-afiliado button, #form-alta-afiliado select').focus(
                function() {
                    var footerHeight = 300;
                    var element = jQuery(this);
                    if (element.offset().top - (jQuery(window).scrollTop()) >
                        (jQuery(window).height() - footerHeight)) {
                        jQuery('html, body').animate({
                            scrollTop: element.offset().top - (jQuery(window).height() - footerHeight)
                        }, 200);
                    }
                });
        });
        var action = "<?php echo $viewData['action']; ?>";
        var user_id = "<?php echo $user->id; ?>";
        var user_name = "<?php echo $user->name; ?>";
    </script>

    <x-slot name="header">
        @include('App.Partials.navbar-afiliado', [
            'action' => $viewData['action'],
            'afiliado_id' => $viewData['item']['id'] ? $viewData['item']['id'] : '',
            'updated_at' => $viewData['item']['updated_at'] ? $viewData['item']['updated_at'] : '',
            'active' => 'afiliado',
            'filial_code' => $viewData['item']['filial_code'] ? $viewData['item']['filial_code'] : '',
            'origen' => $viewData['item']['origen'] ? $viewData['item']['origen'] : '',
        ])
    </x-slot>

    <script type="text/javascript">
        var action = "<?php echo $viewData['action']; ?>";
        var user_id = "<?php echo $user->id; ?>"
        var user_name = "<?php echo $user->name; ?>"
    </script>

    @if (Auth::user()->role != 20 && Auth::user()->role != 'consulta_padron')
        <div class="fixed-bottom px-5 py-4 bg-dark text-white footer">
            <div class="container">
                @if ($viewData['itemMovimiento'] && $viewData['itemMovimiento']['status'] == 'aprobado')
                    <span class="font-weight-bold text-success">
                        Formulario Alta/Modificacion Aprobado
                    </span>
                @endif
                @if ($viewData['itemMovimiento'] && $viewData['itemMovimiento']['status'] == 'rechazado')
                    <span class="font-weight-bold text-danger">
                        Formulario Alta/Modificacion Rechazado
                    </span>
                @endif
                @if ($viewData['itemMovimiento'] && $viewData['itemMovimiento']['status'] == 'revision')
                    <span class="font-weight-bold text-warning">
                        Formulario Alta/Modificacion en Revision
                    </span>
                @endif
                @if ($viewData['itemMovimiento'] && $viewData['itemMovimiento']['status'] == 'pendiente')
                    <span class="font-weight-bold text-warning">
                        Formulario Alta/Modificacion Pendiente
                    </span>
                @endif
                @if (!$havePermission && $user->filial != 99)
                    <span class="font-weight-bold text-warning">
                        Afiliado pertenece a otra delegacion.
                    </span>
                @endif

                <a class="btn btn-warning float-right mx-2" href="javascript: window.close();">Cerrar Ventana</a>
                {{--
            <a class="btn btn-warning float-right mx-2" href="{{ route('novedades.get-index', ['sub_page' => 'recibidas']) }}">Cancelar</a>
            --}}

                @if ($viewData['action'] == 'afiliado-show')
                    @if ($viewData['item']['tipo_parentesco_code'] != '00' && $viewData['titularActivo'] == false)
                        <span class="font-weight-bold text-warning">
                            El titular esta dado de baja.
                        </span>
                    @endif

                    <a class="btn {{ $havePermission ? 'btn-warning' : 'btn-secondary' }} float-right mx-2"
                        href="{{ $havePermission ? route('afiliado-movimiento.create-modify', ['afiliado_id' => $viewData['item']['id']]) : '' }}">{{ $isAdafi ? 'Editar Formulario' : 'Solicitar Modificacion' }}
                    </a>

                    @if (
                        $viewData['action'] == 'afiliado-show' &&
                            $viewData['item']['activo'] == false &&
                            ($viewData['item']['tipo_parentesco_code'] == '00' ||
                                ($viewData['item']['tipo_parentesco_code'] != '00' && $viewData['titularActivo'] == true)))
                        <a class="btn {{ $havePermission && $viewData['titularActivo'] ? 'btn-success' : 'btn-secondary' }} float-right"
                            href="{{ $havePermission && $viewData['titularActivo'] ? route('afiliado.alta-baja-afiliado-sistema.panel', ['afiliado_id' => $viewData['item']['id'], 'tipo' => 'alta']) : '' }}">
                            {{ $isAdafi ? 'Reincorporar' : 'Solicitar Reincorporacion' }}
                        </a>
                    @endif

                    @if (
                        $viewData['action'] == 'afiliado-show' &&
                            $viewData['item']['activo'] == true &&
                            ($viewData['item']['tipo_parentesco_code'] == '00' ||
                                ($viewData['item']['tipo_parentesco_code'] != '00' && $viewData['titularActivo'] == true)))
                        <a class="btn {{ $havePermission ? 'btn-danger' : 'btn-secondary' }} float-right mx-2"
                            href="{{ $havePermission ? route('afiliado.alta-baja-afiliado-sistema.panel', ['afiliado_id' => $viewData['item']['id'], 'tipo' => 'baja']) : '' }}">
                            {{ $isAdafi ? 'Dar de Baja' : 'Solicitar Baja' }}
                        </a>
                    @endif
                @endif
                <div class="float-right flex items-center justify-end">
                    @if (
                        $isAdafi &&
                            $viewData['action'] == 'mov-show' &&
                            $viewData['itemMovimiento'] &&
                            $viewData['itemMovimiento']['status'] != 'rechazado' &&
                            $viewData['itemMovimiento']['status'] != 'aprobado')
                        <button form="form-alta-afiliado" class="btn btn-success mx-2" type="submit" value="guardar"
                            onclick="storeMovimiento(event)">
                            Guardar
                        </button>
                    @endif
                    @if ($isAdafi && $viewData['itemMovimiento'])
                        @if ($viewData['itemMovimiento']['status'] == 'pendiente' || $viewData['itemMovimiento']['status'] == 'revision')
                            <button form="form-alta-afiliado" class="btn btn-primary mx-2" type="submit"
                                value="revision" onclick="storeMovimiento(event)">
                                Mandar a Revision
                            </button>
                            <button form="form-alta-afiliado" class="btn btn-danger mx-2" type="submit"
                                value="rechazado" onclick="storeMovimiento(event)">
                                Rechazar
                            </button>
                            <button form="form-alta-afiliado" class="btn btn-success mx-2" type="submit"
                                value="aprobado" onclick="storeMovimiento(event)">
                                Aprobar
                            </button>
                        @endif
                    @endif
                    @if ($isAdafi)
                        @if ($isCreating || $viewData['action'] == 'mov-modificacion')
                            @if ($viewData['item']['origen'])
                                <span class="mx-2">Fecha confirmacion SSS:</span>
                                <input required id="confirmacion_sss" title="Fecha SSS" form="form-alta-afiliado"
                                    class="form-control" type="date" name="confirmacion_sss"
                                    style="width: max-content;" />
                            @endif
                            @if (isset($viewData['item']['status']) && $viewData['item']['status'] == 'modi-a')
                                <button class="btn btn-primary ml-2" onclick="soloAprobarSSSDetalle();">
                                    Solo Fecha
                                </button>
                                <script type="text/javascript">
                                    function soloAprobarSSSDetalle() {
                                        if (!$('#confirmacion_sss').val()) {
                                            alert('Debe ingresar la fecha de confirmacion SSS.');
                                        } else {
                                            let routeSoloAprobarSSSDetalle =
                                                "{{ route('file-sss-detalle.update-status', ['origen' => $viewData['item']['origen'], 'status' => $viewData['item']['status'], 'item_id' => $viewData['item']['item_id'], 'confirmacion_sss' => 'p_confirmacion_sss', 'afiliado_id' => $viewData['item']['id']]) }}"
                                            routeSoloAprobarSSSDetalle = routeSoloAprobarSSSDetalle.replace('p_confirmacion_sss', $('#confirmacion_sss')
                                                .val());
                                            routeSoloAprobarSSSDetalle = routeSoloAprobarSSSDetalle.replace(/amp;/g, '');
                                            window.location.href = routeSoloAprobarSSSDetalle;
                                        }
                                    }
                                </script>
                            @endif
                            <button id="aprobarFormulario" class="btn btn-success mx-2" type="button"
                                onclick="submitForm(`{{ route('afiliado-movimiento.resolve') }}`,'¿Confirma que desea aprobar el formulario?')">
                                Aprobar Formulario
                            </button>
                        @endif
                    @endif
                    @if (!$isAdafi)
                        @if (
                            $movIsModifyTitular ||
                                $movIsModifyAdherente ||
                                $isCreating ||
                                $viewData['itemMovimiento']['status'] == 'pendiente' ||
                                $viewData['itemMovimiento']['status'] == 'revision')
                            <?php
                            $routeSolicitarAlta = route('afiliado-movimiento.store', ['action' => $viewData['action']]);
                            ?>
                            <button type="button" class="btn btn-danger mx-2" onclick="window.history.back();">
                                Cancelar
                            </button>
                            <button id="enviarFormulario" form="form-alta-afiliado" class="btn btn-success mx-2"
                                type="button"
                                onclick="submitForm('{{ $routeSolicitarAlta }}','{{ '¿Confirma que desea enviar el formulario?' }}')">
                                Enviar Formulario
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    @endif
    <div class="container mt-4" style="margin-bottom: 100px;">
        <form id="form-alta-afiliado" class="w-100" method="POST" enctype="multipart/form-data">
            @csrf
            <input name="action" hidden
                value="{{ $viewData['action'] == 'mov-show' ? $viewData['item']['tipo'] : $viewData['action'] }}" />
            <input name="btn_submit" id="btn_submit" hidden type="text" />
            @if ($viewData['item']['movimiento_id'])
                <input hidden id="movimiento_id" name="movimiento_id"
                    value="{{ $viewData['item']['movimiento_id'] }}" />
            @endif
            @if ($viewData['action'] == 'mov-alta-adherente')
                <input hidden value="{{ $viewData['item']['id'] }}" name="titular_id" />
            @endif
            @if ($viewData['action'] == 'mov-modificacion' || $viewData['item']['tipo'] == 'mov-modificacion')
                <input hidden value="{{ $viewData['item']['id'] }}" name="afiliado_id" />
            @endif
            @if ($viewData['item']['origen'] && $viewData['item']['item_id'])
                <input hidden value="{{ $viewData['item']['origen'] }}" name="origen" />
                <input hidden value="{{ $viewData['item']['item_id'] }}" name="item_id" />
                <input hidden value="{{ $viewData['item']['status'] }}" name="sss_status" />
                <input hidden value="true" name="redirectAfterSSS" />
            @endif
            @if ($viewData['action'] == 'mov-alta-adherente')
                <div class="text-center">
                    <h3>Familiar a cargo de:</h3>
                    <h3>{{ $viewData['item']['titular_apellido_nombre'] }}</h3>
                </div>
            @endif
            @if ($viewData['action'] == 'mov-show' && isset($viewData['item']['titular_id']))
                <div class="text-center">
                    @if (isset($viewData['item']['titular_id']))
                        <h3>Familiar a cargo de:</h3>
                        <h3><a
                                href="{{ route('afiliado.show', ['afiliado_id' => $viewData['item']['titular_id']]) }}">{{ $viewData['item']['titular_apellido_nombre'] }}</a>
                        </h3>
                    @else
                        <h3>Integrante de grupo familiar sin.</h3>
                    @endif
                </div>
            @endif
            <div>
                <h3 class="d-inline">
                    {{-- -
                    <u>Nro. Exp</u>:
                    @if ($viewData['item'] && $viewData['item']['numero_expediente'] && !isset($viewData['item']['afiliado_id']))
                        {{ $viewData['item']['numero_expediente'] }}
                    @endif
                    --}}
                    @if (
                        ($viewData['action'] == 'mov-alta-titular' || $viewData['action'] == 'mov-show') &&
                            !$viewData['item']['afiliado_id']
                    )
                        <input type="hidden" type="text" id="numero_expediente" name="numero_expediente"
                            maxlength="100" class="form-control d-inline" style="width: 133px"
                            {{ $editing ? '' : 'readonly=true' }}
                            value="{{ $viewData['item'] ? $viewData['item']['numero_expediente'] : '' }}" />
                    @endif
                    @if ($user->role == 40)
                        <button class="btn btn-success" data-toggle="modal"
                            data-target="#modal_modificar_numero_expediente" type="button">Editar</button>
                    @endif

                    @if ($viewData['action'] == 'mov-modificacion' || $viewData['action'] == 'mov-alta-titular')
                        <span class="float-right">
                            <div class="form-group">
                                <label>Novedad</label>
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="visible1" name="registrarNovedad"
                                        class="custom-control-input" value="1" checked>
                                    <label class="custom-control-label" for="visible1">
                                        Visible
                                    </label>
                                </div>

                                <div class="custom-control custom-radio">
                                    <input type="radio" id="visible0" name="registrarNovedad"
                                        class="custom-control-input" value="0">
                                    <label class="custom-control-label" for="visible0">
                                        No visible
                                    </label>
                                </div>
                            </div>
                        </span>
                    @endif
                </h3>
                @if ($viewData['action'] == 'afiliado-show')
                    @if ($viewData['item']['tipo_parentesco_code'] == '00')
                        <a class="float-right btn btn-success mr-2"
                            href="{{ route('afiliado.generate-pdf', ['afiliado_id' => $viewData['item']['id']]) }}"
                            target="_blank">
                            Exp. PDF
                        </a>
                    @else
                        @if (isset($viewData['item']['titular_id']))
                            <a class="float-right btn btn-primary mr-2"
                                href="{{ route('afiliado.show', ['afiliado_id' => $viewData['item']['titular_id']]) }}">
                                Ver Titular
                            </a>
                        @else
                            <h3 class="float-right btn btn-danger mr-2">Int. G. Fam. Sin Titular.</h3>
                        @endif
                    @endif
                @endif
            </div>
            <div class="{{ isset($viewData['item']['activo']) && $viewData['item']['activo'] == 0 ? 'bg-warning rounded p-1' : '' }}"
                style="width: max-content;">
                @if ($isAdherente)
                    <h3 class="d-inline">
                        <u>I.G.F.</u>:
                        <span id="header_name_afiliado">
                            {{ $viewData['item']['origen'] ? $viewData['item']['apellido_nombre'] : '' }}
                        </span>
                    </h3>
                @else
                    <h3 class="d-inline">
                        <u>Tit</u>:
                        <span id="header_name_afiliado">
                            {{ $viewData['item']['origen'] ? $viewData['item']['apellido_nombre'] : '' }}
                        </span>
                    </h3>
                @endif
                @if ($viewData['item'] && !$isCreating)
                    <h3 class="d-inline">{{ $viewData['item']['apellido_nombre'] }}</h3>
                    <h3 class="d-inline">&nbsp;&nbsp;|&nbsp;&nbsp;</h3>
                    <h3 class="d-inline"><u>Cuil</u>:{{ $viewData['item']['cuil'] }}</h3>
                @endif
            </div>

            <div class="row mt-3">
                <div class="col-12 col-md-2">
                    <div class="mt-4">
                        <label>Nro. Scis</label>
                        <?php
                        $codigo_scis = $viewData['item'] && ($viewData['action'] != 'mov-alta-adherente' || $viewData['item']['origen']) ? $viewData['item']['codigo_scis'] : old('codigo_scis');
                        
                        ?>
                        <input id="apellido_nombre" maxlength="100"
                            class="block w-full form-control {{ isset($viewData['oldAfiliado']) &&
                            $viewData['oldAfiliado'] != null &&
                            $viewData['oldAfiliado']['codigo_scis'] != $viewData['item']['codigo_scis']
                                ? 'bg-warning'
                                : '' }}"
                            type="text" name="codigo_scis" value="{{ $codigo_scis }}"
                            {{ $editing && ($movIsTitular || $movIsAdherente || $movIsModifyTitular || $movIsModifyAdherente)
                                ? ''
                                : 'readonly=true' }} />
                    </div>
                </div>
                <div class="col-12 col-md-10"></div>
                <div class="col-12 col-md-6">
                    <div class="mt-4">
                        <label>Apellido y Nombre</label>
                        <?php
                        $apellido_nombre = $viewData['item'] && ($viewData['action'] != 'mov-alta-adherente' || $viewData['item']['origen']) ? $viewData['item']['apellido_nombre'] : old('apellido_nombre');
                        ?>
                        <input id="apellido_nombre" required="true" maxlength="100"
                            class="block w-full form-control {{ isset($viewData['oldAfiliado']) &&
                            $viewData['oldAfiliado'] != null &&
                            $viewData['oldAfiliado']['apellido_nombre'] != $viewData['item']['apellido_nombre']
                                ? 'bg-warning'
                                : '' }}"
                            type="text" name="apellido_nombre" value="{{ $apellido_nombre }}" required
                            {{ $editing && ($movIsTitular || $movIsAdherente || $movIsModifyTitular || $movIsModifyAdherente)
                                ? ''
                                : 'readonly=true' }} />
                    </div>
                </div>
                @if ($isAdherente)
                    <div class="col-12 col-md-6">
                        <div class="mt-4">
                            <label for="cuil">Cuil Afiliado</label>
                            <input required minlength="11" maxlength="11" id="cuil"
                                class="block w-full form-control {{ isset($viewData['oldAfiliado']) &&
                                $viewData['oldAfiliado'] != null &&
                                $viewData['oldAfiliado']['cuil'] != $viewData['item']['cuil']
                                    ? 'bg-warning'
                                    : '' }}"
                                type="text" name="cuil"
                                value="{{ $viewData['item'] && ($viewData['action'] != 'mov-alta-adherente' || $viewData['item']['origen'])
                                    ? $viewData['item']['cuil']
                                    : old('cuil') }}"
                                required {{ $editing && ($isAdafi || $movIsAdherente) ? '' : 'readonly=true' }} />
                        </div>
                    </div>
                @endif
                <div class="col-12 col-md-6 mt-4 {{ $isAdherente ? 'd-none' : '' }}">
                    <label for="cuil_titular">
                        Cuil Titular
                    </label>
                    <input name="cuil_titular" required minlength="11" maxlength="11" id="cuil_titular"
                        class="block w-full form-control {{ isset($viewData['oldAfiliado']) &&
                        $viewData['oldAfiliado'] != null &&
                        $viewData['oldAfiliado']['cuil_titular'] != $viewData['item']['cuil_titular']
                            ? 'bg-warning'
                            : '' }}"
                        type="text"
                        value="{{ $viewData['item'] ? $viewData['item']['cuil_titular'] : old('cuil_titular') }}"
                        {{ $editing && ($movIsTitular || ($movIsModifyTitular && $isAdafi)) ? '' : 'readonly=true' }} />
                </div>
                @if ($viewData['action'] == 'afiliado-show')
                    <div class="col-12 col-md-3">
                        <div class="mt-4">
                            <label for="tipo_parentesco_code">Parentesco</label>
                            <input title="{{ $viewData['item']['tipo_parentesco_descripcion'] }}"
                                class="form-control {{ isset($viewData['oldAfiliado']) &&
                                $viewData['oldAfiliado'] != null &&
                                $viewData['oldAfiliado']['tipo_parentesco_descripcion'] != $viewData['item']['tipo_parentesco_descripcion']
                                    ? 'bg-warning'
                                    : '' }}"
                                value="{{ $viewData['item']['tipo_parentesco_code'] . ' - ' . $viewData['item']['tipo_parentesco_descripcion'] }}"
                                disabled />
                        </div>
                    </div>
                @else
                    @if ($isAdherente)
                        <div class="col-12 col-md-3">
                            <div class="mt-4">
                                <label for="tipo_parentesco_code">Parentesco</label>
                                <select required name="tipo_parentesco_code"
                                    class="form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['tipo_parentesco_code'] != $viewData['item']['tipo_parentesco_code'] ? 'bg-warning' : '' }}"
                                    required {{ $editing ? '' : 'readonly=true' }}
                                    style="{{ $editing ? '' : 'pointer-events: none;' }}">
                                    <option value="" hidden>Seleccionar</option>
                                    @foreach ($viewData['tipo_parentesco'] as $key => $fr_item)
                                        <option value="{{ $fr_item['codigo'] }}"
                                            {{ ($viewData['item'] && $viewData['item']['tipo_parentesco_code'] == $fr_item['codigo']) ||
                                            old('tipo_parentesco_code') == $fr_item['codigo']
                                                ? 'selected=true'
                                                : '' }}>
                                            {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif
                @endif
                <div class="col-12 col-md-3">
                    <div class="mt-4">
                        <label for="tipo_documento_code">Tipo Doc.</label>
                        @if ($viewData['action'] == 'afiliado-show')
                            <input class="form-control"
                                value="{{ $viewData['item']['tipo_documento_code'] . ' - ' . $viewData['item']['tipo_documento_descripcion'] }}"
                                disabled />
                        @else
                            <select required name="tipo_documento_code" maxlength="8"
                                class="form-control {{ isset($viewData['oldAfiliado']) &&
                                $viewData['oldAfiliado'] != null &&
                                $viewData['oldAfiliado']['tipo_documento_code'] != $viewData['item']['tipo_documento_code']
                                    ? 'bg-warning'
                                    : '' }}"
                                {{ $editing &&
                                ($movIsTitular || $movIsAdherente || (($movIsModifyTitular || $movIsModifyAdherente) && $isAdafi))
                                    ? ''
                                    : 'readonly=true' }}
                                style="{{ $editing && ($movIsTitular || $movIsAdherente || (($movIsModifyTitular || $movIsModifyAdherente) && $isAdafi)) ? '' : 'pointer-events: none;' }}">
                                <option value="" hidden>Seleccionar</option>
                                @foreach ($viewData['tipo_documento'] as $key => $fr_item)
                                    <option value="{{ $fr_item['codigo'] }}"
                                        {{ ($viewData['item'] &&
                                            $viewData['item']['tipo_documento_code'] == $fr_item['codigo'] &&
                                            ($viewData['action'] != 'mov-alta-adherente' || $viewData['item']['origen'])) ||
                                        old('tipo_documento_code') == $fr_item['codigo']
                                            ? 'selected=true'
                                            : '' }}>
                                        {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="mt-4">
                        <label for="numero_documento">Numero de Documento</label>
                        <?php
                        if (isset($viewData['entidad']) && $viewData['entidad']) {
                            $numero_documento = $viewData['entidad']['numero_documento'];
                        } else {
                            $numero_documento = $viewData['item'] && ($viewData['action'] != 'mov-alta-adherente' || $viewData['item']['origen']) ? $viewData['item']['numero_documento'] : old('numero_documento');
                        }
                        ?>
                        <input id="numero_documento" required minlength="8" maxlength="8"
                            class="block w-full form-control {{ isset($viewData['oldAfiliado']) &&
                            $viewData['oldAfiliado'] != null &&
                            $viewData['oldAfiliado']['numero_documento'] != $viewData['item']['numero_documento']
                                ? 'bg-warning'
                                : '' }}"
                            type="text" name="numero_documento" value="{{ $numero_documento }}"
                            {{ $editing &&
                            ($movIsTitular || $movIsAdherente || (($movIsModifyTitular || $movIsModifyAdherente) && $isAdafi))
                                ? ''
                                : 'readonly=true' }} />
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="mt-4">
                        <label for="estado_civil_code">Estado Civil</label>
                        @if ($viewData['action'] == 'afiliado-show')
                            <input
                                class="form-control {{ isset($viewData['oldAfiliado']) &&
                                $viewData['oldAfiliado'] != null &&
                                $viewData['oldAfiliado']['estado_civil_code'] != $viewData['item']['estado_civil_code']
                                    ? 'bg-warning'
                                    : '' }}"
                                value="{{ $viewData['item']['estado_civil_code'] . ' - ' . $viewData['item']['estado_civil_descripcion'] }}"
                                disabled />
                        @else
                            <select required name="estado_civil_code"
                                class="form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['estado_civil_code'] != $viewData['item']['estado_civil_code'] ? 'bg-warning' : '' }}"
                                {{ $editing ? '' : 'readonly=true' }}
                                style="{{ $editing ? '' : 'pointer-events: none;' }}">
                                <option value="" hidden>Seleccionar</option>
                                @foreach ($viewData['estado_civil'] as $key => $fr_item)
                                    <option value="{{ $fr_item['codigo'] }}"
                                        {{ ($viewData['item'] &&
                                            $viewData['item']['estado_civil_code'] == $fr_item['codigo'] &&
                                            ($viewData['action'] != 'mov-alta-adherente' || $viewData['item']['origen'])) ||
                                        old('estado_civil_code') == $fr_item['codigo']
                                            ? 'selected=true'
                                            : '' }}>
                                        {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="mt-4">
                        <label for="nacionalidad_code">Nacionalidad</label>

                        @if ($viewData['action'] == 'afiliado-show')
                            <input class="form-control"
                                value="{{ $viewData['item']['nacionalidad_code'] . ' - ' . $viewData['item']['nacionalidad_descripcion'] }}"
                                disabled />
                        @else
                            <select required name="nacionalidad_code"
                                class="form-control {{ isset($viewData['oldAfiliado']) &&
                                $viewData['oldAfiliado'] != null &&
                                $viewData['oldAfiliado']['nacionalidad_code'] != $viewData['item']['nacionalidad_code']
                                    ? 'bg-warning'
                                    : '' }}"
                                {{ $editing &&
                                ($movIsTitular || $movIsAdherente || (($movIsModifyTitular || $movIsModifyAdherente) && $isAdafi))
                                    ? ''
                                    : 'readonly=true' }}
                                style="{{ $editing && ($movIsTitular || $movIsAdherente || (($movIsModifyTitular || $movIsModifyAdherente) && $isAdafi)) ? '' : 'pointer-events: none;' }}">
                                <option value="" hidden>Seleccionar</option>
                                @foreach ($viewData['nacionalidad'] as $key => $fr_item)
                                    <option value="{{ $fr_item['codigo'] }}"
                                        {{ ($viewData['item'] &&
                                            $viewData['item']['nacionalidad_code'] == $fr_item['codigo'] &&
                                            ($viewData['action'] != 'mov-alta-adherente' || $viewData['item']['origen'])) ||
                                        old('nacionalidad_code') == $fr_item['codigo']
                                            ? 'selected=true'
                                            : '' }}
                                        {{ !$viewData['item'] && $fr_item['codigo'] == '012' ? 'selected=true' : '' }}
                                        {{ $viewData['action'] == 'mov-alta-adherente' && $fr_item['codigo'] == '012' ? 'selected=true' : '' }}>
                                        {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="mt-4">
                        <label for="tipo_sexo_code">Sexo</label>
                        @if ($viewData['action'] == 'afiliado-show')
                            <input class="form-control"
                                value="{{ $viewData['item']['tipo_sexo_code'] . ' - ' . $viewData['item']['tipo_sexo_descripcion'] }}"
                                disabled />
                        @else
                            <select required name="tipo_sexo_code"
                                class="form-control {{ isset($viewData['oldAfiliado']) &&
                                $viewData['oldAfiliado'] != null &&
                                $viewData['oldAfiliado']['tipo_sexo_code'] != $viewData['item']['tipo_sexo_code']
                                    ? 'bg-warning'
                                    : '' }}"
                                {{ $editing &&
                                ($movIsTitular || $movIsAdherente || (($movIsModifyTitular || $movIsModifyAdherente) && $isAdafi))
                                    ? ''
                                    : 'readonly=true' }}
                                style="{{ $editing && ($movIsTitular || $movIsAdherente || (($movIsModifyTitular || $movIsModifyAdherente) && $isAdafi)) ? '' : 'pointer-events: none;' }}">
                                <option value="" hidden>Seleccionar</option>
                                @foreach ($viewData['sexo'] as $key => $fr_item)
                                    <option value="{{ $fr_item['codigo'] }}"
                                        {{ ($viewData['item'] &&
                                            $viewData['item']['tipo_sexo_code'] == $fr_item['codigo'] &&
                                            ($viewData['action'] != 'mov-alta-adherente' || $viewData['item']['origen'])) ||
                                        old('tipo_sexo_code') == $fr_item['codigo']
                                            ? 'selected=true'
                                            : '' }}>
                                        {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="mt-4">
                        <label for="fecha_nacimiento">Fecha de Nac.</label>
                        <input id="fecha_nacimiento" required
                            class="block w-full form-control 
                                {{ isset($viewData['oldAfiliado']) &&
                                $viewData['oldAfiliado'] != null &&
                                $viewData['oldAfiliado']['fecha_nacimiento'] != $viewData['item']['fecha_nacimiento']
                                    ? 'bg-warning'
                                    : '' }}"
                            title="{{ isset($viewData['oldAfiliado']) &&
                            $viewData['oldAfiliado'] != null &&
                            $viewData['oldAfiliado']['fecha_nacimiento'] != $viewData['item']['fecha_nacimiento']
                                ? 'Anterior: ' . $viewData['oldAfiliado']['fecha_nacimiento']
                                : '' }}"
                            type="date" name="fecha_nacimiento"
                            value="{{ $viewData['item'] && $viewData['action'] != 'mov-alta-adherente'
                                ? $viewData['item']['fecha_nacimiento']
                                : old('fecha_nacimiento') }}"
                            {{ $editing &&
                            ($movIsTitular || $movIsAdherente || (($movIsModifyTitular || $movIsModifyAdherente) && $isAdafi))
                                ? ''
                                : 'readonly=true' }} />
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="mt-4">
                        <label for="tipo_incapacidad_code">Tipo Discapacidad</label>
                        @if ($viewData['action'] == 'afiliado-show')
                            <input
                                class="form-control {{ isset($viewData['oldAfiliado']) &&
                                $viewData['oldAfiliado'] != null &&
                                $viewData['oldAfiliado']['tipo_incapacidad_code'] != $viewData['item']['tipo_incapacidad_code']
                                    ? 'bg-warning'
                                    : '' }}"
                                value="{{ $viewData['item']['tipo_incapacidad_code'] . ' - ' . $viewData['item']['tipo_incapacidad_descripcion'] }}"
                                disabled />
                        @else
                            <select required name="tipo_incapacidad_code"
                                class="form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['tipo_incapacidad_code'] != $viewData['item']['tipo_incapacidad_code'] ? 'bg-warning' : '' }}"
                                {{ $editing ? '' : 'readonly=true' }}
                                style="{{ $editing ? '' : 'pointer-events: none;' }}">
                                <option value="" hidden>Seleccionar</option>
                                @foreach ($viewData['tipo_incapacidad'] as $key => $fr_item)
                                    <option value="{{ $fr_item['codigo'] }}"
                                        {{ ($viewData['item'] &&
                                            $viewData['item']['tipo_incapacidad_code'] == $fr_item['codigo'] &&
                                            ($viewData['action'] != 'mov-alta-adherente' || $viewData['item']['origen'])) ||
                                        old('tipo_incapacidad_code') == $fr_item['codigo']
                                            ? 'selected=true'
                                            : '' }}>
                                        {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                </div>
                <div
                    class="col-12 col-md-6 mt-4 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <label for="tipo_beneficiario_code">Tipo Beneficiario</label>
                    @if ($viewData['action'] == 'afiliado-show')
                        <input class="form-control"
                            value="{{ $viewData['item']['tipo_beneficiario_code'] . ' - ' . $viewData['item']['tipo_beneficiario_descripcion'] }}"
                            disabled />
                    @else
                        <select id="tipo_beneficiario_code" required name="tipo_beneficiario_code"
                            class="form-control {{ isset($viewData['oldAfiliado']) &&
                            $viewData['oldAfiliado'] != null &&
                            $viewData['oldAfiliado']['tipo_beneficiario_code'] != $viewData['item']['tipo_beneficiario_code']
                                ? 'bg-warning'
                                : '' }}"
                            {{ $editing && ($movIsTitular || ($movIsModifyTitular && $isAdafi)) ? '' : 'readonly=true' }}
                            style="{{ $editing && ($movIsTitular || ($movIsModifyTitular && $isAdafi)) ? '' : 'pointer-events: none;' }}">
                            <option value="" hidden>Seleccionar</option>
                            @foreach ($viewData['tipo_beneficiario'] as $key => $fr_item)
                                <option value="{{ $fr_item['codigo'] }}"
                                    {{ ($viewData['item'] && $viewData['item']['tipo_beneficiario_code'] == $fr_item['codigo']) ||
                                    old('tipo_titular_code') == $fr_item['codigo']
                                        ? 'selected=true'
                                        : '' }}>
                                    {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
                @if ($viewData['item']['tipo_beneficiario_code'] == '00' && $viewData['action'] == 'afiliado-show')
                    <div
                        class="col-12 col-md-6 mt-4 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                            ? 'd-none'
                            : '' }}">
                        <label>Grupo</label>
                        <input
                            class="form-control {{ isset($viewData['oldAfiliado']) &&
                            $viewData['oldAfiliado'] != null &&
                            $viewData['oldAfiliado']['grupo_code'] != $viewData['item']['grupo_code']
                                ? 'bg-warning'
                                : '' }}"
                            value="{{ $viewData['item']['grupo_code'] == '01' ||
                            $viewData['item']['grupo_code'] == 'D' ||
                            $viewData['item']['grupo_code'] == '03'
                                ? 'DE LA ACTIVIDAD'
                                : 'OPTANTE' }}"
                            disabled />
                    </div>
                @endif
                <script type="text/javascript">
                    $('#tipo_beneficiario_code').change(function() {
                        let tipo_beneficiario_code = $('#tipo_beneficiario_code');
                        let tipo_situacion_code = $('#tipo_situacion_code');
                        switch (tipo_beneficiario_code.val()) {
                            case '00':
                                tipo_situacion_code.val('00');
                                break;
                            case '01':
                                tipo_situacion_code.val('00');
                                break;
                            case '04':
                                tipo_situacion_code.val('99');
                                break;
                            case '05':
                                tipo_situacion_code.val('99');
                                break;
                            case '07':
                                tipo_situacion_code.val('99');
                                break;
                            case '08':
                                tipo_situacion_code.val('13');
                                break;
                            case '12':
                                tipo_situacion_code.val('98');
                                break;
                            default:
                                tipo_situacion_code.val('');
                                break;
                        }
                    });
                </script>
                <div
                    class="col-12 col-md-6 mt-4 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <label for="tipo_situacion_code">Tipo Situacion Revista</label>
                    @if ($viewData['action'] == 'afiliado-show')
                        <input class="form-control"
                            value="{{ $viewData['item']['tipo_situacion_code'] . ' - ' . $viewData['item']['tipo_situacion_descripcion'] }}"
                            disabled />
                    @else
                        <select required id="tipo_situacion_code" name="tipo_situacion_code"
                            class="form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['tipo_situacion_code'] != $viewData['item']['tipo_situacion_code'] ? 'bg-warning' : '' }}"
                            {{ $editing && ($movIsTitular || ($movIsModifyTitular && $isAdafi)) ? '' : 'readonly=true' }}
                            style="{{ $editing && ($movIsTitular || ($movIsModifyTitular && $isAdafi)) ? '' : 'pointer-events: none;' }}">
                            <option value="" hidden>Seleccionar</option>
                            @foreach ($viewData['tipo_situacion_code'] as $key => $fr_item)
                                <option value="{{ $fr_item['codigo'] }}"
                                    {{ ($viewData['item'] && $viewData['item']['tipo_situacion_code'] == $fr_item['codigo']) ||
                                    old('tipo_situacion_code') == $fr_item['codigo']
                                        ? 'selected=true'
                                        : '' }}>
                                    {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <div
                    class="col-12 col-md-6 mt-4 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <label for="cuit_empleador">Cuit Empleador</label>
                    <input required minlength="11" maxlength="11" id="cuit_empleador"
                        class="block w-full form-control {{ isset($viewData['oldAfiliado']) &&
                        $viewData['oldAfiliado'] != null &&
                        $viewData['oldAfiliado']['cuit_empleador'] != $viewData['item']['cuit_empleador']
                            ? 'bg-warning'
                            : '' }}"
                        type="text" name="cuit_empleador"
                        value="{{ $viewData['item'] ? $viewData['item']['cuit_empleador'] : '' }}" required
                        {{ $editing && ($movIsTitular || ($movIsModifyTitular && $isAdafi)) ? '' : 'readonly=true' }} />
                </div>

                <div
                    class="col-12 col-md-6 mt-4 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <label for="empresa">Denominacion Empresa
                        {{ isset($viewData['item']->cuit) && $viewData['item']['cuit']['plan_superador'] && $viewData['item']['grupo_code'] == '01' ? '(PERMITE PLAN SUPERADOR)' : '(SIN PLAN SUPERADOR)' }}</label>
                    @if ($viewData['action'] == 'afiliado-show')
                        <?php
                        $bgColor = '';
                        if (isset($viewData['item']->cuit)) {
                            //if ($viewData['item']['cuit']['id_plan_superador'] != $viewData['item']['plan']['id']) {
                            if ($viewData['item']['cuit']['plan_superador']) {
                                $bgColor = 'bg-success color-white';
                            } else {
                                $bgColor = 'bg-danger color-white';
                            }
                        }
                        ?>
                        <input class="form-control" value="{{ $viewData['item']['empresa_descripcion'] }}"
                            disabled />
                    @else
                        <input id="empresa" name="empresa"
                            class="form-control {{ isset($viewData['oldAfiliado']) &&
                            $viewData['oldAfiliado'] != null &&
                            $viewData['oldAfiliado']['empresa_descripcion'] != $viewData['item']['empresa_descripcion']
                                ? 'bg-warning'
                                : '' }}"
                            {{ $editing && ($movIsTitular || ($movIsModifyTitular && $isAdafi)) ? '' : 'readonly=true' }}
                            style="{{ $editing && ($movIsTitular || ($movIsModifyTitular && $isAdafi)) ? '' : 'pointer-events: none;' }}"
                            disabled />
                        <script type="text/javascript">
                            $urlCheckCuitEmpresa = "{{ route('empresa.check-cuit-empleador') }}"

                            $('#cuit_empleador').change(function() {
                                let cuit_empleador = this.value;
                                if (cuit_empleador.length == 11) {

                                    $urlCheckCuitEmpresa = $urlCheckCuitEmpresa + '?cuit=' + cuit_empleador;
                                    $.ajax({
                                        headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                        },
                                        url: $urlCheckCuitEmpresa,
                                        type: 'GET',
                                        success: function(response) {

                                            if (response) {
                                                $('#empresa').val(response['denominacion']);
                                            } else {
                                                $('#empresa').val('');
                                                alert('No existe una empresa con ese CUIT');
                                            }

                                        },
                                        error: function(response) {
                                            alert('Ah ocurrido un error inesperado!')
                                        },
                                        cache: false,
                                        processData: false,
                                        contentType: false
                                    });
                                }
                            });
                        </script>
                    @endif
                </div>
                <div class="col-12 col-md-3 d-flex justify-content-around">
                    <div class="mt-4 text-center">
                        <label for="prejubilado"
                            class="{{ isset($viewData['oldAfiliado']) &&
                            $viewData['oldAfiliado'] != null &&
                            $viewData['oldAfiliado']['prejubilado'] != $viewData['item']['prejubilado']
                                ? 'bg-warning'
                                : '' }}">
                            Prejubilado
                        </label>
                        <input name="prejubilado" id="prejubilado" class="block w-full form-control" type="checkbox"
                            {{ $viewData['item'] &&
                            ($viewData['action'] != 'mov-alta-adherente' || $viewData['item']['origen']) &&
                            $viewData['item']['prejubilado']
                                ? 'checked=true'
                                : old('prejubilado') }}
                            {{ $editing ? '' : 'readonly=true' }}
                            style="{{ $editing ? '' : 'pointer-events: none;' }}" />
                    </div>
                    <div class="mt-4 text-center">
                        <label for="fallecido"
                            class="{{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['fallecido'] != $viewData['item']['fallecido'] ? 'bg-warning' : '' }}">Fallecido</label>
                        <input id="fallecido" class="block w-full form-control" type="checkbox" name="fallecido"
                            {{ $viewData['item'] &&
                            ($viewData['action'] != 'mov-alta-adherente' || $viewData['item']['origen']) &&
                            $viewData['item']['fallecido']
                                ? 'checked=true'
                                : old('fallecido') }}
                            {{ $editing ? '' : 'readonly=true' }}
                            style="{{ $editing ? '' : 'pointer-events: none;' }}" />
                    </div>
                </div>

                <div
                    class="col-12 mt-2 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <hr style="border-top: thin solid #243588;">
                </div>
            </div>
            <div
                class="row {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                    ? 'd-none'
                    : '' }}">

                {{-- GRUPO --}}
                <div class="col">
                    <div class="mt-4">
                        <label for="grupo_code">Grupo</label>
                        @if ($viewData['action'] == 'afiliado-show')
                            <input
                                class="form-control {{ isset($viewData['oldAfiliado']) &&
                                $viewData['oldAfiliado'] != null &&
                                $viewData['oldAfiliado']['grupo_code'] != $viewData['item']['grupo_code']
                                    ? 'bg-warning'
                                    : '' }}"
                                value="{{ $viewData['item']['grupo_code'] . ' - ' . $viewData['item']['grupo_descripcion'] }}"
                                disabled />
                        @else
                            <select required id="grupo_code" name="grupo_code"
                                class="form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['grupo_code'] != $viewData['item']['grupo_code'] ? 'bg-warning' : '' }}"
                                onchange="setSubGrupos()"
                                {{ ($editing && ($movIsTitular || $movIsModifyTitular)) || ($viewData['item']['origen'] && !$isAdherente)
                                    ? ''
                                    : 'readonly=true' }}
                                style="{{ ($editing && ($movIsTitular || $movIsModifyTitular)) || ($viewData['item']['origen'] && !$isAdherente) ? '' : 'pointer-events: none;' }}">
                                <option value="" hidden>Seleccionar</option>
                                @foreach ($viewData['grupo'] as $key => $fr_item)
                                    @if (!$fr_item['removed_at'])
                                        <option value="{{ $fr_item['codigo'] }}"
                                            {{ ($viewData['item'] && $viewData['item']['grupo_code'] == $fr_item['codigo']) ||
                                            old('grupo_code') == $fr_item['codigo']
                                                ? 'selected=true'
                                                : '' }}>
                                            {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}</option>
                                    @endif
                                @endforeach
                            </select>
                        @endif
                    </div>
                </div>

                {{-- SUB GRUPO --}}
                <div class="col">
                    <div class="mt-4">
                        <label for="sub_grupo_code">Sub Grupo</label>
                        @if ($viewData['action'] == 'afiliado-show')
                            <input
                                class="form-control {{ isset($viewData['oldAfiliado']) &&
                                $viewData['oldAfiliado'] != null &&
                                $viewData['oldAfiliado']['sub_grupo_code'] != $viewData['item']['sub_grupo_code']
                                    ? 'bg-warning'
                                    : '' }}"
                                value="{{ $viewData['item']['sub_grupo_code'] . ' - ' . $viewData['item']['sub_grupo_descripcion'] }}"
                                disabled />
                        @else
                            <select required id="sub_grupo_code" name="sub_grupo_code"
                                class="form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['sub_grupo_code'] != $viewData['item']['sub_grupo_code'] ? 'bg-warning' : '' }}"
                                {{ ($editing && ($movIsTitular || $movIsModifyTitular)) || ($viewData['item']['origen'] && !$isAdherente)
                                    ? ''
                                    : 'readonly=true' }}
                                style="{{ ($editing && ($movIsTitular || $movIsModifyTitular)) || ($viewData['item']['origen'] && !$isAdherente) ? '' : 'pointer-events: none;' }}">
                            </select>
                        @endif
                    </div>
                </div>

                {{-- PLAN --}}
                @if ($viewData['action'] == 'afiliado-show')
                    @if ($viewData['item']['id_plan_superador'] && $viewData['item']['grupo_code'] == '01')
                        <div class="col">
                            <div class="mt-4">
                                <label>Plan</label>
                                @if (isset($viewData['item']->cuit) && $viewData['item']['cuit']['plan_superador'])
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control"
                                            value="{{ $viewData['item']['plan']['descripcion'] }}" readonly>
                                        <div class="input-group-append">
                                            <a class="btn btn-success"
                                                href="{{ route('plan-superador.afiliado-update-plan', ['id_afiliado' => $viewData['item']['id']]) }}">Cambiar
                                                Plan</a>
                                        </div>
                                    </div>
                                @else
                                    <input class="form-control"
                                        value="{{ $viewData['item']['plan']['descripcion'] }}" readonly />
                                @endif
                            </div>
                        </div>
                    @endif
                @endif
            </div>
            <div class="row">
                @if ($viewData['action'] != 'afiliado-show')
                    <script type="text/javascript">
                        var subGrupos = {!! json_encode($viewData['sub_grupo']) !!};
                        var itemSubGrupo = `<?php if ($viewData['item']) {
                            echo $viewData['item']['sub_grupo_code'];
                        }
                        if (old('sub_grupo_code')) {
                            echo old('sub_grupo_code');
                        } ?>`;

                        function setSubGrupos() {
                            $("#sub_grupo_code").empty();
                            var sel = document.getElementById('sub_grupo_code');
                            var opt = document.createElement('option');
                            opt.selected = true;
                            opt.hidden = true;
                            opt.appendChild(document.createTextNode('Seleccionar'));
                            opt.value = '';
                            sel.appendChild(opt);

                            var resultSubGrupos = subGrupos.filter(element => element.grupo_code == document.getElementById("grupo_code")
                                .value);

                            resultSubGrupos.forEach((element) => {
                                var sel = document.getElementById('sub_grupo_code');
                                var opt = document.createElement('option');
                                opt.appendChild(document.createTextNode(element.codigo + ' - ' + element.descripcion));
                                opt.value = element.codigo;
                                if (opt.value == itemSubGrupo) opt.selected = true;
                                sel.appendChild(opt);
                            });
                        }
                        window.onload = function() {
                            setSubGrupos();
                        };
                        window.onunload = function() {};
                    </script>
                @endif
                <div
                    class="col-12 col-md-3 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <div class="mt-4">
                        <label for="filial_code">Filial</label>
                        @if ($viewData['action'] == 'afiliado-show')
                            <input
                                class="form-control {{ isset($viewData['oldAfiliado']) &&
                                $viewData['oldAfiliado'] != null &&
                                $viewData['oldAfiliado']['filial_code'] != $viewData['item']['filial_code']
                                    ? 'bg-warning'
                                    : '' }}"
                                value="{{ $viewData['item']['filial_code'] . ' - ' . $viewData['item']['filial_descripcion'] }}"
                                disabled />
                        @else
                            <?php
                            $filial;
                            foreach ($viewData['filial'] as $key => $value) {
                                if ($value->codigo == $user->filial) {
                                    $filial = $value;
                                    break;
                                }
                            }
                            ?>
                            <select required name="filial_code" class="form-control" required
                                {{ $editing && ($movIsTitular || ($movIsModifyTitular && $isAdafi)) ? '' : 'readonly=true' }}
                                style="{{ $editing && ($movIsTitular || ($movIsModifyTitular && $isAdafi)) ? '' : 'pointer-events: none' }}">
                                <option value="" hidden>Seleccionar</option>
                                @php
                                    $viewData['filial'] = collect($viewData['filial'])
                                        ->sortBy('descripcion')
                                        ->values()
                                        ->all();
                                @endphp

                                @foreach ($viewData['filial'] as $key => $fr_item)
                                    <option value="{{ $fr_item['codigo'] }}"
                                        {{ ($viewData['item'] && $viewData['item']['filial_code'] == $fr_item['codigo']) ||
                                        old('tipo_incapacidad_code') == $fr_item['codigo'] ||
                                        ($user->role == 20 && $isCreating && $user->filial == $fr_item['codigo'])
                                            ? 'selected=true'
                                            : '' }}>
                                        {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}
                                    </option>
                                @endforeach

                            </select>
                        @endif
                    </div>
                </div>
                <div
                    class="col-12 col-md-9 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <div class="mt-4">
                        <label for="obra_social_code">Obra Social</label>
                        @if ($viewData['action'] == 'afiliado-show')
                            <input class="form-control"
                                value="{{ $viewData['item']['obra_social_code'] . ' - ' . $viewData['item']['obra_social_descripcion'] }}"
                                disabled />
                        @else
                            <?php
                            $obraSocial = $viewData['obra_social'][0];
                            ?>
                            <select name="obra_social_code" class="form-control" required readonly
                                style="pointer-events: none;">
                                <option value="{{ $obraSocial['codigo'] }}" selected>
                                    {{ $obraSocial['codigo'] . ' - ' . $obraSocial['descripcion'] }}</option>
                            </select>
                        @endif
                    </div>
                </div>
                <div
                    class="col-12 mt-2 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <hr style="border-top: thin solid #243588;">
                </div>
                <div
                    class="col-12 col-md-3 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <div class="mt-4">
                        <label for="calle">Calle</label>
                        <input id="calle" maxlength="100"
                            class="block w-full form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['calle'] != $viewData['item']['calle'] ? 'bg-warning' : '' }}"
                            type="text" name="calle"
                            value="{{ $viewData['item'] ? $viewData['item']['calle'] : old('calle') }}"
                            {{ $editing && ($movIsTitular || $movIsModifyTitular) ? '' : 'readonly=true' }} />
                    </div>
                </div>
                <div
                    class="col-12 col-md-3 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <div class="mt-4">
                        <label for="numero_puerta">Nro. Puerta</label>
                        <input id="numero_puerta" maxlength="10"
                            class="block w-full form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['numero_puerta'] != $viewData['item']['numero_puerta'] ? 'bg-warning' : '' }}"
                            type="text" name="numero_puerta"
                            value="{{ $viewData['item'] ? $viewData['item']['numero_puerta'] : old('numero_puerta') }}"
                            {{ $editing && ($movIsTitular || $movIsModifyTitular) ? '' : 'readonly=true' }} />
                    </div>
                </div>
                <div
                    class="col-12 col-md-3 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <div class="mt-4">
                        <label for="piso">Piso</label>
                        <input id="piso" maxlength="10"
                            class="block w-full form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['piso'] != $viewData['item']['piso'] ? 'bg-warning' : '' }}"
                            type="text" name="piso"
                            value="{{ $viewData['item'] ? $viewData['item']['piso'] : old('piso') }}"
                            {{ $editing && ($movIsTitular || $movIsModifyTitular) ? '' : 'readonly=true' }} />
                    </div>
                </div>
                <div
                    class="col-12 col-md-3 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <div class="mt-4">
                        <label for="departamento">Departamento</label>
                        <input id="departamento" maxlength="10"
                            class="block w-full form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['departamento'] != $viewData['item']['departamento'] ? 'bg-warning' : '' }}"
                            type="text" name="departamento"
                            value="{{ $viewData['item'] ? $viewData['item']['departamento'] : old('departamento') }}"
                            {{ $editing && ($movIsTitular || $movIsModifyTitular) ? '' : 'readonly=true' }} />
                    </div>
                </div>
                <div
                    class="col-12 col-md-3 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <div class="mt-4">
                        <label for="provincia_code">Provincia</label>
                        @if ($viewData['action'] == 'afiliado-show')
                            <input class="form-control"
                                value="{{ $viewData['item']['provincia_code'] . ' - ' . $viewData['item']['provincia_descripcion'] }}"
                                disabled />
                        @else
                            <select id="selectProvincia" required name="provincia_code"
                                onchange="selectProvinciaChange(this.value)"
                                class="
                                    form-control 
                                    {{ isset($viewData['oldAfiliado']) &&
                                    $viewData['oldAfiliado'] != null &&
                                    $viewData['oldAfiliado']['provincia_code'] != $viewData['item']['provincia_code']
                                        ? 'bg-warning'
                                        : '' }}"
                                {{ $editing && ($movIsTitular || $movIsModifyTitular) ? '' : 'readonly=true' }}
                                style="{{ $editing && ($movIsTitular || $movIsModifyTitular) ? '' : 'pointer-events: none;' }}">
                                <option value="" hidden>Seleccionar</option>
                                @php
                                    $viewData['provincia'] = collect($viewData['provincia'])
                                        ->sortBy('descripcion')
                                        ->values()
                                        ->all();
                                @endphp

                                @foreach ($viewData['provincia'] as $key => $fr_item)
                                    <option value="{{ $fr_item['codigo'] }}"
                                        {{ ($viewData['item'] && $viewData['item']['provincia_code'] == $fr_item['codigo']) ||
                                        old('provincia_code') == $fr_item['codigo']
                                            ? 'selected=true'
                                            : '' }}>
                                        {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}
                                    </option>
                                @endforeach

                            </select>
                        @endif
                    </div>
                </div>
                <div
                    class="col-12 col-md-2 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <div class="mt-4">
                        <label for="codigo_postal">Cod. Postal</label>
                        @if ($editing)
                            <select id="selectCodigoPostal" class="form-control" name="codigo_postal" maxlength="10"
                                onchange="selectCodigoPostalChange(this.value)" required>
                                @if (
                                    $viewData['item'] &&
                                        isset($viewData['item']['provincia_code']) &&
                                        isset($viewData['codigo_postal'][$viewData['item']['provincia_code']]))
                                    <option hidden value=""></option>
                                    @foreach ($viewData['codigo_postal'][$viewData['item']['provincia_code']] as $key => $localidad)
                                        <option value="{{ $key }}"
                                            {{ $viewData['item']['codigo_postal'] == $key ? 'selected=true' : '' }}>
                                            {{ $key }}</option>
                                    @endforeach
                                @endif
                            </select>
                        @else
                            <input id="selectCodigoPostal" maxlength="10"
                                class="block w-full form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['codigo_postal'] != $viewData['item']['codigo_postal'] ? 'bg-warning' : '' }}"
                                type="text" name="codigo_postal"
                                value="{{ $viewData['item'] ? $viewData['item']['codigo_postal'] : old('codigo_postal') }}"
                                {{ $editing && ($movIsTitular || $movIsModifyTitular) ? '' : 'readonly=true' }} />
                        @endif
                    </div>
                </div>
                <div
                    class="col-12 col-md-4 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <div class="mt-4">
                        <label required for="localidad">Localidad</label>
                        @if ($editing)
                            <select id="selectLocalidad" class="form-control" name="localidad_id" maxlength="100"
                                required>
                                <option hidden value=""></option>
                                @if (isset($viewData['item']['provincia_code']) &&
                                        isset($viewData['codigo_postal'][$viewData['item']['provincia_code']][$viewData['item']['codigo_postal']]))
                                    @foreach ($viewData['codigo_postal'][$viewData['item']['provincia_code']][$viewData['item']['codigo_postal']] as $key => $localidad)
                                        <option value="{{ $localidad['id'] }}"
                                            {{ $viewData['item']['localidad_id'] == $localidad['id'] ? 'selected=true' : '' }}>
                                            {{ $localidad['localidad'] }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @if (isset($viewData['item']) && !$viewData['item']['localidad_id'] && $viewData['item']['localidad'])
                                <input maxlength="100" class="block w-full form-control" type="text"
                                    value="{{ $viewData['item'] && $viewData['item']['localidad'] ? $viewData['item']['localidad'] : '' }}"
                                    readonly />
                            @endif
                        @else
                            <input id="localidad" maxlength="100"
                                class="block w-full form-control {{ isset($viewData['oldAfiliado']) &&
                                $viewData['oldAfiliado'] != null &&
                                $viewData['oldAfiliado']['localidad_id'] != $viewData['item']['localidad_id']
                                    ? 'bg-warning'
                                    : '' }}"
                                type="text" name="localidad"
                                value="{{ $viewData['item'] && $viewData['item']['localidad_nueva'] ? $viewData['item']['localidad_nueva'] : ($viewData['item'] ? $viewData['item']['localidad'] : old('localidad')) }}"
                                {{ $editing && ($movIsTitular || $movIsModifyTitular) ? '' : 'readonly=true' }} />
                        @endif
                    </div>
                </div>
                <div
                    class="col-12 col-md-3 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <div class="mt-4">
                        <label for="tipo_domicilio_code">Tipo Domic.</label>
                        @if ($viewData['action'] == 'afiliado-show')
                            <input class="form-control"
                                value="{{ $viewData['item']['tipo_domicilio_code'] . ' - ' . $viewData['item']['tipo_domicilio_descripcion'] }}"
                                disabled />
                        @else
                            <select required name="tipo_domicilio_code"
                                class="form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['tipo_domicilio_code'] != $viewData['item']['tipo_domicilio_code'] ? 'bg-warning' : '' }}"
                                {{ $editing && ($movIsTitular || $movIsModifyTitular) ? '' : 'readonly=true' }}
                                style="{{ $editing && ($movIsTitular || $movIsModifyTitular) ? '' : 'pointer-events: none;' }}">
                                <option value="" hidden>Seleccionar</option>
                                @foreach ($viewData['tipo_domicilio'] as $key => $fr_item)
                                    <option value="{{ $fr_item['codigo'] }}"
                                        {{ ($viewData['item'] && $viewData['item']['tipo_domicilio_code'] == $fr_item['codigo']) ||
                                        old('tipo_domicilio_code') == $fr_item['codigo']
                                            ? 'selected=true'
                                            : '' }}>
                                        {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                </div>
                <div
                    class="col-12 col-md-3 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <div class="mt-4">
                        <label for="telefono">Telefono</label>
                        <input id="telefono" maxlength="100"
                            class="block w-full form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['telefono'] != $viewData['item']['telefono'] ? 'bg-warning' : '' }}"
                            type="text" name="telefono"
                            value="{{ $viewData['item'] ? $viewData['item']['telefono'] : old('telefono') }}"
                            {{ $editing && ($movIsTitular || $movIsModifyTitular) ? '' : 'readonly=true' }} />
                    </div>
                </div>
                <div
                    class="col-12 col-md-3 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <div class="mt-4">
                        <label for="telefono_celular">Tel. Celular</label>
                        <input id="telefono_celular" maxlength="100"
                            class="block w-full form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['telefono_celular'] != $viewData['item']['telefono_celular'] ? 'bg-warning' : '' }}"
                            type="text" name="telefono_celular"
                            value="{{ $viewData['item'] ? $viewData['item']['telefono_celular'] : old('telefono_celular') }}"
                            {{ $editing && ($movIsTitular || $movIsModifyTitular) ? '' : 'readonly=true' }} />
                    </div>
                </div>
                <div
                    class="col-12 col-md-3 {{ $viewData['action'] == 'mov-alta-adherente' || ($viewData['action'] == 'mov-modificacion' && $isAdherente)
                        ? 'd-none'
                        : '' }}">
                    <div class="mt-4">
                        <label for="correo">Mail</label>
                        <input id="correo" maxlength="100"
                            class="block w-full form-control {{ isset($viewData['oldAfiliado']) && $viewData['oldAfiliado'] != null && $viewData['oldAfiliado']['correo'] != $viewData['item']['correo'] ? 'bg-warning' : '' }}"
                            type="text" name="correo"
                            value="{{ $viewData['item'] ? $viewData['item']['correo'] : old('correo') }}"
                            {{ $editing && ($movIsTitular || $movIsModifyTitular) ? '' : 'readonly=true' }} />
                    </div>
                </div>

                <div class="row m-2 my-3 border border-dark" style="background-color: lightgoldenrodyellow">
                    <div class="col-9">
                    </div>

                    <div class="col-3">
                        @if (Auth::user()->role != 'consulta_padron')
                            <div class="text-center" style="margin-bottom: -20px; margin-top: 15px;">
                                <label><b>EDITAR FECHA</b></label>
                            </div>
                        @endif
                    </div>

                    <div class="col-12 col-md-3">
                        <div class="mt-4">
                            <label for="fecha_baja">Fecha Alta Sistema</label>
                            <div class="input-group mb-3">
                                <input id="fecha_alta_sistema" class="block w-full form-control" type="date"
                                    name="fecha_alta_sistema" value="{{ $viewData['item']['lastAltaSistema'] }}"
                                    {{ $editing && ($movIsTitular || $movIsAdherente) ? '' : 'readonly=true' }}
                                    {{ isset($viewData['action']) && $viewData['action'] == 'mov-modificacion' ? 'readonly=true' : '' }} />
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="mt-4">
                            <label for="fecha_baja">Fecha Baja Sistema</label>
                            <div class="input-group mb-3">
                                <input
                                    title="{{ isset($viewData['item']['lastBajaSistemaMotivo']) && $viewData['item']['lastBajaSistemaMotivo'] ? $viewData['item']['lastBajaSistemaMotivo'] : '' }}"
                                    readonly=true id="fecha_baja_sistema" class="block w-full form-control"
                                    type="date" name="fecha_baja_sistema"
                                    value="{{ !$viewData['item']['activo'] ? $viewData['item']['lastBajaSistema'] : '' }}" />
                            </div>

                        </div>
                    </div>
                    <div class="col-12 col-md-3" style="border-right: 1px solid black;">
                        <div class="mt-4">
                            <label for="fecha_modificacion">Fecha Mod. Sistema</label>
                            <div class="input-group mb-3">
                                <input readonly=true class="block w-full form-control" type="date"
                                    value="{{ $viewData['item']['lastModificacionSistema'] }}" />
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 align-self-end">
                        @if (Auth::user()->role != 20 && Auth::user()->role != 'consulta_padron')
                            @if (isset($viewData['action']) && $viewData['action'] == 'afiliado-show')
                                <a target="_blank" class="btn btn-primary mb-3 w-100"
                                    href="{{ route('afiliado.alta-baja-afiliado-sistema.panel', ['afiliado_id' => $viewData['item']['id'], 'tipo' => 'historial']) }}">
                                    <img class="float-left" src="{{ asset('storage/images/icon-settings.png') }}"
                                        width="25" /><b class="ml-1">F. Sistema (ABM)</b>
                                </a>
                            @else
                                <button disabled class="btn btn-secondary mb-3 w-100">
                                    <img class="float-left" src="{{ asset('storage/images/icon-settings.png') }}"
                                        width="25" /><b class="ml-1">F. Sistema (ABM)</b>
                                </button>
                            @endif
                        @endif
                    </div>
                    @if (isset($viewData['item']['lastBajaSistemaMotivo']) &&
                            $viewData['item']['lastBajaSistemaMotivo'] &&
                            $viewData['item']['activo'] == false)
                        <div class="col-12">
                            <div class="bg-danger rounded p-1 text-white">
                                <span><b>MOTIVO ULTIMA BAJA:</b></span>
                                <span>{{ $viewData['item']['lastBajaSistemaMotivo'] }}</span>
                            </div>
                        </div>
                    @endif
                    <div class="col-12 col-md-3">
                        <div class="mt-4">
                            <label for="fecha_alta_sss">Fecha Alta Presentacion SSS</label>
                            <div class="input-group mb-3">
                                <input readonly=true id="fecha_alta_sss" class="block w-full form-control"
                                    type="date" name="fecha_alta_sss"
                                    value="{{ $viewData['item']['lastAltaSss'] }}" />
                                @if (false && $viewData['action'] == 'afiliado-show' && $isAdafi)
                                    <div class="input-group-append">
                                        <a class="btn btn-success"
                                            href="{{ route('afiliado.alta-baja-afiliado-sss.panel', ['afiliado_id' => $viewData['item']['id'], 'tipo' => 'alta']) }}">+</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="mt-4">
                            <label for="fecha_baja_sss">Fecha Baja Presentacion SSS</label>
                            <div class="input-group mb-3">
                                <input readonly=true id="fecha_baja_sss" class="block w-full form-control"
                                    type="date" name="fecha_baja_sss"
                                    value="{{ $viewData['item']['lastBajaSss'] }}" />
                                @if (false && $viewData['action'] == 'afiliado-show' && $isAdafi)
                                    <div class="input-group-append">
                                        <a class="btn btn-success"
                                            href="{{ route('afiliado.alta-baja-afiliado-sss.panel', ['afiliado_id' => $viewData['item']['id'], 'tipo' => 'baja']) }}">+</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3" style="border-right: 1px solid black;">
                        <div class="mt-4">
                            <label for="fecha_modificacion">Fecha Mod. Presentacion SSS</label>
                            <div class="input-group mb-3">
                                <input id="fecha_modificacion_sss" class="block w-full form-control" readonly=true
                                    type="date" name="fecha_modificacion_sss"
                                    value="{{ $viewData['item']['lastModificacionSss'] }}" />
                                @if (false && $viewData['action'] == 'afiliado-show' && $isAdafi)
                                    <div class="input-group-append">
                                        <a class="btn btn-success"
                                            href="{{ route('afiliado.alta-baja-afiliado-sss.panel', ['afiliado_id' => $viewData['item']['id'], 'tipo' => 'modificacion']) }}">
                                            +
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 align-self-end">
                        @if (Auth::user()->role != 20 && Auth::user()->role != 'consulta_padron')
                            @if (isset($viewData['action']) && $viewData['action'] == 'afiliado-show')
                                <a target="_blank" class="btn btn-primary mb-3 w-100"
                                    href="{{ route('afiliado.alta-baja-afiliado-sss.panel', ['afiliado_id' => $viewData['item']['id'], 'tipo' => 'historial']) }}">
                                    <img class="float-left" src="{{ asset('storage/images/icon-settings.png') }}"
                                        width="25" />
                                    <b class="ml-1">F. SSS Envio (ABM)</b>
                                </a>
                            @else
                                <button disabled class="btn btn-secondary mb-3 w-100">
                                    <img class="float-left" src="{{ asset('storage/images/icon-settings.png') }}"
                                        width="25" /><b class="ml-1">F. SSS Envio (ABM)</b>
                                </button>
                            @endif
                        @endif
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="mt-4">
                            <label for="fecha_alta_sss_recive">Fecha Alta Confirmacion SSS</label>
                            <div class="input-group mb-3">
                                <input readonly=true id="fecha_alta_sss_recive" class="block w-full form-control"
                                    type="date" name="fecha_alta_sss_recive"
                                    value="{{ $viewData['item']['lastAltaSssRecive'] }}" />
                                @if (false && $viewData['action'] == 'afiliado-show' && $isAdafi)
                                    <div class="input-group-append">
                                        <a class="btn btn-success"
                                            href="{{ route('afiliado.alta-baja-afiliado-sss-recive.panel', ['afiliado_id' => $viewData['item']['id'], 'tipo' => 'alta']) }}">+</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="mt-4">
                            <label for="fecha_baja_sss_recive">Fecha Baja Confirmacion SSS</label>
                            <div class="input-group mb-3">
                                <input readonly=true id="fecha_baja_sss_recive" class="block w-full form-control"
                                    type="date" name="fecha_baja_sss_recive"
                                    value="{{ $viewData['item']['lastBajaSssRecive'] }}" />
                                @if (false && $viewData['action'] == 'afiliado-show' && $isAdafi)
                                    <div class="input-group-append">
                                        <a class="btn btn-success"
                                            href="{{ route('afiliado.alta-baja-afiliado-sss-recive.panel', ['afiliado_id' => $viewData['item']['id'], 'tipo' => 'baja']) }}">+</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3" style="border-right: 1px solid black;">
                        <div class="mt-4">
                            <label for="fecha_modificacion_sss_recive">Fecha Mod. Confirmacion SSS</label>
                            <div class="input-group mb-3">
                                <input readonly=true id="fecha_modificacion_sss_recive"
                                    class="block w-full form-control" type="date"
                                    name="fecha_modificacion_sss_recive"
                                    value="{{ $viewData['item']['lastModificacionSssRecive'] }}" />
                                @if (false && $viewData['action'] == 'afiliado-show' && $isAdafi)
                                    <div class="input-group-append">
                                        <a class="btn btn-success"
                                            href="{{ route('afiliado.alta-baja-afiliado-sss-recive.panel', ['afiliado_id' => $viewData['item']['id'], 'tipo' => 'modificacion']) }}">+</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 align-self-end">
                        @if (Auth::user()->role != 20 && Auth::user()->role != 'consulta_padron')
                            @if (isset($viewData['action']) && $viewData['action'] == 'afiliado-show')
                                <a target="_blank" class="btn btn-primary mb-3 w-100"
                                    href="{{ route('afiliado.alta-baja-afiliado-sss-recive.panel', ['afiliado_id' => $viewData['item']['id'], 'tipo' => 'historial']) }}">
                                    <img class="float-left" src="{{ asset('storage/images/icon-settings.png') }}"
                                        width="25" /><b class="ml-1">F. SSS Conf. (ABM)</b>
                                </a>
                            @else
                                <button disabled class="btn btn-secondary mb-3 w-100">
                                    <img class="float-left" src="{{ asset('storage/images/icon-settings.png') }}"
                                        width="25" /><b class="ml-1">F. SSS Conf. (ABM)</b>
                                </button>
                            @endif
                        @endif
                    </div>
                    <div class="col-12 mb-3 d-none">
                        <hr />
                        <h3 class="text-center">Seguimiento SSS</h3>
                    </div>
                    <div class="col-12 mb-3 d-none">
                        <a href="#">06/01/2025 - 09/02/2025</a><br />
                        <a href="#">12/04/2025 - 22/06/2025</a>
                    </div>
                    <div class="col-12 mb-3 d-none">
                        Inicio de suigmiento actual: 15/08/2025
                        <textarea style="width: 100%; resize: none; height: 100%; text-align: center;" rows="3"
                            placeholder="Observacion Seguimiento"></textarea>
                    </div>
                    <div class="col-12 mb-3 d-none">
                        <textarea style="width: 100%; resize: none; height: 100%; text-align: center;" rows="3"
                            placeholder="Observacion Seguimiento"></textarea>
                    </div>
                    <div class="col-12 mb-3 d-none">
                        <div class="d-flex float-right">
                            <input type="date" class="form-control" style="width: fit-content;"
                                value="{{ date('Y-m-d') }}" />
                            <button class="btn btn-success ml-2">
                                Iniciar Seguimiento
                            </button>
                        </div>
                        <button class="btn btn-danger float-right ml-2 d-none">
                            Finalizar Seguimiento {{ date('d/m/Y') }}
                        </button>
                        <button class="btn btn-success float-right d-none">
                            Agregar Observacion
                        </button>
                    </div>
                </div>

                <div class="col-12 mt-2 {{ $viewData['action'] == 'mov-modificacion' ? 'd-none' : '' }}">
                    <table class="table">
                        <thead class="thead-dark">
                            <tr>
                                <th colspan="3" class="text-center">Historial SSS</th>
                            </tr>
                            <tr>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th>Descripcion</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (isset($viewData['itemsSss']) && count($viewData['itemsSss']))
                                @foreach ($viewData['itemsSss'] as $item)
                                    <tr>
                                        <td>{{ $item['fecha_cierre_presentacion'] }}</td>
                                        <td>{{ $item['tipo'] }}</td>
                                        <td>{{ $item['codigo_error'] }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>


                <? echo $viewData['itemCertificadoEstudio']; ?>

                @if (
                    (isset($viewData['item']->files) && count($viewData['item']->files) > 0) ||
                        (isset($viewData['itemCertificadoDiscapacidad']) && $viewData['itemCertificadoDiscapacidad']) ||
                        (isset($viewData['itemCertificadoEstudio']) && $viewData['itemCertificadoEstudio']) ||
                        (isset($viewData['itemCartaCompromiso']) && $viewData['itemCartaCompromiso']))
                    <div class="col-12 mt-2">
                        <hr style="border-top: thin solid #243588;">
                    </div>
                    <div class="col-12 mt-4" id="div-files">
                        <script type="text/javascript">
                            function editPrincipalFiles() {
                                $("a[name='delete-file']").each(function() {
                                    if (!this.style.display) {
                                        this.style.display = 'none';
                                    } else {
                                        this.style.display = '';
                                    }
                                });
                            }
                        </script>
                        @if ($viewData['action'] != 'mov-show')
                            <h3>Archivos Principales <button type="button" class="btn btn-success"
                                    onclick="editPrincipalFiles()">Editar</button></h3>
                            <table class="table">
                                <tbody>
                                    @if (isset($viewData['itemCartaCompromiso']) && $viewData['itemCartaCompromiso'])
                                        <tr>
                                            <td>
                                                <a href="{{ route('plan-superador.afiliado-update-plan', [
                                                    'id_afiliado' => $viewData['item']['id'],
                                                    'id_afiliado_plan' => $viewData['itemCartaCompromiso']['id'],
                                                ]) }}"
                                                    target="_blank">
                                                    <b>Plan - Carta Compromiso
                                                        {{ DateTime::createFromFormat('Y-m-d', $viewData['itemCartaCompromiso']['fecha_inicio'])->format('d-m-Y') }}</b>
                                                </a>
                                            </td>
                                        </tr>
                                    @endif
                                    @if (isset($viewData['itemCertificadoDiscapacidad']) && $viewData['itemCertificadoDiscapacidad'])
                                        <tr>
                                            <td>
                                                <a name="delete-file" style="display: none;"
                                                    href="{{ route('afiliado.certificado-discapacidad.delete', ['afiliado_id' => $viewData['item']['id'], 'certificado_discapacidad_id' => $viewData['itemCertificadoDiscapacidad']['id']]) }}"
                                                    onclick="return confirm('¿Seguro que desea eliminer el Certificado de Discapacidad?')">
                                                    <img src="{{ asset('storage/images/icon-trash.png') }}"
                                                        width="25"
                                                        style="margin-top: -5px; float: left; cursor:pointer;" />
                                                </a>
                                                <a href="{{ route('afiliado.certificado-discapacidad.show', ['afiliado_id' => $viewData['item']['id'], 'certificado_discapacidad_id' => $viewData['itemCertificadoDiscapacidad']['id']]) }}"
                                                    target="_blank">
                                                    <b>Ultimo Cert. Disc.
                                                        {{ $viewData['itemCertificadoDiscapacidad']['fecha_vencimiento'] && $viewData['itemCertificadoDiscapacidad']['fecha_vencimiento'] != '0000-00-00' ? 'Vencimiento ' . DateTime::createFromFormat('Y-m-d', $viewData['itemCertificadoDiscapacidad']['fecha_vencimiento'])->format('d-m-Y') : '(Sin fecha de vencimiento)' }}</b>
                                                </a>
                                            </td>
                                        </tr>
                                    @endif
                                    @if (isset($viewData['itemCertificadoEstudio']) && $viewData['itemCertificadoEstudio'])
                                        <tr>
                                            <td>
                                                <a name="delete-file" style="display: none;"
                                                    href="{{ route('afiliado.certificado-estudio.delete', ['afiliado_id' => $viewData['item']['id'], 'certificado_estudio_id' => $viewData['itemCertificadoEstudio']['id']]) }}"
                                                    onclick="return confirm('¿Seguro que desea eliminer el Certificado de Estudio?')">
                                                    <img src="{{ asset('storage/images/icon-trash.png') }}"
                                                        width="25"
                                                        style="margin-top: -5px; float: left; cursor:pointer;" />
                                                </a>
                                                <a href="{{ route('afiliado.certificado-estudio.show', ['afiliado_id' => $viewData['item']['id'], 'certificado_estudio_id' => $viewData['itemCertificadoEstudio']['id']]) }}"
                                                    target="_blank">
                                                    <b>Ultimo Cert. Est. Vencimiento
                                                        {{ DateTime::createFromFormat('Y-m-d', $viewData['itemCertificadoEstudio']['fecha_vencimiento'])->format('d-m-Y') }}</b>
                                                </a>
                                            </td>
                                        </tr>
                                    @endif

                                    @foreach ($viewData['item']->files as $key => $file)
                                        <tr>
                                            <td>
                                                <a href="{{ route('open-file.index', ['path' => str_replace('documentos/', '', $file->path)]) }}"
                                                    target="_blank">
                                                    {{ $file->descripcion . ' - ' . $file->name }}
                                                </a>
                                                <a name="delete-file" style="display: none;"
                                                    href="{{ route('afiliado.delete-archivo', ['afiliado_id' => $viewData['item']['id'], 'archivo_id' => $file->id]) }}"
                                                    onclick="return confirm('¿Seguro que desea eliminer el archivo '+'{{ $file->descripcion . ' - ' . $file->name }}'+'?')">
                                                    <img src="{{ asset('storage/images/icon-trash.png') }}"
                                                        width="25"
                                                        style="margin-top: -5px; float: left; cursor:pointer;" />
                                                </a>
                                            </td>
                                            @if ($viewData['action'] == 'mov-show')
                                                <td>
                                                    <div class="custom-control custom-switch">
                                                        <label style="margin-right: 40px;">Rechazado</label>
                                                        <input name="file_status{{ $keyFiles }}"
                                                            id={{ 'customSwitch' . $keyFiles }} type="checkbox"
                                                            class="custom-control-input"
                                                            {{ $file->status ? 'checked' : '' }}
                                                            {{ !$isAdafi ||
                                                            (isset($viewData['itemMovimiento']['status']) &&
                                                                ($viewData['itemMovimiento']['status'] == 'rechazado' || $viewData['itemMovimiento']['status'] == 'aprobado'))
                                                                ? 'disabled=true'
                                                                : '' }} />
                                                        <label class="custom-control-label"
                                                            for={{ 'customSwitch' . $keyFiles }}>
                                                            Aprobado
                                                        </label>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                        <?php $keyFiles += 1; ?>
                                    @endforeach

                                </tbody>
                            </table>
                        @endif
                    </div>
                @endif
                @if (!$isAdherente && !$movIsModifyTitular && !$movIsModifyAdherente)
                    <div class="col-12 mt-2">
                        <h3 id="h3TableAdherentes" style="display: none;">
                            Integrantes Grupo Familiar
                        </h3>
                        @if (Auth::user()->role != 20)
                            @if ($viewData['action'] == 'afiliado-show' && !$isAdherente && $havePermission && $user->role != 'consulta_padron')
                                <a class="btn btn-primary mb-2"
                                    href="{{ route('afiliado-movimiento.crear-igf', ['titular_id' => $viewData['item']['id']]) }}"
                                    {{ !$havePermission ? 'disabled=true' : '' }}>
                                    + Agregar Integrante G. Familiar
                                </a>
                            @endif
                        @endif
                        @if ($viewData['action'] == 'afiliado-show')
                            @if (isset($viewData['itemAdherentes']) && count($viewData['itemAdherentes']) > 0)
                                <div style="max-height: 350px; overflow-y: scroll;">
                                    <table class="table table-responsive mb-3 mt-3 w-100"
                                        style="font-size: 14px; min-width:100%; white-space:nowrap;">
                                        <thead class="thead-dark">
                                            <tr>
                                                {{-- <th scope="col">Nro. Exp.</th> --}}
                                                <th scope="col">Nro. SCIS</th>
                                                <th scope="col">Ap. y Nom.</th>
                                                <th scope="col">Cuil</th>
                                                <th scope="col">Parentesco</th>
                                                <th scope="col">Tipo Doc.</th>
                                                <th scope="col">Num. Doc.</th>
                                                <th scope="col">Sexo</th>
                                                <th scope="col">Est. Civil</th>
                                                <th scope="col">F. Nacimiento</th>
                                                <th scope="col">Nacionalidad</th>
                                                <th scope="col">Discapacidad</th>
                                                <th scope="col">Fecha Baja</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($viewData['itemAdherentes'] as $item)
                                                <tr
                                                    class="{{ isset($item['activo']) && $item['activo'] == 0 ? 'bg-warning font-weight-bold' : '' }}">
                                                    {{--
                                                    <td>
                                                        {{ $item['numero_expediente'] }}
                                                    </td>
                                                    --}}
                                                    <td>
                                                        {{ $item['codigo_scis'] }}
                                                    </td>
                                                    <td>
                                                        <a
                                                            href="{{ route('afiliado.show', ['afiliado_id' => $item['id']]) }}">
                                                            {{ $item['apellido_nombre'] }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        {{ $item['cuil'] }}
                                                    </td>
                                                    <td>
                                                        {{ $item['tipo_parentesco_code'] . ' - ' . $item['tipo_parentesco_descripcion'] }}
                                                    </td>
                                                    <td>
                                                        {{ $item['tipo_documento_code'] . ' - ' . $item['tipo_documento_descripcion'] }}
                                                    </td>
                                                    <td>
                                                        {{ $item['numero_documento'] }}
                                                    </td>
                                                    <td>
                                                        {{ $item['tipo_sexo_code'] . ' - ' . $item['tipo_sexo_descripcion'] }}
                                                    </td>
                                                    <td>
                                                        {{ $item['estado_civil_code'] . ' - ' . $item['estado_civil_descripcion'] }}
                                                    </td>
                                                    <td>
                                                        {{ DateTime::createFromFormat('Y-m-d', $item['fecha_nacimiento'])->format('d-m-Y') }}
                                                    </td>
                                                    <td>
                                                        {{ $item['nacionalidad_code'] . ' - ' . $item['nacionalidad_descripcion'] }}
                                                    </td>
                                                    <td>
                                                        {{ $item['tipo_incapacidad_code'] . ' - ' . $item['tipo_incapacidad_descripcion'] }}
                                                    </td>
                                                    <td>
                                                        {{ $item['lastBajaSistema'] ? DateTime::createFromFormat('Y-m-d', $item['lastBajaSistema'])->format('d-m-Y') : '' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        @endif
                    </div>
                @endif

                <div class="col-12">
                    <hr style="border-top: thin solid #243588;" />
                </div>

                @if ($editing)
                    <div class="col-12">
                        <button type="button" class="btn btn-success float-left"
                            onclick="$('#afiliado-input-files').click();">
                            + Archivo
                        </button>
                        <input id="afiliado-input-files" name="file_particular" type="file"
                            onchange="$('#btn-open-afiliado-agregar-archivo').click();" hidden />
                        <button id="btn-open-afiliado-agregar-archivo" hidden type="button" data-toggle="modal"
                            data-target="#afiliado-agregar-archivo"></button>

                        @if (isset($viewData['action']) &&
                                ($viewData['action'] == 'mov-alta-titular' ||
                                    $viewData['action'] == 'mov-alta-adherente' ||
                                    $viewData['action'] == 'mov-modificacion'))
                            <button id="btn_certificado_incapacidad" title="" type="button"
                                class="btn btn-success float-left ml-2" data-toggle="modal"
                                data-target="#modalCertificadoDiscapacidad">
                                + Certificado Discapacidad
                            </button>
                            @include('App.Afiliado.Modals.CertificadoDiscapacidad')
                            <script>
                                $('select[name=tipo_incapacidad_code]').change(verifyIncap);

                                function verifyIncap() {
                                    let certificadoIncapacidadValue = $('select[name=tipo_incapacidad_code]').val()
                                    if (certificadoIncapacidadValue == '01') {
                                        $('#btn_certificado_incapacidad').attr('title', '');
                                        $('#btn_certificado_incapacidad').attr('disabled', false);
                                        $('#btn_certificado_incapacidad').addClass('btn-success');
                                        $('#btn_certificado_incapacidad').removeClass('btn-secondary');
                                    } else {
                                        $('#btn_certificado_incapacidad').attr('title', 'No se modifico codigo de discapacidad (01)');
                                        $('#btn_certificado_incapacidad').attr('disabled', true);
                                        $('#btn_certificado_incapacidad').removeClass('btn-success');
                                        $('#btn_certificado_incapacidad').addClass('btn-secondary');
                                    }
                                }
                                verifyIncap();
                            </script>
                        @endif
                        @if (isset($viewData['action']) &&
                                ($viewData['action'] == 'mov-alta-adherente' ||
                                    ($viewData['action'] == 'mov-modificacion' && $viewData['item']['tipo_parentesco_code'] != '00')))
                            <button id="btn_certificado_estudio" title="" type="button"
                                class="btn btn-success float-left ml-2" data-toggle="modal"
                                data-target="#modalCertificadoEstudio">
                                + Certificado Estudio
                            </button>
                            @include('App.Afiliado.Modals.CertificadoEstudio')
                            <script>
                                function verifyEstudio() {
                                    let selectCertEstudioValue = $('select[name=tipo_parentesco_code]').val();
                                    if (selectCertEstudioValue == '04' || selectCertEstudioValue == '06') {
                                        $('#btn_certificado_estudio').attr('title', '');
                                        $('#btn_certificado_estudio').attr('disabled', false);
                                        $('#btn_certificado_estudio').addClass('btn-success');
                                        $('#btn_certificado_estudio').removeClass('btn-secondary');
                                    } else {
                                        $('#btn_certificado_estudio').attr('title', 'No se modifico codigo de estudio (04 -06)');
                                        $('#btn_certificado_estudio').attr('disabled', true);
                                        $('#btn_certificado_estudio').removeClass('btn-success');
                                        $('#btn_certificado_estudio').addClass('btn-secondary');
                                    }
                                }
                                verifyEstudio();
                                $('select[name=tipo_parentesco_code]').change(verifyEstudio);
                            </script>
                        @endif
                    </div>
                    <div class="col-12">
                        <div id="afiilado-files" class="mt-2"></div>
                    </div>
                @endif
            </div>

            <input hidden name="adherentes" id="adherentes" />

            @if ($viewData['action'] == 'mov-modificacion' || $viewData['action'] == 'mov-show' || $editing)
                <div class="mt-2">
                    <label><b>Observacion</b></label>
                    <textarea {{ $viewData['action'] == 'mov-show' ? 'readonly=true' : '' }} type="text" name="observacion"
                        class="form-control" rows="5" style="resize: none;">{{ isset($viewData['itemMovimiento']['observacion']) ? $viewData['itemMovimiento']['observacion'] : '' }}</textarea>
                </div>
            @endif
        </form>

        {{-- MENSAJES AFUERA CAMBIA POR OBSERVACIONES --}}
        <div class="row no-gutters">
            <div class="col-12 mt-2">
                <h2>Mensajes:</h2>
                <div class="p-2 border rounded bg-secondary">
                    <div id="box-consultas" class="border p-2 bg-white" style="overflow-y: scroll; height:300px;">
                        @if ($viewData['itemConsultas'])
                            @foreach ($viewData['itemConsultas'] as $item)
                                <?php
                                $myConsulta = false;
                                $otherConsulta = false;
                                if ($item['user_id'] == $user->id) {
                                    $myConsulta = '[' . Datetime::createFromFormat('Y-m-d H:i:s', $item['created_at'])->format('d-m-Y H:i') . '] <b>' . $item['name'] . '</b><br/>' . $item['descripcion'];
                                } else {
                                    $otherConsulta = '[' . Datetime::createFromFormat('Y-m-d H:i:s', $item['created_at'])->format('d-m-Y H:i') . '] <b>' . $item['name'] . '</b><br/>' . $item['descripcion'];
                                }
                                ?>

                                @if ($myConsulta)
                                    <div class="text-right">
                                        <?php echo $myConsulta; ?>
                                    </div>
                                @endif
                                @if ($otherConsulta)
                                    <div>
                                        <?php echo $otherConsulta; ?>
                                    </div>
                                @endif
                                <br />
                            @endforeach
                        @endif
                    </div>
                    <script type="text/javascript">
                        let myDiv = document.getElementById("box-consultas");
                        myDiv.scrollTop = myDiv.scrollHeight;
                    </script>
                    <form id="formConsulta">

                        @if ($viewData['action'] == 'mov-show')
                            <input name="movimiento_id" hidden value="{{ $viewData['item']['movimiento_id'] }}" />
                        @endif
                        @if ($viewData['action'] == 'afiliado-show')
                            <input hidden name="item_id" value="{{ $viewData['item']['id'] }}" />
                            <input hidden name="item_table" value="afiliado" />
                        @endif
                        <div class="position-relative">
                            <textarea id="consulta_descripcion" class="form-control" style="resize: none; width: calc(100% - 80px);"
                                rows="3" name="consulta_descripcion">
                            </textarea>
                            <img id="open-modal-advise-consulta-user" type="button"
                                src="{{ asset('storage/images/icon-send.png') }}"
                                class="position-absolute text-success {{ Auth::user()->role == 'consulta_padron' ? 'd-none' : '' }}"
                                style="bottom: 18px; right: 13px; background-color:rgb(0, 169, 0); border-radius: 50%; padding: 7px;"
                                data-toggle="modal" data-target="#modal-advise-consulta-user" />
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('App.Afiliado.Modals.AgregarArchivo');
    @include('App.Afiliado.Modals.Archivos');
    @include('App.Afiliado.Modals.DatosTipoArchivo');
    @include('App.Afiliado.Modals.ModificarNumeroExpediente');
    @include('App.Afiliado.Modals.SubirArchivoParticular');
    @include('App.Afiliado.Modals.UserConsulta');

    <script type="text/javascript">
        const urlAfiiliadoShow = "<?php echo route('afiliado.show', ['afiliado_id' => 'p_id']); ?>"
        var urlCheckRepeatedCuilTitular = "<?php echo route('afiliado.check-cuil-titular'); ?>";
        var urlCheckRepeatedApellidoNombreTitular = "<?php echo route('afiliado.check-apellido-nombre'); ?>";
        var urlCheckRepeatedNumeroDocumento = "<?php echo route('afiliado.check-numero_documento'); ?>";
        var urlCheckRepeatedCuil = "<?php echo route('afiliado.check-cuil'); ?>";
        let checkCuilTitular = true;
        let checkCuil = true;
        let checkDoc = true;

        function checkMatchCuilDoc(doc, cuil) {
            if (cuil && doc && cuil.length == 11 && doc.length == 8) {

                if (cuil.substring(0, 3) == '000') {
                    if (cuil.substring(3, 11) != doc) {
                        alert('Cuil y Numero de Documento no coniciden');
                        checkDoc = false;
                    } else {
                        checkDoc = true;
                    }
                } else {
                    if (cuil.substring(2, 10) != doc) {
                        alert('Cuil y Numero de Documento no coniciden');
                        checkDoc = false;
                    } else {
                        checkDoc = true;
                    }
                }
            }
        }

        function checkRepeatedCuil(cuil) {
            var cuilTitular = $('#cuil_titular').val();
            if (cuilTitular.length == 11 && cuil.length == 11) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: urlCheckRepeatedCuil + '?cuil_titular=' + cuilTitular + '&cuil=' + cuil,
                    type: 'GET',
                    success: function(exist) {
                        if (exist) {
                            alert('El intengrate con cuil titular ' + cuilTitular + ' y cuil ' + cuil +
                                ' ya existe en la base de datos.');
                            checkCuil = false;
                        } else {
                            checkCuil = true
                        }
                    },
                    error: function(response) {
                        alert('Ah ocurrido un error inesperado!')
                    },
                    cache: false,
                    processData: false,
                    contentType: false
                });
            }
        }

        function checkRepeatedCuilTitular(cuilTitular, apellido_nombre = false) {
            if (cuilTitular.length == 11) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: urlCheckRepeatedCuilTitular + '?cuil_titular=' + cuilTitular,
                    type: 'GET',
                    success: function(exist) {
                        if (exist) {
                            alert('El titular con cuil ' + cuilTitular + ' ya existe en la base de datos.');
                            checkCuilTitular = false;
                        } else {
                            checkCuilTitular = true
                        }
                    },
                    error: function(response) {
                        alert('Ah ocurrido un error inesperado!')
                    },
                    cache: false,
                    processData: false,
                    contentType: false
                });
            }
        }

        function checkRepeatedNumeroDocumento(numero_documento) {
            if (numero_documento.length == 8) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: urlCheckRepeatedNumeroDocumento + '?numero_documento=' + numero_documento,
                    type: 'GET',
                    success: function(message) {
                        if (message) {
                            alert(message);
                            $('#aprobarFormulario').prop("disabled", true);
                            $('#enviarFormulario').prop("disabled", true);
                        } else {
                            $('#aprobarFormulario').prop("disabled", false);
                            $('#enviarFormulario').prop("disabled", false);
                        }
                    },
                    error: function(response) {
                        alert('Ah ocurrido un error inesperado!')
                    },
                    cache: false,
                    processData: false,
                    contentType: false
                });
            } else {
                $('#aprobarFormulario').prop("disabled", false);
                $('#enviarFormulario').prop("disabled", false);
            }
        }

        function checkRepeatedApellidoNombreTitular(apellido_nombre) {

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: urlCheckRepeatedApellidoNombreTitular + '?apellido_nombre=' + apellido_nombre,
                type: 'GET',
                success: function(exist) {
                    if (exist) {
                        let urlAfiiliadoShowAux = urlAfiiliadoShow.replace('p_id', exist);
                        if (confirm('Ya existe un titular con el mismo nombre.\n¿Desea abrir la ficha?')) {
                            window.open(urlAfiiliadoShowAux, '_blank');
                        }
                        //checkCuilTitular = false;
                    } else {
                        //checkCuilTitular = true
                    }
                },
                error: function(response) {
                    alert('Ah ocurrido un error inesperado!')
                },
                cache: false,
                processData: false,
                contentType: false
            });
        }

        $('#cuil_titular').change(function() {
            checkRepeatedCuilTitular(this.value);
            checkMatchCuilDoc($('#numero_documento').val(), this.value);
        });

        $('#apellido_nombre').change(function() {
            checkRepeatedApellidoNombreTitular(this.value);
            //checkMatchCuilDoc($('#numero_documento').val(), this.value);
        });

        $('#cuil').change(function() {
            checkRepeatedCuil(this.value);
            checkMatchCuilDoc($('#numero_documento').val(), this.value);
        });

        $('#adh_cuil').change(function() {
            checkRepeatedCuil(this.value);
            checkMatchCuilDoc($('#adh_numero_documento').val(), this.value);
        });

        $('#adh_numero_documento').change(function() {
            checkMatchCuilDoc(this.value, $('#adh_cuil').val());
        });

        $('#numero_documento').change(function() {
            if ($('#cuil').val()) {
                checkMatchCuilDoc(this.value, $('#cuil').val());
            } else if ($('#cuil_titular').val()) {
                checkMatchCuilDoc(this.value, $('#cuil_titular').val());
            }
            checkRepeatedNumeroDocumento($('#numero_documento').val());
        });
    </script>

    <script type="text/javascript">
        var files = [];
        var adherentes = [];
        var tipo_archivo = {!! json_encode($viewData['tipo_archivo']) !!};
        var isAdherente = {!! json_encode($viewData['action'] == 'mov-alta-adherente' || $isAdherente) !!};
        var urlIconTrash = "{{ asset('storage/images/icon-trash.png') }}";
        var routeCheckRepeatedNumeroExpediente = "<?php echo route('check-numero-expediente', ['numero_expediente' => 'p_numero_expediente']); ?>";
        var routeFormAdmin = "<?php echo route('afiliado-movimiento.resolve'); ?>";
        var userRole = "<?php echo $user->role; ?>";
        var isOwner = "<?php echo $isOwner; ?>";
        var action = "{{ isset($viewData['action']) ? $viewData['action'] : '' }}";
        var haveCertEst =
            "{{ isset($viewData['item']['certificado_estudio']) ? $viewData['item']['certificado_estudio'] : '' }}";
        var haveCertDisc =
            "{{ isset($viewData['item']['certificado_discapacidad']) ? $viewData['item']['certificado_discapacidad'] : '' }}";

        let filesContainer = $('#afiilado-files');
        let movStatus;

        let provinciaList = @json($viewData['provincia']);
        let codigoPostalList = @json($viewData['codigo_postal']);

        function selectProvinciaChange(provinciaCodigo) {
            $('#selectLocalidad').empty();
            $('#selectCodigoPostal').empty();

            $('#selectCodigoPostal').append("<option hidden value=''></option>");

            Object.keys(codigoPostalList[provinciaCodigo]).forEach(index => {
                $('#selectCodigoPostal').append("<option value='" + index + "'>" + index + "</option>");
            });
        }

        function selectCodigoPostalChange(codigoPostal) {
            //console.log(codigoPostalList[codigoPostal][0]['provincia_codigo']);

            $('#selectLocalidad').empty();
            $('#selectLocalidad').append("<option hidden value=''></option>")
            codigoPostalList[$('#selectProvincia').val()][codigoPostal].forEach(localidad => {
                $('#selectLocalidad').append("<option value='" + localidad.id + "'>" + localidad.localidad +
                    "</option>");
            });
        }

        async function submitForm(pUrl, pMsg) {

            let flag_numero_expediente = true;
            let flag_certificado_discapacidad = $('');
            let flag_certificado_estudio = true;
            let flag_fecha_sss = true;

            @if (isset($viewData['item']['status']) && $viewData['item']['status'] == 'modi-a')
                if (!$('#confirmacion_sss').val()) {
                    alert('Debe ingresar la fecha de confirmacion SSS.');
                    flag_fecha_sss = false;
                }
            @endif

            if ($('#numero_expediente').val() && await checkRepeatedNumeroExpediente($('#numero_expediente').val())) {
                flag_numero_expediente = false;
                alert('El numero de expediente ya existe en la base de datos.');
            };

            /*
            if (
                ($('select[name=tipo_parentesco_code]').val() == '04' || $('select[name=tipo_parentesco_code]').val() == '06' ) 
                && !$('#certificado_estudio_archivo').val() 
                && !$('#certificado_estudio_fecha_vencimiento').val()
                && !haveCertEst
            ) {
                flag_certificado_estudio = false;
                alert('Falta cargar el Certificado de Estudio');
            }
            

            if (
                $('select[name=tipo_incapacidad_code]').val() == '01'
                && !$('#certificado_discapacidad_archivo').val() 
                && !$('#certificado_discapacidad_fecha_vencimiento').val()
                && !haveCertDisc
            ) {
                flag_certificado_discapacidad = false;
                alert('Falta cargar el Certificado de Discapacidad');
            }
            */

            if (
                checkCuilTitular &&
                checkCuil &&
                checkDoc &&
                flag_numero_expediente &&
                flag_certificado_discapacidad &&
                flag_certificado_estudio &&
                flag_fecha_sss) {
                if ($('#form-alta-afiliado').valid()) {

                    let result = confirm(pMsg);
                    if ($('#fecha_alta_sistema').val() && new Date($('#fecha_alta_sistema').val()) > new Date()) {
                        alert('La fecha de alta no puede ser mayor al dia actual');
                    } else if (result == true) {

                        $('#btn_submit').val('alta');

                        let formElement = document.getElementById("form-alta-afiliado");
                        let formData = new FormData(formElement);

                        files.forEach((file, index) => {
                            formData.append(`archivos[]`, file);
                            formData.append(`archivos_tipo_archivo[]`, file.tipo_archivo);
                            formData.append(`archivos_ficha_principal[]`, file.ficha_principal ? 1 : 0);
                        });

                        formData.append('redirectInJS', true);
                        if (action == 'mov-alta-titular' || action == 'mov-alta-adherente' || action ==
                            'mov-modificacion') {
                            formData.append('consultas', JSON.stringify(consultas));
                        }

                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: pUrl,
                            type: 'POST',
                            data: formData,
                            success: function(response) {
                                if (response.includes('http')) {
                                    window.location.href = response;
                                } else {
                                    let routeAfiliado = "<?php echo route('afiliado.show', ['afiliado_id' => 'afiliado_id']); ?>";
                                    routeAfiliado = routeAfiliado.replace('afiliado_id', response)
                                    window.location.href = routeAfiliado;
                                }

                            },
                            error: function(response) {
                                alert('Ah ocurrido un error inesperado!')
                                window.location.href = "<?php echo route('novedades.get-index', ['sub_page' => 'recibidas']); ?>";
                            },
                            cache: false,
                            processData: false,
                            contentType: false
                        });

                    }
                } else {
                    alert('Uno o mas campos tienen errores o estan vacios.');
                }
            } else {
                if (!checkCuilTitular) alert('El cuil del titular esta repetido');
                if (!checkCuil) alert('El cuil del integrate esta repetido');
                if (!checkDoc) alert('Numero/s de documento no coinciden');
            }
        }

        function storeMovimiento(e) {

            e.preventDefault();
            if (checkCuilTitular && checkCuil && checkDoc) {
                if ($('#fecha_alta_sistema').val() && new Date($('#fecha_alta_sistema').val()) > new Date()) {
                    alert('La fecha de alta no puede ser mayor al dia actual');
                } else {
                    $('#btn_submit').val(e.target.value);
                    let result;
                    if (e.target.value == 'aprobado' || e.target.value == 'alta')
                        result = confirm("¿Confirma que desea aprobar el formulario?")
                    if (e.target.value == 'rechazado')
                        result = confirm("¿Confirma que desea rechazar el formulario?")
                    if (e.target.value == 'revision')
                        result = confirm("¿Confirma que desea mandar a revision el formulario?")
                    if (e.target.value == 'guardar')
                        result = confirm("¿Confirma que desea guardar los cambios?")
                    if (result == true) {
                        $("#form-alta-afiliado").attr('action', routeFormAdmin);
                        $("#form-alta-afiliado").submit();
                    }
                }
            } else {
                if (!checkCuilTitular) {
                    alert('El cuil del titular esta repetido');
                }
                if (!checkCuil) {
                    alert('El cuil del integrate esta repetido');
                }
                if (!checkDoc) {
                    alert('Numero/s de documento no coinciden');
                }
            }
        }

        function drawFileList() {
            filesContainer.empty();
            if ($('#certificado_discapacidad_fecha_vencimiento').val() && $('#certificado_discapacidad_archivo').val()) {
                let fecha = $('#certificado_discapacidad_fecha_vencimiento').val();
                fecha = fecha.substring(8, 10) + '-' + fecha.substring(5, 7) + '-' + fecha.substring(0, 4);
                let fileElement = $(
                    `<div id="file-element-certificado-discapacidad" class="d-inline">Certificado Discapacidad - Vencimiento: ${fecha}</div>`
                    );
                let fileElementIconTrash = $(
                    `<img src="${urlIconTrash}" width="25" style="margin-top: -5px; float: left; cursor:pointer;"/>`);
                let br = $('<br class="mt-2"/>');

                fileElement.append(fileElementIconTrash);
                filesContainer.append(fileElement);
                filesContainer.append(br);

                fileElementIconTrash.click(function(event) {
                    let fileElementIconTrash = $(event.target);
                    fileElement.remove();
                    br.remove();
                    $('#certificado_discapacidad_fecha_carga').val(null);
                    $('#certificado_discapacidad_fecha_emision').val(null);
                    $('#certificado_discapacidad_fecha_vencimiento').val(null);
                    $('#certificado_discapacidad_archivo').val(null);
                });
            }

            if ($('#certificado_estudio_fecha_vencimiento').val() && $('#certificado_estudio_archivo').val()) {
                let fecha = $('#certificado_estudio_fecha_vencimiento').val();
                fecha = fecha.substring(8, 10) + '-' + fecha.substring(5, 7) + '-' + fecha.substring(0, 4);
                let fileElement = $(
                    `<div id="file-element-certificado-estudio" class="d-inline">Certificado Estudio - Vencimiento: ${fecha}</div>`
                    );
                let fileElementIconTrash = $(
                    `<img src="${urlIconTrash}" width="25" style="margin-top: -5px; float: left; cursor:pointer;"/>`);
                let br = $('<br class="mt-2"/>');

                fileElement.append(fileElementIconTrash);
                filesContainer.append(fileElement);
                filesContainer.append(br);

                fileElementIconTrash.click(function(event) {
                    let fileElementIconTrash = $(event.target);
                    fileElement.remove();
                    br.remove();
                    $('#certificado_estudio_fecha_carga').val(null);
                    $('#certificado_estudio_fecha_emision').val(null);
                    $('#certificado_estudio_fecha_vencimiento').val(null);
                    $('#certificado_estudio_archivo').val(null);
                });
            }

            if (files) {
                files.forEach((file, index) => {

                    let fileElement = $(
                        `<div id="file-element-${index}" class="d-inline">${tipo_archivo.find(element => element.id == file.tipo_archivo).descripcion} - ${file.name} - <b>${file.ficha_principal ? 'Ficha Principal' : 'Expediente'}</b></div>`
                        );
                    let fileElementIconTrash = $(
                        `<img src="${urlIconTrash}" width="25" style="margin-top: -5px; float: left; cursor:pointer;"/>`
                        );
                    let br = $('<br class="mt-2"/>');

                    fileElementIconTrash.data('fileIndex', index);
                    fileElement.append(fileElementIconTrash);
                    filesContainer.append(fileElement);
                    filesContainer.append(br);

                    fileElementIconTrash.click(function(event) {
                        let fileElementIconTrash = $(event.target);
                        files.splice(fileElementIconTrash.data('fileIndex'), 1);
                        $('#file-element-' + fileElementIconTrash.data('fileIndex')).remove();
                        fileElement.remove();
                        br.remove();
                    });
                });
            }
        }

        function checkRepeatedNumeroExpediente(numero_expediente) {
            return $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: routeCheckRepeatedNumeroExpediente.replace('p_numero_expediente', numero_expediente),
                type: 'GET',
                success: function(exist) {
                    return exist;
                },
                error: function(response) {
                    alert('Ah ocurrido un error inesperado!')
                },
                cache: false,
                processData: false,
                contentType: false
            });
        }

        function fill_file_selector() {

            var divCheckboxFiles = $('#div-checkbox-owner-files');
            divCheckboxFiles.empty();
            let newCheckboxAfiliado = `
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="checkbox-afiliado-0">
                    <label class="form-check-label" for="checkbox-afiliado-0">
                        Titular
                    </label>
                </div>
            `;
            divCheckboxFiles.append(newCheckboxAfiliado);

            for (let index = 1; index <= adherentes.length; index++) {
                newCheckboxAfiliado = `
                <div class = "form-check" >
                    <input class="form-check-input" type="checkbox" value="" id="checkbox-afiliado-${index}">
                    <label class="form-check-label" for="checkbox-afiliado-${index}">
                        ${adherentes[index-1].apellido_nombre}
                    </label>
                </div>`;
                divCheckboxFiles.append(newCheckboxAfiliado);
            }

            var ownerSelector = $('#select-files-owner');
            ownerSelector.empty();
            ownerSelector.append("<option value='0' selected>Titular</option>");
            let index = 1;
            adherentes.forEach(adherente => {
                var option = $(`<option value="${index}">${adherente.apellido_nombre}</option>`);
                ownerSelector.append(option);
                index += 1;
            });
        }

        $('#select-files-owner').on('change', function() {
            drawFileList(this.value);
        });

        $('#btn-submit-modal-select-owner-file').on('click', function click() {
            let ownerSelected = false;
            for (let index = 0; index <= adherentes.length; index++) {
                let checkboxAfiliado = $(`#checkbox-afiliado-${index}`);
                if (checkboxAfiliado.is(':checked')) {
                    ownerSelected = true;
                }
            }
            if (ownerSelected) {
                inputFile.click();
            } else {
                alert('Debe seleccionar uno o mas afiliados para vincular el archivo.')
            }
        });

        $('#numero_expediente').change(function() {
            checkRepeatedNumeroExpediente($('#numero_expediente').val()).then(function(exist) {
                if (exist) {
                    alert('El numero de expediente ya existe en la base de datos.');
                }
            });
        });

        $('#adh_numero_expediente').change(function() {
            checkRepeatedNumeroExpediente($('#adh_numero_expediente').val()).then(function(exist) {
                if (exist) {
                    alert('El numero de expediente ya existe en la base de datos.');
                }
            });
        });

        fill_file_selector();
    </script>

</x-app-layout>
