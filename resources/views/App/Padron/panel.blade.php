<x-app-layout>
    <?php
    //dd($viewData);
    
    $user = Illuminate\Support\Facades\Auth::user();
    $view_id = 'padron';
    ?>
    <style>
        .padron-panel-page {
            background: linear-gradient(180deg, #f4f7fb 0%, #ffffff 220px);
            border-radius: 14px;
            padding: 10px;
            font-family: "Segoe UI", "Nunito", "Helvetica Neue", Arial, sans-serif;
        }

        .padron-filter-card {
            border: 1px solid #d8e2ef;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(16, 42, 67, 0.08);
            padding: 1.25rem;
        }

        .padron-section-title {
            color: #17324d;
            font-weight: 700;
            letter-spacing: .03em;
            margin-bottom: .35rem;
        }

        .padron-items-count {
            color: #516170;
            font-size: .92rem;
            margin-bottom: .65rem;
        }

        .padron-filter-card .width-max-content {
            gap: .65rem;
            margin-bottom: .15rem;
        }

        .padron-subsection-label {
            display: inline-block;
            margin: .95rem 0 .45rem;
            padding: .25rem .65rem;
            background: #e9f2ff;
            border: 1px solid #c9dcf5;
            border-radius: 999px;
            color: #24507a;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .03em;
            text-transform: uppercase;
        }

        .padron-filter-row {
            margin-left: 0 !important;
            margin-right: 0 !important;
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: center;
        }

        .padron-filter-row>.col {
            flex: 1 1 260px;
            max-width: 340px;
            padding-left: 0;
            padding-right: 0;
        }

        .padron-filter-row .padron-col-wide {
            flex: 2 1 460px;
            max-width: 640px;
        }

        .padron-filter-row .padron-col-full {
            flex: 1 1 100%;
            max-width: 100%;
        }

        .padron-single-row {
            margin-top: .5rem;
        }

        .padron-dates-grid>.col {
            max-width: 350px;
            margin-bottom: .5rem;
        }

        .padron-filter-card .border.p-1.text-center.col,
        .padron-filter-card .border.p-1.text-center {
            border: 1px solid #dbe5f0 !important;
            border-radius: 10px;
            background-color: #fbfdff;
            padding: .75rem !important;
            box-shadow: 0 1px 0 rgba(11, 35, 58, 0.04);
        }

        .padron-filter-card label {
            color: #29425a;
            font-size: .84rem;
            margin-bottom: .2rem;
        }

        .padron-filter-card .form-control {
            border-radius: 8px;
            border-color: #c9d7e7;
            min-height: 36px;
            background: #fff;
        }

        .padron-filter-card .form-control:focus {
            border-color: #3a78b3;
            box-shadow: 0 0 0 .2rem rgba(58, 120, 179, 0.18);
        }

        .padron-filter-card .btn {
            border-radius: 8px;
            font-weight: 600;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .padron-select-trigger {
            border: 1px dashed #a8bfd8 !important;
            background: #f7fbff !important;
            font-weight: 600;
            color: #244666;
        }

        .padron-select-summary {
            font-weight: 600;
            color: #4b6075 !important;
        }

        .padron-select-modal {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #dbe7f3;
        }

        .padron-select-modal .modal-header {
            background: #f3f8ff;
        }

        .padron-select-search {
            border: 1px solid #b7cbdf;
            background: #fcfeff;
        }

        .padron-select-list {
            background: #ffffff;
            border-color: #ceddeb;
            border-radius: 10px;
        }

        .padron-select-item {
            padding: .4rem .45rem;
            border-radius: 8px;
            border: 1px solid transparent;
            transition: all .15s ease;
        }

        .padron-select-item:hover {
            background: #f2f8ff;
            border-color: #d7e6f7;
        }

        .padron-select-empty {
            margin-top: .5rem;
            border: 1px solid #e6d4b3;
            background: #fff8eb;
            color: #8a6427;
            border-radius: 8px;
            padding: .45rem .6rem;
            font-size: .82rem;
        }

        .padron-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: .5rem;
            margin-top: .85rem;
            flex-wrap: wrap;
        }

        .padron-actions .btn {
            margin: 0 !important;
            min-width: 160px;
        }

        .padron-table-wrap {
            background: #ffffff;
            border: 1px solid #d8e2ef;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(16, 42, 67, 0.06);
            padding: .35rem .35rem 0;
            margin-top: .75rem;
        }

        #table_padron {
            margin-bottom: 0;
        }

        #table_padron thead.thead-dark th {
            background: #1f3f5b;
            border-color: #1f3f5b;
            font-size: .84rem;
            letter-spacing: .015em;
        }

        #table_padron tbody tr:nth-child(even) {
            background: #f7fbff;
        }

        #table_padron tbody tr:hover {
            background: #edf5ff;
        }

        #table_padron td,
        #table_padron th {
            min-width: 100%;
            white-space: nowrap;
        }

        #table_padron table {
            height: 100%;
        }

        .width-max-content>div {
            min-width: max-content;
        }

        .padron-modal-checkbox-list {
            max-height: 45vh;
            overflow-y: auto;
            border: 1px solid #dee2e6;
            border-radius: .25rem;
            padding: .75rem;
        }

        @media (max-width: 992px) {

            .padron-filter-row>.col,
            .padron-filter-row .padron-col-wide {
                flex: 1 1 100%;
                max-width: 100%;
            }

            .padron-actions {
                justify-content: center;
            }
        }
    </style>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight d-inline">
            Padron General - Panel
        </h2>
        @if (Auth::user()->role != 'delegacion')
            <select id="s_{{ $view_id }}_exportar" class="form-control float-right mx-1" style="width: max-content;"
                onchange="window.location.href=this.value;">
                <option value="">Exportar Padron</option>
                @if (Auth::user()->role != 20)
                    <option value="{{ route('padron.panel', ['submit' => 'exportar_padron_scis']) }}">
                        SCIS ({{ $viewData['padronScisCount'] }})
                    </option>
                    <option value="{{ route('padron.panel', ['submit' => 'exportar', 'status' => 'todos']) }}">
                        Completo ({{ $viewData['padronCount'] }})
                    </option>
                    <option value="{{ route('padron.panel', ['submit' => 'exportar', 'status' => 'inactivo']) }}">
                        Inactivos ({{ $viewData['padronInactivoCount'] }})
                    </option>
                @endif
                <option value="{{ route('padron.panel', ['submit' => 'exportar', 'status' => 'activo']) }}">
                    Activos ({{ $viewData['padronActivoCount'] }})
                </option>
            </select>
        @endif
    </x-slot>

    <script type="text/javascript">
        let filtros;
        if ("{{ isset($viewData['filtros']['submit']) && $viewData['filtros']['submit'] == 'filtrar' ? '1' : '0' }}" ==
            '1') {
            filtros = {!! json_encode($viewData['filtros']) !!};
        } else {
            filtros = [];
        }
    </script>

    <div class="padron-panel-page">
        <form id="f_{{ $view_id }}" action="{{ route('padron.panel') }}" method="GET"
            class="padron-filter-card my-3">
            <input hidden name="submit" />
            <h4 class="text-center padron-section-title"><b><u>MOVIMIENTOS</u></b></h4>
            @if ($viewData['total'])
                <div class="text-center padron-items-count">
                    {{ $viewData['total'] }} Items
                </div>
            @endif
            <div class="row mx-2 justify-content-center width-max-content padron-filter-row">
                <div class="border p-1 text-center col">
                    <label><b>Sin carga de Familia</b></label>
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="switch1" name="solo_titular"
                            {{ isset($viewData['filtros']['solo_titular']) ? 'checked=true readonly' : '' }}>
                        <label class="custom-control-label" for="switch1"></label>
                    </div>
                </div>
                <div class="border p-1 text-center col">
                    <label><b>Cuit Empleador</b></label>
                    <input disabled type="number" maxlength="11" class="form-control m-auto" name="cuit_empleador"
                        value="{{ !isset($viewData['filtros']['cuit_empleador']) ? '' : $viewData['filtros']['cuit_empleador'] }}"
                        style="max-width: max-content;" />
                </div>
                <div class="border p-1 text-center col">
                    <label><b>Afiliados</b></label>
                    <select disabled class="form-control m-auto" name="status" style="max-width: max-content;">
                        <option value="todos">Todos</option>
                        <option value="activo"
                            {{ (isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == 'activo') || !isset($viewData['filtros']['status']) ? 'selected=true' : '' }}>
                            Activos</option>
                        <option value="inactivo"
                            {{ isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == 'inactivo' ? 'selected=true' : '' }}>
                            Inactivos</option>
                    </select>
                </div>
                @include('App.Padron.modal_checkbox', [
                    'label' => 'Grupo',
                    'selected' => isset($viewData['filtros']['grupo']) ? $viewData['filtros']['grupo'] : null,
                    'items' => $viewData['grupo'],
                    'name' => 'grupo',
                    'placeholder' => 'Seleccionar grupo',
                ])
                <div class="border p-1 text-center col padron-col-wide">
                    <div class="d-flex justify-content-center">
                        <div class="text-center">
                            <label title="FECPROC"><b>Fecha desde</b></label>
                            <input form="f_{{ $view_id }}" disabled type="date" name="fecha_desde"
                                class="form-control mx-1" style="max-width: max-content;"
                                value="{{ isset($viewData['filtros']['fecha_desde']) ? $viewData['filtros']['fecha_desde'] : '' }}" />
                        </div>
                        <div class="text-center">
                            <label title="FECPROC"><b>Fecha hasta</b></label>
                            <input disabled type="date" name="fecha_hasta" class="form-control mx-1"
                                style="max-width: max-content;"
                                value="{{ isset($viewData['filtros']['fecha_hasta']) ? $viewData['filtros']['fecha_hasta'] : '' }}" />
                        </div>
                        <div class="mx-2 text-left">
                            <label>Alta</label>
                            <input {{ !isset($viewData['filtros']['fecha_abm']) ? 'checked' : '' }} disabled
                                type="checkbox" name="fecha_abm" value="alta"
                                {{ isset($viewData['filtros']['fecha_abm']) && $viewData['filtros']['fecha_abm'] == 'alta' ? 'checked=true' : '' }} /><br />
                            <label>Baja</label>
                            <input disabled type="checkbox" name="fecha_abm" value="baja"
                                {{ isset($viewData['filtros']['fecha_abm']) && $viewData['filtros']['fecha_abm'] == 'baja' ? 'checked=true' : '' }} /><br />
                            <label>Modificacion</label>
                            <input disabled type="checkbox" name="fecha_abm" value="modificacion"
                                {{ isset($viewData['filtros']['fecha_abm']) && $viewData['filtros']['fecha_abm'] == 'modificacion' ? 'checked=true' : '' }} />
                        </div>
                        <script text="type/javascript">
                            $('input[name="fecha_abm"]').on('change', function() {
                                $(this).siblings('input[type="checkbox"]').prop('checked', false);
                            });
                        </script>
                    </div>
                    <script type="text/javascript">
                        // FECHA INGRESO OS
                        function fechaRequired() {
                            if (
                                $('#f_{{ $view_id }}').find('input[name="fecha_desde"]').val() != '' ||
                                $('#f_{{ $view_id }}').find('input[name="fecha_hasta"]').val() != ''
                            ) {
                                $('#f_{{ $view_id }}').find('input[name="fecha_desde"]').attr('required', true);
                                $('#f_{{ $view_id }}').find('input[name="fecha_hasta"]').attr('required', true);
                            } else {
                                $('#f_{{ $view_id }}').find('input[name="fecha_desde"]').attr('required', false);
                                $('#f_{{ $view_id }}').find('input[name="fecha_hasta"]').attr('required', false);
                            }
                        }
                        $('#f_{{ $view_id }}').find('input[name="fecha_desde"]').on('change', fechaRequired);
                        $('#f_{{ $view_id }}').find('input[name="fecha_hasta"]').on('change', fechaRequired);
                    </script>
                </div>
                <div class="border p-1 text-center col">
                    <label><b>Certificado de Estudio</b></label><br />
                    <div class="mx-2">
                        <label>Estado</label>
                        <select disabled class="form-control m-auto" name="certificado_estudio_status"
                            style="max-width: max-content;">
                            <option value="">Seleccionar</option>
                            <option value="con-certificado"
                                {{ isset($viewData['filtros']['certificado_estudio_status']) && $viewData['filtros']['certificado_estudio_status'] == 'con-certificado' ? 'selected=true' : '' }}>
                                Con Certificado</option>
                            <option value="sin-certificado"
                                {{ isset($viewData['filtros']['certificado_estudio_status']) && $viewData['filtros']['certificado_estudio_status'] == 'sin-certificado' ? 'selected=true' : '' }}>
                                Sin Certificado</option>
                            <option value="certificado-vencido"
                                {{ isset($viewData['filtros']['certificado_estudio_status']) && $viewData['filtros']['certificado_estudio_status'] == 'certificado-vencido' ? 'selected=true' : '' }}>
                                Certif. Vencido</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="text-center">
                <span class="padron-subsection-label">Datos Complementarios</span>
            </div>
            <div class="row mx-2 justify-content-center width-max-content padron-filter-row">
                <div class="border p-1 text-center col">
                    <label>Nacionalidad</label>
                    <select disabled name="nacionalidad" class="form-control" style="max-width: max-content;">
                        <option value="">Seleccionar</option>
                        @foreach ($viewData['nacionalidad'] as $item)
                            <option value="{{ $item['codigo'] }}">
                                {{ $item['codigo'] }} - {{ $item['descripcion'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="border p-1 text-center col">
                    <label><b>Certificado de Discapacidad</b></label><br />
                    <div class="d-flex">
                        <div class="">
                            <div class="mx-2">
                                <label>Estado</label>
                                <select disabled class="form-control m-auto" name="certificado_discapacidad_status"
                                    style="max-width: max-content;">
                                    <option value="">Todos</option>
                                    <option value="con-certificado"
                                        {{ isset($viewData['filtros']['certificado_discapacidad_status']) && $viewData['filtros']['certificado_discapacidad_status'] == 'con-certificado' ? 'selected=true' : '' }}>
                                        Con Certificado</option>
                                    <option value="sin-certificado"
                                        {{ isset($viewData['filtros']['certificado_discapacidad_status']) && $viewData['filtros']['certificado_discapacidad_status'] == 'sin-certificado' ? 'selected=true' : '' }}>
                                        Sin Certificado</option>
                                    <option value="certificado-vencido"
                                        {{ isset($viewData['filtros']['certificado_discapacidad_status']) && $viewData['filtros']['certificado_discapacidad_status'] == 'certificado-vencido' ? 'selected=true' : '' }}>
                                        Certif. Vencido</option>
                                    <option value="sin-fecha-vencimiento"
                                        {{ isset($viewData['filtros']['certificado_discapacidad_status']) && $viewData['filtros']['certificado_discapacidad_status'] == 'sin-fecha-vencimiento' ? 'selected=true' : '' }}>
                                        Sin Vencimiento</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label>Proximo a Vencer</label><br />
                            <input disabled placeholder="AÑO" type="number" min="1900" max="2099"
                                step="1" name="certificado_discapacidad_date" class="form-control"
                                value="{{ isset($viewData['filtros']['certificado_discapacidad_date']) ? $viewData['filtros']['certificado_discapacidad_date'] : '' }}" />
                        </div>
                    </div>
                </div>
                @include('App.Padron.modal_checkbox', [
                    'label' => 'Discapacidad',
                    'selected' => isset($viewData['filtros']['tipo_incapacidad'])
                        ? $viewData['filtros']['tipo_incapacidad']
                        : null,
                    'items' => $viewData['tipo_incapacidad'],
                    'name' => 'tipo_incapacidad',
                ])
                @if (false)
                    @include('App.Padron.modal_checkbox', [
                        'label' => 'Domicilio',
                        'selected' => isset($viewData['filtros']['tipo_domicilio'])
                            ? $viewData['filtros']['tipo_domicilio']
                            : null,
                        'items' => $viewData['tipo_domicilio'],
                        'name' => 'tipo_domicilio',
                    ])
                @endif
                @include('App.Padron.modal_checkbox', [
                    'label' => 'Sexo',
                    'selected' => isset($viewData['filtros']['tipo_sexo'])
                        ? $viewData['filtros']['tipo_sexo']
                        : null,
                    'items' => $viewData['tipo_sexo'],
                    'name' => 'tipo_sexo',
                ])
                @include('App.Padron.modal_checkbox', [
                    'label' => 'Parentesco',
                    'selected' => isset($viewData['filtros']['tipo_parentesco'])
                        ? $viewData['filtros']['tipo_parentesco']
                        : null,
                    'items' => $viewData['tipo_parentesco'],
                    'name' => 'tipo_parentesco',
                ])
                @include('App.Padron.modal_checkbox', [
                    'label' => 'Estado Civil',
                    'selected' => isset($viewData['filtros']['estado_civil'])
                        ? $viewData['filtros']['estado_civil']
                        : null,
                    'items' => $viewData['estado_civil'],
                    'name' => 'estado_civil',
                ])
                @include('App.Padron.modal_checkbox', [
                    'label' => 'Situacion Revista',
                    'selected' => isset($viewData['filtros']['tipo_situacion'])
                        ? $viewData['filtros']['tipo_situacion']
                        : null,
                    'items' => $viewData['tipo_situacion'],
                    'name' => 'tipo_situacion',
                ])
                @include('App.Padron.modal_checkbox', [
                    'label' => 'Tipo Beneficario',
                    'selected' => isset($viewData['filtros']['tipo_beneficiario'])
                        ? $viewData['filtros']['tipo_beneficiario']
                        : null,
                    'items' => $viewData['tipo_beneficiario'],
                    'name' => 'tipo_beneficiario',
                ])
                @include('App.Padron.modal_checkbox', [
                    'label' => 'Tipo Documento',
                    'selected' => isset($viewData['filtros']['tipo_documento'])
                        ? $viewData['filtros']['tipo_documento']
                        : null,
                    'items' => $viewData['tipo_documento'],
                    'name' => 'tipo_documento',
                ])
                @include('App.Padron.modal_checkbox', [
                    'label' => 'Provincia',
                    'selected' => isset($viewData['filtros']['provincia'])
                        ? $viewData['filtros']['provincia']
                        : null,
                    'items' => $viewData['provincia'],
                    'name' => 'provincia',
                ])
                @include('App.Padron.modal_checkbox_localidad', [
                    'label' => 'Localidad',
                    'selected' => isset($viewData['filtros']['localidad'])
                        ? $viewData['filtros']['localidad']
                        : null,
                    'items' => $viewData['localidades'],
                    'name' => 'localidad',
                ])
                @if (Auth::user()->role != '20')
                    @include('App.Padron.modal_checkbox', [
                        'label' => 'Filial',
                        'selected' => isset($viewData['filtros']['filial'])
                            ? $viewData['filtros']['filial']
                            : null,
                        'items' => $viewData['filial'],
                        'name' => 'filial',
                    ])
                @endif
            </div>
            <div class="text-center">
                <span class="padron-subsection-label">Edad y Fechas</span>
            </div>
            <div class="d-flex justify-content-center padron-single-row">
                <div class="border p-1 text-center">
                    <label><b>Edad</b></label><br />
                    <div class="row no-gutters" style="max-width: 350px;">
                        <div class="col-6">
                            <label>Mayor o igual</label>
                            <input disabled title="Mayor o igual" class="form-control" maxlength="3"
                                name="edad_mayor" id="edad_mayor" placeholder="Mayor o igual" type="text"
                                pattern="\d*"
                                value="{{ isset($viewData['filtros']['edad_mayor']) ? $viewData['filtros']['edad_mayor'] : '' }}" />
                        </div>
                        <div class="col-6">
                            <label>Menor</label>
                            <input disabled title="Menor" class="form-control" maxlength="3" name="edad_menor"
                                id="edad_menor" placeholder="Menor" type="text" pattern="\d*"
                                value="{{ isset($viewData['filtros']['edad_menor']) ? $viewData['filtros']['edad_menor'] : '' }}" />
                        </div>
                        <hr class="w-100" />
                        <div class="col-6">
                            <label>Cumplen</label>
                            <input disabled title="Años" class="form-control" name="cumplenEdad" maxlength="3"
                                type="text" pattern="\d*" placeholder="Años"
                                value="{{ isset($viewData['filtros']['cumplenEdad']) ? $viewData['filtros']['cumplenEdad'] : '' }}" />
                        </div>
                        <div class="col-6">
                            <label>Antes de</label>
                            <input disabled class="form-control" type="date" name="cumplenHasta"
                                value="{{ isset($viewData['filtros']['cumplenHasta']) ? $viewData['filtros']['cumplenHasta'] : '' }}" />
                        </div>
                    </div>
                </div>
            </div>
            @if (Auth::user()->role != '20')
                <div class="border p-1 text-center col padron-col-full mt-2">
                    <label><b>Fechas</b></label><br />
                    <div class="row no-gutters justify-content-around padron-dates-grid">
                        <div class="col" style="max-width: 350px;">
                            <label class="m-0">Alta</label><br />
                            @include('App.Padron.date', [
                                'label' => 'Sistema Desde',
                                'value' => isset($viewData['filtros']['desde_alta-alta_baja_afiliado_sistema'])
                                    ? $viewData['filtros']['desde_alta-alta_baja_afiliado_sistema']
                                    : null,
                                'name' => 'desde_alta-alta_baja_afiliado_sistema',
                            ])
                            @include('App.Padron.date', [
                                'label' => 'Sistema Hasta',
                                'value' => isset($viewData['filtros']['hasta_alta-alta_baja_afiliado_sistema'])
                                    ? $viewData['filtros']['desde_alta-alta_baja_afiliado_sistema']
                                    : null,
                                'name' => 'hasta_alta-alta_baja_afiliado_sistema',
                            ])
                            <hr />
                            @include('App.Padron.date', [
                                'label' => 'SSS Conf. Desde',
                                'value' => isset($viewData['filtros']['desde_alta-alta_baja_afiliado_sss_recive'])
                                    ? $viewData['filtros']['desde_alta-alta_baja_afiliado_sss_recive']
                                    : null,
                                'name' => 'desde_alta-alta_baja_afiliado_sss_recive',
                            ])
                            @include('App.Padron.date', [
                                'label' => 'SSS Conf. Hasta',
                                'value' => isset($viewData['filtros']['hasta_alta-alta_baja_afiliado_sss_recive'])
                                    ? $viewData['filtros']['hasta_alta-alta_baja_afiliado_sss_recive']
                                    : null,
                                'name' => 'hasta_alta-alta_baja_afiliado_sss_recive',
                            ])
                            <hr />
                            @include('App.Padron.date', [
                                'label' => 'SSS Envio Desde',
                                'value' => isset($viewData['filtros']['desde_alta-alta_baja_afiliado_sss'])
                                    ? $viewData['filtros']['desde_alta-alta_baja_afiliado_sss']
                                    : null,
                                'name' => 'desde_alta-alta_baja_afiliado_sss',
                            ])
                            @include('App.Padron.date', [
                                'label' => 'SSS Envio Hasta',
                                'value' => isset($viewData['filtros']['hasta_alta-alta_baja_afiliado_sss'])
                                    ? $viewData['filtros']['hasta_alta-alta_baja_afiliado_sss']
                                    : null,
                                'name' => 'hasta_alta-alta_baja_afiliado_sss',
                            ])
                        </div>
                        <div class="col" style="max-width: 350px;">
                            <label class="m-0">Baja</label><br />
                            @include('App.Padron.date', [
                                'label' => 'Sistema Desde',
                                'value' => isset($viewData['filtros']['desde_baja-alta_baja_afiliado_sistema'])
                                    ? $viewData['filtros']['desde_baja-alta_baja_afiliado_sistema']
                                    : null,
                                'name' => 'desde_baja-alta_baja_afiliado_sistema',
                            ])
                            @include('App.Padron.date', [
                                'label' => 'Sistema Hasta',
                                'value' => isset($viewData['filtros']['hasta_baja-alta_baja_afiliado_sistema'])
                                    ? $viewData['filtros']['hasta_baja-alta_baja_afiliado_sistema']
                                    : null,
                                'name' => 'hasta_baja-alta_baja_afiliado_sistema',
                            ])
                            <hr />
                            @include('App.Padron.date', [
                                'label' => 'SSS Conf. Desde',
                                'value' => isset($viewData['filtros']['desde_baja-alta_baja_afiliado_sss_recive'])
                                    ? $viewData['filtros']['desde_baja-alta_baja_afiliado_sss_recive']
                                    : null,
                                'name' => 'desde_baja-alta_baja_afiliado_sss_recive',
                            ])
                            @include('App.Padron.date', [
                                'label' => 'SSS Conf. Hasta',
                                'value' => isset($viewData['filtros']['hasta_baja-alta_baja_afiliado_sss_recive'])
                                    ? $viewData['filtros']['hasta_baja-alta_baja_afiliado_sss_recive']
                                    : null,
                                'name' => 'hasta_baja-alta_baja_afiliado_sss_recive',
                            ])
                            <hr />
                            @include('App.Padron.date', [
                                'label' => 'SSS Envio Desde',
                                'value' => isset($viewData['filtros']['desde_baja-alta_baja_afiliado_sss'])
                                    ? $viewData['filtros']['desde_baja-alta_baja_afiliado_sss']
                                    : null,
                                'name' => 'desde_baja-alta_baja_afiliado_sss',
                            ])
                            @include('App.Padron.date', [
                                'label' => 'SSS Envio Hasta',
                                'value' => isset($viewData['filtros']['hasta_baja-alta_baja_afiliado_sss'])
                                    ? $viewData['filtros']['hasta_baja-alta_baja_afiliado_sss']
                                    : null,
                                'name' => 'hasta_baja-alta_baja_afiliado_sss',
                            ])
                        </div>
                        <div class="col" style="max-width: 350px;">
                            <label class="m-0">Modificacion</label><br />
                            @include('App.Padron.date', [
                                'label' => 'Sistema Desde',
                                'value' => isset(
                                    $viewData['filtros']['desde_modificacion-alta_baja_afiliado_sistema']
                            )
                                    ? $viewData['filtros']['desde_modificacion-alta_baja_afiliado_sistema']
                                    : null,
                                'name' => 'desde_modificacion-alta_baja_afiliado_sistema',
                            ])
                            @include('App.Padron.date', [
                                'label' => 'Sistema Hasta',
                                'value' => isset(
                                    $viewData['filtros']['hasta_modificacion-alta_baja_afiliado_sistema']
                            )
                                    ? $viewData['filtros']['hasta_modificacion-alta_baja_afiliado_sistema']
                                    : null,
                                'name' => 'hasta_modificacion-alta_baja_afiliado_sistema',
                            ])
                            <hr />
                            @include('App.Padron.date', [
                                'label' => 'SSS Conf. Desde',
                                'value' => isset(
                                    $viewData['filtros']['desde_modificacion-alta_baja_afiliado_sss_recive']
                            )
                                    ? $viewData['filtros']['desde_modificacion-alta_baja_afiliado_sss_recive']
                                    : null,
                                'name' => 'desde_modificacion-alta_baja_afiliado_sss_recive',
                            ])
                            @include('App.Padron.date', [
                                'label' => 'SSS Conf. Hasta',
                                'value' => isset(
                                    $viewData['filtros']['hasta_modificacion-alta_baja_afiliado_sss_recive']
                            )
                                    ? $viewData['filtros']['hasta_modificacion-alta_baja_afiliado_sss_recive']
                                    : null,
                                'name' => 'hasta_modificacion-alta_baja_afiliado_sss_recive',
                            ])
                            <hr />
                            @include('App.Padron.date', [
                                'label' => 'SSS Envio Desde',
                                'value' => isset(
                                    $viewData['filtros']['desde_modificacion-alta_baja_afiliado_sss']
                            )
                                    ? $viewData['filtros']['desde_modificacion-alta_baja_afiliado_sss']
                                    : null,
                                'name' => 'desde_modificacion-alta_baja_afiliado_sss',
                            ])
                            @include('App.Padron.date', [
                                'label' => 'SSS Envio Hasta',
                                'value' => isset(
                                    $viewData['filtros']['hasta_modificacion-alta_baja_afiliado_sss']
                            )
                                    ? $viewData['filtros']['hasta_modificacion-alta_baja_afiliado_sss']
                                    : null,
                                'name' => 'hasta_modificacion-alta_baja_afiliado_sss',
                            ])
                        </div>
                    </div>
                </div>
            @endif
            {{--
            @if (count($viewData['filtros']) > 0 && !(isset($viewData['filtros']['fecha_desde']) && isset($viewData['filtros']['fecha_hasta']) && isset($viewData['filtros']['fecha_abm'])))
            <h4 class="text-center"><b><u>AGREGAR EXPORTACION</u></b></h4>
            <div class="d-flex justify-content-center">
                @include('App.Partials.checkbox_exportacion', ['label' => 'Grupo','name' => 'exp_grupo' , 'checked' => isset($viewData['filtros']['exp_grupo']) ? 'checked=true' : ''])
                @include('App.Partials.checkbox_exportacion', ['label' => 'Estado Civil','name' => 'exp_estado_civil' , 'checked' => isset($viewData['filtros']['exp_estado_civil']) ? 'checked=true' : ''])
                @include('App.Partials.checkbox_exportacion', ['label' => 'Nacionalidad','name' => 'exp_nacionalidad' , 'checked' => isset($viewData['filtros']['exp_nacionalidad']) ? 'checked=true' : ''])
                @include('App.Partials.checkbox_exportacion', ['label' => 'Tipo Domicilio','name' => 'exp_tipo_domicilio' , 'checked' => isset($viewData['filtros']['exp_tipo_domicilio']) ? 'checked=true' : ''])
                @include('App.Partials.checkbox_exportacion', ['label' => 'Provincia','name' => 'exp_provincia' , 'checked' => isset($viewData['filtros']['exp_provincia']) ? 'checked=true' : ''])
                @include('App.Partials.checkbox_exportacion', ['label' => 'Situacion Revista','name' => 'exp_tipo_situacion' , 'checked' => isset($viewData['filtros']['exp_tipo_situacion']) ? 'checked=true' : ''])
                @include('App.Partials.checkbox_exportacion', ['label' => 'Tipo Beneficiario','name' => 'exp_tipo_beneficiario' , 'checked' => isset($viewData['filtros']['exp_tipo_beneficiario']) ? 'checked=true' : ''])
                @include('App.Partials.checkbox_exportacion', ['label' => 'Tipo Documento','name' => 'exp_tipo_documento' , 'checked' => isset($viewData['filtros']['exp_tipo_documento']) ? 'checked=true' : ''])
                @include('App.Partials.checkbox_exportacion', ['label' => 'Sexo','name' => 'exp_tipo_sexo' , 'checked' => isset($viewData['filtros']['exp_tipo_sexo']) ? 'checked=true' : ''])
                @include('App.Partials.checkbox_exportacion', ['label' => 'Fechas Disc.','name' => 'exp_discapacidad' , 'checked' => isset($viewData['filtros']['exp_discapacidad']) ? 'checked=true' : ''])
            </div>
            @endif
            --}}

            {{-- <input hidden name="action" id="f_padronGeneral_action"/> --}}
            <div class="padron-actions">
                @if (count($viewData['filtros']) > 0)
                    <a class="btn btn-success" href="{{ route('padron.panel') }}">NUEVA BUSQUEDA</a>
                    @if (isset($viewData['filtros']['fecha_desde']) &&
                            isset($viewData['filtros']['fecha_hasta']) &&
                            isset($viewData['filtros']['fecha_abm']))
                        <button class="btn btn-primary" type="submit"
                            onclick="setValueSubmit('exportar_pdf')">EXPORTAR PDF</button>
                    @endif
                    <button class="btn btn-primary mr-2" type="submit" onclick="setValueSubmit('exportar_totales')">EXPORTAR
                        TOTALES</button>
                    <button class="btn btn-primary" type="submit" onclick="setValueSubmit('exportar')">EXPORTAR
                        EXCEL</button>
                @else
                    <button class="btn btn-success" type="submit"
                        onclick="setValueSubmit('filtrar')">FILTRAR</button>
                @endif
            </div>
            {{--
            <button class="btn btn-primary float-right mt-2 mx-2" type="submit" onclick="setValueSubmit('exportar_credenciales')">EXPORTAR CREDENCIALES</button>
            --}}
        </form>
        <script type="text/javascript">
            // SET VALUE SUBMIT
            function setValueSubmit(value) {
                $("#f_{{ $view_id }}").find("input[name=submit]").val(value);
            }

            // FILTERED - NO ACTIONS
            if ("{{ isset($viewData['filtros']['submit']) && $viewData['filtros']['submit'] == 'filtrar' ? '1' : '0' }}" ==
                '0') {

                // habilitar todo primero
                $('#f_{{ $view_id }} input').prop('disabled', false);
                $('#f_{{ $view_id }} select').prop('disabled', false);
                $('#f_{{ $view_id }} .checkbox-modal-trigger').prop('disabled', false);

                const limitarGrupo =
                    {{ Auth::user()->role == 'delegacion' && Auth::user()->filial == '02' ? 'true' : 'false' }};

                if (limitarGrupo) {
                    $('#f_{{ $view_id }} input[name="grupo[]"]').each(function() {

                        const codigo = $(this).val();

                        if (codigo !== '01' && codigo !== 'S') {
                            $(this).prop('disabled', true);
                        }

                    });

                    $('#f_{{ $view_id }} input[name="provincia[]"]').each(function() {
                        const codigo = $(this).val();
                        $(this).prop('disabled', true);
                    });

                    $('#f_{{ $view_id }} input[name="filial[]"]').each(function() {
                        const codigo = $(this).val();

                        if (codigo !== '02') {
                            $(this).prop('disabled', true);
                        } else {
                            $(this)
                                .prop('checked', true)
                                .prop('disabled', true)
                                .after('<input type="hidden" name="filial[]" value="' + codigo + '">');
                        }
                    });

                    $('#btn_m_padron_checkbox_provincia').prop('disabled', true);
                    $('#btn_m_padron_checkbox_filial').prop('disabled', true);
                }
            }




            $("#f_{{ $view_id }}").submit(function(e) {

                const valueSubmit = $("#f_{{ $view_id }}").find("input[name=submit]").val();

                $("#f_{{ $view_id }} input").each(function() {
                    if ($(this).val() == "") {
                        $(this).attr('disabled', true);
                    }
                });
                $("#f_{{ $view_id }} select").each(function(index, input) {
                    if ($(this).val() == "") {
                        $(this).attr('disabled', true);
                    }
                });

                if (valueSubmit == 'exportar' || valueSubmit == 'exportar_pdf' || valueSubmit == 'exportar_totales') {
                    delete filtros.submit;
                    $("#f_{{ $view_id }}").attr('target', '_blank')
                    for (const property in filtros) {
                        if (filtros[property].constructor.name == "Array") {
                            for (let indexInputArray = 0; indexInputArray < filtros[property]
                                .length; indexInputArray++) {
                                const value = filtros[property][indexInputArray];
                                $("<input />")
                                    .attr("type", "hidden")
                                    .attr("name", property + '[]')
                                    .attr("value", value)
                                    .appendTo(this);
                            }
                        } else {
                            $("<input />")
                                .attr("type", "hidden")
                                .attr("name", property)
                                .attr("value", filtros[property])
                                .appendTo(this);
                        }
                    }
                }
            });
        </script>
    </div>

    @if (count($viewData['filtros']) > 0)
        <div class="table-responsive spacious-container padron-table-wrap" data-fl-scrolls>
            <table id="table_padron" class="table table-hover">
                <thead class="thead-dark">
                    @if (isset($viewData['filtros']['fecha_desde']) && isset($viewData['filtros']['fecha_hasta']))
                        <th>Cuil</th>
                        <th>Parent.</th>
                        <th>Descripcion</th>
                        <th>Nº Doc.</th>
                        <th>Ape. Nomb. Afiliado</th>
                        <th>F. de Nac.</th>
                        <th>Disc. - Incap.</th>
                        <th>Localidad</th>
                        <th>Provincia</th>
                        <th>Filial</th>
                        <th>Grupo</th>
                        <th>F. Alta</th>
                        @if ($viewData['filtros']['fecha_abm'] == 'modificacion')
                            <th>F. Modif.</th>
                            <th>Modificado</th>
                        @endif
                        @if ($viewData['filtros']['fecha_abm'] == 'baja')
                            <th>F. Baja</th>
                            <th>Motivo</th>
                        @endif
                    @else
                        <th>Filial</th>
                        <th>Grupo</th>
                        <th>Cuil Titular</th>
                        <th>Parent.</th>
                        <th>Cuil Afiliado</th>
                        <th>Ape. Nomb. Afiliado</th>
                        <th>Ape. Nomb. Titular</th>
                        <th>Disc. - Incap.</th>
                        <th>Fecha Alta</th>
                        <th>Fecha Baja</th>
                        <th>F. de Nac.</th>
                        <th>Edad</th>
                    @endif

                    @if (isset($viewData['filtros']['certificado_estudio_status']))
                        <th>Cert. Est. Vence</th>
                    @endif
                </thead>

                <tbody>
                    @foreach ($viewData['items'] as $item)
                        @if (isset($viewData['filtros']['fecha_desde']) && isset($viewData['filtros']['fecha_hasta']))
                            <tr>
                                <td>{{ $item['cuil'] }}</td>
                                <td>{{ $item['parentesco_codigo'] }}</td>
                                <td>{{ $item['tipo_parentesco_descripcion'] }}</td>
                                <td>{{ $item['numero_documento'] }}</td>
                                <td>
                                    <a target="_blank"
                                        href="{{ route('afiliado.show', ['afiliado_id' => $item['afiliado_id']]) }}">
                                        {{ $item['apellido_nombre_afiliado'] }}
                                    </a>
                                </td>
                                <td>{{ $item['fecha_nacimiento'] }}</td>
                                <td>{{ $item['incapacidad'] }}</td>
                                <td>{{ $item['localidad'] }}</td>
                                <td>{{ $item['provincia'] }}</td>
                                <td>{{ $item['filial'] }}</td>
                                <td>{{ $item['grupo'] }}</td>
                                <td>{{ $item['fecha_alta'] }}</td>

                                @if ($viewData['filtros']['fecha_abm'] == 'modificacion')
                                    <td>{{ $item['fecha_modificacion'] }}</td>
                                    <td>{{ $item['modificado'] }}</td>
                                @endif

                                @if ($viewData['filtros']['fecha_abm'] == 'baja')
                                    <td>{{ $item['fecha_baja'] }}</td>
                                    <td>{{ $item['motivo'] }}</td>
                                @endif

                                @if (isset($viewData['filtros']['certificado_estudio_status']))
                                    <td>{{ $item['certificado_estudio_fecha_vencimiento'] ?? '' }}</td>
                                @endif
                            </tr>
                        @else
                            <tr class="{{ $item['incapacidad'] == '01' ? 'bg-warning' : '' }}">
                                <td>{{ $item['filial'] }}</td>
                                <td>{{ $item['grupo'] }}</td>

                                @if ($item['titular_id'])
                                    <td>{{ $item['cuil_titular'] }}</td>
                                @else
                                    <td></td>
                                @endif

                                <td>{{ $item['parentesco_codigo'] }}</td>

                                <td>{{ $item['cuil_afiliado'] }}</td>

                                <td>
                                    <a target="_blank"
                                        href="{{ route('afiliado.show', ['afiliado_id' => $item['afiliado_id']]) }}">
                                        {{ $item['apellido_nombre_afiliado'] }}
                                    </a>
                                </td>

                                @if ($item['titular_id'])
                                    <td>
                                        <a target="_blank"
                                            href="{{ route('afiliado.show', ['afiliado_id' => $item['titular_id']]) }}">
                                            {{ $item['apellido_nombre_titular'] }}
                                        </a>
                                    </td>
                                @else
                                    <td></td>
                                @endif

                                <td>{{ $item['incapacidad'] }}</td>
                                <td>{{ $item['fecha_alta'] }}</td>
                                <td>{{ $item['fecha_baja'] }}</td>
                                <td>{{ $item['fecha_nacimiento'] }}</td>
                                <td>{{ $item['edad'] }}</td>

                                @if (isset($viewData['filtros']['certificado_estudio_status']))
                                    <td>{{ $item['certificado_estudio_fecha_vencimiento'] ?? '' }}</td>
                                @endif
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    @if ($viewData['total'])
        <div class="mt-2 mb-4 mx-2">
            {{ $viewData['items']->appends($viewData['filtros'])->links() }}
        </div>
    @endif
    <script>
        $(document).ready(function() {
            function filtrarLocalidades() {
                // provincia seleccionada
                let provincias = [];
                $('input[name="provincia[]"]:checked').each(function() {
                    provincias.push($(this).val());
                });
                // recorrer localidades
                $('#m_padron_checkbox_localidad input[name="localidad[]"]').each(function() {
                    let provinciaCodigo = $(this).data('provincia');
                    // si no hay provincia seleccionada -> mostrar todo
                    if (provincias.length === 0) {
                        $(this).closest('.padron-select-item').show();
                        return;
                    }
                    // mostrar solo las localidades de provincias seleccionadas
                    if (provincias.includes(provinciaCodigo)) {
                        $(this).closest('.padron-select-item').show();
                    } else {
                        $(this)
                            .prop('checked', false);
                        $(this).closest('.padron-select-item').hide();
                    }
                });
            }
            $('input[name="provincia[]"]').on('change', function() {
                filtrarLocalidades();
            });

            filtrarLocalidades();

        });
    </script>
</x-app-layout>
