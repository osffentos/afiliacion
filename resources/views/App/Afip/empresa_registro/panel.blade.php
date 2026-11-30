<x-app-layout>
    <x-slot name="header">
        <h2>
            AFIP - DDJJ Empresas - Panel
        </h2>
    </x-slot>

    <div class="mx-2 mt-4">

        <form method="GET" class="mb-3">
            <div class="row g-2">
                <div class="col">
                    <input type="text" name="razon_social" class="form-control" placeholder="Razon Social"
                        value="{{ $filters['razon_social'] ?? '' }}">
                </div>
                <div class="col">
                    <input type="text" name="fantasia" class="form-control" placeholder="Fantasia"
                        value="{{ $filters['fantasia'] ?? '' }}">
                </div>
                <div class="col">
                    <input type="text" name="cuit" class="form-control" placeholder="CUIT"
                        value="{{ $filters['cuit'] ?? '' }}">
                </div>
                <div class="col">
                    <input type="text" name="localidad" class="form-control" placeholder="Localidad"
                        value="{{ $filters['localidad'] ?? '' }}">
                </div>
                <div class="col">
                    <input type="text" name="cp" class="form-control" placeholder="CP"
                        value="{{ $filters['cp'] ?? '' }}">
                </div>
                <div class="col">
                    <input type="text" name="id_grupo" class="form-control" placeholder="Grupo"
                        value="{{ $filters['id_grupo'] ?? '' }}">
                </div>

                <div class="col">
                    <select name="organismo_publico" class="form-control">
                        <option value="">Todos</option>
                        <option value="1"
                            {{ isset($filters['organismo_publico']) && $filters['organismo_publico'] == '1' ? 'selected' : '' }}>
                            Sí</option>
                        <option value="0"
                            {{ isset($filters['organismo_publico']) && $filters['organismo_publico'] == '0' ? 'selected' : '' }}>
                            No</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary">Buscar</button>
                </div>
                <div class="col-auto">
                    <a class="btn btn-success" href="{{ route('afip.empresa-ddjj.create') }}">Nuevo</a>
                </div>
                <div class="col-auto">
                    <a class="btn btn-success" href="{{ route('afip.empresa-ddjj.export') }}">Exportar</a>
                </div>
            </div>
        </form>


        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Razon Social</th>
                    <th>Fantasia</th>
                    <th>CUIT</th>
                    <th>Localidad</th>
                    <th>CP</th>
                    <th>Grupo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registros as $reg)
                    <tr>
                        <td>{{ $reg->id }}</td>
                        <td>{{ $reg->razon_social }}</td>
                        <td>{{ $reg->fantasia }}</td>
                        <td>{{ $reg->cuit }}</td>
                        <td>{{ $reg->localidad }}</td>
                        <td>{{ $reg->cp }}</td>
                        <td>{{ $reg->id_grupo }}</td>
                        <td>
                            <a href="{{ route('afip.empresa-ddjj.edit', $reg->id) }}"
                                class="btn btn-sm btn-warning">Editar</a>
                            <a href="{{ route('afip.empresa-ddjj.delete', $reg->id) }}" class="btn btn-sm btn-danger"
                                onclick="return confirm('¿Desea eliminar este registro?');">Eliminar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No se encontraron registros</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div>
            {{ $registros->links() }}
        </div>
    </div>
</x-app-layout>
