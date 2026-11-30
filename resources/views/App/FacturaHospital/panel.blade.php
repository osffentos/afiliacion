<x-app-layout>
    <?php
    //dd($viewData);
    ?>
    <x-slot name="header">
        <h2>
            @switch($viewData['type'])
                @case('')
                    Busqueda - Factura Hospital
                    @break
                @case('busqueda')
                    Resultado Busqueda - Factura Hospital
                    @break
                @case('resultado')
                    Editar - Factura Hospital
                    @break
                @default
                    
            @endswitch
        </h2>
    </x-slot>
    @if ($viewData['type'] == '')
        <form class="container shadow p-3 mb-5 bg-white rounded mt-4" style="background-color: white;" method="POST" action="{{route('factura-hospital.panel')}}">
            @csrf
            <input hidden name="type" value="busqueda" />
            <div class="row">
                <div class="col-12 col-md-4">
                    <label>Institucion</label>
                    <input class="form-control" name="institucion" placeholder="CUIT o Razon Social"/>
                </div>
                <div class="col-12 col-md-4">
                    <label>Hospital</label>
                    <input class="form-control" name="hospital" />
                </div>
                <div class="col-12 col-md-4">
                    <label>Nro. Factura</label>
                    <input class="form-control" name="numero_factura" />
                </div>
                <div class="col-12 col-md-4">
                    <label>Fecha Recepcion</label>
                    <input class="form-control" type="date" name="fecha_recepcion" />
                </div>
                <div class="col-12 col-md-4">
                    <label>Fecha Vencimiento</label>
                    <input class="form-control" type="date" name="fecha_vencimiento" />
                </div>
                <div class="col-12 col-md-4 position-relative">
                    <button class="btn btn-success position-absolute" style="bottom: 0;" type="submit">Buscar</button>
                </div>
            </div>
        </form>
    @endif
    @if ($viewData['type'] == 'busqueda')
        <table class="table">
            <thead class="thead-dark">
                <th>Nro. Factura</th>
                <th>Institucion</th>
                <th>Hospital</th>
                <th>Fecha Recepcion</th>
                <th>Fecha Vencimiento</th>
                <th>Factura</th>
                <th></th>
            </thead>
            <tbody>
                @foreach ($viewData['facturas'] as $factura)
                    <tr>
                        <td>{{$factura['numero_factura']}}</td>
                        <td>{{$factura['cuit']}} - {{$factura['razon_social']}}</td>
                        <td>{{$factura['nombre_hospital']}}</td>
                        <td>{{$factura['fecha_recepcion']}}</td>
                        <td>{{$factura['fecha_vencimiento']}}</td>
                        <td>
                            @foreach ($factura['archivos'] as $archivo)
                                <a target="_blank" href="{{route('factura-hospital.open-file', ['id' => $archivo['id']] )}}">{{$archivo['name']}}</a>
                            @endforeach
                        </td>
                        <td>
                            <form method="POST" action="{{route('factura-hospital.panel')}}">
                                @csrf
                                <input hidden name="type" value="resultado" />
                                <input hidden name="id" value="{{$factura['id']}}"/>
                                <button type="submit" class="btn btn-success">Detalle - Editar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    @if ($viewData['type'] == 'resultado')
    <div class="shadow p-3 mb-5 bg-white rounded mt-4">
        <form method="POST" action="{{ route('factura-hospital.store-factura') }}" enctype="multipart/form-data">
            @csrf
            <input hidden name="id" value="{{$viewData['facturas']['id']}}"/>
            <div class="row">
                <div class="col-12 col-md-4">
                    <label>Razon Social / Institucion:</label>
                    <div id="inputGroupInstitucion" class="input-group">
                        <input id="institucionAnswer" class="form-control" list="institucionAnswers"
                            onchange="onChangeInstitucion(this);" placeholder="Buscar Instituacion..." value="{{$viewData['facturas']['cuit']}} - {{$viewData['facturas']['razon_social']}}">
                        <datalist id="institucionAnswers">
                            @foreach ($viewData['instituciones'] as $item)
                                <option
                                    data-value="{ id: '{{ $item['id'] }}', cuit: '{{ $item['cuit'] }}', razon_social: '{{ $item['razon_social'] }}' }"
                                    value="{{ $item['cuit'] }} - {{ $item['razon_social'] }}"></option>
                            @endforeach
                        </datalist>
                        <div class="input-group-append">
                            <button id="btnNewInstitucion" class="btn btn-success" type="button"
                                onclick="newInstitucion();">+</button>
                        </div>
                    </div>
                    <input hidden required id="inputInstitucion" name="inputInstitucion" class="form-control"
                        type="text" />
                    <div class="d-flex">
                        <input hidden disabled requried id="inputInstitucionCuit" name="institucion_cuit"
                            class="form-control w-50 mx-1" type="text" placeholder="Cuit"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" />
                        <input hidden disabled required id="inputInstitucionRazonSocial" name="institucion_razon_social"
                            class="form-control w-50 mx-1" type="text" placeholder="Razon Social" />
                    </div>
                    <input hidden id="checkNewInstitucion" name="checkNewInstitucion" value="false" />
                </div>
                <div class="col-12 col-md-4">
                    <label>Hospital / Centro de Salud</label>
                    <div id="inputGroupHospital" class="input-group">
                        <input id="hospitalAnswer" class="form-control" list="hospitalAnswers"
                            onchange="onChangeHospital(this);" placeholder="Buscar Hospital..." value="{{$viewData['facturas']['nombre_hospital']}}">
                        <datalist id="hospitalAnswers">
                        </datalist>
                        <button id="btnNewHospital" class="btn btn-success" type="button"
                            onclick="newHospital();">+</button>
                    </div>
                    <input hidden id="inputHospital" name="inputHospital" class="form-control" type="text"
                        placeholder="Nuevo Hospital" />
                    <input hidden required id="checkNewHospital" name="checkNewHospital" value="false" />
                </div>
                <!--
                <div class="col-12 col-md-4" style="position: relative;">
                    <button id="btnStateOne" class="btn btn-success" type="button"
                        style="position: absolute; bottom: 0;" onclick="facturaStateOne()">Siguiente</button>
                </div>
                -->
            </div>
            <div class="row mt-2" id="rowStateTwo">
                <div class="col-12 col-md-3">
                    <label>Nro. Factura</label>
                    <input type="text" class="form-control" id="inputNumeroFactura" name="numero_factura" value="{{$viewData['facturas']['numero_factura']}}"/>
                </div>
                <div class="col-12 col-md-3">
                    <label>Fecha Recepction</label>
                    <input type="date" class="form-control" id="inputFechaRecepcion" name="fecha_recepcion" value="{{$viewData['facturas']['fecha_recepcion']}}" />
                </div>
                <div class="col-12 col-md-3">
                    <label>Fecha Vencimiento</label>
                    <input type="date" class="form-control" id="inputFechaVencimiento" name="fecha_vencimiento" value="{{$viewData['facturas']['fecha_vencimiento']}}"/>
                </div>
                <div class="col-12 col-md-3">
                    <label>Monto Total</label>
                    <div class="d-flex">
                        <input type="number" class="form-control" id="inputFechaVencimiento" name="monto_total"
                            step="0.01" style="max-width: 100px;" value="{{$viewData['facturas']['monto_total']}}"/>
                        <!--
                        <button id="btnStateTwo" class="btn btn-success ml-1" type="button"
                            onclick="facturaStateTwo()">Siguiente</button>
                        -->
                    </div>
                </div>
            </div>
            <div class="mt-4" id="rowStateThree">
                <div class="row">
                    <div class="col-12 col-md-9 mb-2">
                    </div>
                    <div class="col-12 col-md-3 mb-2">
                        <button class="btn btn-success " type="button" onclick="addAfiliado()">+</button>
                    </div>
                </div>
                @foreach ($viewData['facturas']['items'] as $key => $item)
                    <div class="row mb-1" id="rowAfiliado{{$key}}">
                        <div class="col-12 col-md-3">
                            <div class="input-group">
                                <input id="rowAfiliadoDocumento{{$key}}" required name="documentos[]" class="form-control" type="text" placeholder="DNI" value="{{$item['documento']}}"/>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" onclick="checkRepeatedDocumento($('#rowAfiliadoDocumento{{$key}}'),{{$key}})">Check</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <input id="apellidoNombre{{$key}}" required name="nombres[]" class="form-control" type="text" placeholder="Apellido Nombre" value="{{$item['apellido_nombre']}}"/>
                        </div>
                        <div class="col-12 col-md-3">
                            <input required name="montos[]" class="form-control" type="number" step="0.01" placeholder="Monto" value="{{$item['monto']}}"/>
                        </div>
                        <div class="col-12 col-md-3 d-flex">
                            <div class="d-flex" style="width: fit-content;">
                                <button class="btn btn-danger" type="button" style="width: 41px;" onclick="$('#rowAfiliado{{$key}}').remove();">-</button>
                                <div class="input-group ml-3">
                                    <input hidden id="inputExistSss{{$key}}" name="exist_sss[]" value="{{$item['exist_sss'] == 1 ? 'true' : 'false'}}"/>
                                    <button id="btnExistSssSi{{$key}}" class="btn {{$item['exist_sss'] == 1 ? 'btn-success' : 'btn-outline-success'}}" type="button" onclick="existSss({{$key}},true)">Si</button>
                                    <button id="btnExistSssNo{{$key}}" class="btn {{$item['exist_sss'] == 0 ? 'btn-danger' : 'btn-outline-danger'}} ml-1" type="button" onclick="existSss({{$key}},false)">No</button>
                                <div class="input-group-append">
                                    <span class="mt-2 ml-1">Verifica Super</span>
                                </div>
                                </div>
                            </div>                        
                        </div>
                    </div>
                    @endforeach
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
            <div class="row mt-2" id="rowStateFour">
                <div class="col-12 col-md-9 d-flex justify-content-end">
                    <label id="labelArchivos" class="mt-2 mr-2">{{count($viewData['facturas']['archivos'])}}  archivos seleccionados.</label>
                    <input type="file" hidden name="archivos[]" id="facturaArchivos"
                        onchange="$('#labelArchivos').html($('#facturaArchivos').get(0).files.length  + ' archivos seleccionados.')"
                        multiple="multiple" />
                    <button type="button" class="btn btn-success" onclick="confirm('Importando un nuevos archivos se eliminaran los existentes.') ? $('#facturaArchivos').click() : '' ">Importar
                        Archivos</button>
                    <button id="btnFinalizar" class="btn btn-success ml-2" type="submit">Finalizar</button>
                </div>
            </div>
        </form>
    </div>
    @endif
    <script type="text/javascript">
        let hospitales = @json($viewData['hospitales']);

        function onChangeHospital(e) {
            let shownVal = document.getElementById("hospitalAnswer").value;
            let value2send = document.querySelector("#hospitalAnswers option[value='" + shownVal + "']").dataset.value;
            if (value2send) {
                eval('var data=' + value2send);
                $('#inputHospital').val(data.id);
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

                let filteredHospitales = hospitales.filter(function(hospital) {
                    return hospital.institucion_id == data.id
                });

                hospitalOptions = [];
                filteredHospitales.forEach(hospital => {
                    hospitalOptions.push(`<option data-value="{ id: '` + hospital.id +
                        `', nombre_hospital: '{{ `+hospital.nombre+` }}', institucion_id: '{{ `+hospital.institucion_id+` }}' }" value="` +
                        hospital.nombre_hospital + `"></option>`);
                });
                $('#hospitalAnswers').html(hospitalOptions);
            } else {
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
                $('#institucionAnswer').attr('readonly', true);
                $('#btnNewInstitucion').addClass('d-none');
                $('#hospitalAnswer').attr('readonly', true);
                $('#btnNewHospital').addClass('d-none');

                $('#inputInstitucionCuit').attr('readonly', true);
                $('#inputInstitucionRazonSocial').attr('readonly', true);
                $('#inputHospital').attr('readonly', true);

                $('#btnStateOne').addClass('d-none')

                $('#rowStateTwo').removeClass('d-none');
            }
        }

        function facturaStateTwo() {
            if (!$('#inputNumeroFactura').val()) {
                alert('Debe ingresar el numero de factura');
            } else {
                $('#inputNumeroFactura').attr('readonly', true);
                $('#inputFechaRecepcion').attr('readonly', true);
                $('#inputFechaVencimiento').attr('readonly', true);

                $('#btnStateTwo').addClass('d-none');

                $('#rowStateThree').removeClass('d-none');
                $('#rowStateFour').removeClass('d-none');
            }
        }

        let numberAfiliados = {{isset($viewData['facturas']['items']) ? count($viewData['facturas']['items']) - 1 : '1'}};

        function addAfiliado() {

            let newAfiliado = `
                <div class="row mb-1" id="rowAfiliado` + numberAfiliados + `">
                    <div class="col-12 col-md-3">
                        <div class="input-group">
                            <input id="rowAfiliadoDocumento` + numberAfiliados +
                `" required name="documentos[]" class="form-control" type="text" placeholder="DNI"/>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" onclick="checkRepeatedDocumento($('#rowAfiliadoDocumento` + numberAfiliados + `'),`+numberAfiliados+`)">Check</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <input id="apellidoNombre`+numberAfiliados+`" required name="nombres[]" class="form-control" type="text" placeholder="Apellido Nombre"/>
                    </div>
                    <div class="col-12 col-md-3">
                        <input required name="montos[]" class="form-control" type="number" step="0.01" placeholder="Monto"/>                            
                    </div>
                    <div class="col-12 col-md-3 d-flex">
                        <div class="d-flex" style="width: fit-content;">
                            <button class="btn btn-danger" type="button" style="width: 41px;" onclick="$('#rowAfiliado` +
                numberAfiliados + `').remove();">-</button>
                            <div class="input-group ml-3">
                                <input hidden id="inputExistSss` + numberAfiliados + `" name="exist_sss[]" />
                                <button id="btnExistSssSi` + numberAfiliados +
                `" class="btn btn-outline-success" type="button" onclick="existSss(` + numberAfiliados + `,true)">Si</button>
                                <button id="btnExistSssNo` + numberAfiliados +
                `" class="btn btn-outline-danger ml-1" type="button" onclick="existSss(` + numberAfiliados + `,false)">No</button>
                            <div class="input-group-append">
                                <span class="mt-2 ml-1">Verifica Super</span>
                            </div>
                            </div>
                        </div>                        
                    </div>
                </div>
            `;
            numberAfiliados += 1;
            $('#rowStateThree').append(newAfiliado);
        }

        var urlCheckDocumento = "<?php echo route('public.helper.check-documento'); ?>";

        function checkRepeatedDocumento(el,numberRow) {
            let documento = el.val();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: urlCheckDocumento + '?documento=' + documento,
                type: 'GET',
                success: function(afiliado) {
                    el.addClass('text-white');
                    console.log(afiliado.apellido_nombre);
                    console.log('apellidoNombre'+numberRow);
                    if (afiliado) {
                        alert('El afiliado existe en la base de datos y esta activo');
                        el.removeClass("bg-danger");
                        el.addClass("bg-success");
                        $('#apellidoNombre'+numberRow).val(afiliado.apellido_nombre);
                    } else {
                        alert('El afiliado no existe en la base de datos o esta inactivo');
                        el.removeClass("bg-success");
                        el.addClass("bg-danger");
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

        function existSss(numberAfiliados, val) {

            console.log(numberAfiliados, val);

            // Desactivar SI
            if (val == true && $('#inputExistSss' + numberAfiliados).val() == 'true') {
                $('#inputExistSss' + numberAfiliados).val(null);
                $('#btnExistSssSi' + numberAfiliados).removeClass('btn-success');
                $('#btnExistSssSi' + numberAfiliados).addClass('btn-outline-success');
            } else 
            // Desactivar NO
            if (val == false && $('#inputExistSss' + numberAfiliados).val() == 'false') {
                $('#inputExistSss' + numberAfiliados).val(null);
                $('#btnExistSssNo' + numberAfiliados).removeClass('btn-danger');
                $('#btnExistSssNo' + numberAfiliados).addClass('btn-outline-danger');
            } else 
            // Activar SI
            if (val == true) {
                $('#inputExistSss' + numberAfiliados).val(true);
                $('#btnExistSssSi' + numberAfiliados).removeClass('btn-outline-success');
                $('#btnExistSssSi' + numberAfiliados).addClass('btn-success');

                $('#btnExistSssNo' + numberAfiliados).removeClass('btn-danger');
                $('#btnExistSssNo' + numberAfiliados).addClass('btn-outline-danger');
            } else 
            // Activar NO
            if (val == false) {
                $('#inputExistSss' + numberAfiliados).val(false);
                $('#btnExistSssSi' + numberAfiliados).removeClass('btn-success');
                $('#btnExistSssSi' + numberAfiliados).addClass('btn-outline-success');

                $('#btnExistSssNo' + numberAfiliados).removeClass('btn-outline-danger');
                $('#btnExistSssNo' + numberAfiliados).addClass('btn-danger');
            }
            //console.log($('#inputExistSss' + numberAfiliados).val());
        }

        $('#institucionAnswer').trigger('change');
    </script>
</x-app-layout>
