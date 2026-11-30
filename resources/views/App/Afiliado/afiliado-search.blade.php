<x-app-layout>
    <x-slot name="header">
        <h5>Buscar Afiliado</h5>
    </x-slot>

    <form class="container pb-4 mt-2 text-white border rounded bg-dark" action="{{ route('afiliado.search-result') }}"
        method="GET" onkeydown="if(event.keyCode == 13){searchAfiliado()}; return event.key != 'Enter';">
        <div class="modal-body">
            {{--
            <input id="solo_titular" name="solo_titular" type="checkbox" />
            <label for="solo_titular">Titulares activos sin Adherentes Activos</label><br/>
            --}}
            <label>AP NOMBRE - Nº DOC - CUIL - CUIL TITULAR</label>
            <input placeholder="AP NOMBRE - Nº DOC - CUIL - CUIL TITULAR" name="search" type="text"
                class="form-control mb-2" maxlength="100" />
            <label>Filial</label>
            @if (Auth::user()->role == 'delegacion')
                <input name="filial" class="form-control" value="{{Auth::user()->filial}}" readonly />
            @else
            <select name="filial" class="form-control mb-2" {{ Auth::user()->role == '20' ? 'disabled' : '' }}>
                <option value="">Seleccionar</option>
                @foreach ($viewData['filiales'] as $key => $fr_item)
                    <option value="{{ $fr_item['codigo'] }}"
                        {{ Auth::user()->role == '20' && Auth::user()->filial == $fr_item['codigo'] ? 'selected' : '' }}>
                        {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}
                    </option>
                @endforeach
            </select>
            @endif
            @if (Auth::user()->role == 20)
                <input hidden name="filial" value="{{ Auth::user()->filial }}" />
            @endif
            <label>Provincia</label>
            <select name="provincia" class="form-control mb-2"
                {{ Auth::user()->role == '20' ? 'disabled' : '' }}>
                <option value="">Seleccionar</option>
                @foreach ($viewData['provincias'] as $key => $fr_item)
                    <option value="{{ $fr_item['codigo'] }}">{{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}
                    </option>
                @endforeach
            </select>
            <label>Grupo</label>
            <select name="grupo" class="form-control">
                <option value="">Seleccionar</option>
                @foreach ($viewData['grupos'] as $fr_item)
                    @if (!(Auth::user()->role == '20' && Auth::user()->filial == '02') || in_array($fr_item['codigo'], ['01', 'S']))
                        <option value="{{ $fr_item['codigo'] }}">
                            {{ $fr_item['codigo'] . ' - ' . $fr_item['descripcion'] }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary float-right" type="submit" onclick="searchAfiliado()">Buscar</button>
        <div style="clear: both"></div>
    </form>
</x-app-layout>
