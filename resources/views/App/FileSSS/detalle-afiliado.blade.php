<x-app-layout>

    <x-slot name="header">
        @include('App.Partials.navbar-afiliado', [
            'action'=>'afiliado-show',
            'active'=>'sss',
            'afiliado_id'=>$viewData['afiliado']->id,
            'userRole'=>Illuminate\Support\Facades\Auth::user()->role,
            'filial_code'=>$viewData['afiliado']['filial_code'],
            ])
    </x-slot>
    <h2 class="font-semibold text-xl text-gray-800 leading-tight ml-4 mt-4">
        Detalle de archivo de la S. S. Salud  - {{date("d/m/Y", strtotime($viewData['file']->fecha))}}
    </h2>
      <div class="mt-4">
        <table class="table table-responsive">
            <thead class="thead-dark">
                <tr>
                    <th scope="col"></th>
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
                    <td>
                        <input class="form-check-input m-0 mt-1" type="checkbox"/>
                    </td>
                    <td>{{$item->obra_social}}</td>
                    <td>{{$item->cuit_empleador}}</td>
                    <td>{{$item->cuil_titular}}</td>
                    <td>{{$item->codigo_parentesco}}</td>
                    <td>{{$item->cuil}}</td>
                    <td>{{$item->tipo_documento}}</td>
                    <td>{{$item->numero_documento}}</td>
                    <td>{{$item->apellido_nombre}}</td>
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
        <div class="mt-2 mb-4">
            {{ $viewData['items']->links() }}
        </div>
      </div>
</x-app-layout>