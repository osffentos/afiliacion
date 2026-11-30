<x-app-layout>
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
    <h2 class="font-semibold text-xl text-gray-800 leading-tight d-inline">
        S. S. Salud - Archivo Novedades Importado - {{date("d/m/Y", strtotime($viewData['file']->fecha))}}
    </h2>
    </x-slot>
    <div class="mt-4">
        <div class="table-responsive" data-fl-scrolls>
            <table class="table" id="tableNovedadesSSS">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col" style="min-width: 40px; position: sticky; left: 0px;"></th>
                        <th scope="col" style="min-width: 0; position: sticky; left: 260px;"></th>
                        <th scope="col">Obra Social</th>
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
                        <th scope="col">Fecha Cierre Prestacion</th>
                        <th scope="col">Codigo Mov.</th>
                        <th scope="col">Detalle</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['items'] as $item)
                    <tr>
                        <td class="d-flex" style="min-width: 260px; position: sticky; left: 0px;  background-color: whitesmoke;">
                            <select class="form-control" id="select_tipo_{{$item['id']}}" style="width: max-content;">
                                <option value="alta-titular">Alta Titular</option>
                                <option value="alta-adherente">Alta Int. G. Fam.</option>
                                @if ($item['afiliado_id'])
                                <option value="modificacion">Modificacion</option>
                                {{--<option value="baja">Baja</option>--}}
                                @endif

                            </select>
                            <button class="btn btn-success ml-2" onclick="crearMovimiento('{{$item['id']}}');">Crear</button>
                        </td>
                        <td style="min-width: 0; position: sticky; left: 260px; background-color: whitesmoke;">
                            @if ($item['afiliado_id'])
                            <input type="checkbox" id="check_{{$item['afiliado_id']}}" /> 
                            @endif
                        </td>
                        <td>{{$item->obra_social}}</td>
                        <td>{{$item->cuit_empleador}}</td>
                        <td>{{$item->cuil_titular}}</td>
                        <td>{{$item->codigo_parentesco}}</td>
                        <td>{{$item->cuil}}</td>
                        <td>{{$item->tipo_documento}}</td>
                        <td>{{$item->numero_documento}}</td>
                        <td>
                            @if ($item['afiliado_id'])
                            <a target="_blank" href="{{route('afiliado.show',['afiliado_id'=>$item['afiliado_id']])}}">
                                {{$item->apellido_nombre}}
                            </a>
                            @else
                                {{$item->apellido_nombre}}
                            @endif
                        </td>
                        <td>{{$item->sexo}}</td>
                        <td>{{$item->estado_civil}}</td>
                        <td>{{$item->fecha_nacimiento}}</td>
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
                        <td>{{$item->fecha_alta_obra_social}}</td>
                        <td>{{$item->fecha_cierre_prestacion}}</td>
                        <td>
                            <?php
                                $movimiento = $viewData['movimiento']->toArray();
                                $indexMovimiento = array_search($item->codigo_movimiento, array_column($movimiento, 'codigo'));
                                $tooltip = $movimiento[$indexMovimiento]['descripcion'];
                            ?>
                            <span title="<?php echo $tooltip; ?>">
                                {{$item->codigo_movimiento}}
                            </span>
                        </td>
                        <td>{{$item->detalle_novedad}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-2 mb-4 mx-2">
            {{ $viewData['items']->links() }}
        </div>
    </div>

    <script type="text/javascript">

        let rawRouteCreateMovimiento = "{{route('file-sss.create-movimiento',['id'=>'p_id','tipo'=>'p_tipo'])}}"
        function crearMovimiento(id) {

            let routeCreateMovimiento = rawRouteCreateMovimiento.replace('p_id',id);
            routeCreateMovimiento = routeCreateMovimiento.replace('p_tipo',$('#select_tipo_'+id).val());
            window.open(routeCreateMovimiento);
        }
    </script>
</x-app-layout>