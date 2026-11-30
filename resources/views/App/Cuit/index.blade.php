<x-app-layout>
    <x-slot name="header">
        <h5 class="mb-0">Listado de CUITs con PLANES</h5>
    </x-slot>

    <div class="container mt-4">

        {{-- Encabezado --}}
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('plan-superador.index') }}" class="btn btn-success mr-2">
                Planes
            </a>
            <a href="{{ route('cuit.create-search') }}" class="btn btn-primary">
                Nuevo CUIT
            </a>
        </div>

        {{-- Tabla --}}
        @if (!empty($viewData['cuits']) && count($viewData['cuits']))
            <div class="table-responsive bg-white shadow-sm rounded">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>CUIT</th>
                            <th>Razón Social</th>
                            <th>Plan</th>
                            <th>Inicio</th>
                            <th>Baja</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($viewData['cuits'] as $cuit)
                            <tr>
                                <td>{{ $cuit->id }}</td>
                                <td>{{ $cuit->cuit }}</td>
                                <td>{{ $cuit->razon_social }}</td>
                                <td>{{ $cuit->plan_descripcion }}</td>
                                <td>{{ $cuit->fecha_inicio }}</td>
                                <td>{{ $cuit->fecha_baja ?? '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('cuit.create') . '?idCuit=' . $cuit->id }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Editar
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Paginación --}}
            <div class="mt-3">
                {{ $viewData['cuits']->links() }}
            </div>
        @else
            <div class="alert alert-secondary text-center">
                No hay CUITs registrados.
            </div>
        @endif

    </div>
</x-app-layout>
