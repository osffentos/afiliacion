<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ ($viewData['action'] == 'edit' ? 'Editar' : 'Crear') . ' Sub Grupo' }}
        </h2>
    </x-slot>
        
    <div class="d-flex justify-content-center mt-4">
        
        <?php if (!isset($viewData['item'])) $viewData['item'] = false; ?>

        <form class="max-w-md w-100 mb-3" id="formRegister" method="POST" action="{{ $viewData['item'] ? route('manage-sub-grupo.update', $viewData['item']->id) : route('manage-sub-grupo.store') }}">
            @csrf
            @if($viewData['item'])
                @method('PUT')
            @endif
            
            <div>
                <label for="codigo">Codigo</label>
                <input id="codigo" maxlength="4" class="block mt-1 w-full form-control" type="text" name="codigo" value="{{$viewData['item'] ? $viewData['item']['codigo'] : old('codigo')}}" required autofocus />
            </div>

            <div class="mt-4">
                <label for="descripcion">Descripcion</label>
                <input id="descripcion" maxlength="100" class="block mt-1 w-full form-control" type="text" name="descripcion" value="{{ $viewData['item'] ? $viewData['item']['descripcion'] : old('descripcion') }}" required />
            </div>

            <div class="mt-4">
                <x-jet-label for="grupo_code" value="{{ __('Grupo') }}" />
                <select name="grupo_code" class="form-control form-control" required>
                    <option value="" hidden>Seleccionar</option>
                    @foreach ($viewData['grupos'] as $key => $item)
                        <option value="{{$item['codigo']}}" 
                            {{  (
                                ($viewData['item'] && $viewData['item']->grupo_code == $item['codigo']) 
                                || (old('grupo_code') == $item['codigo']) 
                                || (isset($viewData['codigo_grupo']) && $viewData['codigo_grupo'] == $item['codigo'])
                                ) 
                                ? 'selected=true' 
                                : ''}} >{{$item['codigo'] . ' - ' . $item['descripcion']}}</option>
                    @endforeach
                </select>
            </div>

            <!--
            <div class="mt-4">
                <label for="porcentaje">Porcentaje</label>
                <input id="porcentaje" step=".01" class="block mt-1 w-full form-control" type="number" name="porcentaje" value="{{ $viewData['item'] ? $viewData['item']['porcentaje'] : old('porcentaje') }}" placeholder="0.00"/>
            </div>
            -->

            <div class="flex items-center justify-end mt-4">
                <button class="btn btn-success" type="submit">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</x-app-layout>