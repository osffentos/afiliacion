<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ver Entidades') }}
        </h2>
    </x-slot>
        
    <div class="container mt-4">
        
        <a class="btn btn-success float-right mb-2" href="{{ route('manage-entidad.create') }}">Nueva Entidad</a>
        <div style="clear: both;"></div>

        <table class="table mb-3">
            <thead class="thead-dark">
                <tr>
                    <th>Nro. Exp.</th>
                    <th>Cuit</th>
                    <th>Nombre</th>
                    <th>Direccion</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                <tr>
                    <td>{{$item->numero_expediente}}</td>
                    <td>{{$item->cuit}}</td>
                    <td>{{$item->razon_social_nombre_comercial}}</td>
                    <td>{{$item->direccion}}</td>
                    <td class="text-center">
                        <a class="btn btn-warning" href="{{ route('manage-entidad.edit', $item->id) }}">Modificar</a>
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