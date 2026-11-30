<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
        $view_id = 'afip_transferencias_externas_panel';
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
        AFIP - Transferencias Externas - Panel
      </h2>
    </x-slot>
    
    {{-- Filtros --}}
    <div>
        <div class="shadow p-3 my-3 bg-white rounded">
            <h4 class="text-center"><b><u>FILTROS</u></b></h4>
            <div class="text-center">
                @if ($viewData['items'])
                    @if ($viewData['items']->total() == 0)
                    <script type="text/javascript">alert('SIN REGISTROS');</script>
                    @else
                    {{$viewData['items']->total()}} Items
                    @endif
                @endif
            </div>
            <form id="f_{{$view_id}}" action="{{route('afip.transferencias-externas.panel')}}" method="GET">
                
                <div class="row mx-4 justify-content-center">
                    <div class="col border p-1">
                        <p style="margin: 0; font-size: 12px; text-align: center;"><b>RANGO PERMITIDO 1 AÑO</b></p>
                        <div class="d-flex justify-content-center">
                            <div class="text-center">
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
                        <div class="justify-content-center text-center">
                            <label title="FECPROC"><b>FECHA PROCESO TRANS. (PERIODO)</b></label>
                            <div class="d-flex">
                                <input readlonly type="month" name="FECPROC" class="form-control m-auto" style="max-width: max-content;" value="{{isset($viewData['filtros']['FECPROC']) ? $viewData['filtros']['FECPROC'] : '' }}" />
                            </div>
                        </div>
                    </div>
                    <div class="border p-1 text-center col">
                        <label><b>ORGANISMO</b></label>
                        <input readlonly type="text" class="form-control mx-auto" name="ORGANISMO" style="width: 200px;" value="{{isset($viewData['filtros']['ORGANISMO']) ? $viewData['filtros']['ORGANISMO'] : '' }}"/>
                    </div>
                    <div class="border p-1 text-center col">
                        <label title="NRO_EXPDTE"><b>Nº Exp.</b></label>
                        <input readlonly type="text" class="form-control mx-auto" name="NRO_EXPDTE" style="width: 200px;" value="{{isset($viewData['filtros']['NRO_EXPDTE']) ? $viewData['filtros']['NRO_EXPDTE'] : '' }}"/>
                    </div>
                    <div class="border p-1 text-center col">
                        <label title="COD_CLAS"><b>CLASIFICACION EXP.</b></label>
                        <input readlonly type="text" class="form-control mx-auto" name="COD_CLAS" style="width: 200px;" value="{{isset($viewData['filtros']['COD_CLAS']) ? $viewData['filtros']['COD_CLAS'] : '' }}"/>
                    </div>
                    <div class="border p-1 text-center col">
                        <label title="COD_HOSPIT"><b>CODIGO HOSPITAL</b></label>
                        <input readlonly type="text" class="form-control mx-auto" name="COD_HOSPIT" style="width: 200px;" value="{{isset($viewData['filtros']['COD_HOSPIT']) ? $viewData['filtros']['COD_HOSPIT'] : '' }}"/>
                    </div>
                </div>

                @if (count($viewData['filtros']) == 0)
                    <button class="btn btn-success float-right mt-2" type="submit" name="submit" value="filtrar">FILTRAR</button>
                @else
                    <button class="btn btn-primary float-right mt-2 mr-2" type="button" onclick="$('#modalAfipExportar').modal('show')">EXPORTAR</button>
                    <a href="{{route('afip.transferencias-externas.panel')}}" class="btn btn-success float-right mt-2 mr-2">NUEVA BUSQUEDA</a>
                @endif

                @include('App.Modals.afip-exportar')

                <script type="text/javascript">

                    function fecprocRequired() {
                        // FECPROC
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

                            // EXPORTAR
                            if (($("#f_{{$view_id}} button[type=submit][clicked=true]").val()).includes('exportar')) {
                                $('#f_{{$view_id}}').attr('target','_blank');
                                // RESTORE INPUTS
                                setTimeout(function() {
                                    $("form#f_{{$view_id}} input").each(function(index, input) {
                                        $(input).prop( "disabled", false );
                                    });
                                    $("form#f_{{$view_id}} select").each(function(index, input) {
                                        $(input).prop( "disabled", false );
                                    });
                                },100);
                            }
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
                    <?php $itemsIndex = array_keys($viewData['items'][0]->toArray()); ?>
                    @for ($i = 0; $i < count($itemsIndex); $i++)
                        <th>{{$itemsIndex[$i]}}</th>
                    @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['items'] as $item)
                    <tr>
                    <?php $itemsValue = $item->toArray();?>
                        @for ($i = 0; $i < count($itemsValue); $i++)
                        <td>
                            @if (is_float($itemsValue[$itemsIndex[$i]]))
                                {{number_format($itemsValue[$itemsIndex[$i]],2)}}
                            @else
                                {{$itemsValue[$itemsIndex[$i]]}}
                            @endif
                        </td>
                        @endfor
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