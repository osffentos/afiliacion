<x-app-layout>
    <x-slot name="header">
      <h2>
        AFIP - Extracto Diario - Codigos
      </h2>
    </x-slot>
    <div class="shadow p-3 my-3 bg-white rounded">
        <table class="table">
            <thead class="thead-dark">
                <th>Codigo</th>
                <th>Descripcion</th>
                <th></th>
            </thead>
            <tbody>
                <tr>
                    <form method="POST" action="{{route('afip.extracto-diario.update')}}">
                        @csrf
                        <td><input class="form-control" name="codigo" required/></td>
                        <td><input class="form-control" name="descripcion" required/></td>
                        <td class="text-center">
                            <button class="btn btn-success" type="submit">Crear Nuevo</button>
                        </td>
                    </form>
                </tr>
                @foreach ($viewData['codigo'] as $item)
                    <tr>
                        <form method="POST" action="{{route('afip.extracto-diario.update')}}">
                            @csrf
                            <input hidden name="id" value="{{$item['id']}}" />
                            <td><input class="form-control" value="{{$item['codigo']}}" name="codigo" required/></td>
                            <td><input class="form-control" value="{{$item['descripcion']}}" name="descripcion" required/></td>
                            <td class="text-center">
                                <button class="btn btn-success mx-2" name="submit" value="modificar" type="submit">Modificar</button>
                                <button class="btn btn-danger mx-2" name="submit" value="eliminar" type="submit" onclick="return confirm('¿Seguro que desea elminar el codigo?')">Eliminar</button>
                            </td>
                        </form>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
