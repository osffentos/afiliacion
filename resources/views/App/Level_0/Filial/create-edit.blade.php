<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ ($viewData['action'] == 'edit' ? 'Editar' : 'Crear') . ' Filial' }}
        </h2>
    </x-slot>

    <div class="d-flex justify-content-center mt-4">

        <?php if (!isset($viewData['item'])) {
            $viewData['item'] = false;
        } ?>

        <form class="max-w-md w-100 mb-3" id="formRegister" method="POST"
            action="{{ $viewData['item'] ? route('manage-filial.update', $viewData['item']->id) : route('manage-filial.store') }}">
            @csrf
            @if ($viewData['item'])
                @method('PUT')
            @endif

            <div>
                <label for="codigo">Codigo</label>
                <input id="codigo" maxlength="4" class="block mt-1 w-full form-control" type="text" name="codigo"
                    value="{{ $viewData['item'] ? $viewData['item']['codigo'] : old('codigo') }}" required autofocus />
            </div>

            <div class="mt-4">
                <label for="descripcion">Descripcion</label>
                <input id="descripcion" maxlength="100" class="block mt-1 w-full form-control" type="text"
                    name="descripcion"
                    value="{{ $viewData['item'] ? $viewData['item']['descripcion'] : old('descripcion') }}" required />
            </div>

            <div class="mt-4">
                <label for="calle">Calle</label>
                <input id="calle" maxlength="100" class="block mt-1 w-full form-control" type="text"
                    name="calle" value="{{ $viewData['item'] ? $viewData['item']['calle'] : old('calle') }}" />
            </div>

            <div class="mt-4">
                <label for="numero">Numero</label>
                <input id="numero" maxlength="10" class="block mt-1 w-full form-control" type="text"
                    name="numero" value="{{ $viewData['item'] ? $viewData['item']['numero'] : old('numero') }}" />
            </div>

            <div class="mt-4">
                <label for="piso">Piso</label>
                <input id="piso" maxlength="10" class="block mt-1 w-full form-control" type="text"
                    name="piso" value="{{ $viewData['item'] ? $viewData['item']['piso'] : old('piso') }}" />
            </div>

            <div class="mt-4">
                <label for="cod_postal">Codigo Postal</label>
                <input id="cod_postal" maxlength="10" class="block mt-1 w-full form-control" type="text"
                    name="cod_postal"
                    value="{{ $viewData['item'] ? $viewData['item']['cod_postal'] : old('cod_postal') }}" />
            </div>

            <div class="mt-4">
                <label for="telefono">Telefono</label>
                <input id="telefono" maxlength="100" class="block mt-1 w-full form-control" type="text"
                    name="telefono" value="{{ $viewData['item'] ? $viewData['item']['telefono'] : old('telefono') }}" />
            </div>

            <div class="mt-4">
                <label for="localidad">Localidad</label>
                <input id="localidad" maxlength="100" class="block mt-1 w-full form-control" type="text"
                    name="localidad"
                    value="{{ $viewData['item'] ? $viewData['item']['localidad'] : old('localidad') }}" />
            </div>

            <div class="mt-4">
                <x-jet-label for="provincia_code" value="{{ __('Provincia') }}" />
                <select name="provincia_code" class="form-control form-control">
                    <option value="" hidden>Seleccionar</option>
                    @foreach ($viewData['provincias'] as $key => $provincia)
                        <option value="{{ $provincia['codigo'] }}"
                            {{ ($viewData['item'] && $viewData['item']->provincia_code == $provincia['codigo']) || old('provincia') == $provincia['codigo'] ? 'selected=true' : '' }}>
                            {{ $provincia['codigo'] . ' - ' . $provincia['descripcion'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-4">
                <label for="responsable">Responsable</label>
                <input id="responsable" maxlength="100" class="block mt-1 w-full form-control" type="text"
                    name="responsable" value="{{ $viewData['item'] ? $viewData['item']['responsable'] : old('responsable') }}" />
                <!--
                <div class="input-group mb-3">
                    <input disabled id="responsable-name" maxlength="100" class="block w-full form-control"
                        type="text" name="responsable-name"
                        value="{{ $viewData['item'] ? $viewData['item']['responsable'] : old('responsable') }}" />
                    <input id="responsable_id" name="responsable_id" type="number" class="form-control" hidden />
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-primary" data-toggle="modal"
                            data-target="#searchUser">
                            Buscar
                        </button>
                    </div>
                </div>
                -->
            </div>

            <div class="mt-4">
                <label for="sgeneral">S. General</label>
                <input id="sgeneral" maxlength="100" class="block mt-1 w-full form-control" type="text"
                    name="sgeneral"
                    value="{{ $viewData['item'] ? $viewData['item']['sgeneral'] : old('sgeneral') }}" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <button class="btn btn-success" type="submit">
                    Guardar
                </button>
            </div>
        </form>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="searchUser" tabindex="-1" role="dialog" aria-labelledby="searchUserLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchUserLabel">Buscar Usuario</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formSearchUser">

                    <div class="modal-body">
                        <p>Ingrese el nombre:</p>
                        <input id="nombre" name="nombre" type="text" class="form-control" maxlength="100" />
                    </div>
                    <div class="modal-footer">
                        <button id="btn-modal-close" type="button" class="btn btn-secondary"
                            data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="searchUserByEmail()">Buscar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<script type="text/javascript">
    const idResponsable = `<?php if (isset($viewData['item']['responsable'])) {
        echo $viewData['item']['responsable'];
    } ?>`;
    if (idResponsable && false) {
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{ route('manage-user.search') }}",
            type: 'POST',
            data: {
                id: idResponsable
            },
            success: function(response) {
                if (response) {
                    $('#responsable_id').val(response['id']);
                    $('#responsable-name').val(response['name']);
                    $("#btn-modal-close").trigger("click");
                } else {
                    alert("No existe ningun usuario con ese e-mail.");
                }

            }
        })
    }

    const searchUserByEmail = () => {
        const nombre = $('#nombre').val();

        $('#formSearchUser')
            .ajaxSubmit({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('manage-user.search') }}",
                type: 'POST',
                data: {
                    nombre: nombre
                },
                success: function(response) {
                    if (response) {
                        $('#responsable_id').val(response['id']);
                        $('#responsable-name').val(response['name']);
                        $("#btn-modal-close").trigger("click");
                    } else {
                        alert("No existe ningun usuario con ese nombre.");
                    }

                }
            })
    }

    document.getElementById('nombre').addEventListener('keypress', function(e) {
        // Verifica si la tecla presionada es Enter
        if (e.key === 'Enter') {
            e.preventDefault(); // Evita el envío del formulario
        }
    });
    document.getElementById('formRegister').addEventListener('keypress', function(e) {
        // Verifica si la tecla presionada es Enter
        if (e.key === 'Enter') {
            e.preventDefault(); // Evita el envío del formulario
        }
    });
</script>
