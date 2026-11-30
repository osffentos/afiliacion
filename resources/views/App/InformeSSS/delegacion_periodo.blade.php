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
        Respuesta de la S. S. Salud
      </h2>
    </x-slot>
    
    <div class="d-flex justify-content-center">

        <div class="shadow p-3 bg-white rounded mt-4 w-100">
            <div class="row no-gutters">
                <div class="col-12 col-md-4">
                    <form action="{{route('informe-sss.delegacion.periodo')}}" method="GET">
                        <label><b><u>Periodo</u></b></label>
                        <div class="input-group mb-3">
                            <input type="month" class="form-control" name="periodo" value="{{$viewData['fecha'] ? $viewData['fecha']->format('Y-m') : ''}}"/>
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-success">Obtener</button>
                            </div>
                        </div>
                    </form>
                </div>
                @if ($viewData['fecha'])
                <div class="col-12 col-md-4 text-center">
                    <h3>Aceptados</h3>
                    <h5><b><u>Altas:</u></b> {{$viewData['aceptados']['altas']}}</h5>
                    <h5><b><u>Bajas:</u></b> {{$viewData['aceptados']['bajas']}}</h5>
                    <h5><b><u>Modificaciones:</u></b> {{$viewData['aceptados']['modificaciones']}}</h5>
                </div>
                <div class="col-12 col-md-4 text-center">
                    <h3>Rechazados</h3>
                    <h5><b><u>Altas:</u></b> {{$viewData['rechazadosCount']['altas']}}</h5>
                    <h5><b><u>Bajas:</u></b> {{$viewData['rechazadosCount']['bajas']}}</h5>
                    <h5><b><u>Modificaciones:</u></b> {{$viewData['rechazadosCount']['modificaciones']}}</h5>
                </div>
                @endif
            </div>

            @if ($viewData['fecha'])
            <div class="table-responsive spacious-container" data-fl-scrolls>
                <table id="table_aceptados_rechazados" class="table">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col" style="min-width: 40px; position: sticky; left: 0px;"></th>
                            <th scope="col" style="min-width: 115; position: sticky; left: 40px;">Codigo Mov.</th>
                            <th scope="col" style="position: sticky; left: 155px;">Ap. y Nom.</th>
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
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($viewData['aceptadosAfiliados'] as $item)
                        <tr>
                            <td style="min-width: 40px; position: sticky; left: 0px; background-color: whitesmoke;">
                                <input type="checkbox" id="check_{{$item['id']}}" /> 
                            </td>
                            <td style="min-width: 115; position: sticky; left: 40px; background-color: whitesmoke;">{{$item['codigo_movimiento']}}</td>
                            <td style="position: sticky; left: 157px; background-color: whitesmoke;">
                                @if ($item['id'])
                                <a target="_blank" href="{{route('afiliado.show',['afiliado_id'=>$item['id']])}}">{{$item['apellido_nombre']}}</a>
                                @else
                                {{$item['apellido_nombre']}}
                                @endif
                            </td>
                            <td>{{$item['cuit_empleador']}}</td>
                            <td>{{$item['cuil_titular']}}</td>
                            <td>{{$item['tipo_parentesco_code']}}</td>
                            <td>{{$item['cuil']}}</td>
                            <td>{{$item['tipo_documento_code']}}</td>
                            <td>{{$item['numero_documento']}}</td>
                            <td>{{$item['tipo_sexo_code']}}</td>
                            <td>{{$item['estado_civil_code']}}</td>
                            <td>{{$item['fecha_nacimiento']}}</td>
                            <td>{{$item['nacionalidad_code']}}</td>
                            <td>{{$item['calle']}}</td>
                            <td>{{$item['numero_puerta']}}</td>
                            <td>{{$item['piso']}}</td>
                            <td>{{$item['departamento']}}</td>
                            <td>{{$item['localidad']}}</td>
                            <td>{{$item['codigo_postal']}}</td>
                            <td>{{$item['provincia_code']}}</td>
                            <td>{{$item['tipo_domicilio_code']}}</td>
                            <td>{{$item['telefono']}}</td>
                            <td>{{$item['tipo_situacion_code']}}</td>
                            <td>{{$item['tipo_incapacidad_code']}}</td>
                            <td>{{$item['tipo_beneficiario_code']}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            {{--
            
                --}}
            </div>
            @endif
        </div>
    </div>
    

</x-app-layout>
