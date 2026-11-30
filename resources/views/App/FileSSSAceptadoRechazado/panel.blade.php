<x-app-layout>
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
      <h2>
        S. S. Salud - Aceptados Rechazados
      </h2>
    </x-slot>
    
    <div class="m-4 shadow p-3 bg-white rounded">
        <h4 class="text-center"><b><u>FILTROS</u></b></h4>
        <div class="text-center">{{$viewData['items']->total()}} items</div>
        <form id="f_fileSssAceptadosRechazados" action="{{route('file-sss-aceptados-rechazados.panel')}}" method="GET">
            <div class="row no-gutters justify-content-md-center">
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Codigo de Movimiento</label>
                        <select class="form-control" name="codigo_movimiento">
                            <option value="">Todos</option>
                            <option value="A" {{isset($viewData['filtros']['codigo_movimiento']) && $viewData['filtros']['codigo_movimiento'] == 'A' ? 'selected=true' : ''}}>Altas</option>
                            <option value="B" {{isset($viewData['filtros']['codigo_movimiento']) && $viewData['filtros']['codigo_movimiento'] == 'B' ? 'selected=true' : ''}}>Bajas</option>
                            <option value="M" {{isset($viewData['filtros']['codigo_movimiento']) && $viewData['filtros']['codigo_movimiento'] == 'M' ? 'selected=true' : ''}}>Modificaciones</option>
                        </select>

                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Codigo de Error</label>
                        <select class="form-control" name="codigo_error">
                            <option value="">Todos</option>
                            <option value="-1" {{isset($viewData['filtros']['codigo_error']) && $viewData['filtros']['codigo_error'] == '-1' ? 'selected=true' : ''}}>Rechazados</option>
                            <option value="0" {{isset($viewData['filtros']['codigo_error']) && $viewData['filtros']['codigo_error'] == '0' ? 'selected=true' : ''}}>0 - Sin Error (Aceptado)</option>
                            @foreach ($viewData['codigo_error'] as $item)
                            <option value="{{(int)$item['codigo']}}" {{isset($viewData['filtros']['codigo_error']) &&
                                (
                                    $viewData['filtros']['codigo_error'] == $item['codigo'] ||
                                    $viewData['filtros']['codigo_error'] == intval($item['codigo'])
                                ) ? 'selected=true' : ''}}
                                title="{{$item['descripcion']}}">{{(int)$item['codigo']}}</option>
                            @endforeach                            
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Fecha Cierra Presentacion</label>
                        <input class="form-control" type="month" name="fecha_cierre_presentacion" value="{{isset($viewData['filtros']['fecha_cierre_presentacion']) ? $viewData['filtros']['fecha_cierre_presentacion'] : ''}}"/>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Apellido Nombre</label>
                        <input class="form-control" name="apellido_nombre" value="{{isset($viewData['filtros']['apellido_nombre']) ? $viewData['filtros']['apellido_nombre'] : ''}}"/>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Cuil</label>
                        <input class="form-control" name="cuil" value="{{isset($viewData['filtros']['cuil']) ? $viewData['filtros']['cuil'] : ''}}"/>
                    </div>
                </div>
            </div>
            <button class="btn btn-success float-right mt-2" type="submit">Filtrar</button>
            <div style="clear: both;"></div>
        </form>
    </div>
    <script type="text/javascript">
        $("#f_fileSssAceptadosRechazados").submit(function(){
            $("input").each(function(index, input){
                if($(input).val() == "") {
                    $(input).prop( "disabled", true );
                }
            });
            $("select").each(function(index, input){
                if($(input).val() == "") {
                    $(input).prop( "disabled", true );
                }
            });
        });
    </script>

    {{-- Table --}}
    @if (count($viewData['items']) >= 1)
    <div class="table-responsive spacious-container" data-fl-scrolls>
        <table id="table_aceptados_rechazados" class="table">
            <thead class="thead-dark">
                <tr>
                    <th scope="col" style="min-width: 160px; position: sticky; left: 0px;"></th>
                    <th scope="col" style="min-width: 115px; position: sticky; left: 160px;">Codigo Mov.</th>
                    <th scope="col" style="min-width: 120px; position: sticky; left: 275px;">Codigo Error</th>
                    <th scope="col" style="position: sticky; left: 395px;">Ap. y Nom.</th>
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
                    <th scope="col">Validacion Cuil</th>
                    <th scope="col">Cuil</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $key => $item)
                    <?php $afiliadoDuplicado = (
                        $key != 0 && $viewData['items'][$key]['id'] == $viewData['items'][$key-1]['id']) || ($key != count($viewData['items'])-1 && $viewData['items'][$key]['id'] == $viewData['items'][$key+1]['id']); 
                    ?>
                    <tr class="{{ $afiliadoDuplicado ? 'bg-warning' : ''}}">
                        <td style="
                            min-width: 160; 
                            position: sticky; 
                            left: 0px; 
                            background-color: whitesmoke;"
                        >
                            <select class="form-control" onchange="changeConfirmado(this.value,{{$item['id']}})">
                                <option hidden value=""></option>
                                <option value="confirmado" {{$item['status'] == 'confirmado' ? 'selected=true' : ''}}>Confirmado</option>
                                <option value="no_confirmado" {{$item['status'] == 'no_confirmado' ? 'selected=true' : ''}}>No Confirma</option>
                            </select>
                        </td>
                        <td class="text-center" style="
                            min-width: 115; 
                            position: sticky; 
                            left: 160px; 
                            background-color: whitesmoke;"
                        >
                            {{$item->codigo_movimiento}}
                        </td>
                        <?php 
                            $title = [];
                            foreach ($viewData['codigo_error'] as $key => $value) {
                                if ($item->codigo_error == $value['codigo']) {
                                    array_push($title,$value);
                                }
                            }
                        ?>
                        <td class="text-center" style="
                            min-width: 120; 
                            position: sticky; 
                            left: 275px; 
                            background-color: whitesmoke;
                        ">
                            <span title="
                                <?php
                                    if ($item->codigo_error == '0') {
                                            echo 'ACEPTADO';
                                        } else {
                                            echo "RECHAZADO\n\n";
                                        }
                                        foreach ($title as $key => $value) {
                                            echo    "Campo de Validacion: ".$value['campo_validacion'].
                                                    "\n\nDescripcion: ".$value['descripcion'].
                                                    "\n\nAccion a Seguir: ".$value['accion_a_seguir']."\n\n";
                                        }
                                ?>">
                                {{$item->codigo_error}}
                            </span>
                        </td>
                        <td style="
                            position: sticky; 
                            left: 395px; 
                            background-color: whitesmoke;
                        ">
                            {{$item->apellido_nombre}}
                        </td>
                        <td>
                            {{$item->cuit_empleador}}
                        </td>
                        <td>
                            {{$item->cuil_titular}}
                        </td>
                        <td>{{$item->codigo_parentesco}}</td>
                        <td>
                            @if ($item['afiliado_id'])
                                <a target="_blank" title="{{$item['afiliado_cuil_titular'] == $item['afiliado_cuil'] ? 'Titular' : 'Integrante'}}" href="{{route('afiliado.show',['afiliado_id'=>$item['afiliado_id']])}}">
                                    {{$item->cuil}}
                                </a>
                            @else
                                {{$item->cuil}}
                            @endif
                        </td>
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
                        <td>{{$item->validacion_cuil}}</td>
                        <td>{{$item->cuil_distinto}}</td>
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
    function changeConfirmado(status, id) {
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('file-sss-aceptados-rechazados.change-confirmado')}}",
            type: 'POST',
            data: {
                item_id: id,
                value: status
            },
            success: function (afiliado) {
                location.reload();
            },
            error: function (response) {
                alert('Ah ocurrido un error inesperado!')
            },
        });
    }
    </script>
</x-app-layout>