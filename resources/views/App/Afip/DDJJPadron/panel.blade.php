<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
        $view_id = 'afip_ddjj_padron_panel';
    ?>
    <style>
        #table_{{$view_id}} td, #table_{{$view_id}} th, #table_{{$view_id}} tr {
            min-width:100%;
            white-space:nowrap;
        }
        #table_{{$view_id}} table {
            height: 100%;
        }
        #table_{{$view_id}} td input, #table_{{$view_id}} td select{
            min-width: max-content;
            min-height: max-content;
            vertical-align: middle;
        }
    </style>
    <x-slot name="header">
      <h2>
        AFIP - DDJJ Padron - Panel
      </h2>
    </x-slot>
    
    {{-- Filtros --}}
    <div>
        <div class="shadow p-3 my-3 bg-white rounded">
            <h4 class="text-center"><b><u>FILTROS</u></span></b></h4>
            <div class="text-center">
                @if ($viewData['total'])
                    {{$viewData['total']}} Items
                @endif
            </div>
            <form id="f_{{$view_id}}" action="{{route('afip.ddjj-padron.panel')}}" method="GET">
                <div class="row mx-4 justify-content-center">

                    <div class="border p-1 text-center col">
                        <label><b>CUIT EMPLEADOR</b></label>
                        <input disabled type="number" maxlength="11" minlength="11" class="form-control mx-auto" name="cuit_empleador" style="width: 200px;" value="{{isset($viewData['filtros']['cuit_empleador']) ? $viewData['filtros']['cuit_empleador'] : '' }}"/>
                    </div>
                    <div class="border p-1 text-center col" style="min-width: 325px;">
                        <label><b>APELLIDO NOMBRE / RAZON SOCIAL</b></label>
                        <input disabled type="text" maxlength="50" class="form-control mx-auto" name="apellido_nombre" style="width: 200px;" value="{{isset($viewData['filtros']['apellido_nombre']) ? $viewData['filtros']['apellido_nombre'] : '' }}"/>
                    </div>
                    <div class="border p-1 text-center col">
                        <label><b>CODIGO PROVINCIA</b></label>
                        <input disabled type="number" maxlength="3" class="form-control mx-auto" name="codigo_provincia" style="width: 200px;" value="{{isset($viewData['filtros']['codigo_provincia']) ? $viewData['filtros']['codigo_provincia'] : '' }}"/>
                    </div>
                    <div class="border p-1 text-center col">
                        <label><b>CODIGO POSTAL</b></label>
                        <input disabled type="number" maxlength="8" class="form-control mx-auto" name="codigo_postal" style="width: 200px;" value="{{isset($viewData['filtros']['codigo_postal']) ? $viewData['filtros']['codigo_postal'] : '' }}"/>
                    </div>
                </div>

                @if (count($viewData['filtros']) == 0)
                <button class="btn btn-success float-right mt-2" type="submit" name="submit" value="filtrar">FILTRAR</button>
                @else
                <button class="btn btn-primary float-right mt-2 mr-2" type="submit" name="submit" value="exportar_todo">EXPORTAR</button>
                <a href="{{route('afip.ddjj-padron.panel')}}" class="btn btn-success float-right mt-2 mr-2">NUEVA BUSQUEDA</a>
                @endif
                <div style="clear: both;"></div>
            </form>
            <script type="text/javascript">

                // SET VALUE SUBMIT
                $("#f_{{$view_id}} button[type=submit]").click(function() {
                    $("button[type=submit]", $(this).parents("#f_{{$view_id}}")).removeAttr("clicked");
                    $(this).attr("clicked", "true");
                });

                // SUBMIT
                $('#f_{{$view_id}}').submit(function(e) {

                    // TO NOT SEND EMPTY INPUTS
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
    
                    // EXPORTAR
                    if (($("#f_{{$view_id}} button[type=submit][clicked=true]").val()).includes('exportar')) {
                        $('#f_{{$view_id}}').attr('target','_blank');
                    }

                    // FILTRAR
                    if (($("#f_{{$view_id}} button[type=submit][clicked=true]").val()).includes('filtrar')) {
                        $('#f_{{$view_id}}').attr('target','');
                    }
                });

                
                let filtros = "{{isset($viewData['filtros']['submit']) && $viewData['filtros']['submit'] == 'filtrar' ? 1 : 0}}";
                if (filtros == '0') {
                    $('#f_{{$view_id}}').each(function() {
                        $(this).find(':input').attr('disabled', false);
                        $(this).find(':select').attr('disabled', false);
                    });
                } else {
                    /*
                    $('#f_{{$view_id}}').each(function() {
                        $(this).find(':input').attr('disabled', true);
                        $(this).find(':checkbox').attr('disabled', true);
                        $(this).find(':select').attr('disabled', true);
                    });
                    */
                }
            </script>
        </div>
    </div>
    {{-- Table --}}
    @if ($viewData['items'] && count($viewData['items']))
    <div class="table-responsive spacious-container" data-fl-scrolls>
        <table id="table_{{$view_id}}" class="table">
            <thead class="thead-dark">
                <tr>
                    <th>CUIT</th>
                    <th>Razon Social</th>
                    <th>Calle</th>
                    <th>Nº Puerta</th>
                    <th>Piso/Dpto</th>
                    <th>Localidad</th>
                    <th>Codigo Provincia</th>
                    <th>Codigo Postal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td>{{$item['cuit_empleador']}}</td>
                        <td>{{$item['apellido_nombre']}}</td>
                        <td>{{$item['direccion_calle']}}</td>
                        <td>{{$item['direccion_numero']}}</td>
                        <td>{{$item['direccion_piso_dpto']}}</td>
                        <td>{{$item['localidad']}}</td>
                        <td>{{$item['codigo_provincia']}} - {{$item['provincia_descripcion']}}</td>
                        <td>{{$item['codigo_postal']}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $viewData['items']->withQueryString()->links() }}
    </div>
    @endif

    <script type="text/javascript">
        if  (
                !("{{isset($viewData['filtros']['cuit_empleador'])}}" == '1')
                && "{{isset($viewData['filtros']['submit']) && $viewData['filtros']['submit'] == 'create_empresa'}}" != '1'
            ) {
            $('#table_{{$view_id}}').each(function() {
                $(this).find(':input').attr('disabled', true);
                $(this).find(':checkbox').attr('disabled', true);
                //$(this).find(':select').attr('disabled', true);
            });
        }
    </script>
</x-app-layout>