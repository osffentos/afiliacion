<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
        $view_id = 'afip_transferencias_diarias_panel';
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
        AFIP - Transferencias Diarias - Panel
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
            <form id="f_{{$view_id}}" action="{{route('afip.transferencias-diarias.panel')}}" method="GET">
                
                <div class="row mx-4 justify-content-center">
                    <div class="col border p-1">
                        {{-- <p style="margin: 0; font-size: 12px; text-align: center;"><b>RANGO PERMITIDO 1 AÑO</b></p> --}}
                        <div class="d-flex justify-content-center">
                            <div class="text-center">
                                <div>
                                    <label title="FECPROC" style="width: max-content;"><b>FECHA TRANS. (desde)</b></label>
                                    <input type="date" name="fecha_desde" class="form-control mx-1" style="max-width: max-content;" value="{{isset($viewData['filtros']['fecha_desde']) ? $viewData['filtros']['fecha_desde'] : '' }}" />
                                </div>
                            </div>
                            <div class="text-center" style="min-width: fit-content;">
                                <div>
                                    <label title="FECPROC"><b>FECHA TRANS. (hasta)</b></label>
                                    <input type="date" name="fecha_hasta" class="form-control mx-1" style="max-width: max-content;" value="{{isset($viewData['filtros']['fecha_hasta']) ? $viewData['filtros']['fecha_hasta'] : '' }}" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col border p-1">
                        <div class="justify-content-center text-center">
                            <label title="FECPROC"><b>FECHA TRANS.</b></label>
                            <div class="d-flex">
                                <input readonly type="month" name="FECPROC" class="form-control m-auto" style="max-width: max-content;" value="{{isset($viewData['filtros']['FECPROC']) ? $viewData['filtros']['FECPROC'] : '' }}" />
                                {{--
                                <input title="DESDE" type="date" name="FECPROC_desde" class="form-control m-auto" style="max-width: max-content;" value="{{isset($viewData['filtros']['FECPROC_desde']) ? $viewData['filtros']['FECPROC_desde'] : '' }}" />
                                <input title="HASTA" type="date" name="FECPROC_hasta" class="form-control m-auto" style="max-width: max-content;" value="{{isset($viewData['filtros']['FECPROC_hasta']) ? $viewData['filtros']['FECPROC_hasta'] : '' }}" />
                                --}}
                            </div>
                        </div>
                    </div>
                    <div class="col border p-1">
                        <div class="justify-content-center text-center">
                            <label title="FECPROC"><b>PERIODO</b></label>
                            <div class="d-flex">
                                <input readonly type="month" name="PERIODO" class="form-control m-auto" style="max-width: max-content;" value="{{isset($viewData['filtros']['PERIODO']) ? $viewData['filtros']['PERIODO'] : '' }}" />
                            </div>
                        </div>
                    </div>
                    {{--
                    <script type="text/javascript">
                        function setPeriods(value) {
                            if (value) {
                                $('#f_{{$view_id}}_periodo_hasta').prop( "disabled", true );
                                $('#f_{{$view_id}}_periodo_desde').prop( "disabled", true );

                                $('#f_{{$view_id}}_periodo_hasta').val('');
                                $('#f_{{$view_id}}_periodo_desde').val('');
                            } else {
                                $('#f_{{$view_id}}_periodo_hasta').prop( "disabled", false );
                                $('#f_{{$view_id}}_periodo_desde').prop( "disabled", false );
                            }
                        }
                        $('#f_{{$view_id}}_FECPROC').on('change', function() {
                            setPeriods(this.value);
                        });
                        setPeriods($('#f_{{$view_id}}_FECPROC').val());
                    </script>
                    --}}
                    <div class="border p-1 text-center col">
                        <label title="CODCONC" style="width: max-content;"><b>CONCEPTO TRANS.</b></label>
                        <div class="d-flex justify-content-center">
                            <select readonly class="form-control" name="CODCONC" style="width: max-content; {{$viewData['filtros'] ? 'pointer-events: none;' : ''}}">
                                <option value="">TODOS</option>
                                @foreach ($viewData['CODCONC'] as $item)
                                    <option value="{{$item['CODCONC']}}" {{isset($viewData['filtros']['CODCONC']) && $viewData['filtros']['CODCONC'] == $item['CODCONC'] ? 'selected=true' : ''}}>{{$item['CODCONC']}} - {{$item['descripcion']}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="border p-1 text-center col">
                        <label><b>BANCO</b></label>
                        <div class="d-flex justify-content-center">
                            <select readonly class="form-control" name="BANCO" style="width: max-content; {{$viewData['filtros'] ? 'pointer-events: none;' : ''}}">
                                <option value="">TODOS</option>
                                @foreach ($viewData['BANCO'] as $item)
                                    <option value="{{$item['BANCO']}}" {{isset($viewData['filtros']['BANCO']) && $viewData['filtros']['BANCO'] == $item['BANCO'] ? 'selected=true' : ''}}>{{$item['BANCO']}} - {{$item['descripcion']}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    {{-- CHECKBOX --}}
                    @include('App.Partials.checkbox',[
                        'label' => 'TIPO DE BENEFICIARIO',
                        'selected' => (isset($viewData['filtros']['tipo_beneficiario']) ? $viewData['filtros']['tipo_beneficiario'] : null),
                        'items' => $viewData['tipo_beneficiario'],
                        'name' => 'tipo_beneficiario',
                        'help' => 'SEGUN BENEFICIARIO -> &#13; TITULAR REGISTRADO (ACTIVO-INACTIVO)&#13; TITULAR REGISTRADO ACTIVO&#13; TITULAR REGISTRADO INACTIVO&#13;'
                    ])

                    @if (isset($viewData['filtros']['tipo_beneficiario']))
                        @foreach ($viewData['filtros']['tipo_beneficiario'] as $item)
                            <input hidden name="tipo_beneficiario[]" value="{{$item}}" />
                        @endforeach
                    @endif
                    <div class="border p-1 text-center col">
                        <label><b>TRANS. SEGUN BENEFICIARIO</b></label>
                        <div class="d-flex justify-content-center">
                            <select readonly class="form-control" name="status" {{--onchange="setInputs()"--}} style="width: max-content; {{$viewData['filtros'] ? 'pointer-events: none;' : ''}}">
                                <option value="" id="f_{{$view_id}}_status_todos">TODAS LAS TRANSFERENCIAS</option>
                                <?php
                                    /*
                                    $status = [
                                        ['TITULAR NO REGISTRADO','no_registrado'],
                                        ['TITULAR REGISTRADO (ACTIVO-INACTIVO)','registrado'],
                                        ['TITULAR REGISTRADO ACTIVO','activo'],
                                        ['TITULAR REGISTRADO INACTIVO','inactivo'],
                                        //['TRANSFERENCIAS - TITULAR CUIL','titular']
                                        //,['SIN TRANSFERENCIAS - TITULAR REGISTRADO ACTIVO','titular_sin_aportes'] //agregar a title del help
                                    ];
                                    @foreach ($status as $item)
                                    <option value="{{$item[1]}}" {{isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == $item[1] ? 'selected=true' : ''}}>{{$item[0]}}</option>
                                    @endforeach
                                    */
                                ?>
                                <option value="no_registrado" id="f_{{$view_id}}_status_noregistrado" {{isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == 'no_registrado' ? 'selected=true' : ''}}>TITULAR NO REGISTRADO</option>
                                <option value="registrado" {{isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == 'registrado' ? 'selected=true' : ''}}>TITULAR REGISTRADO (ACTIVO-INACTIVO)</option>
                                <option value="activo" {{isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == 'activo' ? 'selected=true' : ''}}>TITULAR REGISTRADO ACTIVO</option>
                                <option value="inactivo" {{isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == 'inactivo' ? 'selected=true' : ''}}>TITULAR REGISTRADO INACTIVO</option>
                            </select>
                        </div>
                    </div>
                    <script type="text/javascript">

                        // TIPO BENEFICIARIO
                        var tipoBeneficiarioActive = false;
                        $('form#f_{{$view_id}} input[name^="tipo_beneficiario"]').each(function() {
                            $(this).on('change',function(){
                                tipoBeneficiarioActive = false;
                                $('form#f_{{$view_id}} input[name^="tipo_beneficiario"]').each(function() {
                                    if ($(this).is(':checked')) {
                                        tipoBeneficiarioActive = true;
                                    }
                                });
                                if (tipoBeneficiarioActive) {
                                    $("#f_{{$view_id}}_status_noregistrado").attr('disabled', true);
                                    $("#f_{{$view_id}}_status_noregistrado").attr('title', 'NECESARIO DESACTIVAR TODOS LOS TIPO DE BENEFICIARIO');
                                    $("#f_{{$view_id}}_status_todos").attr('disabled', true);
                                    $("#f_{{$view_id}}_status_todos").attr('title', 'NECESARIO DESACTIVAR TODOS LOS TIPO DE BENEFICIARIO');
                                    $('#f_{{$view_id}}').find('select[name="status"]').val('registrado').change();
                                } else {
                                    $("#f_{{$view_id}}_status_noregistrado").attr('disabled', false);
                                    $("#f_{{$view_id}}_status_todos").attr('disabled', false);
                                    $("#f_{{$view_id}}_status_noregistrado").attr('title', null);
                                    $("#f_{{$view_id}}_status_todos").attr('title', null);
                                }
                            });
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

                        /*
                        function setInputs() {
                            $("#f_{{$view_id}} button[type=submit]").attr('disabled', false);

                            // CHECKBOX TIPOBENEFICIARIO
                            const status = $('#f_{{$view_id}}').find('select[name="status"]').val();
                            if (status != '' && status != 'no_registrado' && status != 'titular') {
                                $('form#f_{{$view_id}} input[name^="tipo_beneficiario"]').each(function() {
                                    $(this).attr("disabled", false);
                                });
                            } else {
                                $('form#f_{{$view_id}} input[name^="tipo_beneficiario"]').each(function() {
                                    $(this).attr("disabled", true);
                                });
                            }

                            // INPUT CUIL
                            $('#f_{{$view_id}}').find('input[name="cuitapo"]').attr("disabled",false);
                            if (status == 'titular') {
                                $('#f_{{$view_id}}').find('input[name="cuil"]').attr("disabled",false);
                            } else {
                                $('#f_{{$view_id}}').find('input[name="cuil"]').attr("disabled",true);
                            }

                            // PERIODO
                            if (status == 'no_registrado') {
                                $('#f_{{$view_id}}').find('input[name="FECPROC"]').val('');
                                $('#f_{{$view_id}}').find('input[name="FECPROC"]').attr("disabled",true);
                            } else {
                                $('#f_{{$view_id}}').find('input[name="FECPROC"]').attr("disabled",false);
                            }
                        }
                        */
                        
                    </script>

                    <div class="border p-1 text-center col">
                        <label title="CUITAPO"><b>CUITAPO</b></label>
                        <input type="number" maxlength="11" minlength="11" class="form-control mx-auto" name="cuitapo" style="width: 200px;" value="{{isset($viewData['filtros']['cuitapo']) ? $viewData['filtros']['cuitapo'] : '' }}"/>
                    </div>
                </div>

                @if (count($viewData['filtros']) == 0)
                <button class="btn btn-success float-right mt-2" type="submit" name="submit" value="filtrar">FILTRAR</button>
                @else
                <button class="btn btn-primary float-right mt-2 mr-2" type="button" onclick="$('#modalAfipExportar').modal('show')">EXPORTAR</button>
                <a href="{{route('afip.transferencias-diarias.panel')}}" class="btn btn-success float-right mt-2 mr-2">NUEVA BUSQUEDA</a>
                @endif

                @include('App.Modals.afip-exportar')

                <script type="text/javascript">

                    // SET VALUE SUBMIT FOR TARGET BLANK
                    $("#f_{{$view_id}} button[type=submit]").click(function() {
                        $("button[type=submit]", $(this).parents("#f_{{$view_id}}")).removeAttr("clicked");
                        $(this).attr("clicked", "true");
                    });
                    
                    // SUBMIT
                    $('#f_{{$view_id}}').submit(function(e) {
                        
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
                        }
                        // FILTRAR
                        if (($("#f_{{$view_id}} button[type=submit][clicked=true]").val()).includes('filtrar')) {
                            $('#f_{{$view_id}}').attr('target','');
                        }
                        
                    });
                </script>
                <div style="clear: both;"></div>
            </form>
            @if (isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == 'no_registrado')
                <span>Total Importa Afiliados no Registrados: ${{number_format($viewData['totalImporte'],2,',','.')}}</span>
            @endif
        </div>
    {{-- TABLE --}}
    @if ($viewData['items'] && count($viewData['items']))
    <div class="table-responsive spacious-container" data-fl-scrolls>
        <table class="table" id="table_{{$view_id}}">
            <thead class="thead-dark">
                <tr>
                    <th>AFILIADO</th>
                <?php $itemsIndex = array_keys($viewData['items'][0]->toArray()); ?>
                @for ($i = 1; $i < count($itemsIndex)-1; $i++)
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
                        @if ($item['CUITAPO'] != '00000000000')
                        NO EXISTE EN BASE DE DATOS
                        @endif
                    @endif
                    </td>
                <?php $itemsValue = $item->toArray();?>
                    @for ($i = 1; $i < count($itemsValue)-1; $i++)
                    <td>
                        @if ($itemsIndex[$i] == 'PERIODO')
                            {{(new \DateTime($itemsValue[$itemsIndex[$i]]))->format('Y-m')}}
                        @else   @if (is_float($itemsValue[$itemsIndex[$i]]))
                                    {{number_format($itemsValue[$itemsIndex[$i]],2)}}
                                @else
                                    @if ($itemsIndex[$i] == 'CUITCONT')
                                    <a target="_blank" href="{{route('afip.ddjj-padron.panel',['cuit_empleador'=>$itemsValue[$itemsIndex[$i]],'submit'=>'filtrar'])}}">
                                        {{$itemsValue[$itemsIndex[$i]]}}
                                    </a>
                                    @else
                                        {{$itemsValue[$itemsIndex[$i]]}}
                                    @endif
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
                //setInputs();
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