<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
        $view_id = 'aportes_osse_informe_1';
        //dd($viewData['items']);

    ?>
    <style>
        #table_{{$view_id}} td, #table_{{$view_id}} th, #table_{{$view_id}} tr {
            min-width:100%;
            white-space:nowrap;
        }
        #table_{{$view_id}} table {
            height: 100%;
        }
    </style>
    <x-slot name="header">
      <h2>
        Aportes - OSDE - Control
      </h2>
    </x-slot>
    
    {{-- Filtros --}}
    <div>
        <div class="shadow p-3 my-3 bg-white rounded">
            <h4 class="text-center"><b><u>FILTROS</u></b></h4>
            <div class="text-center">
                @if ($viewData['items'])
                    @if (count($viewData['items']) == 0)
                    <script type="text/javascript">alert('SIN REGISTROS');</script>
                    @else
                    {{count($viewData['items'])}} Items
                    @endif
                @endif
            </div>
            <form id="f_{{$view_id}}" action="{{route('aportes.osde.control')}}" method="GET">
                
                <div class="row mx-4 justify-content-center">
                    <div class="border p-2" style="width: fit-content !important;">
                        <label><input type="radio" name="control" value="1" {{(isset($viewData['filtros']['control']) && $viewData['filtros']['control'] == '1') || !isset($viewData['filtros']['control'])? 'checked=true' : ''}} />Afiliados con aportes, inactivos en sistema</label><br/>
                        <label><input type="radio" name="control" value="2" {{isset($viewData['filtros']['control']) && $viewData['filtros']['control'] == '2' ? 'checked=true' : ''}}/>Afiliados activos en sistema, sin aportes</label>
                    </div>
                    <div class="border p-1 text-center" style="width: fit-content !important;">
                        <label><b>Periodo Desde</b></label>
                        <input type="month" class="form-control" name="desde" style="width: max-content;" value="{{isset($viewData['filtros']['desde']) ? $viewData['filtros']['desde'] : ''}}"/>
                    </div>
                    <div class="border p-1 text-center" style="width: fit-content !important;">
                        <label><b>Periodo Hasta</b></label>
                        <input type="month" class="form-control" name="hasta" style="width: max-content;" value="{{isset($viewData['filtros']['hasta']) ? $viewData['filtros']['hasta'] : ''}}"/>
                    </div>
                </div>

                {{--
                <a class="btn btn-success mt-2" href="{{route('aportes.osse.enlazar-afiliado')}}">Generar Vinculo Afiliados</a>
                <label>En caso de que no exista vinculo para un afiliado, debera ingresarlo o modificarlo en alta/modificacion de Afiliados, y volver a utilizar este boton.</label>
                --}}
                @if (count($viewData['filtros']) == 0)
                    <button class="btn btn-success float-right mt-2" type="submit" name="submit" value="filtrar">FILTRAR</button>
                @else
                    <a href="{{route('aportes.osde.control')}}" class="btn btn-success float-right mt-2 mr-2">NUEVA BUSQUEDA</a>
                    <button class="btn btn-success float-right mt-2 mx-2" type="submit" name="submit" value="exportar">Exportar</button>
                @endif

                <script type="text/javascript">

                    // SET VALUE SUBMIT
                    $("#f_{{$view_id}} button[type=submit]").click(function() {
                        $("button[type=submit]", $(this).parents("#f_{{$view_id}}")).removeAttr("clicked");
                        $(this).attr("clicked", "true");
                    });

                    // SUBMIT
                    $('#f_{{$view_id}}').submit(function(e) {

                        if ($("#f_{{$view_id}} button[type=submit][clicked=true]").val() == 'exportar_debito_credito' && !$("#f_{{$view_id}}").find('input[name="FECPROC"').val()) {
                            e.preventDefault();
                            alert('Debe elegir un periodo');
                        } else {
                            // TO NOT SEND EMPTY
                            $("form#f_{{$view_id}} input").each(function(index, input) {
                                if($(input).val() == "") {
                                    $(input).prop( "disabled", true );
                                }
                            });
                            $("form#f_{{$view_id}} select").each(function(index, input) {
                                if($(input).val() == "") {
                                    $(input).prop( "disabled", true );
                                }
                            });

                            // FILTRAR
                            if (($("#f_{{$view_id}} button[type=submit][clicked=true]").val()).includes('filtrar')) {
                                $('#f_{{$view_id}}').attr('target','');
                            }
                        }

                        
                    });
                </script>
                <div style="clear: both;"></div>
            </form>
        </div>
        {{-- TABLE --}}
        @if ($viewData['items'] && count($viewData['items']))
        <div class="table-responsive spacious-container" data-fl-scrolls>
            <table class="table" id="table_{{$view_id}}">
                @if ($viewData['filtros']['control'] == '1')
                <thead class="thead-dark">
                    <tr>
                        <th>CUIL</th>
                        <th>Apellido Nombre</th>
                        <th>Aporte</th>
                        <th>Baja</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['items'] as $item)
                        <tr>
                            <td>{{$item['cuil']}}</td>
                            <td>
                                @if ($item['afiliado_id'])
                                    <a target="_blank" href="{{route('afiliado.show', ['afiliado_id' => $item['afiliado_id']])}}">{{$item['apellido_nombre']}}</a>
                                @else
                                    {{$item['apellido_nombre']}}
                                @endif
                            </td>
                            <td>{{$item['fecha']}}</td>
                            <td>
                                @if ($item['afiliado_id'])
                                    {{date('d/m/Y', strtotime($item['baja']))}}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                @endif
                @if ($viewData['filtros']['control'] == '2')
                <thead class="thead-dark">
                    <tr>
                        <th>CUIL</th>
                        <th>Apellido Nombre</th>
                        <th>Ultimo Aporte</th>
                        <th>Descripcion</th>
                        <th>Alta</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['items'] as $item)
                        <tr>
                            <td>{{$item['cuil']}}</td>
                            <td>
                                @if ($item['afiliado_id'])
                                    <a target="_blank" href="{{route('afiliado.show', ['afiliado_id' => $item['afiliado_id']])}}">{{$item['apellido_nombre']}}</a>
                                @else
                                    {{$item['apellido_nombre']}}
                                @endif
                            </td>
                            <td>{{$item['ultimo_aporte']}}</td>
                            <td>{{$item['descripcion']}}</td>
                            <td>{{date('d/m/Y', strtotime($item['alta']))}}</td>
                        </tr>
                    @endforeach
                </tbody>
                @endif
            </table>
        </div>
    </div>
    {{--
    <div class="p-4">
        {{ $viewData['items']->withQueryString()->links() }}
    </div>
    --}}
    @endif
    <script type="text/javascript">
        let filtros = "{{count($viewData['filtros']) == 0 ? 0 : 1}}";
        if (filtros == '0') {
            $('#f_{{$view_id}}').each(function() {
                $(this).find(':input').attr('readonly', false);
                $(this).find(':checkbox').attr('disabled', false);
            });
        } else {
            $('#f_{{$view_id}}').each(function() {
                $(this).find(':input').attr('readonly', true);
                $(this).find(':checkbox').attr('disabled', true);
            });
        }
        $("#f_{{$view_id}}").find('button').attr('disabled',false);
    </script>
</x-app-layout>