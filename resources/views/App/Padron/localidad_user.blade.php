{{-- resources/views/App/Padron/localidad_user.blade.php --}}

<x-app-layout>

    <x-slot name="header">
        <h2 class="font-weight-bold">
            Delegaciones y Localidades
        </h2>
    </x-slot>

    <div class="container-fluid py-4">

        {{-- SUCCESS --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach

                </ul>
            </div>
        @endif

        {{-- FORMULARIO --}}
        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">
                <strong>
                    Asignar Localidad a Delegación
                </strong>
            </div>

            <div class="card-body">
                <form action="{{ route('delegacion.localidad.asignar') }}" method="POST">
                    @csrf
                    <div class="row">
                        {{-- PROVINCIA --}}
                        <div class="col-12 col-md-4 mb-3">
                            <label class="font-weight-bold">
                                Provincia
                            </label>
                            <select id="provinciaSelect" class="form-control">
                                <option value="">
                                    Seleccionar provincia
                                </option>
                                @foreach ($viewData['codigoPostal'] as $provincia => $localidades)
                                    <option value="{{ $provincia }}">
                                        {{ $provincia }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        {{-- LOCALIDAD --}}
                        <div class="col-12 col-md-4 mb-3">
                            <label class="font-weight-bold">
                                Localidad
                            </label>
                            <select name="idLocalidad" id="localidadSelect" class="form-control" required>
                                <option value="">
                                    Seleccionar localidad
                                </option>
                            </select>
                        </div>

                        {{-- DELEGACION --}}
                        <div class="col-12 col-md-4 mb-3">
                            <label class="font-weight-bold">
                                Delegación
                            </label>
                            <select name="idFilial" class="form-control">
                                <option value="">
                                    Sin delegación
                                </option>
                                @foreach ($viewData['delegaciones'] as $delegacion)
                                    <option value="{{ $delegacion->id }}">
                                        {{ $delegacion->descripcion }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary">
                            Guardar Asignación
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABLA --}}
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-white">
                <strong>
                    Localidades Asignadas
                </strong>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Provincia</th>
                                <th>Localidad</th>
                                <th>Delegación</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $hayDatos = false;
                            @endphp
                            @foreach ($viewData['codigoPostal'] as $provincia => $localidades)
                                @foreach ($localidades as $localidad)
                                    @if ($localidad->id_filial)
                                        @php
                                            $hayDatos = true;
                                        @endphp
                                        <tr>
                                            <td>{{ $provincia }}</td>
                                            <td>{{ $localidad->localidad }}</td>
                                            <td>{{ $localidad->filial_descripcion }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            @endforeach

                            @if (!$hayDatos)
                                <tr>
                                    <td colspan="3" class="text-center">
                                        No hay localidades asignadas
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        const codigoPostal = @json($viewData['codigoPostal']);
        const provinciaSelect = document.getElementById(
            'provinciaSelect'
        );
        const localidadSelect = document.getElementById(
            'localidadSelect'
        );
        provinciaSelect.addEventListener(
            'change',
            function() {
                const provincia = this.value;

                localidadSelect.innerHTML = `
                    <option value="">
                        Seleccionar localidad
                    </option>`;

                if (
                    !provincia ||
                    !codigoPostal[provincia]
                ) {
                    return;
                }

                codigoPostal[provincia].forEach(
                    localidad => {

                        const option = document.createElement(
                            'option'
                        );

                        option.value = localidad.id;

                        let texto = localidad.localidad;

                        if (localidad.filial_descripcion) {
                            texto += ' - (' + localidad.filial_descripcion + ')';
                        }

                        option.textContent = texto;

                        localidadSelect.appendChild(
                            option
                        );

                    }
                );

            }
        );
    </script>

</x-app-layout>
