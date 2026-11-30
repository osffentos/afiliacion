<x-app-layout>
    <x-slot name="header">
        <h2>Panel - Aportes No AFIP</h2>
    </x-slot>
    <div class="shadow p-3 my-3 bg-white rounded">
        <form method="GET" action="{{route('aportes.no-afip.panel')}}">
            <div class="row mx-4 justify-content-center">
                <div class="border p-1 text-center col">
                    <label><b>CUIT Empresa</b></label>
                    <input class="form-control mx-auto" name="cuit" type="tel" maxlength="11" minlength="11" value="{{isset($viewData['request']['cuit']) ? $viewData['request']['cuit'] : ''}}" />
                </div>
                <div class="border p-1 text-center col">
                    <label><b>CUIL Afiliado</b></label>
                    <input class="form-control mx-auto" name="cuil" type="tel" maxlength="11" minlength="11" value="{{isset($viewData['request']['cuil']) ? $viewData['request']['cuil'] : ''}}" />
                </div>
                <div class="col border p-1">
                    <div class="d-flex justify-content-center">
                        <div class="text-center">
                            <div>
                                <label><b>FECHA (desde)</b></label>
                                <input type="date" id="fecha_desde" name="fecha_desde" class="form-control mx-1" style="max-width: max-content;" value="{{isset($viewData['request']['fecha_desde']) ? $viewData['request']['fecha_desde'] : '' }}" onchange="fecha()" value="{{isset($viewData['request']['fecha_desde']) ? $viewData['request']['fecha_desde'] : ''}}"/>
                            </div>
                        </div>
                        <div class="text-center">
                            <div>
                                <label><b>FECHA (hasta)</b></label>
                                <input type="date" id="fecha_hasta" name="fecha_hasta" class="form-control mx-1" style="max-width: max-content;" value="{{isset($viewData['request']['fecha_hasta']) ? $viewData['request']['fecha_hasta'] : '' }}" onchange="fecha()" value="{{isset($viewData['request']['fecha_hasta']) ? $viewData['request']['fecha_hasta'] : ''}}"/>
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
                    <th>CUIT</th>
                    <th>Denominacion</th>
                    <th>CUIL</th>
                    <th>Apellido Nombre</th>
                    <th>Fecha</th>
                    <th>Aporte</th>
                    <th>Contribucion</th>
                    <th>Nomina</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td>{{$item['cuit']}}</td>
                        <td>{{$item['denominacion']}}</td>
                        <td>{{$item['cuil']}}</td>
                        <td>{{$item['apellido_nombre']}}</td>
                        <td>{{$item['fecha']}}</td>
                        <td>{{$item['aporte']}}</td>
                        <td>{{$item['contribucion']}}</td>
                        <td>{{$item['nomina']}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $viewData['items']->withQueryString()->links() }}
    </div>
    @endif
</x-app-layout>