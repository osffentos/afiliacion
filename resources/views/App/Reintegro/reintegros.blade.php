<x-app-layout>
    <?php $user = Illuminate\Support\Facades\Auth::user() ?>
    <x-slot name="header">
        <h3>Reintegros</h3>
    </x-slot>

    <div class="container mt-4">
        <span>Ver Lista: </span>
        <a href="{{route('reintegro.index',['option'=>'todos'])}}"><u>Todos</u></a>
        <span> / </span>
        <a href="{{route('reintegro.index',['option'=>'vistos'])}}"><u>Contabilizados</u></a>
        <span> / </span>
        <a href="{{route('reintegro.index',['option'=>'no-vistos'])}}"><u>No Contabilizados</u></a>

        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Afiliado</th>
                    <th>Monto Otorgado</th>
                    <th>Contabilizado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $key => $item)
                <tr>
                    <td>
                        <a href="{{route('afiliado.formularios.reintegro.show',['afiliado_id'=>$item['afiliado_id'],'reintegro_id'=>$item['reintegro_id']])}}" target="_blank">
                            {{(new \DateTime($item['fecha_aprobacion']))->format('d/m/Y')}}
                        </a>
                    </td>
                    <td>{{$item['apellido_nombre']}}</td>
                    <td>{{$item['monto_otorgado']}}</td>
                    <td>
                        <input type="checkbox" {{$item['checked_contaduria'] ? 'checked' : ''}} onclick="{{ !$item['checked_contaduria'] && $user->role == 50 ? "checkedContaduria(this,".$item['reintegro_id'].");" : 'return false;'}}"/>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mb-3 mr-4 ml-4 fixed-bottom">
            {{ $viewData['items']->links() }}
        </div>
    </div>
    @if ($user->role == 50)
    <script type="text/javascript">

        const checked_contaduria = "{{route('contaduria.reintegro.checked',['reintegro_id'=>'p_reintegro_id'])}}";
        function checkedContaduria(checkbox,reintegro_id) {
            if ($(checkbox).is(":checked")) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: checked_contaduria.replace('p_reintegro_id',reintegro_id),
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
    @endif
</x-app-layout>