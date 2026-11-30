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
    <x-slot name="header" class="{{ $viewData['createHospital'] ? 'd-none' : '' }}">
        @if ($viewData['institucion'])
            <h4 class="text-center">Emisor Facturacion<br /><u
                    style="font-weight: bold;">{{ $viewData['institucion']['razon_social'] }}</u></h4>
        @else
            <h4 class="text-center"><u>Nuevo Emisor Facturacion</u></h4>
        @endif
    </x-slot>

    <div class="shadow-sm border p-4 p-2 bg-white mx-2 mt-4 {{ $viewData['createHospital'] ? 'd-none' : '' }}">
        <h4><u>Datos Principales de Emisor de Factura</u></h4>
        <form method="POST" action="{{ route('institucion.store-update') }}">
            @csrf
            @if ($viewData['institucion'])
                <input hidden value="{{ $viewData['institucion']['id'] }}" name="id" />
            @endif

            <div class="row mt-2">
                <div class="col-12 col-md-4">
                    <label>CUIT</label>
                    <input required class="form-control" maxlength="11" minlength="11" name="cuit" type="text"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                        value="{{ $viewData['institucion'] ? $viewData['institucion']['cuit'] : '' }}" />
                </div>
                <div class="col-12 col-md-8">
                    <label>Razon Social</label>
                    <input required id="emisorRazonSocial" class="form-control" name="razon_social" type="text"
                        value="{{ $viewData['institucion'] ? $viewData['institucion']['razon_social'] : '' }}"
                        onchange="setTitlePrestador()" />
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12 col-md-4">
                    <label>Provincia</label>
                    <select class="form-control" name="provincia_codigo" onchange="selectProvinciaChange(this.value)">
                        <option hidden value="">Seleccionar Provincia</option>
                        @foreach ($viewData['provincias'] as $item)
                            <option value="{{ $item['codigo'] }}"
                                {{ $viewData['institucion'] && $viewData['institucion']['provincia_codigo'] == $item['codigo'] ? 'selected=true' : '' }}>
                                {{ $item['descripcion'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label>Localidad</label>
                    <input id="inputLocalidad" class="form-control" list="datalistLocalidades"
                        onchange="datalistLocalidadChange(this)"
                        placeholder="{{ $viewData['institucion'] ? $viewData['institucion']['localidad'] : '' }}">
                    <datalist id="datalistLocalidades">
                    </datalist>

                    <input hidden id="id_localidad" name="id_localidad"
                        value="{{ $viewData['institucion'] ? $viewData['institucion']['id_localidad'] : '' }}" />

                    <input hidden name="id_institucion_rubro" value="1" />
                    <!--
                    <select class="form-control" name="id_institucion_rubro">
                        <option hidden value="">Seleccionar Rubro</option>
                        @foreach ($viewData['rubros'] as $item)
<option value="{{ $item['id'] }}">{{ $item['descripcion'] }}</option>
@endforeach
                    </select>
                    -->
                </div>
                <div class="col-12 col-md-4">
                    <label>Email</label>
                    <input class="form-control" name="email"
                        value="{{ $viewData['institucion'] ? $viewData['institucion']['email'] : '' }}" />
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12 col-md-4">
                    <label>Nombre del Contacto</label>
                    <input class="form-control" name="contacto_nombre"
                        value="{{ $viewData['institucion'] ? $viewData['institucion']['contacto_nombre'] : '' }}" />
                </div>
                <div class="col-12 col-md-4">
                    <label>Telefono de Contacto / Whatsapp</label>
                    <input class="form-control" name="whatsapp"
                        value="{{ $viewData['institucion'] ? $viewData['institucion']['whatsapp'] : '' }}" />
                </div>
                @if (Auth::user()->email != 'mesaentrada')
                    <div class="col-12 col-md-4">
                        <label>CBU</label>
                        <input class="form-control" name="cbu"
                            value="{{ $viewData['institucion'] ? $viewData['institucion']['cbu'] : '' }}" />
                    </div>
                    <div class="col-12 col-md-4">
                        <label>Alias</label>
                        <input class="form-control" name="alias"
                            value="{{ $viewData['institucion'] ? $viewData['institucion']['alias'] : '' }}" />
                    </div>
                @endif
                <div class="col-12 col-md-12 pt-2" style="text-align: right;">
                    <button class="btn btn-success" type="submit" style="width: 99px;">
                        {{ $viewData['institucion'] ? 'Actualizar' : 'Registrar' }}
                    </button>
                    <div stlye="clear:both;"></div>
                </div>
            </div>
        </form>
    </div>

    @if ($viewData['institucion'])
        <div class="shadow-sm border mt-4 p-4 bg-white mx-2 mb-4">
            <h4><u id="titlePrestador">Nuevo Prestador</u></h4>
            <form method="POST" action="{{ route('hospital.store-update') }}" id="hospitalForm">
                @csrf

                <input hidden name="institucion_id" value="{{ $viewData['institucion']['id'] }}" />
                <div class="row">
                    <div class="col-12">
                        <label>Nombre del Hospital</label>
                        <input type="text" class="form-control" name="nombre_hospital" />
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12 col-md-6">
                        <label>Provincia</label>
                        <select id="selectProvinciaPrestador" class="form-control" name="provincia_codigo"
                            onchange="selectProvinciaChange(this.value, '_nuevoPrestador')">
                            <option hidden value="">Seleccionar Provincia</option>
                            @foreach ($viewData['provincias'] as $provincia)
                                <option value="{{ $provincia['codigo'] }}"
                                    {{ $viewData['institucion'] && $viewData['institucion']['provincia_codigo'] == $provincia['codigo'] ? 'selected=true' : '' }}>
                                    {{ $provincia['descripcion'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label>Localidad</label>
                        <input id="inputLocalidad_nuevoPrestador" class="form-control"
                            list="datalistLocalidades_nuevoPrestador" placeholder="Buscar Localidad"
                            onchange="datalistLocalidadChange(this,'_nuevoPrestador')">
                        <datalist id="datalistLocalidades_nuevoPrestador">
                        </datalist>

                        <input hidden id="id_localidad_nuevoPrestador" name="id_localidad" />

                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-12 col-md-4">
                        <label>Nombre del Contacto</label>
                        <input class="form-control" name="contacto_nombre" />
                    </div>
                    <div class="col-12 col-md-4">
                        <label>Email</label>
                        <input class="form-control" name="email" />
                    </div>
                    <div class="col-12 col-md-4">
                        <label>Whatsapp</label>
                        <input class="form-control" name="whatsapp" />
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12">
                        <button type="submit" class="btn btn-success float-right" type="button">
                            Registrar
                        </button>
                        <div style="clear:both;"></div>
                    </div>
                </div>
            </form>
        </div>
    @endif

    @if ($viewData['institucion'])
        <div class="shadow-sm border my-4 p-4 bg-white mx-2 {{ $viewData['createHospital'] ? 'd-none' : '' }}">
            <h4><u id="titleListadoPrestador">Prestadores</u></h4>
            <div class="table-responsive mt-2">
                <table class="table">
                    <thead class="thead-dark">
                        <th>Nombre</th>
                        <th>Provincia</th>
                        <th>Localidad</th>
                        <th>Nombre de Contacto</th>
                        <th>Whatsapp</th>
                        <th>Email</th>
                        <th></th>
                    </thead>
                    <tbody>
                        @foreach ($viewData['hospitales'] as $item)
                            <tr>
                                <form method="POST" action="{{ route('institucion.store-update') }}">
                                    <td>
                                        {{ $item['nombre_hospital'] }}
                                    </td>
                                    <td>
                                        {{ $item['provincia'] }}
                                    </td>
                                    <td>
                                        {{ $item['localidad'] }}
                                    </td>
                                    <td>
                                        {{ $item['contacto_nombre'] }}
                                    </td>
                                    <td>
                                        {{ $item['whatsapp'] }}
                                    </td>
                                    <td>
                                        {{ $item['email'] }}
                                    </td>
                                    <td class="text-center">
                                        <a class="btn btn-success"
                                            href="{{ route('hospital.create', ['hospital' => $item['id']]) }}">Editar</a>
                                    </td>
                                </form>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <script type="text/javascript">
        let provincias = @json($viewData['provincias']);
        let localidades = @json($viewData['localidades']);
        let hospitales = @json($viewData['hospitales']);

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

        @if (!$viewData['createHospital'])
            document.addEventListener('DOMContentLoaded', function() {
                var form = document.getElementById('hospitalForm');
                form.addEventListener('keydown', function(event) {
                    if (event.key === 'Enter' && event.target.tagName.toLowerCase() !== 'textarea') {
                        event.preventDefault();
                    }
                });
            });
        @endif

        /*
        function selectInstitucionChange(idInstitucion) {

            $('#divListHospital').removeClass('d-none'),
                $('#listHospital').empty();
            hospitales.forEach((hospital, index) => {
                if (hospital.institucion_id == idInstitucion) {
                    $('#listHospital').append(`<li><b>#</b> ${hospital.nombre_hospital}</li>`);
                }
            });
        }
        */

        function setTitlePrestador() {
            $('#titlePrestador').html('Nuevo prestador asociado de ' + $('#emisorRazonSocial').val());
            $('#titleListadoPrestador').html('Prestadores de ' + $('#emisorRazonSocial').val());
        }

        document.addEventListener('DOMContentLoaded', function() {
            setTitlePrestador();
        });

        document.addEventListener('DOMContentLoaded', function() {
            var select = document.getElementById('selectProvinciaPrestador');
            if (select.value) {
                selectProvinciaChange(select.value, '_nuevoPrestador');
            }
        });
    </script>
</x-app-layout>
