<x-app-layout>
    <x-slot name="header">
        <h5 class="mb-0">{{ $plan ? 'Editar Plan Superador' : 'Nuevo Plan Superador' }}</h5>
    </x-slot>

    <div class="container mt-4">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('plan-superador.store') }}">
            @csrf

            @if ($plan)
                <input type="hidden" name="id" value="{{ $plan->id }}">
            @endif

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <input type="text" name="descripcion" class="form-control"
                    value="{{ old('descripcion', $plan->descripcion ?? '') }}" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    Guardar
                </button>

                <a href="{{ route('plan-superador.index') }}" class="btn btn-secondary">
                    Volver
                </a>
            </div>
        </form>

    </div>
</x-app-layout>
