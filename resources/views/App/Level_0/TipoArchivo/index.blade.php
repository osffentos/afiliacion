<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ver Localidades') }}
        </h2>
    </x-slot>
        
    <div class="container mt-4">
        <div class="d-flex justify-content-end mb-4">
            <a class="btn btn-success" href="{{ route('manage-tipo-archivo.create') }}">Nuevo Tipo de Archivo</a>
        </div>
        <table class="table mb-3">
            <thead class="thead-dark">
                <tr>
                    <th scope="col" class="d-none">Codigo</th>
                    <th scope="col">Descripcion</th>
                    <th scope="col" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                <tr>
                    <td class="d-none">{{$item->codigo}}</td>
                    <td>{{$item->descripcion}}</td>
                    <td style="width:1px; white-space:nowrap;">
                        <!-- {{--
                        <form class="d-inline" method="POST" action="{{ route('manage-tipo-archivo.destroy', $item->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Seguro que quiere eliminar el registro con codigo {{ $item->codigo }}?');">Borrar</button>
                        </form>
                        --}} -->
                        <a class="btn btn-warning" href="{{ route('manage-tipo-archivo.edit', $item->id) }}">Modificar</a>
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