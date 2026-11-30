<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
    ?>
    <style>
        #tableNovedadesSSS td, #tableNovedadesSSS tr {
            min-width:100%;
            white-space:nowrap;
        }
        #tableNovedadesSSS table {
            height: 100%;
        }
    </style>
    <x-slot name="header">
      <h2>
        S. S. Salud - Novedades
      </h2>
    </x-slot>
    
    <div class="my-4 shadow p-3 bg-white rounded">
        <h4 class="text-center"><b><u>FILTROS</u></b></h4>
        <div class="text-center">{{$viewData['items']->total()}} items</div>
        <form id="f_fileSssNovedades" action="{{route('file-sss.panel')}}" method="GET">
            <div class="row no-gutters justify-content-md-center">
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Periodo</label>
                        <input class="form-control" type="month" name="fecha" value="{{isset($viewData['filtros']['fecha']) ? $viewData['filtros']['fecha'] : ''}}"/>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Estado</label>
                        <select class="form-control" name="status">
                            <?php $selectOptionsStatus = [
                                    'pendiente' => 'pendiente',
                                    'nov-revision' => 'nov-revision',
                                    'resuelto' => 'resuelto'
                                ];
                            ?>
                            <option value="">Seleccionar</option>
                            @foreach ($selectOptionsStatus as $key => $item)
                                <option value="{{$key}}" {{isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == $key ? 'selected=true' : ''}}>{{$item}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Codigo Movimiento</label>
                        <select class="form-control" name="codigo_movimiento">
                            <option value="">Todos</option>
                            @foreach ($viewData['file_sss_movimiento'] as $item)
                                <option value="{{$item['codigo']}}" {{isset($viewData['filtros']['codigo_movimiento']) && $viewData['filtros']['codigo_movimiento'] == $item['codigo'] ? 'selected=true' : ''}}>{{$item['codigo']}}</option>
                            @endforeach
                        </select>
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
        <script type="text/javascript">
            $("#f_fileSssNovedades").submit(function(){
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
    </div>
    {{-- Table --}}
    @if (count($viewData['items']) >= 1)
    <div class="table-responsive" data-fl-scrolls>
        <table class="table" id="tableNovedadesSSS">
            <thead class="thead-dark">
                <tr>
                    <th scope="col" style="min-width: 160px; position: sticky; left: 0px;"></th>
                    <th scope="col" style="min-width: 100px ; position: sticky; left: 160px;"></th>
                    <th></th>
                    <th scope="col">Codigo Mov.</th>
                    <th scope="col">Cuit Empleador</th>
                    <th scope="col">Cuil Titular</th>
                    <th scope="col">Cod. Parentesco</th>
                    <th scope="col">Cuil</th>
                    <th scope="col">Tipo Doc.</th>
                    <th scope="col">Num. Doc.</th>
                    <th scope="col">Ap. y Nom.</th>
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
                    <th scope="col">Detalle</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $key => $item)
                <?php
                    $afiliadoDuplicado = ($key != 0 && $viewData['items'][$key]['id'] == $viewData['items'][$key-1]['id']) || ($key != count($viewData['items'])-1 && $viewData['items'][$key]['id'] == $viewData['items'][$key+1]['id']);
                    $statusColor = '';
                    switch ($item['status']) {
                        case 'pendiente':
                            $statusColor = 'text-primary';
                            break;
                        case 'nov-revision':
                            $statusColor = 'text-danger';
                            break;
                        case 'resuelto':
                            $statusColor = 'text-success';
                            break;
                        default: break;
                    }
                ?>
                <tr class="{{ $afiliadoDuplicado ? 'bg-warning' : ''}}">
                    <td class="d-flex" style="min-width: 160px; position: sticky; left: 0px; background-color: whitesmoke;">
                        <select class="form-control" style="width: max-content;" onchange="selectOnchangeFileSSS(this.value,'{{$item['id']}}')">
                            <option value="" hidden>Seleccionar</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="resuelto">Resuelto</option>
                            <option value="nov-revision">nov-revision</option>
                        </select>
                    </td>
                    <td class="{{$statusColor}}" style="min-width: 100px ; position: sticky; left: 160px; background-color: whitesmoke;"><b>{{$item->status}}</b></td>
                    <td>
                        @if ($item['afiliado_id'])
                            <a title="{{$item['afiliado_cuil_titular'] == $item['afiliado_cuil'] ? 'Titular' : 'Integrante'}}" target="_blank" href="{{route('afiliado.show',['afiliado_id'=>$item['afiliado_id']])}}">
                                Link
                            </a>
                        @endif
                    <td>
                        <?php
                            $movimiento = $viewData['file_sss_movimiento']->toArray();
                            $indexMovimiento = array_search($item->codigo_movimiento, array_column($movimiento, 'codigo'));
                            $tooltip = $movimiento[$indexMovimiento]['descripcion'];
                        ?>
                        <span title="<?php echo $tooltip; ?>">
                            {{$item->codigo_movimiento}}
                        </span>
                    </td>
                    <td>{{$item->cuit_empleador}}</td>
                    <td>{{$item->cuil_titular}}</td>
                    <td>{{$item->tipo_parentesco_code}}</td>
                    <td>{{$item->cuil}}</td>
                    <td>{{$item->tipo_documento_code}}</td>
                    <td>{{$item->numero_documento}}</td>
                    <td>{{$item->apellido_nombre}}</td>
                    <td>{{$item->sexo}}</td>
                    <td>{{$item->estado_civil_code}}</td>
                    <td>{{$item->fecha_nacimiento}}</td>
                    <td>{{$item->nacionalidad_code}}</td>
                    <td>{{$item->calle}}</td>
                    <td>{{$item->numero_puerta}}</td>
                    <td>{{$item->piso}}</td>
                    <td>{{$item->departamento}}</td>
                    <td>{{$item->localidad}}</td>
                    <td>{{$item->codigo_postal}}</td>
                    <td>{{$item->provincia_code}}</td>
                    <td>{{$item->tipo_domicilio_code}}</td>
                    <td>{{$item->telefono}}</td>
                    <td>{{$item->tipo_situacion_code}}</td>
                    <td>{{$item->tipo_incapacidad_code}}</td>
                    <td>{{$item->tipo_beneficiario_code}}</td>
                    <td>{{$item->fecha_alta_obra_social}}</td>
                    <td>{{$item->fecha_cierre_presentacion}}</td>
                    <td>{{$item->detalle_novedad}}</td>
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
        let rawRoute = ("{{route('file-sss-detalle.update-status',['status'=>'pStatus','itemId'=>'pItemId'])}}").replace(/amp;/g,'');
        function selectOnchangeFileSSS(status,itemId) {
            route = rawRoute.replace('pItemId',itemId);
            route = route.replace('pStatus',status);
            window.location.href = route;
        }
    </script>
</x-app-layout>