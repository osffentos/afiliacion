<x-app-layout>
    <x-slot name="header">
        @include('App.Partials.navbar-afiliado', [
            'action' => $viewData['action'],
            'afiliado_id' => $viewData['item']['id'] ? $viewData['item']['id'] : '',
            'updated_at' => $viewData['item']['updated_at'] ? $viewData['item']['updated_at'] : '',
            'active' => 'afiliado',
            'filial_code' => $viewData['item']['filial_code'] ? $viewData['item']['filial_code'] : '',
            'origen' => isset($viewData['item']['origen']) && $viewData['item']['origen'] ? $viewData['item']['origen'] : '',
        ])
    </x-slot>

    <table class="table">
        <thead class="thead-dark">
            <tr>
                <th>Fecha</th>
                <th>Descripcion</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($viewData['items'] as $item)
                <tr>
                    <td>{{ $item['fecha_cierre_presentacion'] }}</td>
                    <td>{{ $item['codigo_error'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>
