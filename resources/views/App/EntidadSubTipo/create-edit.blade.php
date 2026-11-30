<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ ($viewData['action'] == 'edit' ? 'Editar' : 'Crear') . ' Entidad Sub Categoria' }}
        </h2>
    </x-slot>
        
    <div class="border shadow-lg p-3 my-3 mx-auto bg-white rounded" style="width: 500px;">
        
        <?php if (!isset($viewData['item'])) $viewData['item'] = false; ?>

        <form class="" id="formRegister" method="POST" action="{{ $viewData['item'] ? route('manage-entidad-sub-tipo.update', $viewData['item']->id) : route('manage-entidad-sub-tipo.store') }}">
            @csrf
            @if($viewData['item'])
                @method('PUT')
            @endif

            <div class="mt-4">
                <label>Descripcion</label>
                <input maxlength="100" class="block mt-1 w-full form-control" type="text" name="descripcion" value="{{ $viewData['item'] ? $viewData['item']['descripcion'] : '' }}" required />
            </div>

            
            <button class="btn btn-success float-right mt-2" type="submit">
                Guardar
            </button>
            <div style="clear: both;"></div>
            
        </form>
    </div>
</x-app-layout>