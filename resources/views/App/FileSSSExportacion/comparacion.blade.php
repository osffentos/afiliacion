<x-app-layout>
    <style>
        #table_aceptados_rechazados td,
        #table_aceptados_rechazados tr {
            min-width: 100%;
            white-space: nowrap;
        }

        #table_aceptados_rechazados table {
            height: 100%;
        }
    </style>
    <x-slot name="header">
        <h2>
            S. S. Salud - Aceptados Rechazados VS Sistema Super
        </h2>
    </x-slot>

    <div class="m-4 shadow p-3 bg-white rounded">
        <h4 class="text-center"><b><u>FILTROS</u></b></h4>        
        <div class="text-center mt-1">SSS: Respuesta de la SSS | NVO: Noveddad Enviada por OSSFENTOS</div>
        <div class="text-center mt-1 d-none" style="background-color: #f28a92;">Filas Rojas: Registro duplicado</div>
        <div class="text-center">{{ isset($viewData['items']) && $viewData['items']->total() }} items</div>
        <form id="f_fileSssAceptadosRechazados" action="{{ route('file-sss-exportacion.aceptados-rechazados-enviados.post') }}">
            
            <div class="row no-gutters justify-content-md-center">
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Codigo de Movimiento</label>
                        <select class="form-control" name="codigo_movimiento">
                            <option value="">Todos</option>
                            <option value="A"
                                {{ isset($viewData['filtros']['codigo_movimiento']) && $viewData['filtros']['codigo_movimiento'] == 'A' ? 'selected=true' : '' }}>
                                Altas</option>
                            <option value="B"
                                {{ isset($viewData['filtros']['codigo_movimiento']) && $viewData['filtros']['codigo_movimiento'] == 'B' ? 'selected=true' : '' }}>
                                Bajas</option>
                            <option value="M"
                                {{ isset($viewData['filtros']['codigo_movimiento']) && $viewData['filtros']['codigo_movimiento'] == 'M' ? 'selected=true' : '' }}>
                                Modificaciones</option>
                        </select>

                    </div>
                </div>

                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Fecha Desde</label>
                        <input class="form-control" type="month" name="fecha_cierre_presentacion_desde"
                            value="{{ isset($viewData['filtros']['fecha_cierre_presentacion_desde']) ? $viewData['filtros']['fecha_cierre_presentacion_desde'] : '' }}" />
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Fecha Hasta</label>
                        <input class="form-control" type="month" name="fecha_cierre_presentacion_hasta"
                            value="{{ isset($viewData['filtros']['fecha_cierre_presentacion_hasta']) ? $viewData['filtros']['fecha_cierre_presentacion_hasta'] : '' }}" />
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Apellido Nombre</label>
                        <input class="form-control" name="apellido_nombre"
                            value="{{ isset($viewData['filtros']['apellido_nombre']) ? $viewData['filtros']['apellido_nombre'] : '' }}" />
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Cuil</label>
                        <input class="form-control" name="cuil"
                            value="{{ isset($viewData['filtros']['cuil']) ? $viewData['filtros']['cuil'] : '' }}" />
                    </div>
                </div>
                <div class="col-12 mt-2 text-center">                    
                    {{-- SELECT OCULTO SINO TOMA EL SEGUNDO --}}
                    @if (!isset($viewData['filtros']['b_codigo_error']) || $viewData['filtros']['b_codigo_error'] != 'rechazados')
                    <select hidden id="selectCodigoError" class="form-control" name="codigo_error">
                        <option value="-1"
                            {{ isset($viewData['filtros']['codigo_error']) && $viewData['filtros']['codigo_error'] == '-1' ? 'selected=true' : '' }}>
                            Todos</option>
                        
                        <option value="sin_respuesta" hidden
                            {{ isset($viewData['filtros']['codigo_error']) && $viewData['filtros']['codigo_error'] == 'sin_respuesta' ? 'selected=true' : '' }}>
                            Sin Respuesta</option>
                        <option value="0" hidden
                            {{ isset($viewData['filtros']['codigo_error']) && $viewData['filtros']['codigo_error'] == '0' ? 'selected=true' : '' }}>
                            Aceptados</option>
                    </select>
                    @endif
                    {{-- ___ --}}

                    {{-- BUTTONS --}}
                    <div class="btn-group" role="group" aria-label="Filtro por código de error">
                        <input name="b_codigo_error" id="b_codigo_error" style="display: none;" value="{{isset($viewData['filtros']['b_codigo_error']) ? $viewData['filtros']['b_codigo_error'] : 'aceptados'}}"/>
                        <div class="mx-2">
                            <label class="btn {{ !isset($viewData['filtros']['b_codigo_error']) || $viewData['filtros']['b_codigo_error'] == 'aceptados' ? 'btn-success' : 'btn-secondary' }}"
                                for="error_sin">Aceptados</label><br />
                            <input type="radio" name="s_codigo_error" class="btn-check" id="error_sin"
                                value="0" autocomplete="off" {{ !isset($viewData['filtros']['b_codigo_error']) || $viewData['filtros']['b_codigo_error'] == 'aceptados' ? 'checked' : '' }} onclick="
                                    $('#selectCodigoError').attr('disabled',true);
                                    $('#selectCodigoErrorInput').attr('disabled',false);
                                    $('#selectCodigoErrorInput').val('0');
                                    $('#b_codigo_error').val('aceptados');
                                ">
                        </div>
                        <div class="mx-2">
                            <label class="btn {{ isset($viewData['filtros']['b_codigo_error']) && $viewData['filtros']['b_codigo_error'] == 'rechazados' ? 'btn-success' : 'btn-secondary' }}"
                                for="error_rechazados">Rechazados</label><br />
                            <input type="radio" name="s_codigo_error" class="btn-check" id="error_rechazados"
                                value="-1" autocomplete="off" {{ isset($viewData['filtros']['b_codigo_error']) && $viewData['filtros']['b_codigo_error'] == 'rechazados' ? 'checked' : '' }} onclick="
                                    $('#selectCodigoErrorInput').attr('disabled',true);
                                    $('#selectCodigoError').attr('disabled',false);
                                    $('#selectCodigoError').val('-1');
                                    $('#b_codigo_error').val('rechazados');
                                ">
                        </div>
                        <div class="mx-2">
                            <label
                                class="btn {{ isset($viewData['filtros']['b_codigo_error']) && $viewData['filtros']['b_codigo_error'] == 'sin_respuesta' ? 'btn-success' : 'btn-secondary' }}"
                                for="sin_respuesta">Sin Respuesta</label><br />
                            <input type="radio" name="s_codigo_error" class="btn-check" id="sin_respuesta"
                                value="sin_respuesta" autocomplete="off"
                                {{ isset($viewData['filtros']['b_codigo_error']) && $viewData['filtros']['b_codigo_error'] == 'sin_respuesta' ? 'checked' : '' }} onclick="
                                    $('#selectCodigoError').attr('disabled',true);
                                    $('#selectCodigoErrorInput').attr('disabled',false);
                                    $('#selectCodigoErrorInput').val('sin_respuesta');
                                    $('#b_codigo_error').val('sin_respuesta');
                                ">
                        </div>
                    </div>
                </div>                
            </div>
            @if (isset($viewData['filtros']['b_codigo_error']) && $viewData['filtros']['b_codigo_error'] == 'rechazados')
            <div class="row no-gutters justify-content-md-center">
                <div class="col-12 col-md-3 mt-2">
                    <div class="mx-2">
                        <label>Codigo Error</label>
                        <select id="selectCodigoError" class="form-control" name="codigo_error">
                            {{-- <option value="">Todos</option> --}}
                            
                            <option value="-1"
                                {{ isset($viewData['filtros']['codigo_error']) && $viewData['filtros']['codigo_error'] == '-1' ? 'selected=true' : '' }}>
                                Todos</option>
                            
                            <option value="sin_respuesta" hidden
                                {{ isset($viewData['filtros']['codigo_error']) && $viewData['filtros']['codigo_error'] == 'sin_respuesta' ? 'selected=true' : '' }}>
                                Sin Respuesta</option>
                            <option value="0" hidden
                                {{ isset($viewData['filtros']['codigo_error']) && $viewData['filtros']['codigo_error'] == '0' ? 'selected=true' : '' }}>
                                Aceptados</option>
                            @foreach ($viewData['codigos_error'] as $item)                                
                                <option value="{{ (int) $item['codigo'] }}"
                                    {{ isset($viewData['filtros']['codigo_error']) &&
                                    ($viewData['filtros']['codigo_error'] == $item['codigo'] ||
                                        $viewData['filtros']['codigo_error'] == intval($item['codigo']))
                                        ? 'selected=true'
                                        : '' }}
                                    title="{{ $item['descripcion'] }}">{{ (int) $item['codigo'] }}</option>
                            @endforeach
                        </select>
                        <input id="selectCodigoErrorInput" readonly class="form-control" style="display: none;" name="codigo_error" value="" />
                    </div>
                </div>
                <div class="col-12 col-md-3 mt-2">
                    <div class="mx-2">
                        <label>Validacion Cuil</label>
                        <select class="form-control" name="validacion_cuil">
                            <option value="">Todos</option>
                            @foreach ($viewData['validaciones_cuil'] as $item)                                
                                <option value="{{ $item['codigo'] }}"
                                    {{ isset($viewData['filtros']['validacion_cuil']) &&
                                    ($viewData['filtros']['validacion_cuil'] == $item['codigo'] ||
                                        $viewData['filtros']['validacion_cuil'] == intval($item['codigo']))
                                        ? 'selected=true'
                                        : '' }}
                                    title="{{ $item['descripcion'] }}">{{ (int) $item['codigo'] }}</option>
                            @endforeach
                            {{--
                            <option value="100-101">100-101 | CUIL pertenece a la persona-Validado por Afip</option>                                
                            <option value="103">103 | Cuil Verificado. Difiere numero de documento</option>
                            <option value="200-201">200-201 | CUIL pertenece a la persona-Validado por Anses</option>
                            <option value="300">300 | CUIL no pertenece a la personas</option>
                            <option value="400">400 | CUIL en proceso de validación</option>
                            --}}
                        </select>
                    </div>
                </div>
            </div>
            @endif
            {{--
            <div class="row no-gutters justify-content-md-center">
                <div class="col-12">
                    <div class="mx-2 text-center mt-2">
                        @php
                            $codigoError = $viewData['filtros']['codigo_error'] ?? '';
                        @endphp
                        <div class="btn-group" role="group" aria-label="Filtro por código de error">
                            <div class="mx-2">
                                <label class="btn {{ $codigoError == '' ? 'btn-success' : 'btn-secondary' }}" for="error_todos">Todos</label><br/>
                                <input type="radio" class="btn-check" name="codigo_error" id="error_todos" value="" autocomplete="off" {{ $codigoError == '' ? 'checked' : '' }}>
                            </div>
                            <div class="mx-2">
                                <label class="btn {{ $codigoError == '0' ? 'btn-success' : 'btn-secondary' }}"
                                    for="error_sin">Aceptados</label><br />
                                <input type="radio" class="btn-check" name="codigo_error" id="error_sin"
                                    value="0" autocomplete="off" {{ $codigoError == '0' ? 'checked' : '' }}>
                            </div>
                            <div class="mx-2">
                                <label class="btn {{ $codigoError == '-1' ? 'btn-success' : 'btn-secondary' }}"
                                    for="error_rechazados">Rechazados</label><br />
                                <input type="radio" class="btn-check" name="codigo_error" id="error_rechazados"
                                    value="-1" autocomplete="off" {{ $codigoError == '-1' ? 'checked' : '' }}>
                            </div>
                            <div class="mx-2">
                                <label
                                    class="btn {{ $codigoError == 'sin_respuesta' ? 'btn-success' : 'btn-secondary' }}"
                                    for="sin_respuesta">Sin Respuesta</label><br />
                                <input type="radio" class="btn-check" name="codigo_error" id="sin_respuesta"
                                    value="sin_respuesta" autocomplete="off"
                                    {{ $codigoError == 'sin_respuesta' ? 'checked' : '' }}>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            --}}
            <button class="btn btn-success float-right mt-2" type="submit">Filtrar</button>
            <div style="clear: both;"></div>
        </form>
    </div>
    <script type="text/javascript">
        $("#f_fileSssAceptadosRechazados").submit(function() {
            $("input").each(function(index, input) {
                if ($(input).val() == "") {
                    $(input).prop("disabled", true);
                }
            });
            $("select").each(function(index, input) {
                if ($(input).val() == "") {
                    $(input).prop("disabled", true);
                }
            });
        });
    </script>

    {{-- Table --}}    
    @if (isset($viewData['items']) && count($viewData['items']) >= 1)
        <div class="table-responsive spacious-container" data-fl-scrolls>
            <table id="table_aceptados_rechazados" class="table">
                <thead class="thead-dark">
                    <tr>
                        @if (isset($viewData['filtros']['b_codigo_error']) && $viewData['filtros']['b_codigo_error'] != 'sin_respuesta')
                            <th scope="col" style="min-width: 115px; position: sticky; left: 0;">Codigo Mov.</th>
                            <th scope="col" style="min-width: 120px; position: sticky; left: 115px;">Codigo Error</th>
                            <th scope="col" style="min-width: 135px; position: sticky; left: 235px;">Validacion Cuil</th>
                            <th scope="col" style="min-width: 53px; position: sticky; left: 370px;">Cuil</th>
                            <th scope="col" style="position: sticky; left: 423px;">Ap. y Nom.</th>
                            @if (isset($viewData['codigo_error']) != '0')
                                <th scope="col">Rechazado</th>
                            @endif
                            <th scope="col">Fecha Cierre Presentacion</th>
                            <th scope="col">Aceptacion</th>
                            <th scope="col">Cuit Empleador</th>
                            <th scope="col">Cuil Titular</th>
                            <th scope="col">Cod. Parentesco</th>
                            <th scope="col">Cuil</th>
                            <th scope="col">Tipo Doc.</th>
                            <th scope="col">Num. Doc.</th>
                            <th scope="col">Sexo</th>
                            <th scope="col">Estado Civil</th>
                            <th scope="col">Fecha Nac.</th>
                            <th scope="col">Nacionalidad</th>
                            <th scope="col">Calle</th>
                            <th scope="col">Num. Puerta</th>
                            <th scope="col">Piso</th>
                            <th scope="col">Departamento</th>
                            <th scope="col">Localidad</th>
                            <th scope="col">Cod. Postal</th>
                            <th scope="col">Provincia</th>
                            <th scope="col">Tipo Dom.</th>
                            <th scope="col">Telefono</th>
                            <th scope="col">Situacion</th>
                            <th scope="col">Discapacidad</th>
                            <th scope="col">Tipo Beneficiario</th>
                            <th scope="col">Fecha Alta Ob. So.</th>
                        @else
                            <th scope="col" style="position: sticky; left: 0px;">Ap. y Nom.</th>
                            <th scope="col">Codigo Mov.</th>
                            <th scope="col">Fecha Cierre Presentacion</th>
                            <th scope="col">Cuit Empleador</th>
                            <th scope="col">Cuil Titular</th>
                            <th scope="col">Cod. Parentesco</th>
                            <th scope="col">Cuil</th>
                            <th scope="col">Tipo Doc.</th>
                            <th scope="col">Num. Doc.</th>
                            <th scope="col">Sexo</th>
                            <th scope="col">Estado Civil</th>
                            <th scope="col">Fecha Nac.</th>
                            <th scope="col">Nacionalidad</th>
                            <th scope="col">Calle</th>
                            <th scope="col">Num. Puerta</th>
                            <th scope="col">Piso</th>
                            <th scope="col">Departamento</th>
                            <th scope="col">Localidad</th>
                            <th scope="col">Cod. Postal</th>
                            <th scope="col">Provincia</th>
                            <th scope="col">Tipo Dom.</th>
                            <th scope="col">Telefono</th>
                            <th scope="col">Situacion</th>
                            <th scope="col">Discapacidad</th>
                            <th scope="col">Tipo Beneficiario</th>
                            <th scope="col">Fecha Alta Ob. So.</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @if (!isset($viewData['filtros']['b_codigo_error']) || $viewData['filtros']['b_codigo_error'] != 'sin_respuesta')
                        @foreach ($viewData['items'] as $key => $item)
                            <?php $afiliadoDuplicado = ($key != 0 && $viewData['items'][$key]['id'] == $viewData['items'][$key - 1]['id']) || ($key != count($viewData['items']) - 1 && $viewData['items'][$key]['id'] == $viewData['items'][$key + 1]['id']); ?>
                            <tr style="{{ $afiliadoDuplicado ? 'background-color: #f28a92;' : '' }}">

                                <td class="text-center"
                                    style="min-width: 115; position: sticky; left: 0px; background-color: whitesmoke;">
                                    {{ $item->codigo_movimiento }}
                                </td>
                                <?php
                                $title = [];
                                foreach ($viewData['codigo_error'] as $key => $value) {
                                    if ($item->codigo_error == $value['codigo']) {
                                        array_push($title, $value);
                                    }
                                }
                                ?>
                                <td class="text-center"
                                    style="min-width: 120; position: sticky; left: 115px; background-color: whitesmoke;">
                                    <span title="
                                    <?php
                                    if ($item->codigo_error == '0') {
                                        echo 'ACEPTADO';
                                    } else {
                                        echo "RECHAZADO\n\n";
                                    }
                                    foreach ($title as $key => $value) {
                                        echo 'Campo de Validacion: ' . $value['campo_validacion'] . "\n\nDescripcion: " . $value['descripcion'] . "\n\nAccion a Seguir: " . $value['accion_a_seguir'] . "\n\n";
                                    }
                                    ?>">
                                        {{ $item->codigo_error }}
                                    </span>
                                </td>
                                <?php
                                $title = [];
                                foreach ($viewData['codigo_error'] as $key => $value) {
                                    if ($item->validacion_cuil == $value['codigo']) {
                                        array_push($title, $value);
                                    }
                                }
                                ?>
                                <td style="min-width: 135px; position: sticky; left: 235px; background-color: whitesmoke;"
                                title="
                                    <?php
                                    if ($item->validacion_cuil == '0') {
                                        echo 'ACEPTADO';
                                    } else {
                                        echo "RECHAZADO\n\n";
                                    }
                                    foreach ($title as $key => $value) {
                                        echo 'Campo de Validacion: ' . $value['campo_validacion'] . "\n\nDescripcion: " . $value['descripcion'] . "\n\nAccion a Seguir: " . $value['accion_a_seguir'] . "\n\n";
                                    }
                                    ?>"
                                >
                                    {{ $item->validacion_cuil }}
                                </td>
                                <td style="min-width: 53px; position: sticky; left: 370px; background-color: whitesmoke;">{{ $item->cuil_distinto }}</td>
                                <td style="position: sticky; left: 423px; background-color: whitesmoke;">
                                    (SSS)
                                    {{ $item->apellido_nombre }}
                                </td>
                                @if (isset($item->rechazados))
                                    <td>
                                        <a
                                            href="{{ route('file-sss-exportacion.aceptados-rechazados-enviados', ['codigo_error' => '-1', 'cuil' => $item->cuil]) }}">
                                            {{ $item->rechazados }}
                                        </a>
                                    </td>
                                @endif
                                <td>{{ \DateTime::createFromFormat('Y-m-d', $item->fecha_cierre_prestacion)->format('d-m-Y') }}
                                </td>
                                <td>{{ $item->aceptacion ? $item->aceptacion->fecha_cierre_prestacion : '' }}</td>
                                <td>
                                    {{ $item->cuit_empleador }}
                                </td>
                                <td>
                                    {{ $item->cuil_titular }}
                                </td>
                                <td>{{ $item->codigo_parentesco }}</td>
                                <td>
                                    @if ($item['afiliado_id'])
                                        <a target="_blank"
                                            title="{{ $item['afiliado_cuil_titular'] == $item['afiliado_cuil'] ? 'Titular' : 'Integrante' }}"
                                            href="{{ route('afiliado.show', ['afiliado_id' => $item['afiliado_id']]) }}">
                                            {{ $item->cuil }}
                                        </a>
                                    @else
                                        {{ $item->cuil }}
                                    @endif
                                </td>
                                <td>{{ $item->tipo_documento }}</td>
                                <td>{{ $item->numero_documento }}</td>
                                <td>{{ $item->sexo }}</td>
                                <td>{{ $item->estado_civil }}</td>
                                <td>{{ \DateTime::createFromFormat('dmY', $item->fecha_nacimiento)->format('d-m-Y') }}
                                </td>
                                <td>{{ $item->nacionalidad }}</td>
                                <td>{{ $item->calle }}</td>
                                <td>{{ $item->numero_puerta }}</td>
                                <td>{{ $item->piso }}</td>
                                <td>{{ $item->departamento }}</td>
                                <td>{{ $item->localidad }}</td>
                                <td>{{ $item->codigo_postal }}</td>
                                <td>{{ $item->provincia }}</td>
                                <td>{{ $item->tipo_domicilio }}</td>
                                <td>{{ $item->telefono }}</td>
                                <td>{{ $item->situacion_revista }}</td>
                                <td>{{ $item->incapacidad }}</td>
                                <td>{{ $item->tipo_beneficiario }}</td>
                                <td>{{ \DateTime::createFromFormat('Y-m-d', $item->fecha_alta_obra_social)->format('d-m-Y') }}
                                </td>
                            </tr>

                            {{-- @if ($item['file_sss_detalle_aceptado_rechazado.apellido_nombre'] && ($item->codigo_error != 0 || $codigoError == 'sin_respuesta') && false) --}}
                            {{-- @if (isset($item->rechazados_detalle) && count($item->rechazados_detalle)) --}}
                        @endforeach
                    @endif

                    @if (isset($viewData['filtros']['b_codigo_error']) && $viewData['filtros']['b_codigo_error'] == 'sin_respuesta')

                        @foreach ($viewData['items'] as $item)
                            <?php
                            //dd($item);
                            ?>
                            <tr>
                                <td style="position: sticky; left: 0px; background-color: whitesmoke;"
                                    class="" title="apellido_nombre">(NVO)
                                    {{ $item['file_sss_detalle_importacion_enviado.apellido_nombre'] }}</td>
                                <td>{{ $item['file_sss_detalle_importacion_enviado.tipo'] }}</td>
                                <td class="" title="fecha_cierre_presentacion">
                                    {{ \DateTime::createFromFormat('dmY', $item['file_sss_detalle_importacion_enviado.fecha_cierre_presentacion'])->format('d-m-Y') }}
                                </td>
                                <td class="" title="cuit_empleador">
                                    {{ $item['file_sss_detalle_importacion_enviado.cuit_empleador'] }}</td>
                                <td class="" title="cuil_titular">
                                    {{ $item['file_sss_detalle_importacion_enviado.cuil_titular'] }}</td>
                                <td class="" title="tipo_parentesco_code">
                                    {{ $item['file_sss_detalle_importacion_enviado.tipo_parentesco_code'] }}</td>
                                <td class="" title="cuil">
                                    @if ($item['file_sss_detalle_importacion_enviado.afiliado_id'])
                                        <a target="_blank"
                                            title="{{ $item['file_sss_detalle_importacion_enviado.afiliado_cuil_titular'] == $item['file_sss_detalle_importacion_enviado.afiliado_cuil'] ? 'Titular' : 'Integrante' }}"
                                            href="{{ route('afiliado.show', ['file_sss_detalle_importacion_enviado.afiliado_id' => $item['file_sss_detalle_importacion_enviado.afiliado_id']]) }}">
                                            {{ $item['file_sss_detalle_importacion_enviado.cuil'] }}
                                        </a>
                                    @else
                                        {{ $item['file_sss_detalle_importacion_enviado.cuil'] }}
                                    @endif
                                </td>
                                <td class="" title="tipo_documento_code">
                                    {{ $item['file_sss_detalle_importacion_enviado.tipo_documento_code'] }}</td>
                                <td class="" title="numero_documento">
                                    {{ $item['file_sss_detalle_importacion_enviado.numero_documento'] }}</td>
                                <td class="" title="tipo_sexo_code">
                                    {{ $item['file_sss_detalle_importacion_enviado.tipo_sexo_code'] }}</td>
                                <td class="" title="estado_civil_code">
                                    {{ $item['file_sss_detalle_importacion_enviado.estado_civil_code'] }}</td>
                                <td class="" title="fecha_nacimiento">
                                    {{ \DateTime::createFromFormat('dmY', $item['file_sss_detalle_importacion_enviado.fecha_nacimiento'])->format('d-m-Y') }}
                                </td>
                                <td class="" title="nacionalidad_code">
                                    {{ $item['file_sss_detalle_importacion_enviado.nacionalidad_code'] }}</td>
                                <td class="" title="calle">
                                    {{ $item['file_sss_detalle_importacion_enviado.calle'] }}</td>
                                <td class="" title="numero_puerta">
                                    {{ $item['file_sss_detalle_importacion_enviado.numero_puerta'] }}</td>
                                <td class="" title="piso">
                                    {{ $item['file_sss_detalle_importacion_enviado.piso'] }}</td>
                                <td class="" title="departamento">
                                    {{ $item['file_sss_detalle_importacion_enviado.departamento'] }}</td>
                                <td class="" title="localidad">
                                    {{ $item['file_sss_detalle_importacion_enviado.localidad'] }}</td>
                                <td class="" title="codigo_postal">
                                    {{ $item['file_sss_detalle_importacion_enviado.codigo_postal'] }}</td>
                                <td class="" title="provincia_code">
                                    {{ $item['file_sss_detalle_importacion_enviado.provincia_code'] }}</td>
                                <td class="" title="tipo_domicilio_code">
                                    {{ $item['file_sss_detalle_importacion_enviado.tipo_domicilio_code'] }}</td>
                                <td class="" title="telefono">
                                    {{ $item['file_sss_detalle_importacion_enviado.telefono'] }}</td>
                                <td class="" title="tipo_situacion_code">
                                    {{ $item['file_sss_detalle_importacion_enviado.tipo_situacion_code'] }}</td>
                                <td class="" title="tipo_incapacidad_code">
                                    {{ $item['file_sss_detalle_importacion_enviado.tipo_incapacidad_code'] }}</td>
                                <td class="" title="tipo_beneficiario_code">
                                    {{ $item['file_sss_detalle_importacion_enviado.tipo_beneficiario_code'] }}</td>
                                <td class="" title="fecha_alta_sistema">
                                    {{ $item['alta'] }}
                                </td>
                            </tr>
                        @endforeach
                    @endif

                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $viewData['items']->withQueryString()->links() }}
        </div>
    @endif
    <script type="text/javascript">
        let pCodigoError = @json(isset($viewData['filtros']['codigo_error']) ? $viewData['filtros']['codigo_error'] : null)

        if (pCodigoError && pCodigoError == 'sin_respuesta' || pCodigoError == '0') {
            $('#selectCodigoError').attr('disabled',true);
        } else {
            $('#selectCodigoError').attr('disabled',false);
        }
        
    </script>
</x-app-layout>
