<x-app-layout>
    <?php
    //dd($viewData['contactos']);
    function formatToPattern($value)
    {
        // Si el valor ya cumple con el patrón, simplemente lo devuelve
        if (preg_match('/^\d+,\d{2}$/', $value)) {
            return $value;
        }
    
        // Reemplazar punto por coma si es necesario
        $value = str_replace('.', ',', $value);
    
        // Separar la parte entera y decimal
        $parts = explode(',', $value);
        $integer = $parts[0];
        $decimal = isset($parts[1]) ? $parts[1] : '';
    
        // Si no hay parte decimal, agregar '00'
        if ($decimal === '') {
            $decimal = '00';
        } elseif (strlen($decimal) === 1) {
            // Si hay solo un dígito, completar con un 0
            $decimal .= '0';
        }
    
        // Limitar a dos dígitos después de la coma
        $decimal = substr($decimal, 0, 2);
    
        // Devolver el valor formateado con coma
        return $integer . ',' . $decimal;
    }
    
    $grupos = \App\Models\Grupo::get()->toArray();
    
    ?>
    <style>
        .table tbody td {
            padding: 0 !important;

        }

        .table thead th {}

        .dt-buttons {
            float: right;
        }
    </style>
    <x-slot name="header">
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-success float-right" data-toggle="modal"
            data-target="#listadoPrestadoresModal">
            Listado Prestadores
        </button>

        <!-- Modal -->
        <div class="modal fade" id="listadoPrestadoresModal" tabindex="-1" aria-labelledby="listadoPrestadoresModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" style="max-width: 100vw;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="listadoPrestadoresModalLabel">Listado de Prestadores</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table id="tableListadoPrestadores" class="table table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Prestador</th>
                                    <th></th>
                                    <th> CUIT / Razon Social</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($viewData['instituciones'] as $institucion)
                                    @foreach ($institucion['hospitales'] as $hospital)
                                        <tr>
                                            <td>{{ $hospital['nombre_hospital'] }}</td>
                                            <td>
                                                <a class="btn btn-success"
                                                    href="{{ route('hospital.create', ['hospital' => $hospital['id']]) }}">Editar</a>
                                            </td>
                                            <td>{{ $institucion['cuit'] }} - {{ $institucion['razon_social'] }}</td>
                                            <td>
                                                <a class="btn btn-success"
                                                    href="{{ route('hospital.create-institucion', ['editarInstitucion' => $institucion['id']]) }}">Editar</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary d-none">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
        <h2>
            Registro de Documentacion
        </h2>

    </x-slot>
    <div class="shadow p-4 mb-5 bg-white border mt-4">
        <div class="row d-none">
            <div class="col-12 col-md-4">
                <label>Tipo de Documento</label>
                <select class="form-control" name="type_document" disabled>
                    <option selected value="factura-hospital">Factura Hospital</option>
                </select>
            </div>
        </div>
        <div class="d-none">
            <div id="alertWarningFactura" class="alert alert-warning d-none" role="alert">

            </div>
        </div>
        <form id="formFacturaHospital" method="POST" action="{{ route('factura-hospital.store-factura') }}"
            enctype="multipart/form-data" onsubmit="return validarFormulario()">
            @csrf
            <input hidden name="id" value="{{ isset($viewData['factura']) ? $viewData['factura']->id : null }}" />
            <input type="hidden" name="finalizado" id="inputFinalizado" value="false">
            <div class="row mt-2">
                <div class="col-12 col-md-12">
                    <label>Nº Expediente:</label>
                    <input class="form-control" id="numero_expediente" style="width: 250px;" name="numero_expediente" value="{{isset($viewData['factura']) ? $viewData['factura']['numero_expediente'] : ''}}" />
                </div>
                <div class="col-12 col-md-6">
                    <label>CUIT / RAZON SOCIAL:</label>
                    <div id="inputGroupInstitucion" class="input-group">
                        <input id="institucionAnswer" class="form-control" list="institucionAnswers"
                            onchange="onChangeInstitucion(this);" placeholder="Seleccionar Instituacion..."
                            value="{{ $viewData['institucionSeleccionada'] ? $viewData['institucionSeleccionada']['cuit'] . ' - ' . $viewData['institucionSeleccionada']['razon_social'] : '' }}">
                        <datalist id="institucionAnswers">
                            @foreach ($viewData['instituciones'] as $item)
                                <option
                                    data-value="{ id: '{{ $item['id'] }}', cuit: '{{ $item['cuit'] }}', razon_social: '{{ $item['razon_social'] }}' }"
                                    value="{{ $item['cuit'] }} - {{ $item['razon_social'] }}"></option>
                            @endforeach
                        </datalist>
                        <div class="input-group-append">
                            <a href="{{ route('hospital.create-institucion') }}"
                                title="Cargar nueva Razon Social / Institucion" id="btnNewInstitucion"
                                class="btn btn-primary">+ Nuevo</a>
                            <a href="#" title="Cargar nueva Razon Social / Institucion"
                                id="btnNewInstitucionEditar" class="btn btn-success disabled">Editar</a>
                        </div>
                    </div>
                    <input hidden required id="inputInstitucion" name="inputInstitucion" class="form-control"
                        type="text" />
                    <div class="d-flex">
                        <input hidden disabled requried id="inputInstitucionCuit" name="institucion_cuit"
                            class="form-control mx-1" type="text" placeholder="Cuit"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                            style="width: 30%;" />
                        <input hidden disabled required id="inputInstitucionRazonSocial" name="institucion_razon_social"
                            class="form-control mx-1" type="text" placeholder="Razon Social" style="width: 70%;" />
                    </div>
                    <input hidden id="checkNewInstitucion" name="checkNewInstitucion" value="false" />
                </div>
                <div class="col-12 col-md-4">
                    <label>Prestador</label>
                    <div id="inputGroupHospital" class="input-group">
                        <input disabled id="hospitalAnswer" class="form-control" list="hospitalAnswers"
                            onchange="onChangeHospital(this);" placeholder="Seleccionar Prestador...">
                        <datalist id="hospitalAnswers">
                        </datalist>
                        <div class="input-group-append">
                            <a disabled href="#" title="Cargar nuevo Prestador" id="btnNewHospital"
                                class="btn btn-primary d-none" type="button">+ Nuevo</a>
                            <a disabled href="#" title="Cargar nuevo Prestador" id="btnNewHospitalEditar"
                                class="btn btn-success d-none disabled" type="button">Editar</a>
                        </div>
                    </div>
                    <input hidden id="inputHospital" name="inputHospital" class="form-control" type="text"
                        placeholder="Nuevo Hospital" />
                    <input hidden required id="checkNewHospital" name="checkNewHospital" value="false" />
                </div>
                <div class="col-12 col-md-2" style="position: relative;">
                    <button id="btnStateOne" class="btn btn-success" type="button"
                        style="position: absolute; bottom: 0;" onclick="facturaStateOne()">Siguiente</button>
                </div>
                <div class="col-12 col-md-10">
                    <label>Observacion</label>
                    <textarea class="form-control" id="observacion" name="observacion" style="resize: none;" maxlength="255">{{ isset($viewData['factura']) ? $viewData['factura']['observacion'] : '' }}</textarea>
                </div>
            </div>
            <div class="row d-none mt-2" id="rowStateTwo">
                <div class="col-12 col-md-2">
                    <label>Fecha Recepcion</label>
                    <input type="date" class="form-control" id="inputFechaRecepcion" name="fecha_recepcion"
                        value="{{ isset($viewData['factura']) ? $viewData['factura']->fecha_recepcion : date('Y-m-d') }}"
                        onchange="calculateFechaVencimiento()" />
                </div>
                <div class="col-12 col-md-2">
                    <label>Fecha Registracion</label>
                    <input type="date" class="form-control" name="fecha_registracion"
                        value="{{ isset($viewData['factura']) ? $viewData['factura']->fecha_registracion : date('Y-m-d') }}"
                        readonly />
                </div>
                <div class="col-12 col-md-2">
                    <label>Fecha Vencimiento</label>
                    <input type="date" class="form-control" id="inputFechaVencimiento" name="fecha_vencimiento"
                        value="{{ isset($viewData['factura']) ? $viewData['factura']->fecha_vencimiento : '' }}"
                        readonly />
                </div>
                <script type="text/javascript">
                    function calculateFechaVencimiento() {
                        Date.prototype.addDays = function(days) {
                            var date = new Date(this.valueOf());
                            date.setDate(date.getDate() + days);
                            return date;
                        }
                        let date = new Date($("#inputFechaRecepcion").val());
                        date = date.addDays(60);
                        date = (date.toISOString()).substring(0, 10);
                        $("#inputFechaVencimiento").val(date);
                    }
                </script>
            </div>
            <div class="row d-none mt-2" id="rowStateTwo2">
                <div class="col-12 col-md-2">
                    <label>Fecha Factura</label>
                    <input id="inputFechaFactura" type="date" class="form-control" name="fecha_factura"
                        value="{{ isset($viewData['factura']) ? $viewData['factura']->fecha_factura : '' }}"
                        required />
                </div>
                <div class="col-12 col-md-2">
                    <label>Punto de Venta</label>
                    <input type="text" class="form-control" id="inputPuntoVenta" name="punto_venta"
                        id="punto_venta"
                        value="{{ isset($viewData['factura']) ? $viewData['factura']->punto_venta : '' }}" />
                </div>
                <div class="col-12 col-md-2">
                    <label>Nro. Factura</label>
                    <input type="text" class="form-control" id="inputNumeroFactura" name="numero_factura"
                        value="{{ isset($viewData['factura']) ? $viewData['factura']->numero_factura : '' }}" />
                </div>
                <div class="col-12 col-md-2">
                    <label>Monto Total</label>
                    <div class="d-flex">
                        <input
                            value="{{ isset($viewData['factura']) ? formatToPattern($viewData['factura']->monto_total) : '' }}"
                            required class="form-control" id="inputMontoTotal" name="monto_total"
                            style="max-width: 100px;" pattern="^\d+,\d{2}$"
                            onkeypress="if(!/[\d,]/.test(event.key)) event.preventDefault();" />
                        <button id="btnStateTwo" class="btn btn-success ml-1" type="button"
                            onclick="facturaStateTwo()">Siguiente</button>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-none" id="rowStateThree">
                <div>
                    Detalle de Afiliados:
                </div>
                <table class="table">
                    <thead class="thead-dark">
                        <tr>
                            <th style="padding: 0 0 0 .75rem;">Fecha Prestacion</th>
                            <th style="padding: 0 0 0 .75rem;">DNI</th>
                            <th style="padding: 0 0 0 .75rem;">Apellido y Nombre</th>
                            <th style="padding: 0 0 0 .75rem;">Monto</th>
                            <th style="padding: 0 0 0 0;">
                                <button title="Agregar afiliado" class="btn btn-success btn-sm" type="button"
                                    onclick="addAfiliado()">Agregar Afiliado</button>
                            </th>
                        <tr>
                    </thead>
                    <tbody id="rowStateThreeTableBody">
                        <tr></tr>
                        @if (isset($viewData['factura']))
                            @foreach ($viewData['factura']->facturaHospitalItems as $index => $item)
                                <tr id="rowAfiliado{{ $index }}">
                                    <td>
                                        <input required type="date" class="form-control"
                                            id="inputFechaPrestacion{{ $index }}" name="fecha_prestacion[]"
                                            title="Fecha Prestacion" value="{{ $item->fecha_prestacion ?? '' }}" />
                                    </td>
                                    <td>
                                        <input id="rowAfiliadoDocumento{{ $index }}" required
                                            name="documentos[]" class="form-control" type="text"
                                            placeholder="DNI" value="{{ $item->documento ?? '' }}" />
                                    </td>
                                    <td>
                                        <input id="apellidoNombre{{ $index }}" required name="nombres[]"
                                            class="form-control" type="text" placeholder="Apellido Nombre"
                                            value="{{ $item->apellido_nombre ?? '' }}" />
                                    </td>
                                    <td>
                                        <input required type="text" name="montos[]" class="form-control"
                                            placeholder="Monto" value="{{ formatToPattern($item->monto) ?? '' }}"
                                            onkeypress="if (!/^\d*(,\d{0,2})?$/.test(this.value + event.key)) event.preventDefault();" />
                                    </td>
                                    <td>
                                        <div class="d-flex" style="width: fit-content;">
                                            <button class="btn btn-outline-secondary d-none" type="button"
                                                onclick="checkRepeatedDocumento($('#rowAfiliadoDocumento{{ $index }}'), {{ $index }})">
                                                Check
                                            </button>
                                            <button title="Eliminar afiliado" class="btn btn-danger" type="button"
                                                style="width: 119px; height: 41px;"
                                                onclick="$('#rowAfiliado{{ $index }}').remove();">
                                                Eliminar
                                            </button>
                                            <div class="input-group ml-3">
                                                <span class="mt-2 ml-1 d-none">SSS</span>
                                                <input hidden id="inputExistSss{{ $index }}"
                                                    name="exist_sss[]" value="{{ $item->exist_sss ?? '' }}" />
                                                <button title="Si esta en la sss"
                                                    id="btnExistSssSi{{ $index }}"
                                                    class="btn btn-{{ $item->exist_sss ? 'success' : 'outline-success' }} ml-1 d-none"
                                                    type="button" onclick="existSss({{ $index }}, true)">
                                                    Si
                                                </button>
                                                <button title="No esta en la sss"
                                                    id="btnExistSssNo{{ $index }}"
                                                    class="btn btn-{{ !$item->exist_sss ? 'danger' : 'outline-danger' }} ml-1 d-none"
                                                    type="button" onclick="existSss({{ $index }}, false)">
                                                    No
                                                </button>
                                                <div class="input-group-append">
                                                    <input id="fileSss{{ $index }}" hidden type="file"
                                                        name="fileSss[]"
                                                        onchange="existSss({{ $index }}, true)" />
                                                    <button title="Cargar comprobante de que esta en la sss"
                                                        class="btn btn-success ml-1" type="button"
                                                        onclick="$('#fileSss{{ $index }}').click()">
                                                        PADRON SSS
                                                    </button>
                                                    @if (isset($viewData['factura']) && $viewData['factura']->facturaHospitalArchivos)
                                                        @foreach ($viewData['factura']->facturaHospitalArchivos as $archivo)
                                                            @if (str_starts_with($archivo->name, $item->documento))
                                                                <a href="{{ route('factura-hospital.open-file', ['id' => $archivo->id]) }}"
                                                                    class="badge badge-info">
                                                                    {{ $archivo->name }}
                                                                </a>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
                <!--
                <div class="row">
                    <div class="col-12 col-md-3">
                        <div class="input-group">
                            <input id="rowAfiliadoDocumento0" required name="documentos[]" class="form-control"
                                type="text" placeholder="Nro. Documento" />
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button"
                                    onclick="checkRepeatedDocumento($('#rowAfiliadoDocumento0'))">Check</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <input required name="nombres[]" class="form-control" type="text"
                            placeholder="Apellido Nombre" />
                    </div>
                    <div class="col-12 col-md-3">
                        <input required name="montos[]" class="form-control" type="number" step="0.01"
                            placeholder="Monto" />
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="d-flex" style="width: fit-content;">
                            <div class="input-group ml-3">
                                <input hidden id="inputExistSss0" name="exist_sss[]" />
                                <button id="btnExistSssSi0" class="btn btn-outline-success" type="button"
                                    onclick="existSss(0,true)">Si</button>
                                <button id="btnExistSssNo0" class="btn btn-outline-danger" type="button"
                                    onclick="existSss(0,false)">No</button>
                            </div>
                        </div>
                    </div>
                </div>
                -->
            </div>
            <div class="row d-none mt-2" id="rowStateFour">
                <div class="col-12 col-md-9 d-flex justify-content-end">
                    <label id="labelArchivos" class="mt-2 mr-2"></label>
                    <input type="file" hidden name="archivos[]" id="facturaArchivos"
                        onchange="$('#labelArchivos').html($('#facturaArchivos').get(0).files.length  + ' archivos seleccionados.')"
                        multiple="multiple" />
                    <button type="button" class="btn btn-success" onclick="$('#facturaArchivos').click();">Cargar
                        Factura</button>
                    <button id="" class="btn btn-primary ml-2" type="submit">Guardar</button>
                    <button id="btnFinalizar" class="btn btn-success ml-2" type="submit">Finalizar</button>
                </div>
            </div>
            <div class="row d-none mt-2" id="rowStateFive">
                <div class="col-12">
                    <h5><b><u>Archivos Cargados</u></b></h5>
                    @if (isset($viewData['factura']) && $viewData['factura']->facturaHospitalArchivos)
                        @foreach ($viewData['factura']->facturaHospitalArchivos as $archivo)
                            <a href="{{ route('factura-hospital.open-file', ['id' => $archivo->id]) }}"
                                class="{{ str_contains($archivo->name, 'verificacion_sss') ? 'text-success' : '' }}">{{ $archivo->name }}</a><br />
                        @endforeach
                    @endif
                </div>
            </div>
        </form>
    </div>
    <script type="text/javascript">
        let instituciones = @json($viewData['instituciones']);
        let hospitales = @json($viewData['hospitales']);
        let factura = @json(isset($viewData['factura']) ? $viewData['factura'] : null);
        const pattern = /^\d+,\d{2}$/;
        let numberAfiliados = 1;
        var urlCheckDocumento = "<?php echo route('public.helper.check-documento'); ?>";
        let grupos = @json($grupos);
        //console.log('grupos: ', grupos);

        let institucionSelected = null;

        //console.log(factura);

        if (factura) {
            //this.facturaStateTwo();
            if (factura.institucion) {
                $('#institucionAnswer').val(`${factura.institucion.cuit} - ${factura.institucion.razon_social}`).change();
            }
        }


        function onChangeHospital(e) {
            let shownVal = document.getElementById("hospitalAnswer").value;
            let value2send = document.querySelector("#hospitalAnswers option[value='" + shownVal + "']").dataset.value;
            if (value2send) {
                eval('var data=' + value2send);
                $('#inputHospital').val(data.id);
                $('#btnNewHospitalEditar').attr('href', "{{ route('hospital.create', ['hospital' => 'ID_REEMPLAZO']) }}"
                    .replace('ID_REEMPLAZO', data.id));
                $('#btnNewHospitalEditar').removeClass('disabled');
            } else {
                alert('Debe elegir un valor de la lista!');
                e.value = "";
                $('#inputHospital').val('');
            }
        }

        function onChangeInstitucion(e) {
            let shownVal = document.getElementById("institucionAnswer").value;

            let value2send = document.querySelector("#institucionAnswers option[value='" + shownVal + "']");
            if (value2send) {

                eval('var data=' + value2send.dataset.value);
                $('#inputInstitucion').val(data.id);
                let newHospitalUrl = "<?php echo route('hospital.create-institucion', ['editarInstitucion' => 'ID_REEMPLAZO', 'createHospital' => 'true']); ?>";
                newHospitalUrl = newHospitalUrl.replace('ID_REEMPLAZO', data.id);
                console.log(newHospitalUrl)
                $('#btnNewHospital').attr('href', newHospitalUrl);
                $('#btnNewInstitucionEditar').attr('href',
                    "{{ route('hospital.create-institucion', ['editarInstitucion' => 'ID_REEMPLAZO']) }}".replace(
                        'ID_REEMPLAZO', data.id));
                $('#btnNewInstitucionEditar').removeClass('disabled');
                $('#btnNewHospital').removeClass('d-none');
                $('#btnNewHospitalEditar').removeClass('d-none');

                let filteredHospitales = hospitales.filter(function(hospital) {
                    return hospital.institucion_id == data.id
                });

                hospitalOptions = [];
                filteredHospitales.forEach(hospital => {
                    hospitalOptions.push(`<option data-value="{ id: '` + hospital.id +
                        `', nombre_hospital: '{{ `+hospital.nombre+` }}', institucion_id: '{{ `+hospital.institucion_id+` }}' }" value="` +
                        hospital.nombre_hospital + `"></option>`);
                });

                $('#hospitalAnswer').attr('disabled', false);
                $('#btnNewHospital').attr('disabled', false);

                document.getElementById('btnNewHospital').href += '?editarInstitucion=' + data.id;

                $('#hospitalAnswers').html(hospitalOptions);

                if (factura) {
                    if (factura.hospital) {
                        $('#hospitalAnswer').val(factura.hospital.nombre_hospital).change();
                    }
                    this.facturaStateOne();
                    this.facturaStateTwo();

                    if (factura.factura_hospital_items.length) {
                        factura.factura_hospital_items.forEach((facturaHospitalItem, index) => {
                            console.log($('#rowAfiliadoDocumento' + index).val(), index);
                            checkRepeatedDocumento($('#rowAfiliadoDocumento' + index), index, true);
                        });
                    }
                }
            } else {
                $('#hospitalAnswer').attr('disabled', true);
                $('#btnNewHospital').attr('disabled', true);
                document.getElementById('btnNewHospital').href = "{{ route('hospital.create-institucion') }}";

                alert('Institucion inexsitente. Elegir de la lista o agregue la institucion con el boton +');
                e.value = "";
                $('#inputInstitucion').val('');
            }

        }

        function newInstitucion() {
            $('#inputGroupInstitucion').attr('disabled', true);
            $('#inputGroupInstitucion').addClass('d-none');
            $('#inputInstitucion').attr('disabled', true);
            $('#inputInstitucionRazonSocial').removeAttr('hidden');
            $('#inputInstitucionRazonSocial').removeAttr('disabled');
            $('#inputInstitucionCuit').removeAttr('hidden');
            $('#inputInstitucionCuit').removeAttr('disabled');
            $('#checkNewInstitucion').val(true);

            $('#inputGroupHospital').attr('disabled', true);
            $('#inputGroupHospital').addClass('d-none');
            $('#checkNewHospital').val(true);
            $('#inputHospital').removeAttr('hidden');
            $('#inputHospital').val('');

        }

        function newHospital() {
            $('#inputGroupHospital').attr('disabled', true);
            $('#inputGroupHospital').addClass('d-none');
            $('#checkNewHospital').val(true);
            $('#inputHospital').removeAttr('hidden');
        }

        function facturaStateOne() {
            if ($('#checkNewInstitucion').val() == 'false' && !$('#inputInstitucion').val()) {
                alert('Debe ingresar una Institucion');
            } else if ($('#checkNewInstitucion').val() == 'true' && (!$('#inputInstitucionCuit').val() || !$(
                    '#inputInstitucionRazonSocial').val())) {
                alert('Debe ingresar una Institucion');
            } else {

                const valorInput = $('#institucionAnswer').val();
                const option = $(`#institucionAnswers option[value="${valorInput}"]`);
                if (option.length > 0) {
                    const dataValue = option.data('value');
                    const sanitizado = sanitizarDataValue(dataValue);
                    const parsed = JSON.parse(sanitizado);
                    institucionSelected = instituciones.find(inst => inst.id == parsed.id);
                    //console.log(institucionSelected);

                    if (!institucionSelected.cbu && !institucionSelected.alias) {
                        $('#alertWarningFactura').html(`<div>
                                Emisor de factura sin informacion de pago
                                <button class="btn btn-primary btn-sm">Agregar</button>
                            </div>
                        `);
                        $('#alertWarningFactura').removeClass('d-none');
                    }
                }

                $('#btnNewInstitucionEditar').addClass('d-none');
                $('#btnNewHospitalEditar').addClass('d-none');

                /*
                const input = document.getElementById("institucionAnswer");
                const inputValue = input.value;
                const options = document.querySelectorAll("#institucionAnswers option");

                for (let i = 0; i < options.length; i++) {
                    if (options[i].value === inputValue) {
                        const dataValue = options[i].getAttribute("data-value");
                        try {
                            const parsed = JSON.parse(dataValue.replace(/'/g, '"'));
                            institucionSelected = instituciones.find(inst => inst.id == parsed.id);
                            console.log(institucionSelected);
                        } catch (e) {
                            console.error("Error al parsear data-value", e);
                        }
                        break;
                    }
                }
                    */

                $('#institucionAnswer').attr('readonly', true);
                $('#btnNewInstitucion').addClass('d-none');
                $('#hospitalAnswer').attr('readonly', true);
                $('#btnNewHospital').addClass('d-none');
                $('#numero_expediente').attr('readonly', true);

                $('#observacion').attr('readonly', true);

                //$('#inputInstitucionCuit').attr('readonly', true);
                //$('#inputInstitucionRazonSocial').attr('readonly', true);
                //$('#inputHospital').attr('readonly', true);

                $('#btnStateOne').addClass('d-none')

                $('#rowStateTwo').removeClass('d-none');
                $('#rowStateTwo2').removeClass('d-none');
            }
        }

        function facturaStateTwo() {

            if (!$('#inputNumeroFactura').val()) {
                alert('Debe ingresar el numero de factura');
                return;
            }
            let valor = $('#inputMontoTotal').val().replace(',', '.'); // por si viene con coma
            if (!isNaN(valor) && valor.trim() !== '') {
                // forzar dos decimales y usar coma
                valor = parseFloat(valor).toFixed(2).replace('.', ',');
                $('#inputMontoTotal').val(valor);
            }

            $('#inputNumeroFactura').attr('readonly', true);
            $('#inputPuntoVenta').attr('readonly', true);
            $('#inputFechaRecepcion').attr('readonly', true);
            $('#inputFechaVencimiento').attr('readonly', true);
            $('#inputMontoTotal').attr('readonly', true);
            $('#inputFechaFactura').attr('readonly', true);

            $('#btnStateTwo').addClass('d-none');

            $('#rowStateThree').removeClass('d-none');
            $('#rowStateFour').removeClass('d-none');
            $('#rowStateFive').removeClass('d-none');

            if (!factura) {
                addAfiliado();
            }
        }

        function addAfiliado() {

            let newAfiliado = `
                <tr id="rowAfiliado` + numberAfiliados + `">
                    <td>
                        <input 
                            required
                            type="date" 
                            class="form-control" 
                            id="inputFechaPrestacion` + numberAfiliados + `" 
                            name="fecha_prestacion[]" 
                            title="Fecha Prestacion"
                            onchange="checkIfEightDigits(event, ` + numberAfiliados + `)"/>
                    </td>
                    <td>
                        <div class="input-group">
                            <input 
                                id="rowAfiliadoDocumento` + numberAfiliados + `" 
                                required 
                                name="documentos[]" 
                                class="form-control" 
                                type="text" 
                                placeholder="DNI"
                                onkeydown="checkIfEightDigits(event, ` + numberAfiliados + `)" />
                            <div class="input-group-append">
                                <a id="linkAfiliado` + numberAfiliados + `" class="btn btn-primary d-none" href="" target="_blank">Ficha Af.</a>
                            </div>
                        </div>
                    </td>
                    <td>
                        <input 
                            id="apellidoNombre` + numberAfiliados + `" 
                            required 
                            name="nombres[]" 
                            class="form-control" 
                            type="text" 
                            placeholder="Apellido Nombre"/>
                    </td>
                    <td>
                        <input 
                            required 
                            type="text"
                            name="montos[]"                             
                            class="form-control" 
                            placeholder="Monto"
                            onkeypress='validateMonto(event)'
                            value="0,00" />
                    </td>
                    <td>
                        <div class="d-flex" style="width: fit-content;">
                            <button 
                                class="btn btn-outline-secondary d-none" 
                                type="button" 
                                onclick="checkRepeatedDocumento($('#rowAfiliadoDocumento` + numberAfiliados + `'),` +
                                    numberAfiliados + `)">
                                Check
                            </button>
                            <button 
                                title="Eliminar afiliado"
                                class="btn btn-danger" 
                                type="button" 
                                style="width: 119px; height: 41px;" 
                                onclick="$('#rowAfiliado` + numberAfiliados + `').remove();">
                                Eliminar
                            </button>
                            <div class="input-group ml-3">
                                <input 
                                    hidden 
                                    id="inputExistSss` + numberAfiliados + `" 
                                    name="exist_sss[]" />
                                <button 
                                    title="Si esta en la sss"
                                    id="btnExistSssSi` + numberAfiliados + `" 
                                    class="btn btn-outline-success ml-1 d-none" 
                                    type="button" 
                                    onclick="existSss(` + numberAfiliados + `,true)">
                                    Si
                                </button>
                                <button 
                                    title="No esta en la sss"
                                    id="btnExistSssNo` + numberAfiliados + `" 
                                    class="btn btn-outline-danger ml-1 d-none" 
                                    type="button" 
                                    onclick="existSss(` + numberAfiliados + `,false)">
                                    No
                                </button>
                                <div id="divArchivo`+numberAfiliados+`" class="input-group-append">
                                    <input 
                                        id="fileSss` + numberAfiliados + `" 
                                        hidden 
                                        type="file" 
                                        name="fileSss[]" 
                                        onchange="existSss(` + numberAfiliados + `,true)" />
                                    <button 
                                        title="Cargar comprobante de que esta en la sss"
                                        class="btn btn-success ml-1" 
                                        type="button" 
                                        onclick="$('#fileSss` + numberAfiliados + `').click()">
                                        PADRON SSS
                                    </button>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            `;
            $(`#fileSss` + numberAfiliados + ``).val(null);
            //$('#rowStateThree').append(newAfiliado);
            $('#rowStateThreeTableBody').append(newAfiliado);
            existSss('' + numberAfiliados, false);
            numberAfiliados += 1;
        }

        function checkRepeatedDocumento(el, numberRow, edit = false) {
            //console.log('#inputFechaPrestacion'+numberRow);
            if (!$('#inputFechaPrestacion' + numberRow).val()) {
                if (!edit) {
                    alert('Debe indicar la fecha de prestacion');
                }

            } else {
                let documento = el.val();
                let urlSearch = urlCheckDocumento + '?documento=' + documento + '&fechaPrestacion=' + $(
                    '#inputFechaPrestacion' + numberRow).val();
                let afiliadoShow = "{{ route('afiliado.generate-pdf', ['afiliado_id' => 'p_id']) }}";
                //console.log(urlSearch);
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: urlSearch,
                    type: 'GET',
                    success: function(afiliado) {
                        el.addClass('text-white');
                        //console.log('afiliado: ',afiliado);
                        //console.log('apellidoNombre' + numberRow);
                        let grupoAfiliado = null;
                        let alta = false;

                        if ($("#db" + numberRow).length) {
                            $("#db" + numberRow).remove();
                        }


                        if (afiliado) {
                            let fechaPrestacion = $('#inputFechaPrestacion' + numberRow).val();

                            // Supongamos que afiliado tiene las propiedades alta y baja
                            // ej: afiliado = { alta: "2025-01-10", baja: "2025-12-31" }

                            if (afiliado.alta < fechaPrestacion) {
                                if (
                                    (afiliado.baja > fechaPrestacion) ||
                                    (afiliado.baja === null) ||
                                    (afiliado.baja === '')
                                ) {
                                    alta = true;
                                }
                            }

                            for (let index = 0; index < grupos.length; index++) {
                                const grupo = grupos[index];
                                if (grupo.codigo == afiliado.grupo_code) {
                                    grupoAfiliado = grupo;
                                }
                            }
                        }

                        if (afiliado && alta) {
                            if (!edit) {
                                //alert('El afiliado existe en la base de datos y esta activo en la fecha ' + $('#inputFechaPrestacion' + numberRow).val());
                            }

                            el.removeClass("bg-danger");
                            el.addClass("bg-success");
                            $('#apellidoNombre' + numberRow).val(afiliado.apellido_nombre);
                            $('#linkAfiliado' + numberRow).removeClass('d-none');
                            $('#linkAfiliado' + numberRow).attr('href', afiliadoShow.replace('p_id', afiliado.id));

                            $('#rowAfiliado'+numberRow).after(`
                                <tr id="db`+numberRow+`">
                                    <td colspan="4">Resultado: Afiliado en base de datos OSFFENTOS y <b>activo</b> en la fecha indicada. Grupo: <b>` + grupoAfiliado.descripcion + `</b></td>
                                </tr>
                            `);
                        } else if (afiliado) {
                            if (!edit) {
                                //alert('El afiliado no existe en la base de datos o esta inactivo');
                            }
                            el.removeClass("bg-success");
                            el.addClass("bg-danger");
                            $('#rowAfiliado'+numberRow).after(`
                                <tr id="db`+numberRow+`">
                                    <td colspan="4">Resultado: Afiliado en base de datos OSFFENTOS, <b>inactivo</b> a la fecha. Grupo: <b>` + grupoAfiliado.descripcion + `</b></td>
                                </tr>
                            `);
                        } else {
                            el.removeClass("bg-success");
                            el.addClass("bg-danger");
                            $('#rowAfiliado'+numberRow).after(`
                                <tr id="db`+numberRow+`">
                                    <td colspan="4">Resultado: Afiliado inexistente en base de datos OSFFENTOS</td>
                                </tr>
                            `);
                        }
                    },
                    error: function(response) {
                        alert('Ah ocurrido un error inesperado!')
                    },
                    cache: false,
                    processData: false,
                    contentType: false
                });
            }


        }

        function existSss(numberAfiliados, val) {

            // Desactivar SI
            if (val == true && $('#inputExistSss' + numberAfiliados).val() == 'true') {
                $('#inputExistSss' + numberAfiliados).val(null);
                $('#btnExistSssSi' + numberAfiliados).removeClass('btn-success');
                $('#btnExistSssSi' + numberAfiliados).addClass('btn-outline-success');
            } else // Desactivar NO
            if (val == false && $('#inputExistSss' + numberAfiliados).val() == 'false') {
                $('#inputExistSss' + numberAfiliados).val(null);
                $('#btnExistSssNo' + numberAfiliados).removeClass('btn-danger');
                $('#btnExistSssNo' + numberAfiliados).addClass('btn-outline-danger');
            } else // Activar SI
            if (val == true) {
                $('#inputExistSss' + numberAfiliados).val(true);
                $('#btnExistSssSi' + numberAfiliados).removeClass('btn-outline-success');
                $('#btnExistSssSi' + numberAfiliados).addClass('btn-success');

                $('#btnExistSssNo' + numberAfiliados).removeClass('btn-danger');
                $('#btnExistSssNo' + numberAfiliados).addClass('btn-outline-danger');
                let input = document.getElementById("fileSss" + numberAfiliados);
                if (input.files && input.files.length > 0) {
                    let fileName = input.files[0].name;

                    // le agregás una fila con el nombre del archivo
                    $("#divArchivo" + numberAfiliados).append(`
                        <div class="ml-2 mt-1" id="fileRow${numberAfiliados}">
                            <span class="badge badge-info">${fileName}</span>
                            <button type="button" class="btn btn-sm btn-danger ml-1 d-none" onclick="$('#fileRow${numberAfiliados}').remove()">
                                X
                            </button>
                        </div>
                    `);
                }
            } else // Activar NO
            if (val == false) {
                $('#inputExistSss' + numberAfiliados).val(false);
                $('#btnExistSssSi' + numberAfiliados).removeClass('btn-success');
                $('#btnExistSssSi' + numberAfiliados).addClass('btn-outline-success');

                $('#btnExistSssNo' + numberAfiliados).removeClass('btn-outline-danger');
                $('#btnExistSssNo' + numberAfiliados).addClass('btn-danger');
            }
            console.log($('#inputExistSss' + numberAfiliados).val());
        }

        calculateFechaVencimiento();

        function validarFormulario() {

            let montoTotal = parseFloat(document.getElementById('inputMontoTotal').value);
            let montos = document.getElementsByName('montos[]');
            let sumaMontos = 0;

            montos.forEach(function(monto) {
                sumaMontos += parseFloat(monto.value);
            });

            montos = document.querySelectorAll("input[name='montos[]']");
            for (var i = 0; i < montos.length; i++) {
                var valor = montos[i].value;

                if (!pattern.test(valor)) {
                    alert(
                        "El formato de Monto debe ser un número con dos decimales separados por coma (ejemplo: 123,45 o 0,00)"
                    );
                    return false;
                }
            }

            if (sumaMontos == montoTotal) {
                return true;
            } else {
                let continuar = confirm('La suma de los montos no coincide con el monto total. ¿Desea continuar?');
                if (continuar) {
                    return true;
                } else {
                    alert('El formulario no será enviado.');
                    return false;
                }
            }
            return true;
        }

        function validateMonto(evt) {
            var theEvent = evt || window.event;

            // Handle paste
            if (theEvent.type === 'paste') {
                key = event.clipboardData.getData('text/plain');
            } else {
                // Handle key press
                var key = theEvent.keyCode || theEvent.which;
                key = String.fromCharCode(key);
            }
            var regex = /[0-9]|\,/;
            if (!regex.test(key)) {
                theEvent.returnValue = false;
                if (theEvent.preventDefault) theEvent.preventDefault();
            }
        }

        function sanitizarDataValue(objTexto) {
            // Reemplaza claves sin comillas por claves entre comillas
            objTexto = objTexto.replace(/([{,]\s*)(\w+)\s*:/g, '$1"$2":');

            // Reemplaza comillas simples por comillas dobles
            objTexto = objTexto.replace(/'/g, '"');

            return objTexto;
        }

        $institucionSeleccioanda = @json($viewData['institucionSeleccionada']);

        if ($institucionSeleccioanda) {
            onChangeInstitucion();
        }

        $('#btnNewInstitucionEditar').on('click', function(e) {
            if ($(this).hasClass('disabled')) {
                e.preventDefault();
            }
        });
        $('#btnNewHospitalEditar').on('click', function(e) {
            if ($(this).hasClass('disabled')) {
                e.preventDefault();
            }
        });

        let tablaPrestadoresInicializada = false;

        $('#listadoPrestadoresModal').on('shown.bs.modal', function() {
            if (!tablaPrestadoresInicializada) {
                const table = $('#tableListadoPrestadores').DataTable({
                    columnDefs: [{
                        targets: '_all',
                        className: 'text-start'
                    }],
                    pageLength: 100, // Número de filas por página inicial
                    dom: 'Bfrtip', // B = Buttons, f = filter, r = processing, t = table, i = info, p = pagination
                    buttons: ['excelHtml5']
                });

                tablaPrestadoresInicializada = true;
            }
        });

        function checkIfEightDigits(event, numberAfiliados) {
            console.log((document.getElementById('rowAfiliadoDocumento' + numberAfiliados).value + '').length);
            console.log((document.getElementById('rowAfiliadoDocumento' + numberAfiliados).value + '').length == 8);
            // Usar setTimeout para obtener el valor actualizado después de la tecla
            setTimeout(function() {
                if ((document.getElementById('rowAfiliadoDocumento' + numberAfiliados).value + '').length == 8) {
                    var input = document.getElementById('rowAfiliadoDocumento' + numberAfiliados);
                    var valor = input.value;

                    // Validar solo números y que tenga 8 dígitos exactos
                    if (/^\d{8}$/.test(valor)) {
                        checkRepeatedDocumento($('#rowAfiliadoDocumento' + numberAfiliados), numberAfiliados);
                    }
                }
            }, 0);
        }

        $("#btnFinalizar").on("click", function () {
            $("#inputFinalizado").val("true");
        });
    </script>
</x-app-layout>
