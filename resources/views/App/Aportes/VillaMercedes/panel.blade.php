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
        Aportes - Villa Mercedes - Panel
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
            <form id="f_{{$view_id}}" action="{{route('aportes.villa-mercedes.panel')}}" method="GET">
                
                <div class="row mx-4 justify-content-center">
                    <div class="border p-1 text-center col">
                        <label><b>Periodo</b></label>
                        <input readlonly type="month" class="form-control mx-auto" name="fecha" style="width: 200px;" value="{{isset($viewData['filtros']['fecha']) ? $viewData['filtros']['fecha'] : '' }}"/>
                    </div>
                    <div class="border p-1 text-center col">
                        <label><b>Legajo</b></label>
                        <input readlonly type="text" class="form-control mx-auto" name="legajo" style="width: 200px;" value="{{isset($viewData['filtros']['legajo']) ? $viewData['filtros']['legajo'] : '' }}"/>
                    </div>
                    <div class="border p-1 text-center col">
                        <label><b>Apellido y Nombre</b></label>
                        <input readlonly type="text" class="form-control mx-auto" name="apellido_nombre" style="width: 200px;" value="{{isset($viewData['filtros']['apellido_nombre']) ? $viewData['filtros']['apellido_nombre'] : '' }}"/>
                    </div>
                    <div class="border p-1 text-center col">
                        <label><b>CUIL</b></label>
                        <input readlonly type="text" class="form-control mx-auto" name="cuil" style="width: 200px;" value="{{isset($viewData['filtros']['cuil']) ? $viewData['filtros']['cuil'] : '' }}"/>
                    </div>
                </div>
                
                @if (count($viewData['filtros']) == 0)
                    <button class="btn btn-success float-right mt-2" type="submit" name="submit" value="filtrar">FILTRAR</button>
                @else
                    <a href="{{route('aportes.villa-mercedes.panel')}}" class="btn btn-success float-right mt-2 mr-2">NUEVA BUSQUEDA</a>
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
                        <th>Periodo</th>
                        <th>Legajo</th>
                        <th>Apellido Nombre</th>
                        <th>CUIL</th>
                        <th>Brutos</th>
                        <th>Aportes</th>
                        <th>Contribucion</th>
                        <th>Adicional 1,5%</th>
                        <th>S. Soc. Mutual</th>
                        <th>Prest Turismo</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['items'] as $item)
                        <tr>
                            <td>{{date('m/Y', strtotime($item['fecha']))}}</td>
                            <td>{{$item['legajo']}}</td>
                            <td>
                                @if ($item['afiliado_id'])
                                    <a target="_blank" href="{{route('afiliado.show', ['afiliado_id' => $item['afiliado_id']])}}">{{$item['apellido_nombre']}}</a>
                                @else
                                    {{$item['apellido_nombre']}}
                                @endif
                            </td>
                            <td>{{$item['cuil']}}</td>
                            <td>{{number_format($item['brutos'],2,',','.')}}</td>
                            <td>{{number_format($item['aportes'],2,',','.')}}</td>
                            <td>{{number_format($item['contribucion'],2,',','.')}}</td>
                            <td>{{number_format($item['adicional_1_5'],2,',','.')}}</td>
                            <td>{{number_format($item['s_soc_mutual'],2,',','.')}}</td>
                            <td>{{number_format($item['prest_turismo'],2,',','.')}}</td>
                            <td>{{number_format($item['total'],2,',','.')}}</td>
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