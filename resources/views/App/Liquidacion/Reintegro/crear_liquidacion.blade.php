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
            <a class="btn btn-success ml-2" href="{{route('tesoreria.liquidacion.reintegro.finish',['liquidacion_id'=>$viewData['liquidacion']['id']])}}">
                Liquidar
            </a>
        </div>

        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Afiliado</th>
                    <th>Tipo</th>
                    <th>Monto Otorgado</th>
                    <th>Puesto en Liquidacion</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $key => $item)
                <tr>
                    <td>
                        <a href="{{route('afiliado.formularios.reintegro.show',['afiliado_id'=>$item['afiliado_id'],'reintegro_id'=>$item['reintegro_afiliado_id']])}}" target="_blank">
                            {{(new \DateTime($item['fecha_aprobacion']))->format('d/m/Y')}}
                        </a>
                    </td>
                    <td>{{$item['apellido_nombre']}}</td>
                    <td>Reintegro</td>
                    <td>{{$item['monto_otorgado']}}</td>
                    <td>
                        <input type="checkbox" {{array_search($item['reintegro_afiliado_id'], array_column($viewData['items_in_liquidacion'], 'reintegro_afiliado_id')) != false ? 'checked=true' : ''}} onclick="liquidacionReintegroCrear(this,{{$item['reintegro_afiliado_id']}})"/>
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

        const URLliquidacionReintegroCrear = "{{route('tesoreria.liquidacion.reintegro.item-create',['liquidacion_id'=>$viewData['liquidacion']['id'],'reintegro_id'=>'p_reintegro_id'])}}";
        function liquidacionReintegroCrear(checkbox,reintegro_id) {
            if ($(checkbox).is(":checked")) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: URLliquidacionReintegroCrear.replace('p_reintegro_id',reintegro_id),
                    type: 'GET',
                    success: function (response) {
                        $('#monto_total').val(response)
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