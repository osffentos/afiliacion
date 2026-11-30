<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
        $view_id = 'aportes_3_meses';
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
        th {
            position: sticky;
        }
        
    </style>
    <x-slot name="header">
      <h2>
        AFIP - BUSQUEDA DE AFILIADOS POR PERIODO: APORTES - DDJJ
      </h2>
    </x-slot>
    
    {{-- Filtros --}}
    <div>
        <div class="shadow p-3 my-3 bg-white rounded">
            <h2 class="text-center">{{count($viewData['items'])}} Afiliados</h2>
            <form method="GET" action="{{route('afip.impagos.index')}}" >
                <div class="row mx-4 justify-content-center">
                    <div class="border p-1 col">
                        <div class="d-flex text-nowrap"> 
                            <ul>
                                <li>
                                    <input type="radio" name="fecha" value="l1" {{(isset($viewData['filtros']['fecha']) && $viewData['filtros']['fecha'] == 'l1') ? 'checked=true' : ''}} onclick="$('#btnSubmitImpago').click();"/>
                                    <b>Ultimos 3 meses:</b> Sin Aporte ni DDJJ
                                </li>
                                <li>
                                    <input type="radio" name="fecha" value="l2" {{(isset($viewData['filtros']['fecha']) && $viewData['filtros']['fecha'] == 'l2') ? 'checked=true' : ''}} onclick="$('#btnSubmitImpago').click();"/>
                                    <b>Ultimos 6 meses:</b> Sin Aporte o DDJJ
                                </li>
                                <li>
                                    <input type="radio" name="fecha" value="l3" {{(isset($viewData['filtros']['fecha']) && $viewData['filtros']['fecha'] == 'l3') ? 'checked=true' : ''}} onclick="$('#btnSubmitImpago').click();"/>
                                    <b>Ultimos 6 meses:</b> Con DDJJ sin Aporte. Benef: 00 01
                                </li>
                            </ul>
                        </div>
                    </div>
                    {{--
                    <div class="border p-1 text-center col">
                        <label>CUIL</label>
                        <input class="form-control" name="cuil" value="{{$viewData['filtros']['cuil']}}"/>
                    </div>
                    --}}
                    <div class="border p-1 text-center col">
                        <label>Tipo Beneficiario</label>
                        <div class="d-flex justify-content-around">
                            @foreach ($viewData['tipo_beneficiario'] as $item)
                                <div title="{{$item['descripcion']}}">
                                    <label for="tipoBeneficiario{{$item['codigo']}}">{{$item['codigo']}}</label><br/>
                                    <input id="tipoBeneficiario{{$item['codigo']}}" type="checkbox" name="tipo_beneficiario[]" value="{{$item['codigo']}}" {{in_array($item['codigo'], $viewData['filtros']['tipo_beneficiario']) ? 'checked=true' : ''}} onclick="return false;"/>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="float-right">
                    <button class="btn btn-success m-2 float-right" type="submit" value="exportar" name="submit">Exportar Todo</button>
                    @if ($viewData['filtros']['fecha'] == 'l2' || $viewData['filtros']['fecha'] == 'l3')
                    <button class="btn btn-success m-2 float-right" type="submit" value="exportar_inspeccion" name="submit">Exportar Inspeccion</button>
                    @endif
                    <button hidden id="btnSubmitImpago" class="btn btn-success m-2 float-right" type="submit" value="filtrar" name="submit">Filtrar</button>
                </div>
            </form>
            <div class="table-responsive spacious-container" data-fl-scrolls>
                <table class="table" id="table_{{$view_id}}">
                    <thead class="thead-dark">
                        @if ($viewData['filtros']['fecha'] == 'l2' || $viewData['filtros']['fecha'] == 'l3')
                        <th>Inspeccion</th>
                        @endif
                        <th>Filial</th>
                        <th>Grupo</th>
                        <th>Cuil Titular</th>
                        <th>Apellido Nombre</th>
                        <th>Alta</th>
                        <th>Edad</th>
                        <th>Tipo Bbeneficiario</th>
                        <th>Ultima Trans. Diaria</th>
                        <th>Ultima DDJJ Nomina</th>
                        <th></th>
                    </thead>
                    <tbody>
                        @foreach ($viewData['items'] as $item)
                            <tr style="{{$item['alta'] >= $viewData['fechaLimite'] ? 'background-color: lightgray' : '' }}">
                                @if ($viewData['filtros']['fecha'] == 'l2' || $viewData['filtros']['fecha'] == 'l3')
                                    <td class="text-center"><input type="checkbox" onclick="inspeccion({{$item['id']}})" {{$item['inspeccion'] == true ? 'checked=true' : ''}}/></td>
                                @endif
                                <td>{{$item['filial_codigo']}} - {{$item['filial']}}</td>
                                <td>{{$item['grupo_codigo']}} - {{$item['grupo']}}</td>
                                <td><a target="_blank" href="{{route('afiliado.show',['afiliado_id'=> $item['id']])}}">{{$item['cuil_titular']}}</a></td>
                                <td>{{$item['apellido_nombre']}}</td>
                                <td>{{date('d/m/Y', strtotime($item['alta']))}}</td>
                                <td>{{$item['edad']}}</td>
                                <td>{{$item['tipo_beneficiario_codigo']}} - {{$item['tipo_beneficiario']}}</td>
                                <td>
                                    @if ($item['fecha_diaria_val'])
                                        {{$item['fecha_diaria_val'] ? date('m/Y', strtotime($item['fecha_diaria_val'])) : '' }}
                                    @endif
                                </td>
                                <td>
                                    @if ($item['fecha_nomina_val'])
                                        {{$item['fecha_nomina_val'] ? date('m/Y', strtotime($item['fecha_nomina_val'])) : ''}}
                                    @endif
                                </td>
                                <td>
                                    <a target="_blank" href="{{route('afip.cuil.pdf', ['cuil' => $item['cuil_titular'], 'desde' => '1970-01', 'hasta' => date('Y-m')])}}">
                                        Link Reporte
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script type="text/javascript">

        const routeInspeccion = "{{route('afip.impagos.inspeccion', ['afiliadoId' => 'p_afiliadoId', 'listado' => 'p_listado'])}}";
        const listado = "{{$viewData['filtros']['fecha']}}";

        function inspeccion(afiliadoId) {
            route = routeInspeccion.replace('p_afiliadoId', afiliadoId);
            route = route.replace('p_afiliadoId', afiliadoId);
            route = route.replace('p_listado', listado);
            console.log(route);

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: route,
                type: 'GET',
                success: function(response) {
                    console.log(response);
                },
                error: function(response) {
                    alert('Ah ocurrido un error inesperado!')
                },
                cache: false,
                processData: false,
                contentType: false
            });
        }
    </script>
</x-app-layout>