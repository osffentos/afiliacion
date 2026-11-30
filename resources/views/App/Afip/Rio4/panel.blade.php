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
        Aportes - Rio IV - Panel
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
            <form id="f_{{$view_id}}" action="{{route('aportes.rio4.panel')}}" method="GET">
                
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
                        <label><b>Categoria</b></label>
                        <input readlonly type="text" class="form-control mx-auto" name="categoria" style="width: 200px;" value="{{isset($viewData['filtros']['categoria']) ? $viewData['filtros']['categoria'] : '' }}"/>
                    </div>
                    <div class="border p-1 text-center col">
                        <label><b>Apellido y Nombre</b></label>
                        <input readlonly type="text" class="form-control mx-auto" name="apellido_nombre" style="width: 200px;" value="{{isset($viewData['filtros']['apellido_nombre']) ? $viewData['filtros']['apellido_nombre'] : '' }}"/>
                    </div>
                    <div class="border p-1 text-center col">
                        <label><b>Numero Documento</b></label>
                        <input readlonly type="text" class="form-control mx-auto" name="numero_documento" style="width: 200px;" value="{{isset($viewData['filtros']['numero_documento']) ? $viewData['filtros']['numero_documento'] : '' }}"/>
                    </div>
                </div>
                
                @if (count($viewData['filtros']) == 0)
                    <button class="btn btn-success float-right mt-2" type="submit" name="submit" value="filtrar">FILTRAR</button>
                @else
                    <a href="{{route('aportes.rio4.panel')}}" class="btn btn-success float-right mt-2 mr-2">NUEVA BUSQUEDA</a>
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
                        <th>Tipo</th>
                        <th>Periodo</th>
                        <th>Legajo</th>
                        <th>Categoria</th>
                        <th>Apellido Nombre</th>
                        <th>Numero Documento</th>
                        <th>Cantidad</th>
                        <th>Total Suj. Ret.</th>
                        <th>Monto</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['items'] as $item)
                        <tr>
                            <td>{{$item['type']}}</td>
                            <td>{{date('m/Y', strtotime($item['fecha']))}}</td>
                            <td>{{$item['legajo']}}</td>
                            <td>{{$item['categoria']}}</td>
                            <td>
                                @if ($item['afiliado_id'])
                                    <a target="_blank" href="{{route('afiliado.show', ['afiliado_id' => $item['afiliado_id']])}}">{{$item['apellido_nombre']}}</a>
                                @else
                                    {{$item['apellido_nombre']}}
                                @endif
                            </td>
                            <td>{{$item['numero_documento']}}</td>
                            <td>{{$item['cantidad']}}</td>
                            <td>{{$item['total_sujeto_retencion']}}</td>
                            <td>{{$item['monto']}}</td>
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