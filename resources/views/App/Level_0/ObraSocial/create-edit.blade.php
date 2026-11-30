<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ ($viewData['action'] == 'edit' ? 'Editar' : 'Crear') . ' Obra Social' }}
        </h2>
    </x-slot>
        
    <div class="d-flex justify-content-center mt-4">
        
        <?php if (!isset($viewData['item'])) $viewData['item'] = false; ?>

        <form class="max-w-md w-100 mb-3" id="formRegister" method="POST" action="{{ $viewData['item'] ? route('manage-obra-social.update', $viewData['item']->id) : route('manage-obra-social.store') }}">
            @csrf
            @if($viewData['item'])
                @method('PUT')
            @endif
            
            <div>
                <label for="codigo">Codigo</label>
                <input id="codigo" maxlength="10" class="block mt-1 w-full form-control" type="text" name="codigo" value="{{$viewData['item'] ? $viewData['item']['codigo'] : old('codigo')}}" required autofocus />
            </div>

            <div class="mt-4">
                <label for="descripcion">Descripcion</label>
                <input id="descripcion" maxlength="100" class="block mt-1 w-full form-control" type="text" name="descripcion" value="{{ $viewData['item'] ? $viewData['item']['descripcion'] : old('descripcion') }}" required />
            </div>

            <div class="mt-4">
                <label for="domicilio">Domicilio</label>
                <input id="domicilio" maxlength="100" class="block mt-1 w-full form-control" type="text" name="domicilio" value="{{ $viewData['item'] ? $viewData['item']['domicilio'] : old('domicilio') }}" />
            </div>

            <div class="mt-4">
                <label for="localidad">Localidad</label>
                <input id="localidad" maxlength="100" class="block mt-1 w-full form-control" type="text" name="localidad" value="{{ $viewData['item'] ? $viewData['item']['localidad'] : old('localidad') }}" />
            </div>

            <div class="mt-4">
                <label for="telefono">Telefono</label>
                <input id="telefono" maxlength="100" class="block mt-1 w-full form-control" type="text" name="telefono" value="{{ $viewData['item'] ? $viewData['item']['telefono'] : old('telefono') }}" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <button class="btn btn-success" type="submit">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</x-app-layout>