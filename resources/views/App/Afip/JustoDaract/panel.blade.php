<x-app-layout>
    <x-slot name="header">
        <h2>Panel - Aportes - Justo Daract</h2>
    </x-slot>
    <div class="shadow p-3 my-3 bg-white rounded">
        <form method="GET" action="{{route('aportes.justo-daract.panel')}}">
            <div class="row mx-4 justify-content-center">
                <div class="border p-1 text-center col">
                    <label><b>CUIL Afiliado</b></label>
                    <input class="form-control mx-auto" name="cuil" type="tel" maxlength="11" minlength="11" value="{{isset($viewData['request']['cuil']) ? $viewData['request']['cuil'] : ''}}" />
                </div>
                <div class="border p-1 text-center col">
                    <label><b>Apellido Nombre</b></label>
                    <input class="form-control mx-auto" name="apellido_nombre" type="text" value="{{isset($viewData['request']['apellido_nombre']) ? $viewData['request']['apellido_nombre'] : ''}}" />
                </div>
                <div class="col border p-1">
                    <div class="d-flex justify-content-center">
                        <div class="text-center">
                            <div>
                                <label><b>FECHA (desde)</b></label>
                                <input type="month" id="fecha_desde" name="fecha_desde" class="form-control mx-1" style="max-width: max-content;" value="{{isset($viewData['request']['fecha_desde']) ? $viewData['request']['fecha_desde'] : '' }}" onchange="fecha()" value="{{isset($viewData['request']['fecha_desde']) ? $viewData['request']['fecha_desde'] : ''}}"/>
                            </div>
                        </div>
                        <div class="text-center">
                            <div>
                                <label><b>FECHA (hasta)</b></label>
                                <input type="month" id="fecha_hasta" name="fecha_hasta" class="form-control mx-1" style="max-width: max-content;" value="{{isset($viewData['request']['fecha_hasta']) ? $viewData['request']['fecha_hasta'] : '' }}" onchange="fecha()" value="{{isset($viewData['request']['fecha_hasta']) ? $viewData['request']['fecha_hasta'] : ''}}"/>
                            </div>
                        </div>
                    </div>
                </div>
                <script type="text/javascript">
                    function fecha() {
                        if ($('#fecha_desde').val() || $('#fecha_hasta').val()) {
                            $('#fecha_desde').attr('required',true);
                            $('#fecha_hasta').attr('required',true);
                        } else {
                            $('#fecha_desde').attr('required',false);
                            $('#fecha_hasta').attr('required',false);
                        }
                    }
                </script>
                <div class="col-12 mt-2">
                    <button class="btn btn-success float-right" type="submit">FILTRAR</button>
                    <div style="clear: both;"></div>
                </div>
            </div>
        </form>
    </div>
    @if ($viewData['items'] && count($viewData['items']))
    <div class="table-responsive spacious-container" data-fl-scrolls>
        <table class="table">
            <thead class="thead-dark">
                <tr>
                    <th>Periodo</th>
                    <th>Cuil</th>
                    <th>Apellido Nombre</th>
                    <th>Sueldo Bruto</th>
                    <th>Aporte</th>
                    <th>Contribucion</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td>{{substr($item['fecha'],5,2)}}/{{substr($item['fecha'],0,4)}}</td>
                        <td>{{$item['cuil']}}</td>
                        <td>
                            @if (isset($item['afiliado_id']))
                                <a href="{{route('afiliado.show', ['afiliado_id' => $item['afiliado_id']])}}">{{$item['apellido_nombre']}}</a>
                            @else
                                {{$item['apellido_nombre']}}
                            @endif
                        </td>
                        <td>${{number_format($item['sueldo_bruto'],2,',','.')}}</td>
                        <td>${{number_format($item['aporte'],2,',','.')}}</td>
                        <td>${{number_format($item['contribucion'],2,',','.')}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</x-app-layout>