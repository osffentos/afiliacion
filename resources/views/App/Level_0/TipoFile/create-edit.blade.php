<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ ($viewData['action'] == 'edit' ? 'Editar' : 'Crear') . ' Tipo de Archivo' }}
        </h2>
    </x-slot>
        
    <div class="d-flex justify-content-center mt-4">
        
        <?php if (!isset($viewData['item'])) $viewData['item'] = false; ?>

        <form class="max-w-md w-100 mb-3" id="formRegister" method="POST" action="{{ $viewData['item'] ? route('manage-tipo-file.update', $viewData['item']->id) : route('manage-tipo-file.store') }}">
            @csrf
            @if($viewData['item'])
                @method('PUT')
            @endif

            <div class="mt-4">
                <label for="descripcion">Descripcion</label>
                <input id="descripcion" maxlength="100" class="block mt-1 w-full form-control" type="text" name="descripcion" value="{{ $viewData['item'] ? $viewData['item']['descripcion'] : old('descripcion') }}" required />
            </div>

            <div class="mt-4">
                <label for="descripcion">Formulario</label>
                <select class="form-control" name="formulario" required>
                    <option value=""></option>
                    <option value="alta" {{$viewData['item'] && $viewData['item']['formulario'] == 'alta' ? "selected='true'" : ''}}>Alta</option>
                    <option value="reintegro" {{$viewData['item']['formulario'] == 'reintegro' ? "selected='true'" : ''}}}}>Reintegro</option>
                </select>
            </div>

            <div class="mt-4">
                <label for="descripcion">Requerido</label>
                <input type="checkbox" class="form-control" name="required" {{$viewData['item'] && $viewData['item']['required'] ? "checked='true'" : ''}}/>
            </div>

            <div class="flex items-center justify-end mt-4">
                <button class="btn btn-success" type="submit">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</x-app-layout>