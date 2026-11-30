<x-app-layout>
    <x-slot name="header">
        <h5 class="mb-0">
            Editar Plan de Afiliado
        </h5>
    </x-slot>

    <div class="container mt-4">

        <form method="POST" enctype="multipart/form-data"
            action="{{ route('plan-superador.afiliado-store-plan') }}">
            @csrf

            <div class="card">
                <div class="card-body">

                    @if ($viewData['afiliadoPlan'])
                        <input name="id" value="{{ $viewData['afiliadoPlan']['id'] }}" />
                    @endif

                    {{-- Afiliado --}}
                    <div class="form-group mb-3">
                        <label>Afiliado</label>
                        <input type="hidden" name="id_afiliado" value="{{ $viewData['afiliado']->id }}">

                        <input type="text" class="form-control"
                            value="{{ $viewData['afiliado']['cuil'] }} - {{ $viewData['afiliado']['apellido_nombre'] }}"
                            readonly>
                    </div>

                    {{-- Plan --}}
                    <div class="form-group mb-3">
                        <label>Plan Superador</label>
                        <select name="id_plan_superador" class="form-control" required>
                            <option hidden value="">Seleccione...</option>
                            @foreach ($viewData['planes'] as $p)
                                <option value="{{ $p->id }}" {{ $viewData['afiliadoPlan'] && $viewData['afiliadoPlan']['id_plan_superador'] == $p['id'] ? 'selected=true' : '' }}>
                                    {{ $p->descripcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Fecha inicio --}}
                    <div class="form-group mb-3">
                        <label>Fecha inicio</label>
                        <input type="date" name="fecha_inicio" class="form-control" required value="{{ $viewData['afiliadoPlan'] ? $viewData['afiliadoPlan']['fecha_inicio'] : '' }}">
                    </div>

                    {{-- Fecha fin --}}
                    <div class="form-group mb-3">
                        <label>Fecha fin</label>
                        <input type="date" name="fecha_fin" class="form-control" value="{{ $viewData['afiliadoPlan'] ? $viewData['afiliadoPlan']['fecha_final'] : '' }}">
                    </div>

                    {{-- Archivo path --}}
                    <div class="form-group mb-3">
                        <label>Carta Compromiso</label>
                        <input type="file" name="path" class="form-control" accept=".pdf,.jpg,.png">
                    </div>

                    @if ($viewData['afiliadoPlan'])
                        <a href="{{route('open-file.index-2') . '?path='. $viewData['afiliadoPlan']['path']}}">
                            Ver Archivo
                        </a>
                    @endif

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">
                        Actualizar
                    </button>
                </div>
            </div>

        </form>
    </div>
</x-app-layout>
