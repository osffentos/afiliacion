<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
        $view_id = 'aportes_osse_panel';
        //dd($viewData['items'][0]);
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
        Aportes - O.S.S.E. - Panel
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
            <form id="f_{{$view_id}}" action="{{route('aportes.osse.panel')}}" method="GET">
                
                <div class="row mx-4 justify-content-center">
                    <div class="border p-1 text-center col">
                        <label><b></b></label>
                        <select class="form-control text-center" readonly name="vinculo">
                            <option value="todos" {{isset($viewData['filtros']['vinculo']) && $viewData['filtros']['vinculo'] == 'todos' ? "selected=true" : ''}}>Todos</option>
                            <option value="con" {{isset($viewData['filtros']['vinculo']) && $viewData['filtros']['vinculo'] == 'con' ? "selected=true" : ''}}>Aporte con Ficha Afiliado</option>
                            <option value="sin" {{ isset($viewData['filtros']['vinculo']) && $viewData['filtros']['vinculo'] == 'sin' ? "selected=true" : ''}}>Aporte sin Ficha Afiliado</option>
                        </select>
                    </div>
                    <div class="border p-1 text-center col">
                        <label><b>Concepto</b></label>
                        <select class="form-control" readonly name="concepto">
                            <option hidden></option>
                            <option value="OSFFENTOS APORTE PATRONAL" {{isset($viewData['filtros']['concepto']) && $viewData['filtros']['concepto'] == 'OSFFENTOS APORTE PATRONAL' ? "selected=true" : ''}}>OSFFENTOS APORTE PATRONAL</option>
                            <option value="APORTE FORTALEC. PREST. AFILIADOS OSFENTOS" {{isset($viewData['filtros']['concepto']) && $viewData['filtros']['concepto'] == 'APORTE FORTALEC. PREST. AFILIADOS OSFENTOS' ? "selected=true" : ''}}>APORTE FORTALEC. PREST. AFILIADOS OSFENTOS</option>
                            <option value="OSFFENTOS RETENCION" {{ isset($viewData['filtros']['concepto']) && $viewData['filtros']['concepto'] == 'OSFFENTOS RETENCION' ? "selected=true" : ''}}>OSFFENTOS RETENCION</option>
                        </select>
                    </div>
                    <div class="border p-1 text-center col">
                        <label><b>Apellido Nombre</b></label>
                        <input readlonly type="text" class="form-control mx-auto" name="apellido_nombre" style="width: 200px;" value="{{isset($viewData['filtros']['apellido_nombre']) ? $viewData['filtros']['apellido_nombre'] : '' }}"/>
                    </div>
                    <div class="border p-1 text-center col">
                        <div class="d-flex justify-content-center">
                            <div class="text-center">
                                <div>
                                    <label style="width: max-content;"><b>FECHA DESDE</b></label>
                                    <input type="date" name="fecha_desde" class="form-control mx-1" style="max-width: max-content;" value="{{isset($viewData['filtros']['fecha_desde']) ? $viewData['filtros']['fecha_desde'] : '' }}" />
                                </div>
                            </div>
                            <div class="text-center" style="min-width: fit-content;">
                                <div>
                                    <label ><b>FECHA HASTA</b></label>
                                    <input type="date" name="fecha_hasta" class="form-control mx-1" style="max-width: max-content;" value="{{isset($viewData['filtros']['fecha_hasta']) ? $viewData['filtros']['fecha_hasta'] : '' }}" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{--
                <a class="btn btn-success mt-2" href="{{route('aportes.osse.enlazar-afiliado')}}">Generar Vinculo Afiliados</a>
                <label>En caso de que no exista vinculo para un afiliado, debera ingresarlo o modificarlo en alta/modificacion de Afiliados, y volver a utilizar este boton.</label>
                --}}
                @if (count($viewData['filtros']) == 0)
                    <button class="btn btn-success float-right mt-2" type="submit" name="submit" value="filtrar">FILTRAR</button>
                @else
                    <a href="{{route('aportes.osse.panel')}}" class="btn btn-success float-right mt-2 mr-2">NUEVA BUSQUEDA</a>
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
                <thead class="thead-dark">
                    <tr>
                        <th>fecha</th>
                        <th>concepto</th>
                        <th>c_i</th>
                        <th>apellido_nombre</th>
                        <th>funcion</th>
                        <th>clases</th>
                        <th>oficina</th>
                        <th>cantidad</th>
                        <th>hab_c_apor</th>
                        <th>s_apor</th>
                        <th>desc</th>
                        <th>aportes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['items'] as $item)
                        <tr class="{{!$item['afiliado_id'] ? 'bg-warning' : ''}}">
                            <td>{{date('d/m/Y', strtotime($item['fecha']))}}</td>
                            <td>{{$item['concepto']}}</td>
                            <td>{{$item['c_i']}}</td>
                            <td>
                                @if ($item['afiliado_id'])
                                    <a target="_blank" href="{{route('afiliado.show', ['afiliado_id' => $item['afiliado_id']])}}">{{$item['apellido_nombre']}}</a>
                                @else
                                    {{$item['apellido_nombre']}}
                                @endif
                            </td>
                            <td>{{$item['funcion']}}</td>
                            <td>{{$item['clases']}}</td>
                            <td>{{$item['oficina']}}</td>
                            <td>{{$item['cantidad']}}</td>
                            <td>{{$item['hab_c_apor']}}</td>
                            <td>{{$item['s_apor']}}</td>
                            <td>{{$item['desc']}}</td>
                            <td>{{$item['aportes']}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="p-4">
        {{ $viewData['items']->withQueryString()->links() }}
    </div>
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