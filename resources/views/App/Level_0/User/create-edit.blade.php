<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ ($viewData['action'] == 'edit' ? 'Editar' : 'Crear') . ' Usuario' }}
        </h2>
    </x-slot>
        
    <div class="d-flex justify-content-center mt-4">
        
        <?php if (!isset($viewData['item'])) $viewData['item'] = false; ?>

        <form class="max-w-md w-100 mb-4" id="formRegister" method="POST" action="{{ $viewData['item'] ? route('manage-user.update', $viewData['item']->id) : route('manage-user.store') }}">
            @csrf
            @if($viewData['item'])
                @method('PUT')
            @endif
            
            <div>
                <label for="name">Nombre</label>
                <input id="name" class="block mt-1 w-full form-control" type="text" name="name" value="{{$viewData['item'] ? $viewData['item']['name'] : old('name')}}" required autofocus />
            </div>

            <div class="mt-4">
                <label for="email">E-Mail</label>
                <input id="text" class="block mt-1 w-full form-control" type="text" name="email" value="{{ $viewData['item'] ? $viewData['item']['email'] : old('email') }}" required />
            </div>

            <div class="mt-4">
                <x-jet-label for="role" value="{{ __('Rol') }}" />
                <select name="role" class="form-control form-control" required>
                    @foreach ($viewData['roles'] as $key => $role)
                        @if ($key != 999)
                        <option value="{{$key}}" {{ (($viewData['item'] && $viewData['item']->role == $key) || (old('role') == $key) || ( !$viewData['item'] && !old('role') && $key == 20 ) ) ? 'selected=true' : ''}} >{{$role}}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div class="mt-4">
                <label for="telefono">Telefono</label>
                <input maxlength="100" id="telefono" class="block mt-1 w-full form-control" type="text" name="telefono" value="{{ $viewData['item'] ? $viewData['item']['telefono'] : old('telefono') }}" />
            </div>

            <div class="mt-4">
                <label for="direccion">Direccion</label>
                <input maxlength="100" id="direccion" class="block mt-1 w-full form-control" type="text" name="direccion" value="{{ $viewData['item'] ? $viewData['item']['direccion'] : old('direccion') }}" />
            </div>

            <div class="mt-4">
                <label for="direccion">Localidad</label>
                <input maxlength="100" id="localidad" class="block mt-1 w-full form-control" type="text" name="localidad" value="{{ $viewData['item'] ? $viewData['item']['localidad'] : old('localidad') }}" />
            </div>

            <div class="mt-4">
                <x-jet-label for="provincia_code" value="{{ __('Provincia') }}" />
                <select name="provincia_code" class="form-control form-control" >
                    <option value="" hidden>Seleccionar</option>
                    @foreach ($viewData['provincias'] as $key => $provincia)
                        <option value="{{$provincia['codigo']}}" {{ (($viewData['item'] && $viewData['item']->provincia_code == $provincia['codigo']) || (old('provincia') == $provincia['codigo']) ) ? 'selected=true' : ''}} >{{$provincia['codigo'] . ' - ' . $provincia['descripcion']}}</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-4">
                <x-jet-label for="filial" value="{{ __('Filial') }}" />
                <select name="filial" class="form-control form-control" required>
                    <option value="" hidden>Seleccionar</option>
                    @foreach ($viewData['filiales'] as $key => $filial)
                        <option value="{{$filial['codigo']}}" {{ ( ($viewData['item'] && $viewData['item']->filial == $filial['codigo']) || (old('filial') == $filial['codigo']) ) ? 'selected=true' : ''}} >{{$filial['codigo'] . ' - ' . $filial['descripcion']}}</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-4">
                <x-jet-label for="password" value="{{ __('Contraseña') }}" />
                <input id="password" class="block mt-1 w-full form-control" type="password" name="password" {{ !$viewData['item'] ? 'required=true' : '' }} autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-jet-label for="password_confirmation" value="{{ __('Confirmar Contraseña') }}" />
                <input id="password_confirmation" class="block mt-1 w-full form-control" type="password" name="password_confirmation" {{ !$viewData['item'] ? 'required=true' : '' }} autocomplete="new-password" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <!-- 
                <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>
                -->
                <button class="btn btn-success" type="button" class="ml-4" onclick="beforeSubmit()">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

<script type="text/javascript">
    beforeSubmit = function() {
        if ($("#password").val() !== $("#password_confirmation").val()) {
            alert('Las contraseñas no coinciden.')
        } else {
            if ($('#formRegister').validate()) {
                $("#formRegister").submit();
            };
            
        }
        
    }
</script>
