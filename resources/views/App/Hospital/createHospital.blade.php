<x-app-layout>
    <?php
    //dd($viewData['contactos']);
    ?>
    <style>
        td {
            padding: 0 !important;
            white-space: nowrap;
        }
    </style>
    <x-slot name="header">
        <h2>
            @if ($viewData['item'])
                Actualizar Prestador de Salud <u style="font-weight: bold;">{{ $viewData['item']['nombre_hospital'] }}</u> <br/>
                asociado de <u style="font-weight: bold;">{{$viewData['institucion']['razon_social']}}</u>
            @else
                Nuevo Prestador de Salud
            @endif
        </h2>
    </x-slot>

    <div class="shadow-sm bg-white border p-4">

        <form class="container" method="POST" action="{{ route('hospital.store-update') }}">
            @csrf
            @if ($viewData['item'])
                <input hidden name="id" value="{{ $viewData['item']['id'] }}" />
            @endif

            <div class="row">
                <div class="col-12">
                    <label>Nombre Prestador de Salud</label>
                    <input type="text" class="form-control" name="nombre_hospital"
                        value="{{ $viewData['item'] ? $viewData['item']['nombre_hospital'] : '' }}" />
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12 col-md-6">
                    <label>Provincia</label>
                    <select class="form-control" name="provincia_codigo" onchange="selectProvinciaChange(this.value)">
                        <option hidden value="">Seleccionar Provincia</option>
                        @foreach ($viewData['provincias'] as $provincia)
                            <option value="{{ $provincia['codigo'] }}"
                                {{ $viewData['item']['provincia_codigo'] == $provincia['codigo'] ? 'selected=true' : '' }}>
                                {{ $provincia['descripcion'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label>Localidad</label>
                    <input id="inputLocalidad" class="form-control"
                        list="datalistLocalidades"
                        onchange="datalistLocalidadChange(this.value)"
                        placeholder="{{ $viewData['item'] ? $viewData['item']['localidad'] : '' }}">
                    <datalist id="datalistLocalidades">
                    </datalist>

                    <input hidden id="id_localidad" name="id_localidad"
                        value="{{ $viewData['item'] ? $viewData['item']['id_localidad'] : '' }}" />

                </div>
            </div>

            <div class="row mt-2">
                <div class="col-12 col-md-4">
                    <label>Nombre del Contacto</label>
                    <input class="form-control" name="contacto_nombre"
                        value="{{ $viewData['item'] ? $viewData['item']['contacto_nombre'] : '' }}" />
                </div>
                <div class="col-12 col-md-4">
                    <label>Email</label>
                    <input class="form-control" name="email"
                        value="{{ $viewData['item'] ? $viewData['item']['email'] : '' }}" />
                </div>
                <div class="col-12 col-md-4">
                    <label>Whatsapp</label>
                    <input class="form-control" name="whatsapp"
                        value="{{ $viewData['item'] ? $viewData['item']['whatsapp'] : '' }}" />
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12">
                    <button type="submit" class="btn btn-success float-right"
                        type="button">{{ $viewData['item'] ? 'Actualizar' : 'Crear Nuevo' }}</button>
                    <div style="clear:both;"></div>
                </div>
            </div>
        </form>

    </div>
    <script type="text/javascript">
        let provincias = @json($viewData['provincias']);
        let localidades = @json($viewData['localidades']);
        let item = @json($viewData['item'])

        if (item) {
            selectProvinciaChange(item.provincia_codigo);
        }

        function selectProvinciaChange(provinciaCodigo, key = '') {
            $('#datalistLocalidades' + key).empty();

            let localidadesProvincia = localidades.filter(item => item.provincia_codigo == provinciaCodigo);

            localidadesProvincia.forEach(localidad => {
                $('#datalistLocalidades' + key).append(`<option data-value="` + localidad.id + `" value="` +
                    localidad
                    .localidad +
                    `"></option>`);
            });
        }

        function datalistLocalidadChange(value, key = '') {
            var shownVal = document.getElementById("inputLocalidad" + key).value;
            var value2send = document.querySelector("#datalistLocalidades" + key + " option[value='" + shownVal + "']")
                .dataset.value;
            eval('var data=' + value2send);
            $("#id_localidad" + key).val(value2send);
        }


    </script>
</x-app-layout>
