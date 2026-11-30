{{-- resources/views/App/cuit/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h5 class="mb-0">
            Asignación de Plan a CUIT Empresa
        </h5>
    </x-slot>

    <div class="container mt-4">


        <form method="POST" action="{{ route('cuit.update-store') }}">
            @csrf

            <div class="card">
                <div class="card-body">

                    <input hidden name="id" value="{{ $viewData['empresa']['id'] }}" />
                    <input hidden name="idCuit" value="{{ $viewData['cuit'] ? $viewData['cuit']['id'] : '' }}" />

                    {{-- CUIT --}}
                    <div class="form-group">
                        <label for="cuit">CUIT</label>
                        <input type="text" name="cuit" id="cuit" class="form-control"
                            value="{{ $viewData['cuit'] ? $viewData['cuit']['cuit'] : $viewData['empresa']['cuit'] }}"
                            readonly>
                    </div>

                    {{-- Razón Social --}}
                    <div class="form-group">
                        <label for="razon_social">Razón Social</label>
                        <input type="text" name="razon_social" id="razon_social" class="form-control"
                            value="{{ $viewData['cuit'] ? $viewData['cuit']['razon_social'] : $viewData['empresa']['denominacion'] }}">
                    </div>

                    <div class="d-flex justify-content-around">

                        {{-- Plan Superador --}}
                        <div class="form-group">
                            <label for="id_plan_superador">Plan</label><br />
                            <select class="form-select" name="id_plan_superador"
                                value="{{ $viewData['cuit'] ? $viewData['cuit']['id_plan_superador'] : '' }}">
                                @foreach ($viewData['plan_superador'] as $planSuperador)
                                    <option value="{{ $planSuperador['id'] }}"
                                        {{ $viewData['cuit'] && $viewData['cuit']['id_plan_superador'] == $planSuperador['id'] ? 'selected=true' : '' }}>
                                        {{ $planSuperador['descripcion'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Fecha inicio --}}
                        <div class="form-group">
                            <label for="fecha_inicio">Fecha de inicio</label>
                            <input type="date" name="fecha_inicio" id="fecha_inicio"
                                class="form-control @error('fecha_inicio') is-invalid @enderror"
                                value="{{ old('fecha_inicio', $viewData['cuit'] ? $viewData['cuit']->fecha_inicio : '') }}"
                                required>
                            @error('fecha_inicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Fecha baja --}}
                        <div class="form-group">
                            <label for="fecha_baja">Fecha de baja</label>
                            <input type="date" name="fecha_baja" id="fecha_baja"
                                class="form-control @error('fecha_baja') is-invalid @enderror"
                                value="{{ old('fecha_baja', $viewData['cuit'] ? $viewData['cuit']->fecha_baja : '') }}">
                            @error('fecha_baja')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Fecha baja --}}
                        <div class="form-group">
                            <label for="fecha_baja">Admite Plan Superador</label><br />
                            <input type="checkbox" name="plan_superador"
                                {{ $viewData['cuit'] && $viewData['cuit']['plan_superador'] ? 'checked=true' : '' }} />
                        </div>
                    </div>

                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong><i class="fas fa-exclamation-triangle"></i> ¡Atención!</strong>
                        Actualizando este formulario todos los afiliados en el listado y sus adherentes pasarán a tener
                        el plan asignado.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <table class="table">
                        <thead class="thead-dark">
                            <th>CUIL</th>
                            <th>Apellido Nombre</th>
                            <th>Grupo</th>
                            <th>Plan</th>
                        </thead>
                        <tbody>
                            @foreach ($viewData['afiliados'] as $afiliado)
                                <tr>
                                    <td>
                                        <a target="_blank"
                                            href="{{ route('afiliado.show', ['afiliado_id' => $afiliado['id']]) }}">
                                            {{ $afiliado['cuil'] }}
                                        </a>
                                    </td>
                                    <td>{{ $afiliado['apellido_nombre'] }}</td>
                                    <td>{{ $afiliado['grupo_codigo'] }} - {{ $afiliado['grupo_descripcion'] }}</td>
                                    <td>
                                        @if ($afiliado->plan_superador)
                                            {{ $afiliado->plan_superador ? $afiliado->plan_superador['descripcion'] : '' }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>

                <div class="card-footer text-right">
                    <a href="{{ route('cuit.index') }}" class="btn btn-secondary">
                        Volver
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Guardar
                    </button>
                </div>
            </div>

        </form>

    </div>
</x-app-layout>
