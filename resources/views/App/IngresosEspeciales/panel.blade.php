<x-app-layout>
    <x-slot name="header">
        <h2>Ingresos Especiales - Panel</h2>
    </x-slot>
    <div class="shadow p-3 my-3 bg-white rounded">
        <form method="GET" action="{{route('ingresos-especiales.panel')}}">
            <div class="row mx-4 justify-content-center">
                
                <div class="border p-1 text-center col" style="max-width: 250px;">
                    <label><b>Tipo Subsidio</b></label>
                    <select class="form-control" name="tipo">
                        <option hidden value="">Seleccionar</option>
                        <option value="HFSUMA" {{isset($viewData['request']['tipo']) && $viewData['request']['tipo'] == 'HFSUMA' ? 'selected=true' : ''}}>SUMA</option>
                        <option value="HFSUMA70" {{isset($viewData['request']['tipo']) && $viewData['request']['tipo'] == 'HFSUMA70' ? 'selected=true' : ''}}>SUMA 70</option>
                        <option value="HFSUMARTE" {{isset($viewData['request']['tipo']) && $viewData['request']['tipo'] == 'HFSUMARTE' ? 'selected=true' : ''}}>SUMARTE</option>
                        
                    </select>
                </div>
                <div class="border p-1 text-center col" style="max-width: 250px;">
                    <label><b>Periodo</b></label>
                    <input class="form-control mx-auto" name="periodo" type="month" value="{{isset($viewData['request']['periodo']) ? $viewData['request']['periodo'] : ''}}" />
                </div>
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
                @if ($viewData['request']['tipo'] == 'HFSUMA')
                <tr>
                    <th>codigo_obra_social</th>
                    <th>periodo</th>
                    <th>cantidad_beneficiarios</th>
                    <th>importe_transferido</th>
                    <th>capita</th>
                    <th>articulo_2_inciso_a</th>
                    <th>articulo_2_inciso_b</th>
                    <th>articulo_2_inciso_c</th>
                    <th>articulo_3_ajuste</th>
                    <th>total_subsidio</th>
                </tr>
                @else
                <tr>
                    <th>codigo_obra_social</th>
                    <th>periodo</th>
                    <th>cantidad_beneficiarios</th>
                    <th>area_reservada_1</th>
                    <th>total_subsidio</th>
                    <th>area_reservada_2</th>
                </tr>
                @endif
            </thead>
            <tbody>
                @if ($viewData['request']['tipo'] == 'HFSUMA')
                    @foreach ($viewData['items'] as $item)
                        <tr>
                            <td>{{$item['codigo_obra_social']}}</td>
                            <td>{{$item['periodo']}}</td>
                            <td>{{$item['cantidad_beneficiarios']}}</td>
                            <?php $total = floatval(substr($item['importe_transferido'], 0, -2) . "." . substr($item['importe_transferido'], -2)); ?>
                            <td>{{ number_format($total,2,",",".")}}</td>
                            <?php $total = floatval(substr($item['capita'], 0, -2) . "." . substr($item['capita'], -2)); ?>
                            <td>{{ number_format($total,2,",",".")}}</td>
                            <?php $total = floatval(substr($item['articulo_2_inciso_a'], 0, -2) . "." . substr($item['articulo_2_inciso_a'], -2)); ?>
                            <td>{{ number_format($total,2,",",".")}}</td>
                            <?php $total = floatval(substr($item['articulo_2_inciso_b'], 0, -2) . "." . substr($item['articulo_2_inciso_b'], -2)); ?>
                            <td>{{ number_format($total,2,",",".")}}</td>
                            <?php $total = floatval(substr($item['articulo_2_inciso_c'], 0, -2) . "." . substr($item['articulo_2_inciso_c'], -2)); ?>
                            <td>{{ number_format($total,2,",",".")}}</td>
                            <?php $total = floatval(substr($item['articulo_3_ajuste'], 0, -2) . "." . substr($item['articulo_3_ajuste'], -2)); ?>
                            <td>{{ number_format($total,2,",",".")}}</td>
                            <?php $total = floatval(substr($item['total_subsidio'], 0, -2) . "." . substr($item['total_subsidio'], -2)); ?>
                            <td>{{ number_format($total,2,",",".")}}</td>
                        </tr>
                    @endforeach
                @else
                    @foreach ($viewData['items'] as $item)
                        <td>{{$item['codigo_obra_social']}}</td>
                        <td>{{$item['periodo']}}</td>
                        <td>{{$item['cantidad_beneficiarios']}}</td>
                        <td>{{$item['area_reservada_1']}}</td>
                        <?php $total = floatval(substr($item['total_subsidio'], 0, -2) . "." . substr($item['total_subsidio'], -2)); ?>
                        <td>{{number_format($total,2,",",".")}}</td>
                        <td>{{$item['area_reservada_2']}}</td>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
    @endif
</x-app-layout>