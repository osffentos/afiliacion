<x-app-layout>
    <x-slot name="header">
        <h5 class="mb-0">Planes de Salud</h5>
    </x-slot>

    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('cuit.index') }}" class="btn btn-secondary mr-2">
                Volver
            </a>
            <a href="{{ route('plan-superador.create') }}" class="btn btn-primary">
                Nuevo Plan
            </a>
        </div>

        @if (session('messageBag'))
            @foreach (session('messageBag')->get('success', []) as $msg)
                <div class="alert alert-success">{{ $msg }}</div>
            @endforeach
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descripción</th>
                    <th width="120">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($planes as $plan)
                    <tr>
                        <td>{{ $plan->id }}</td>
                        <td>{{ $plan->descripcion }}</td>
                        <td>
                            <a href="{{ route('plan-superador.create', $plan->id) }}" class="btn btn-sm btn-warning">
                                Editar
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No hay registros</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</x-app-layout>
