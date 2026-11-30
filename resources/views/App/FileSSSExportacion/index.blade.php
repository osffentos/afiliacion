<x-app-layout>
    <?php
    //dd($viewData['itemsResult']);
    $viewId = 'SSSExportacion';

    $tipoParentesco = \App\Models\TipoParentesco::get()->toArray();
    $tipoDocumento = \App\Models\TipoDocumento::get()->toArray();
    $tipoSexo = \App\Models\TipoSexo::get()->toArray();
    $estadoCivil = \App\Models\EstadoCivil::get()->toArray();
    $provincia = \App\Models\Provincia::get()->toArray();
    $tipoSituacion = \App\Models\TipoSituacion::get()->toArray();
    $tipoIncapacidad = \App\Models\TipoIncapacidad::get()->toArray();
    $tipoBeneficiario = \App\Models\TipoBeneficiario::get()->toArray();
    $filial = \App\Models\Filial::get()->toArray();
    ?>
    <style>
        td,
        th {
            min-width: 100%;
            white-space: nowrap;
        }

        table {
            height: 100%;
        }

        .bg-success2 {
            background-color: aquamarine;
        }

        .bg-danger2 {
            background-color: indianred;
        }
    </style>

    <x-slot name="header">
        <div class="">
            <h3>S. S. Salud - Listado</h3>
            <form id="FSSSEForm">
                @csrf
                <div class="d-flex justify-content-left">
                    <div class="mx-1">
                        <label>Tipo</label>
                        <select class="form-control" name="tipo" required style="width: max-content;">
                            <option value="" hidden></option>
                            <option value="alta" {{ $viewData['tipo'] == 'alta' ? 'selected=true' : '' }}>Altas
                            </option>
                            <option value="baja" {{ $viewData['tipo'] == 'baja' ? 'selected=true' : '' }}>Bajas
                            </option>
                            <option value="modificacion"
                                {{ $viewData['tipo'] == 'modificacion' ? 'selected=true' : '' }}>Modificaciones</option>
                        </select>
                    </div>
                    <div class="mx-1">
                        <label>Periodo Desde</label>
                        <input type="month" name="periodo_desde" class="form-control" required
                            value="{{ $viewData['periodo_desde'] }}" />
                    </div>
                    <div class="mx-1">
                        <label>Periodo Hasta</label>
                        <input type="month" name="periodo_hasta" class="form-control" required
                            value="{{ $viewData['periodo_hasta'] }}" />
                    </div>
                    <div class="mx-1" style="position: relative; width: 100px;">
                        <button type="button" value="obtener" class="btn btn-success"
                            style="position: absolute; bottom: 0;" onclick="FSSSEFormSubmit('obtener')">Listado</button>
                    </div>
                </div>
            </form>
        </div>
    </x-slot>
    <hr />
    @if ($viewData['requested'])
        <div class="shadow p-3 bg-white rounded fixme w-100" style="position: relative;">
            <h3 class="text-center"><u>Panel de Administracion</u></h3>
            <div class="text-center">
                <small><b>Los registros en color naranja indican las altas ingresadas de forma manual.</b></small>
            </div>
            <h4 class="text-center">  Periodos: {{count($viewData['itemsResult'])}}</h4>
            <div class="">
                
                {{--
                <div class="col-12 col-md-6 mb-3">
                    <a class="btn btn-primary mx-3" style="position: absolute; bottom: 0;" href="{{ route('file-sss-exportacion.index',['action'=>'actualizar']) }}">Actualizar Datos</a>
                </div>
                    <div class="ml-2 ">
                        <label>Afiliado</label>
                        <div class="d-flex">
                            <form class="d-flex" action="{{ route('file-sss-exportacion.delete-afiliado') }}"
                                method="POST">
                                @csrf
                                <div class="input-group">
                                    <input name="cuilDocAfiliado" placeholder="Cuil - Nro. Doc." maxlength="11"
                                        type="text" class="form-control" />
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-danger">- Quitar</button>
                                    </div>
                                </div>
                                <input hidden value="{{ $viewData['tipo'] }}" name="tipo" />
                                <input hidden name="periodos" value="{{ json_encode($viewData['periodos']) }}" />
                            </form>
                            
                            <button type="button" class="btn btn-primary ml-2" data-toggle="modal"
                                data-target="#FSSSESAModal">+ Agregar</button>
                            
                        </div>
                    </div>
                    <form target="_blank" id="f_{{ $viewId }}_finish"
                        action="{{ route('file-sss-exportacion.finish') }}" method="GET" class="d-none">
                        <div class="row mx-2 align-items-end">
                            <div class="mx-1">
                                <label>Fecha Cierre Presentacion</label>
                                <input hidden name="periodos" value="{{ json_encode($viewData['periodos']) }}" />
                                <input hidden name="tipo" value="{{ $viewData['tipo'] }}" />
                                <input required class="form-control" style="width: 100%;" type="date"
                                    name="fechaCierrePresentacion" />
                                <input hidden name="submitAction" id="submitAction" />
                            </div>
                            <div>
                                
                            </div>
                            <div class="mx-1">
                                <button id="buttonExportar" class="btn btn-success" 
                                    onclick="$('#submitAction').val('exportar')">Exportar Panel</button>
                                <button id="buttonExportar" class="btn btn-success" 
                                    onclick="$('#submitAction').val('exportar-sss')">Exportar SSS</button>
                                <button id="buttonFinalizar" class="btn btn-success"
                                    onclick="$('#submitAction').val('finalizar')">Envio Definitivo SSS</button>
                            </div>
                        </div>
                    </form>
                    <script type="text/javascript">
                        var periodoAfiliado = null;
                        $('#f_{{ $viewId }}_finish').submit(function(e) {
                            if ($("#submitAction").val() == 'finalizar') {
                                return confirm('Esta accion generara las fechas de exportación a la SSS para aquellos afiliados que no la tengan');
                            }
                        });

                        function redirectAfiliado(afiliadoId) {
                            let route = "{{ route('afiliado.show', ['afiliado_id' => 'p_afiliado_id']) }}";
                            route = route.replace('p_afiliado_id', afiliadoId);
                            $('#buttonExportar').attr('disabled', true);
                            $('#buttonExportar').attr('title', 'Actualizar');
                            $('#buttonExportar').removeClass('btn-success');
                            $('#buttonExportar').addClass('btn-outline-success');
                            $('#buttonFinalizar').attr('disabled', true);
                            $('#buttonFinalizar').removeClass('btn-success');
                            $('#buttonFinalizar').addClass('btn-outline-success');
                            $('#buttonFinalizar').attr('title', 'Actualizar');
                            window.open(route, '_blank').focus();

                        }
                    </script>
                --}}
                <div class="d-flex justify-content-center">
                    <form class="d-flex mr-2" action="{{ route('file-sss-exportacion.delete-afiliado') }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <input name="cuilDocAfiliado" placeholder="Cuil - Nro. Doc." maxlength="11"
                                type="text" class="form-control" />
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-danger">- Quitar</button>
                            </div>
                        </div>
                        <input hidden value="{{ $viewData['tipo'] }}" name="tipo" />
                        <input hidden name="periodos" value="{{ json_encode($viewData['periodos']) }}" />
                    </form>
                    <form action="{{ route('file-sss-exportacion.finish') }}" method="POST">
                        @csrf
                        <input hidden value="{{ $viewData['tipo'] }}" name="tipo" />
                        <input hidden name="periodos" value="{{ json_encode($viewData['periodos']) }}" />

                        <button type="submit" class="btn btn-success" style="align-self: flex-end;">Exportar .txt Sistema Super</button>
                    </form>
                    <form action="{{ route('file-sss-exportacion.finish-excel') }}" method="POST">
                        @csrf
                        <input hidden value="{{ $viewData['tipo'] }}" name="tipo" />
                        <input hidden name="periodos" value="{{ json_encode($viewData['periodos']) }}" />
                        <button type="submit" class="btn btn-success ml-2" style="align-self: flex-end;">Exportar Excel</button>
                    </form>
                    <form action="{{ route('file-sss-exportacion.finish-pdf') }}" method="POST" class="d-none">
                        @csrf
                        <input hidden value="{{ $viewData['tipo'] }}" name="tipo" />
                        <input hidden name="periodos" value="{{ json_encode($viewData['periodos']) }}" />
                        <button type="submit" class="btn btn-success ml-2" style="align-self: flex-end;">Exportar PDF</button>
                    </form>
                </div>
                <div class="text-center">
                    <label>Total Afiliados</label><br />
                    <button disabled class="btn btn-primary">{{ $viewData['itemsTotal'] }}</button>
                </div>
            </div>            
        </div>
        <div style="clear: both;"></div>
        @foreach ($viewData['itemsResult'] as $key => $items)
        <div class="bg-white">
            {{-- 
            <h4 class="text-center shadow m-0 p-2 mt-2">
                {{ $key }}
                <form target="_blank" action="{{ route('file-sss-exportacion.finish') }}" method="GET">                    
                    <input hidden name="periodo" value="{{ $key }}" />
                    <input hidden name="tipo" value="{{ $viewData['tipo'] }}" />
                        
                    <button class="btn btn-success" type="submit">Exportar SSS</button>
                </form>
            </h4>
            --}}
            
            <h4 class="text-center bg-white mt-4">{{ implode('-', array_reverse(explode('-', $key))) }} | {{ count($items) }} Afiliado</h4>
            <div class="table-responsive spacious-container border" data-fl-scrolls>
                <table class="table" id="exportacion_sss_table_afiliados">
                    <thead>
                        <tr class="thead-dark">
                            <th>Cuit Empleador</th>
                            <th>Cuil Titular</th>
                            <th>Tipo Parentesco</th>
                            <th>Cuil</th>
                            <th>Tipo Doc.</th>
                            <th>Nro. Doc.</th>
                            <th>Apellido Nombre</th>
                            <th>Tipo Sexo</th>
                            <th>Estado Civil</th>
                            <th>Fecha Nacim.</th>
                            {{--<th>Nacionalidad</th>--}}
                            {{--<th>Calle</th>--}}
                            {{--<th>Nro. Puerta</th>--}}
                            {{--<th>Piso</th>--}}
                            {{--<th>Departamento</th>--}}
                            <th>Localidad</th>
                            {{--<th>Codigo Postal</th>--}}
                            <th>Provincia</th>
                            {{--<th>Tipo Domicilio</th>--}}
                            {{--<th>Telefono</th>--}}
                            <th>Situacion</th>
                            <th>Discapacidad</th>
                            <th>Tipo Beneficiario</th>
                            @if ($viewData['tipo'] == 'baja')
                                <th>Fecha Baja Obra Social</th>
                            @else 
                                <th>Fecha Alta Obra Social</th>
                            @endif
                            <th>Filial</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $key => $item)
                            <tr id={{ 'tr_afiliado_id_' . $item['id'] }} class="{{$item['edito'] ? 'bg-warning' : ''}} {{$item['codigo_error'] == '0' ? 'bg-success2' : ''}} {{$item['codigo_error'] && $item['codigo_error'] != '0' ? 'bg-danger2 text-white' : ''}}">
                            <!--<tr id={{ 'tr_afiliado_id_' . $item['id'] }} class="{{$item['edito'] ? 'bg-warning' : ''}}">-->
                                <td>{{ $item['cuit_empleador'] }}</td>
                                <td>{{ $item['cuil_titular'] }}</td>
                                <td>
                                    <?php
                                        /*
                                        $indice = array_search($item['tipo_parentesco_code'], array_column($tipoParentesco, 'codigo'));

                                        //if ($indice !== false) {
                                        //    echo $tipoParentesco[$indice]['descripcion'];
                                        }
                                        */
                                    ?>
                                    {{$item['tipo_parentesco_code']}}
                                </td>
                                <td>{{ $item['cuil'] }}</td>
                                <td>
                                    <?php
                                        $indice = array_search($item['tipo_documento_code'], array_column($tipoDocumento, 'codigo'));

                                        if ($indice !== false) {
                                            echo $tipoDocumento[$indice]['descripcion'];
                                        }
                                    ?>
                                </td>
                                <td>{{ $item['numero_documento'] }}</td>
                                <td>
                                    <a href="javascript:;">
                                        <span onclick="redirectAfiliado('{{ $item['afiliado_id'] }}')">
                                            {{ $item['apellido_nombre'] }}
                                        </span>
                                    </a>
                                </td>
                                <td>
                                    <?php
                                        $indice = array_search($item['tipo_sexo_code'], array_column($tipoSexo, 'codigo'));

                                        if ($indice !== false) {
                                            echo $tipoSexo[$indice]['descripcion'];
                                        }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                        $indice = array_search($item['estado_civil_code'], array_column($estadoCivil, 'codigo'));

                                        if ($indice !== false) {
                                            echo $estadoCivil[$indice]['descripcion'];
                                        }
                                    ?>
                                </td>
                                <td>{{ $item['fecha_nacimiento'] }}</td>
                                {{--<td>{{ $item['nacionalidad_code'] }}</td>--}}
                                {{--<td>{{ $item['calle'] }}</td>--}}
                                {{--<td>{{ $item['numero_puerta'] }}</td>--}}
                                {{--<td>{{ $item['piso'] }}</td>--}}
                                {{--<td>{{ $item['departamento'] }}</td>--}}
                                <td>{{ $item['localidad'] }}</td>
                                {{--<td>{{ $item['codigo_postal'] }}</td>--}}
                                <td>
                                    <?php
                                        $indice = array_search($item['provincia_code'], array_column($provincia, 'codigo'));

                                        if ($indice !== false) {
                                            echo $provincia[$indice]['descripcion'];
                                        }
                                    ?>
                                </td>
                                {{--<td>{{ $item['tipo_domicilio_code'] }}</td>--}}
                                {{--<td>{{ $item['telefono'] }}</td>--}}
                                <td>
                                    <?php
                                        $indice = array_search($item['tipo_situacion_code'], array_column($tipoSituacion, 'codigo'));

                                        if ($indice !== false) {
                                            echo $tipoSituacion[$indice]['descripcion'];
                                        }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                        $indice = array_search($item['tipo_incapacidad_code'], array_column($tipoIncapacidad, 'codigo'));

                                        if ($indice !== false) {
                                            echo $tipoIncapacidad[$indice]['descripcion'];
                                        }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                        $indice = array_search($item['tipo_beneficiario_code'], array_column($tipoBeneficiario, 'codigo'));

                                        if ($indice !== false) {
                                            echo $tipoBeneficiario[$indice]['descripcion'];
                                        }
                                    ?>
                                </td>
                                @if ($viewData['tipo'] == 'baja')
                                <td>
                                    {{ (new \DateTime($item['fecha_baja_sistema']))->format('d/m/Y') }}
                                </td>
                                @else
                                <td>
                                    {{ (new \DateTime($item['fecha_alta_sistema']))->format('d/m/Y') }}
                                </td>
                                @endif
                                <td>
                                    <?php
                                        $indice = array_search($item['filial_code'], array_column($filial, 'codigo'));

                                        if ($indice !== false) {
                                            echo $filial[$indice]['descripcion'];
                                        }
                                    ?>
                                </td>
                            </tr>
                            
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
        @endforeach
    @endif


    <input type="hidden" value="exportacion-sss" id="get-afiliado_formulario" />
    @include('App.Modals.get-afiliado')
    <script type="text/javascript">
        var fixmeTop = $('.fixme').offset().top; // get initial position of the element

        $(window).scroll(function() { // assign scroll event listener

            var currentScroll = $(window).scrollTop(); // get current position

            if (currentScroll >= fixmeTop) { // apply position: fixed if you
                $('.fixme').css({ // scroll to that element or below it
                    position: 'fixed',
                    top: '0'
                });
                $('.fixme').attr('margin-top', ' 0px !important');
            } else { // apply position: static
                $('.fixme').css({ // if you scroll above it
                    position: 'relative',
                    top: ''
                });
            }

        });

        function FSSSEFormSubmit(submit) {
            if (submit == 'obtener') {
                $('#FSSSEForm').attr('method', 'GET');
                $('#FSSSEForm').attr('action', "{{ route('file-sss-exportacion.index') }}");
                $('#FSSSEForm').find("input[name='_token']").remove();
                $('#FSSSEForm').find("input[name='cuilDocAfiliado']").attr('disabled', true);
                $('#FSSSEForm').find("input[name='periodo']").attr('disabled', false);
                $('#FSSSEForm').submit();
            }
        }

        function FSSSEAddAfiliado(afiliadoId) {
            let periodoAfiliado = $('input[name="periodoAfiliado"]:checked').val();
            console.log(periodoAfiliado);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('file-sss-exportacion.add-afiliado') }}",
                type: 'POST',
                data: {
                    afiliadoId: afiliadoId,
                    tipo: "{{ $viewData['tipo'] }}",
                    periodo: periodoAfiliado
                },
                success: function(afiliado) {
                    location.reload(); // Si la solicitud es exitosa, recarga la página
                },
                error: function(response) {
                    // Si hay errores de validación
                    if (response.responseJSON && response.responseJSON.errors) {
                        let errorMessages = '';
                        // Recorremos los errores y los mostramos en el alert
                        $.each(response.responseJSON.errors, function(field, errors) {
                            $.each(errors, function(index, error) {
                                errorMessages += error + '\n';
                            });
                        });
                        // Mostramos los errores en un alert
                        alert('Errores de validación:\n' + errorMessages);
                    } else {
                        // Si hay un error inesperado
                        alert('¡Ha ocurrido un error inesperado!');
                    }
                },
            });

        }

        function redirectAfiliado(afiliadoId) {
            let route = "{{ route('afiliado.show', ['afiliado_id' => 'p_afiliado_id']) }}";
            route = route.replace('p_afiliado_id', afiliadoId);            
            window.open(route, '_blank').focus();
        }
    </script>
    @include('App.FileSSSExportacion.SearchAfiliadoModal');
</x-app-layout>
