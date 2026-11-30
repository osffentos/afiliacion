{{-- resources/views/App/cuit/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h5 class="mb-0">
            {{ 'Nuevo CUIT' }}
        </h5>
    </x-slot>

    <div class="container mt-4">
        
        <form method="GET" action="{{ route('cuit.create') }}">

            <div class="card">
                <div class="card-body">

                    {{-- CUIT --}}
                    <div class="form-group">
                        <label for="cuit">CUIT</label>
                        <input type="text"
                               name="cuit"
                               id="cuit"
                               class="form-control"
                               required>
                    </div>

                </div>

                <div class="card-footer text-right">
                    <a href="{{ route('cuit.index') }}" class="btn btn-secondary">
                        Volver
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Siguiente
                    </button>
                </div>
            </div>

        </form>

    </div>
</x-app-layout>