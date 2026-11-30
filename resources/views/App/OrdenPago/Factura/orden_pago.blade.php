<x-app-layout>
    <?php $user = Illuminate\Support\Facades\Auth::user() ?>
    <x-slot name="header">
        <h3>Orden de Pago</h3>
    </x-slot>

    <div class="container mt-4">
        <span>Ver Lista: </span>
        <a href="{{route('orden-pago.index',['option'=>'todos'])}}"><u>Todos</u></a>
        <span> / </span>
        <a href="{{route('orden-pago.index',['option'=>'vistos'])}}"><u>Contabilizados</u></a>
        <span> / </span>
        <a href="{{route('orden-pago.index',['option'=>'no-vistos'])}}"><u>No Contabilizados</u></a>

        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Monto</th>
                    <th>Contabilizado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $key => $item)
                <tr>
                    <td>
                        <a href="{{route('orden-pago.ver',['orden_pago_id'=>$item['id']])}}" target="_blank">
                            {{(new \DateTime($item['fecha_aprobacion']))->format('d/m/Y')}}
                        </a>
                    </td>
                    <td>{{$item['monto']}}</td>
                    <td>
                        <input type="checkbox" {{$item['checked_contaduria'] ? 'checked=TRUE' : ''}} onclick="checkedContaduria(this,{{$item['id']}})"/>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mb-3 mr-4 ml-4 fixed-bottom">
            {{ $viewData['items']->links() }}
        </div>
    </div>
    <script type="text/javascript">

        const checked_contaduria = "{{route('contaduria.orden-pago.checked',['orden_pago_id'=>'p_orden_pago_id'])}}";
        function checkedContaduria(checkbox,orden_pago_id) {
            if ($(checkbox).is(":checked")) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: checked_contaduria.replace('p_orden_pago_id',orden_pago_id),
                    type: 'GET',
                    success: function (response) {
                        location.reload();
                    },
                    error: function (response) {
                        alert('Ah ocurrido un error inesperado!')
                    },
                    cache: false,
                    processData: false,
                    contentType: false
                });
            } else {
                alert('El item ya esta contabilizado.')
                $(checkbox).prop('checked', true);
            }
            
        }
    </script>
</x-app-layout>