<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ver Entidad Sub-Categorias') }}
        </h2>
    </x-slot>
        
    <div class="container mt-4">
        
        <a class="btn btn-success float-right mb-2" href="{{ route('manage-entidad-sub-tipo.create') }}">Nueva entidad-sub Categoria</a>
        <div style="clear: both;"></div>

        <table class="table mb-3">
            <thead class="thead-dark">
                <tr>
                    <th>Descripcion</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                <tr>
                    <td>{{$item->descripcion}}</td>
                    <td class="text-center">
                        <a class="btn btn-warning" href="{{ route('manage-entidad-sub-tipo.edit', $item->id) }}">Modificar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mb-3">
            {{ $viewData['items']->links() }}
        </div>
    </div>
</x-app-layout>