<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ver Usuarios') }}
        </h2>
    </x-slot>
        
    <div class="mx-4 mt-4">
        <div class="d-flex justify-content-end mb-4">
            <a class="btn btn-success" href="{{ route('manage-user.create') }}">Nuevo Usuario</a>
        </div>
        <table class="table mb-3">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col">Email</th>
                    <th scope="col">Rol</th>
                    <th scope="col">Telefono</th>
                    <th scope="col">Direccion</th>
                    <th scope="col">Localidad</th>
                    <th scope="col">Provincia</th>
                    <th scope="col">Filial</th>
                    <th scope="col" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['users'] as $item)
                <tr>
                    <td>{{$item->name}}</td>
                    <td>{{$item->email}}</td>
                    <td>{{$viewData['roles'][$item->role]}}</td>
                    <td>{{$item->telefono}}</td>
                    <td>{{$item->direccion}}</td>
                    <td>{{$item->localidad}}</td>
                    <?php
                        $provinciaIndex = array_search($item->provincia_code, array_column($viewData['provincias']->toArray(), 'codigo'));
                    ?>
                    <td>{{ is_numeric($provinciaIndex) ? $viewData['provincias'][$provinciaIndex]['codigo'] . ' - ' . $viewData['provincias'][$provinciaIndex]['descripcion'] : ''}}</td>
                    <td>{{$item->filial}}</td>
                    <td style="width:1px; white-space:nowrap;">
                        <a class="btn btn-warning" href="{{ route('manage-user.edit', $item->id) }}">Modificar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
          </table>
        {{ $viewData['users']->links() }}
    </div>
</x-app-layout>