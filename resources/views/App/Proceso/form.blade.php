<x-app-layout>
    <x-slot name="header">
        <h2>Proceso - Nuevo</h2>
    </x-slot>

    <div class="container mt-4 bg-white mt-3 py-3">

        <h3 class="text-center">Afiliado<br /><u>{{ $viewData['afiliado']['cuil'] }} -
                {{ $viewData['afiliado']['apellido_nombre'] }}</u></h3>
        <form method="POST" action="{{ route('proceso.update-store') }}">
            @csrf
            @if (isset($viewData['item']))
                <input type="hidden" name="id_item" value="{{ $viewData['item']['id'] }}">
            @endif

            <input hidden name="id_afiliado" value="{{ $viewData['afiliado']['id'] }}" />

            <div class="form-group">
                <label for="origen">Origen</label>
                <select class="form-control" id="origen" name="origen"
                    value="{{ old('origen', $viewData['item']['origen'] ?? '') }}">
                    @foreach ($viewData['proceso_origen'] as $item)
                        <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>

            @if ($viewData['item'] )
                <div class="form-group">
                    <label for="observacion">Observaciónes</label>
                    <?php
                        //$observaciones = json_decode($viewData['item']['observacion']);
                        //dd($observaciones);
                    ?>
                    <textarea readonly class="form-control" id="observacion" name="observacion" rows="5"><?php $observaciones = json_decode($viewData['item']['observacion']); ?>@foreach ($observaciones as $observacion)[{{ $observacion->fecha }}] {{$observacion->texto}} &#013;@endforeach</textarea>
                </div>
            @endif

            <div class="form-group">
                <label for="observacion">Nueva Observación</label>
                <textarea class="form-control" id="observacion" name="observacion" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-warning float-right">
                Guardar
            </button>

            <button type="submit" class="btn btn-danger float-right mr-3">
                Finalizar Proceso
            </button>

            <div class="custom-control custom-switch float-right mr-3">
                <input type="checkbox" class="custom-control-input" id="customSwitchSeguimiento" name="seguimiento" {{$viewData['item'] && $viewData['item']['seguimiento'] ? 'checked' : '' }}>
                <label class="custom-control-label" for="customSwitchSeguimiento">Con Seguimiento</label>
            </div>
            <div style="clear: both;"></div>
        </form>
    </div>
</x-app-layout>
