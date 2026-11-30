<x-app-layout>
    <?php $aceptados = (isset($viewData['items'][0]['codigo_error']) && $viewData['items'][0]['codigo_error'] == '0'); ?>
    <style>
        #table_aceptados_rechazados td, #table_aceptados_rechazados tr {
            min-width:100%;
            white-space:nowrap;
        }
        #table_aceptados_rechazados table {
            height: 100%;
        }
    </style>

    <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight d-inline">
        S. S. Salud - Archivo de Aceptados y Rechazados Importado - {{date("d/m/Y", strtotime($viewData['file']->fecha))}}
    </h2>
    </x-slot>
    <div class="mt-4">
        <h4 class="text-center"><u>{{$viewData['file']['name']}}</u></h4>
        <h4 class="text-center"><u>{{ $aceptados ? 'Aceptados' : 'Rechazados'}}</u></h4>
        @if ($aceptados)
        <div class="mx-2 my-2">
            <h4><u>Fecha</u></h4>
            <div class="d-flex">
                <input style="width: max-content;" type="date" class="form-control" id="fecha" />
                <button title="Confirmaciones de Alta - Baja - Modificaicon de la SSS" class="btn btn-success ml-2" onclick="triggerProcessAceptados()">Generar Confirmaciones</button>
            </div>
        </div>
        @endif
        <div class="table-responsive spacious-container" data-fl-scrolls>
            <table id="table_aceptados_rechazados" class="table">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col" style="min-width: 40px; position: sticky; left: 0px;"></th>
                        <th scope="col" style="min-width: 115; position: sticky; left: 40px;">Codigo Mov.</th>
                        <th scope="col" style="min-width: 117; position: sticky; left: 155px;">Codigo Error</th>
                        <th scope="col" style="position: sticky; left: 272px;">Ap. y Nom.</th>
                        <th scope="col">Cuit Empleador</th>
                        <th scope="col">Cuil Titular</th>
                        <th scope="col">Cod. Parentesco</th>
                        <th scope="col">Cuil</th>
                        <th scope="col">Tipo Doc.</th>
                        <th scope="col">Num. Doc.</th>
                        <th scope="col">Sexo</th>
                        <th scope="col">Estado Civil</th>
                        <th scope="col">Fecha Nac.</th>
                        <th scope="col">Nacionalidad</th>
                        <th scope="col">Calle</th>
                        <th scope="col">Num. Puerta</th>
                        <th scope="col">Piso</th>
                        <th scope="col">Departamento</th>
                        <th scope="col">Localidad</th>
                        <th scope="col">Cod. Postal</th>
                        <th scope="col">Provincia</th>
                        <th scope="col">Tipo Dom.</th>
                        <th scope="col">Telefono</th>
                        <th scope="col">Situacion</th>
                        <th scope="col">Discapacidad</th>
                        <th scope="col">Tipo Beneficiario</th>
                        <th scope="col">Fecha Alta Ob. So.</th>
                        <th scope="col">Fecha Cierre Presentacion</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['items'] as $item)
                    <tr>
                        <td style="min-width: 40px; position: sticky; left: 0px; background-color: whitesmoke;">
                            <input type="checkbox" id="fileSSSAceptadosechazadosOk_{{$item['afiliado_id']}}" {{$item['ok'] ? 'checked=true' : ''}} onclick="fileSSSAceptadosRechazadosOk('{{$item['id']}}');"/> 
                        </td>
                        <td style="min-width: 115; position: sticky; left: 40px; background-color: whitesmoke;">{{$item->codigo_movimiento}}</td>
                        <?php 
                            $title = [];
                            foreach ($viewData['codigo_error'] as $key => $value) {
                                if ($item->codigo_error == $value['codigo']) {
                                    array_push($title,$value);
                                }
                            }
                        ?>
                        <td style="min-width: 117; position: sticky; left: 155px; background-color: whitesmoke;"><span title="
                            <?php
                                foreach ($title as $key => $value) {
                                    echo    "Campo de Validacion: ".$value['campo_validacion'].
                                            "\n\nDescripcion: ".$value['descripcion'].
                                            "\n\nAccion a Seguir: ".$value['accion_a_seguir']."\n\n";
                                }
                            ?>
                        ">{{$item->codigo_error}}</span></td>
                        <td style="position: sticky; left: 272px; background-color: whitesmoke;">
                            @if ($item['afiliado_id'])
                            <a target="_blank" href="{{route('afiliado.show',['afiliado_id'=>$item['afiliado_id']])}}">{{$item->apellido_nombre}}</a>
                            @else
                            {{$item->apellido_nombre}}
                            @endif
                        </td>
                        <td>{{$item->cuit_empleador}}</td>
                        <td>{{$item->cuil_titular}}</td>
                        <td>{{$item->codigo_parentesco}}</td>
                        <td>{{$item->cuil}}</td>
                        <td>{{$item->tipo_documento}}</td>
                        <td>{{$item->numero_documento}}</td>
                        <td>{{$item->sexo}}</td>
                        <td>{{$item->estado_civil}}</td>
                        <td>{{(\DateTime::createFromFormat('dmY',$item->fecha_nacimiento))->format('d-m-Y')}}</td>
                        <td>{{$item->nacionalidad}}</td>
                        <td>{{$item->calle}}</td>
                        <td>{{$item->numero_puerta}}</td>
                        <td>{{$item->piso}}</td>
                        <td>{{$item->departamento}}</td>
                        <td>{{$item->localidad}}</td>
                        <td>{{$item->codigo_postal}}</td>
                        <td>{{$item->provincia}}</td>
                        <td>{{$item->tipo_domicilio}}</td>
                        <td>{{$item->telefono}}</td>
                        <td>{{$item->situacion_revista}}</td>
                        <td>{{$item->incapacidad}}</td>
                        <td>{{$item->tipo_beneficiario}}</td>
                        <td>{{ (new \DateTime($item->fecha_alta_obra_social))->format('d-m-Y')}}</td>
                        <td>{{ (new \DateTime($item->fecha_cierre_prestacion))->format('d-m-Y')}}</td>
                    </tr>

                    @if ($item['file_sss_exportacion.apellido_nombre'])
                    <tr style="background-color: orange;">
                        <td colspan="3" style="min-width: 272px; position: sticky; left: 0; background-color: orange;" class="text-center">Presentado</td>
                        <td style="position: sticky; left: 272px; background-color: orange;">{{$item['file_sss_exportacion.apellido_nombre']}}</td>
                        <td>{{$item['file_sss_exportacion.cuit_empleador']}}</td>
                        <td>{{$item['file_sss_exportacion.cuil_titular']}}</td>
                        <td>{{$item['file_sss_exportacion.tipo_parentesco_code']}}</td>
                        <td>{{$item['file_sss_exportacion.cuil']}}</td>
                        <td>{{$item['file_sss_exportacion.tipo_documento_code']}}</td>
                        <td>{{$item['file_sss_exportacion.numero_documento']}}</td>
                        <td>{{$item['file_sss_exportacion.tipo_sexo_code']}}</td>
                        <td>{{$item['file_sss_exportacion.estado_civil_code']}}</td>
                        <td>{{$item['file_sss_exportacion.fecha_nacimiento']}}</td>
                        <td>{{$item['file_sss_exportacion.nacionalidad_code']}}</td>
                        <td>{{$item['file_sss_exportacion.calle']}}</td>
                        <td>{{$item['file_sss_exportacion.numero_puerta']}}</td>
                        <td>{{$item['file_sss_exportacion.piso']}}</td>
                        <td>{{$item['file_sss_exportacion.departamento']}}</td>
                        <td>{{$item['file_sss_exportacion.localidad']}}</td>
                        <td>{{$item['file_sss_exportacion.codigo_postal']}}</td>
                        <td>{{$item['file_sss_exportacion.provincia_code']}}</td>
                        <td>{{$item['file_sss_exportacion.tipo_domicilio_code']}}</td>
                        <td>{{$item['file_sss_exportacion.telefono']}}</td>
                        <td>{{$item['file_sss_exportacion.tipo_situacion_code']}}</td>
                        <td>{{$item['file_sss_exportacion.tipo_incapacidad_code']}}</td>
                        <td>{{$item['file_sss_exportacion.tipo_beneficiario_code']}}</td>
                        <td>{{(new \DateTime($item['file_sss_exportacion.fecha_alta_sistema']))->format('d-m-Y')}}</td>
                        <td>{{(new \DateTime($item['file_sss_exportacion.fecha_cierre_presentacion']))->format('d-m-Y')}}</td>
                        <td></td>
                        <td></td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-2 mb-4 mx-2">
            {{ $viewData['items']->links() }}
        </div>

    <script type="text/javascript">
        let rawRouteProceesAceptados = "{{route('file-sss-aceptados-rechazados.process-aceptados',['file_id'=>$viewData['file']['id'],'fecha'=>'p_fecha'])}}"
        function triggerProcessAceptados() {
            if(!$('#fecha').val()) {
                alert('Debe elegir una fecha.');
            } else {
                window.location.href = rawRouteProceesAceptados.replace('p_fecha',$('#fecha').val());
            }
        }
        
        let rawRouteFileSSSAceptadosRechazadosOk = "{{route('file-sss-aceptados-rechazados.ok',['id'=>'p_id'])}}"
        function fileSSSAceptadosRechazadosOk(id) {
            $.ajax({
                url: rawRouteFileSSSAceptadosRechazadosOk.replace('p_id',id),
                type: 'GET',
                success: function (response) {
                    $('#fileSSSAceptadosechazadosOk_'+id).prop('checked', response);
                },
                error: function (response) {
                    alert('Ah ocurrido un error inesperado!')
                }
            });
        }
    </script>
</x-app-layout>