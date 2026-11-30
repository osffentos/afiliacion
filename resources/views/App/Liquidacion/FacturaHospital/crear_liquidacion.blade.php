<x-app-layout>
    <?php
        $user = Illuminate\Support\Facades\Auth::user();
    ?>
    <x-slot name="header">
        <h3>Crear Liquidacion</h3>
    </x-slot>

    <div class="container mt-4">

        <div class="float-right mb-4 form-inline">
            <div class="input-group ml-2">
                <div class="input-group-prepend">
                  <span class="input-group-text">Monto Total</span>
                </div>
                <input id="monto_total" value="0" type="number" readonly class="form-control" style="width: 100px" />
            </div>
            
            <a class="btn btn-warning ml-2" href="{{route('novedades.get-index',['sub_page'=>'recibidas'])}}">
                Cancelar
            </a>
            <a class="btn btn-success ml-2" href="{{route('tesoreria.liquidacion.factura-hospital.finalizar',['liquidacion_id'=>$viewData['liquidacion']['id']])}}">
                Liquidar
            </a>
        </div>

        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Hospital</th>
                    <th>Monto Rendicion</th>
                    <th>Monto Debitar</th>
                    <th>Puesto en Liquidacion</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $key => $item)
                <tr>
                    <td>
                        <a href="{{route('factura.show-hospital',['factura_id'=>$item['id']])}}" target="_blank">
                            {{(new \DateTime($item['fecha_aprobacion']))->format('d/m/Y')}}
                        </a>
                    </td>
                    
                    <td>{{$item['nombre']}}</td>
                    <td>{{$item['monto_total_acreditar']}}</td>
                    <td>{{$item['monto_total_debitar']}}</td>
                    <td>
                        <input type="checkbox" {{array_search($item['id'], array_column($viewData['items_in_liquidacion'], 'reintegro_id')) != false ? 'checked=true' : ''}} onclick="liquidacionFacturaCrear(this,{{$item['id']}})"/>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mb-3">
            {{ $viewData['items']->appends(['liquidacion_id'=>$viewData['liquidacion']['id']])->links() }}
        </div>
    </div>
    <script type="text/javascript">

        const URLliquidacionFacturaCrear = "{{route('tesoreria.liquidacion.factura-hospital.crear-item',['liquidacion_id'=>$viewData['liquidacion']['id'],'factura_id'=>'p_factura_id'])}}";
        function liquidacionFacturaCrear(checkbox,factura_id) {
            if ($(checkbox).is(":checked")) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: URLliquidacionFacturaCrear.replace('p_factura_id',factura_id),
                    type: 'GET',
                    success: function (response) {
                        $('#monto_total').val(response.montoTotal)
                    },
                    error: function (response) {
                        alert('Ah ocurrido un error inesperado!')
                    },
                    cache: false,
                    processData: false,
                    contentType: false
                });
            } else {
                $(checkbox).prop('checked', true);
                alert('El reintegro ya esta en la liquidacion');
            }
        }
    </script>
</x-app-layout>