<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
        $view_id = 'afip_nomina_panel';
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
        AFIP - DDJJ Nominas - Panel
      </h2>
    </x-slot>
    
    {{-- Filtros --}}
    <div>
        <div class="shadow p-3 my-3 bg-white rounded">
            <h4 class="text-center"><b><u>FILTROS</u><span title="AL MENOS UNO DE LOS SIGUIENTES FILTROS ES NECESARIO &#13;CONDICION - NO REGISTRADO&#13;PERIODO&#13;CUIL"><b> (?)</b></span></b></h4>
            <div class="text-center">
                @if ($viewData['items'])
                    @if ($viewData['items']->total() == 0)
                    <script type="text/javascript">alert('SIN REGISTROS');</script>
                    @else
                    {{$viewData['items']->total()}} Items
                    @endif
                @endif
            </div>
            <form id="f_{{$view_id}}" action="{{route('afip.ddjj-nominas.panel')}}" method="GET">
                <div class="row mx-4 justify-content-center">
                    <div class="border p-1 text-center col">
                        <label><b>SEGUN BENEFICIARIO</b></label>
                        <select readlonly class="form-control mx-auto" name="status" style="width: max-content;">
                            <option value="">Todos</option>
                            <option value="registrado" {{isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == 'registrado' ? 'selected=true' : ''}}>Registrado</option>
                            <option value="no_registrado" {{isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == 'no_registrado' ? 'selected=true' : ''}}>No Registrado</option>
                        </select>
                    </div>
                    <div class="col border p-1">
                        {{-- <p style="margin: 0; font-size: 12px; text-align: center;"><b>RANGO PERMITIDO 1 AÑO</b></p> --}}
                        <div class="d-flex justify-content-center">
                            <div class="text-center" style="min-width: 200px;">
                                <div>
                                    <label title="FECPROC"><b>FECHA PROCESO TRANS. (desde)</b></label>
                                    <input type="date" name="fecha_desde" class="form-control mx-1" style="max-width: max-content;" value="{{isset($viewData['filtros']['fecha_desde']) ? $viewData['filtros']['fecha_desde'] : '' }}" />
                                </div>
                            </div>
                            <div class="text-center">
                                <div>
                                    <label title="FECPROC"><b>FECHA PROCESO TRANS. (hasta)</b></label>
                                    <input type="date" name="fecha_hasta" class="form-control mx-1" style="max-width: max-content;" value="{{isset($viewData['filtros']['fecha_hasta']) ? $viewData['filtros']['fecha_hasta'] : '' }}" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col border p-1">
                        <div class="text-center">
                            <div>
                                <label><b>PERIODO</b></label>
                                <input readlonly type="month" name="periodo" class="form-control m-auto" style="max-width: max-content;" value="{{isset($viewData['filtros']['periodo']) ? $viewData['filtros']['periodo'] : '' }}" />
                            </div>
                        </div>
                    </div>
                    <div class="border p-1 text-center col">
                        <label><b>CUIL</b></label>
                        <input readlonly type="number" maxlength="11" minlength="11" class="form-control mx-auto" name="cuil" style="width: 200px;" value="{{isset($viewData['filtros']['cuil']) ? $viewData['filtros']['cuil'] : '' }}"/>
                    </div>
                </div>

                @if (count($viewData['filtros']) == 0)
                <button class="btn btn-success float-right mt-2" type="submit" name="submit" value="filtrar">FILTRAR</button>
                @else
                <button class="btn btn-primary float-right mt-2 mr-2" type="submit" name="submit" value="exportar_todo">EXPORTAR</button>
                <a href="{{route('afip.ddjj-nominas.panel')}}" class="btn btn-success float-right mt-2 mr-2">NUEVA BUSQUEDA</a>
                @endif
                <div style="clear: both;"></div>
            </form>
            <script type="text/javascript">
                // PERIODO
                $('#f_{{$view_id}}').find('select[name="status"]').on('change',function() {
                    if ($('#f_{{$view_id}}').find('select[name="status"]').val() == 'no_registrado') {
                        $('#f_{{$view_id}}').find('input[name="periodo"]').val('');
                        $('#f_{{$view_id}}').find('input[name="periodo"]').attr("disabled",true);
                    } else {
                        $('#f_{{$view_id}}').find('input[name="periodo"]').attr("disabled",false);
                    }
                });
                // FECPROC
                function fecprocRequired() {                
                    if (
                            $('#f_{{$view_id}}').find('input[name="fecha_desde"]').val() != '' 
                            || $('#f_{{$view_id}}').find('input[name="fecha_hasta"]').val() != ''
                    ) {
                        $('#f_{{$view_id}}').find('input[name="fecha_desde"]').attr('required',true);
                        $('#f_{{$view_id}}').find('input[name="fecha_hasta"]').attr('required',true);
                    } else {
                        $('#f_{{$view_id}}').find('input[name="fecha_desde"]').attr('required',false);
                        $('#f_{{$view_id}}').find('input[name="fecha_hasta"]').attr('required',false);
                    }
                }
                $('#f_{{$view_id}}').find('input[name="fecha_desde"]').on('change',fecprocRequired);
                $('#f_{{$view_id}}').find('input[name="fecha_hasta"]').on('change',fecprocRequired);
                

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
                        if (
                            $('#f_{{$view_id}}').find('input[name="cuil"]').val()
                            || $('#f_{{$view_id}}').find('input[name="periodo"]').val() 
                            || ( $('#f_{{$view_id}}').find('select[name="status"]').val() == 'no_registrado' )
                        ) {
                            $('#f_{{$view_id}}').attr('target','_blank');
                        } else {
                            e.preventDefault();
                            alert('AL MENOS UNO DE LOS SIGUIENTES FILTROS ES NECESARIO: CONDICION - NO REGISTRADO | PERIODO | CUIL');
                        }
                    }

                    // FILTRAR
                    if (($("#f_{{$view_id}} button[type=submit][clicked=true]").val()).includes('filtrar')) {
                        $('#f_{{$view_id}}').attr('target','');
                    }
                });
            </script>
        </div>
    </div>
    {{-- Table --}}
    @if ($viewData['items'] && count($viewData['items']))
    <div class="table-responsive spacious-container" data-fl-scrolls>
        <table id="table_{{$view_id}}" class="table">
            <thead class="thead-dark">
                <tr>
                    <th>AFILIADO</th>
                <?php $itemsIndex = array_keys($viewData['items'][0]->toArray()); ?>
                @for ($i = 1; $i < 28; $i++)
                    <th>{{$itemsIndex[$i]}}</th>
                @endfor
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                <tr>
                    <td>
                    @if ($item['afiliado_id'])
                        <a href="{{route('afiliado.show',['afiliado_id'=>$item['afiliado_id']])}}">{{$item['apellido_nombre']}}</a>
                    @else
                        NO EXISTE EN BASE DE DATOS
                    @endif
                    </td>
                <?php $itemsValue = $item->toArray();?>
                    @for ($i = 1; $i < 28; $i++)
                    <td>
                        @if ($itemsIndex[$i] == 'PERIODO')
                        {{(new \DateTime($itemsValue[$itemsIndex[$i]]))->format('Y-m')}}
                        @else   @if (is_float($itemsValue[$itemsIndex[$i]]))
                            {{number_format($itemsValue[$itemsIndex[$i]],2)}}
                                @else
                                {{$itemsValue[$itemsIndex[$i]]}}
                                @endif
                        @endif
                    </td>
                    @endfor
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