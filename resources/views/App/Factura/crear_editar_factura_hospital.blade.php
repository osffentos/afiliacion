<x-app-layout>
    <?php 
        $user = Illuminate\Support\Facades\Auth::user();

        $editing = isset($viewData['item']);
    ?>
    <x-slot name="header">
        <h3>Ingresar Formulario Factura Hospital<span id="title_entidad">{{$editing ? ' - '.$viewData['item']['razon_social_nombre_comercial'] : ''}}</span></h3>
    </x-slot>

    <form id="form_factura" enctype="multipart/form-data">
        @csrf

    @if ($editing)
        <input type="hidden" value="{{$viewData['item']['id']}}" name="id" />
    @endif
        <div class="shadow p-3 bg-white rounded mt-4 mx-4 mb-4">
            
            <div class="text-center">
                <h5><b><u>Detalle</u></b></h5>
            </div>

            <div class="row no-gutters">

                <div class="col-12 col-md-4 px-4">
                    <label>Fecha Ingreso</label>
                    <input required readonly value="{{ $editing ? ( new \DateTime($viewData['item']['fecha_ingreso']))->format('Y-m-d') :  date('Y-m-d')}}" type="date" name="fecha_ingreso" required class="form-control"/>
                </div>

                <div class="col-12 col-md-4 px-4">
                    <label>Fecha Factura</label>
                    <input required type="date" name="fecha_factura" required class="form-control" value="{{$editing ? ( new \DateTime($viewData['item']['fecha_factura']))->format('Y-m-d') : ''}}"/>
                </div>

                <div class="col-12 col-md-4 px-4">
                    <label>Fecha Vencimiento</label>
                    <input required type="date" name="fecha_vencimiento" required class="form-control" value="{{$editing ? ( new \DateTime($viewData['item']['fecha_vencimiento']))->format('Y-m-d') : ''}}"/>
                </div>

                <div class="col-12 col-md-4 px-4">
                    <label>Numero Factura</label>
                    <input required type="number" name="numero" required class="form-control" value="{{$editing ? $viewData['item']['numero'] : ''}}"/>
                </div>

                <div class="col-12 col-md-4 px-4">
                    <label>Monto Total A Acreditar</label>
                    <input readonly type="text" maxlength="100" id="monto_total_acreditar" class="form-control" value="{{$editing ? $viewData['item']['monto_total_acreditar'] : '0'}}"/>
                </div>

                <div class="col-12 col-md-4 px-4">
                    <label>Monto Total A Debitar</label>
                    <input readonly type="text" maxlength="100" id="monto_total_debitar" class="form-control" value="{{$editing ? $viewData['item']['monto_total_debitar'] : '0'}}"/>
                </div>

                <div class="col-12 col-md-4 px-4">
                    <label>Nombre Entidad</label>
                    <div class="input-group mb-3">
                        <input required readonly id="entidad_nombre" type="text" class="form-control" value="{{$editing ? $viewData['item']['nombre'] : ''}}">
                        <input type="hidden" id="entidad_id" name="entidad_id" value="{{$editing ? $viewData['item']['entidad_id'] : ''}}">
                        <div class="input-group-append">
                            <button class="btn btn-success" type="button" data-toggle="modal" data-target="#searchEntidad">+</button>
                        </div>
                    </div>
                </div>
                
                <div class="col-12 col-md-4 px-4">
                    <label>Categoria</label>
                    <input readonly type="text" class="form-control" id="entidad_tipo_descripcion" value="{{$editing ? $viewData['item']['entidad_tipo_descripcion'] : ''}}"/>
                </div>

                <div class="col-12 col-md-4 px-4">
                    <label>Sub Categoria</label>
                    <input readonly type="text" class="form-control" id="entidad_sub_tipo_descripcion" value="{{$editing ? $viewData['item']['entidad_sub_tipo_descripcion'] : ''}}"/>
                </div>

                <div class="col-12 px-4 text-center">
                    <label class="mt-2"><b><u>Con cargo a:</u></b></label>
                </div>

                <div class="col-12 col-md-4 px-4">
                    <label>SCIS</label>
                    <input readonly id="scis" type="number" name="scis" class="form-control" value="{{isset($viewData['item']) ? $viewData['item']['scis'] : ''}}"/>
                </div>
                <div class="col-12 col-md-4 px-4">
                    <label>20 de Octubre</label>
                    <input readonly id="20_de_octubre" type="number" name="20_de_octubre" class="form-control" value="{{isset($viewData['item']) ? $viewData['item']['20_de_octubre'] : ''}}"/>
                </div>
                <div class="col-12 col-md-4 px-4">
                    <label>Prevension Salud</label>
                    <input readonly id="prevension_salud" type="number" name="prevension_salud" class="form-control" value="{{isset($viewData['item']) ? $viewData['item']['prevension_salud'] : ''}}"/>
                </div>
            </div>

            <hr/>
        
            @if ($editing)
            <div class="mx-auto" style="width: max-content;">
                <div class="text-center">
                    <h5><b><u>Archivos Subidos</u></b></h5>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($viewData['item']['file_factura'] as $key => $file)
                        <tr>
                            <td>
                                <a href="{{route('open-file.index',['path' => str_replace('documentos/','',$file->path)])}}" target="_blank" >{{$file->name}}</a>
                            </td>
                            <td>
                                {{$file['tipo']}}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            <div class="mx-auto" style="width: max-content;">
                <div class="text-center">
                    <h5><b><u>Nuevos Archivos</u></b></h5>
                </div>
                <label>Tipo de Archivo</label>
                <div class="form-inline">
                    <select id="select_tipo_archivo" class="form-control mr-2">
                        <option value="" hidden>Seleccionar</option>
                        @foreach ($viewData['tipo_archivo'] as $key => $fr_item)
                            <option value="{{$fr_item['id']}}" >{{$fr_item['descripcion']}}</option>
                        @endforeach
                    </select>
                    <button id="btn_add_file" type="button" class="btn btn-success" onclick="$('#input_files').click();"> + Agregar Archivos</button>
                </div>

                <input id="input_file" type="file" style="display:none;" />
                <div id="list_files" class="mt-2"></div>
            </div>

            <hr/>
            <?php $indexFacturaHospitalItem = -1; ?>

            <div class="mb-4">
                <div class="text-center">
                    <h5><b><u>Items</u></b></h5>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalGetAfiliado">+ Buscar Afiliado</button>
                </div>

                <h5 class="mx-2">
                    <b>AFILIADOS FALTA RESOLVER</b>
                </h5>

                <table id="table_afiliado_falta_resolver" class="table mx-2">
                    <thead class="thead-dark">
                        <tr>
                            <th>Fecha</th>
                            <th>DNI</th>
                            <th>Ap. Nom.</th>
                            <th>Detalle</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>            
            @if ($editing)
                @foreach ($viewData['item']['factura_hospital_item'] as $key => $item)
                    @if ($item['tipo'] == 'acreditar' && $item['status'] != 'aprobado')
                        <?php 
                            $indexFacturaHospitalItem += 1; 
                            $numero_documento_readonly = $item['afiliado_id'] != '0' ? 'readonly=true' : '';
                        ?>
                        <tr id="{{'table_tr_factura_hospital_item_'.$indexFacturaHospitalItem}}">
                            <td class="d-flex">
                            @if ($item['status'] == 'falta-afiliado')
                                <span title="Afiliado inexistente. Se envia a Afiliaciones para su resolucion." style="background-color: red; padding: 6px; margin-right: 6px; color: yellow; border: 1px solid black; border-radius: 50%;">!</span>
                            @endif
                            @if ($item['status'] == 'falta-numero-expediente')
                            <div class="d-flex" id="{{'div_aviso_numero_expeidnete_'.$indexFacturaHospitalItem}}">
                                <span title="Afiliado sin numero de expediente. Se envia a Mesa de Entrada para su resolucion." style="background-color: red; padding: 6px; margin-right: 6px; color: yellow; border: 1px solid black; border-radius: 50%;"><b>?</b></span>
                                @if ($user->role == 40)
                                <button type="button" class="btn btn-success mr-1" onclick="fOpenModalNumeroExpedienteAfiliado('{{$item['afiliado_id']}}','{{$indexFacturaHospitalItem}}')">Agregar</button>
                                @endif
                            </div>
                            @endif
                                <input style="width: max-content;" value="{{( new \DateTime($item['fecha']))->format('Y-m-d')}}" class="form-control" type="date" id="{{'factura_hospital_item_fecha_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_fecha_'.$indexFacturaHospitalItem}}" required/>
                            </td>
                            <td><input value="{{$item['numero_documento']}}" {{$numero_documento_readonly}} class="form-control" type="text" maxlength="100" id="{{'factura_hospital_item_numero_documento_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_numero_documento_'.$indexFacturaHospitalItem}}" required /></td>
                            <td><input value="{{$item['nombre']}}" {{$numero_documento_readonly}} class="form-control" type="text" maxlength="100" id="{{'factura_hospital_item_apellido_nombre_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_apellido_nombre_'.$indexFacturaHospitalItem}}" required /></td>
                            <td><textarea row="3" class="form-control" type="text" maxlength="60000" id="{{'factura_hospital_item_detalle_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_detalle_'.$indexFacturaHospitalItem}}" >{{$item['detalle']}}</textarea></td>
                            <td><input value="{{$item['monto_total']}}" class="form-control" type="number" onchange="fCalcularMontoTotal();" id="{{'factura_hospital_item_total_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_total_'.$indexFacturaHospitalItem}}" required /></td>
                            <td class="text-center"><button class="btn btn-danger" type="button" id="{{'remove_factura_hospital_item_'.$indexFacturaHospitalItem}}" onclick="remove_factura_hospital_item({{$indexFacturaHospitalItem}})">-</button></td>
                            <input type="hidden" id="{{'factura_hospital_item_removed_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_removed_'.$indexFacturaHospitalItem}}" value="0"/>
                            <input value="{{$item['entidad_id'] ? $item['entidad_id'] : '0'}}" type="hidden" id="{{'factura_hospital_item_entidad_id_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_entidad_id_'.$indexFacturaHospitalItem}}"/>
                            <input value="{{$item['tipo'] == 'debitar' ? '1' : '0'}}" type="hidden" id="{{'factura_hospital_item_debitar_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_debitar_'.$indexFacturaHospitalItem}}"/>
                            <input type="hidden" value="{{$item['id']}}" name="{{'factura_hospital_item_id_'.$indexFacturaHospitalItem}}" />
                        </tr>
                    @endif
                @endforeach
            @endif
                    </tbody>
                </table>

                <h5 class="mx-2">
                    <b>A Acreditar </b>
                    {{--<button type="button" class="btn btn-success" onclick="agregarFacturaHospitalItem('','','0','0')">+ Agregar</button>--}}
                </h5>
            
                <table id="table_a_acreditar" class="table mx-2">
                    <thead style="background-color: green; color: white;">
                        <tr>
                            <th>Fecha</th>
                            <th>DNI</th>
                            <th>Ap. Nom.</th>
                            <th>Detalle</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
            @if ($editing)
                @foreach ($viewData['item']['factura_hospital_item'] as $key => $item)
                    @if ($item['tipo'] == 'acreditar' && $item['status'] == 'aprobado')
                        <?php 
                            $indexFacturaHospitalItem += 1; 
                            $numero_documento_readonly = $item['afiliado_id'] != '0' ? 'readonly=true' : '';
                        ?>
                        <tr id="{{'table_tr_factura_hospital_item_'.$indexFacturaHospitalItem}}">
                            <td><input value="{{( new \DateTime($item['fecha']))->format('Y-m-d')}}" class="form-control" type="date" id="{{'factura_hospital_item_fecha_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_fecha_'.$indexFacturaHospitalItem}}" required/></td>
                            <td><input value="{{$item['numero_documento']}}" {{$numero_documento_readonly}} class="form-control" type="text" maxlength="100" id="{{'factura_hospital_item_numero_documento_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_numero_documento_'.$indexFacturaHospitalItem}}" required /></td>
                            <td><input value="{{$item['nombre']}}" {{$numero_documento_readonly}} class="form-control" type="text" maxlength="100" id="{{'factura_hospital_item_apellido_nombre_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_apellido_nombre_'.$indexFacturaHospitalItem}}" required /></td>
                            <td><textarea row="3" class="form-control" type="text" maxlength="60000" id="{{'factura_hospital_item_detalle_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_detalle_'.$indexFacturaHospitalItem}}" >{{$item['detalle']}}</textarea></td>
                            <td><input value="{{$item['monto_total']}}" class="form-control" type="number" onchange="fCalcularMontoTotal();" id="{{'factura_hospital_item_total_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_total_'.$indexFacturaHospitalItem}}" required /></td>
                            <td class="text-center"><button class="btn btn-danger" type="button" id="{{'remove_factura_hospital_item_'.$indexFacturaHospitalItem}}" onclick="remove_factura_hospital_item({{$indexFacturaHospitalItem}})">-</button></td>
                            <input type="hidden" id="{{'factura_hospital_item_removed_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_removed_'.$indexFacturaHospitalItem}}" value="0"/>
                            <input value="{{$item['entidad_id'] ? $item['entidad_id'] : '0'}}" type="hidden" id="{{'factura_hospital_item_entidad_id_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_entidad_id_'.$indexFacturaHospitalItem}}"/>
                            <input value="{{$item['tipo'] == 'debitar' ? '1' : '0'}}" type="hidden" id="{{'factura_hospital_item_debitar_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_debitar_'.$indexFacturaHospitalItem}}"/>
                            <input type="hidden" value="{{$item['id']}}" name="{{'factura_hospital_item_id_'.$indexFacturaHospitalItem}}" />
                        </tr>
                    @endif
                @endforeach
            @endif
                    </tbody>
                </table>
                
                <h5 class="mx-2">
                    <b>A Debitar </b>
                    {{--<button type="button" class="btn btn-success" onclick="agregarFacturaHospitalItem('','','0','1')">+ Agregar</button>--}}
                </h5>
            
                <table id="table_a_debitar" class="table mx-2">
                    <thead class="bg-danger text-white">
                        <tr>
                            <th>Fecha</th>
                            <th>DNI</th>
                            <th>Ap. Nom.</th>
                            <th>Detalle</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
            @if ($editing)
                @foreach ($viewData['item']['factura_hospital_item'] as $item)
                    @if ($item['tipo'] == 'debitar')
                        <?php 
                            $indexFacturaHospitalItem += 1; 
                            $numero_documento_readonly = $item['afiliado_id'] != '0' ? 'readonly=true' : '';
                        ?>
                        <tr id="{{'table_tr_factura_hospital_item_'.$indexFacturaHospitalItem}}">
                            <td><input value="{{( new \DateTime($item['fecha']))->format('Y-m-d')}}" class="form-control" type="date" id="{{'factura_hospital_item_fecha_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_fecha_'.$indexFacturaHospitalItem}}" required/></td>
                            <td><input value="{{$item['numero_documento']}}" {{$numero_documento_readonly}} class="form-control" type="text" maxlength="100" id="{{'factura_hospital_item_numero_documento_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_numero_documento_'.$indexFacturaHospitalItem}}" required /></td>
                            <td><input value="{{$item['nombre']}}" {{$numero_documento_readonly}} class="form-control" type="text" maxlength="100" id="{{'factura_hospital_item_apellido_nombre_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_apellido_nombre_'.$indexFacturaHospitalItem}}" required /></td>
                            <td><textarea row="3" class="form-control" type="text" maxlength="60000" id="{{'factura_hospital_item_detalle_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_detalle_'.$indexFacturaHospitalItem}}" >{{$item['detalle']}}</textarea></td>
                            <td><input value="{{$item['monto_total']}}" class="form-control" type="number" onchange="fCalcularMontoTotal();" id="{{'factura_hospital_item_total_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_total_'.$indexFacturaHospitalItem}}" required /></td>
                            <td class="text-center"><button class="btn btn-danger" type="button" id="{{'remove_factura_hospital_item_'.$indexFacturaHospitalItem}}" onclick="remove_factura_hospital_item({{$indexFacturaHospitalItem}})">-</button></td>
                            <input type="hidden" id="{{'factura_hospital_item_removed_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_removed_'.$indexFacturaHospitalItem}}" value="0"/>
                            <input value="{{$item['entidad_id'] ? $item['entidad_id'] : '0'}}" type="hidden" id="{{'factura_hospital_item_entidad_id_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_entidad_id_'.$indexFacturaHospitalItem}}"/>
                            <input value="{{$item['tipo'] == 'debitar' ? '1' : '0'}}" type="hidden" id="{{'factura_hospital_item_debitar_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_debitar_'.$indexFacturaHospitalItem}}"/>
                            <input type="hidden" value="{{$item['id']}}" name="{{'factura_hospital_item_id_'.$indexFacturaHospitalItem}}" />
                        </tr>
                    @endif
                @endforeach
            @endif
                    </tbody>
                </table>

                <button class="btn btn-success float-right ml-2" type="button" onclick="submitForm();">Aceptar</button>
                <a class="btn btn-danger float-right" href="{{ route('novedades.get-index',['sub_page'=>'recibidas']) }}">Cancelar</a>
                <div style="clear: both;"></div>
            </div>
        </div>
    </form>

    <!-- Modal Modificar Numero Expediente-->
    <div class="modal fade" id="modal_modificar_numero_expediente_afiliado" tabindex="-1" role="dialog" aria-labelledby="modal_modificar_numero_expediente_label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal_modificar_numero_expediente_afiliado_label">Modificar Numero de Expediente</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cancelar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                    <form id="form_modificar_numero_expediente_afiliado" method="POST">
                        @csrf
                        <div class="modal-body">
                            <label>Numero de expediente:</label>
                            <input class="form-control" type="text" maxlength="100" name="numero_expediente"/>
                        </div>
                        <div class="modal-footer">
                            <button id="btn_close_modal_modificar_numero_expediente_afiliado" type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button onclick="fSendFormNumeroExpedienteAfiliado()" type="button" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
            </div>
        </div>
    </div>
    <button id="btn_open_modal_modificar_numero_expediente" hidden class="nav-link" data-toggle="modal" data-target="#modal_modificar_numero_expediente_afiliado">-</button>
    <script type="text/javascript">
        let rawRouteModificarNumeroExpedienteAfiliado = "{{route('afiliado.numero-expediente.modificar',['afiliado_id'=>'p_afiliado_id'])}}";
        let routeModificarNumeroExpedienteAfiliado = '';
        let trIdModificarNumeroExpedienteAfiliado = '';
        function fOpenModalNumeroExpedienteAfiliado(afiliado_id,tr_id) {
            routeModificarNumeroExpedienteAfiliado = rawRouteModificarNumeroExpedienteAfiliado.replace('p_afiliado_id',afiliado_id)
            trIdModificarNumeroExpedienteAfiliado = tr_id;
            $('#btn_open_modal_modificar_numero_expediente').click();
        }
        function fSendFormNumeroExpedienteAfiliado() {
            let formElement = document.getElementById("form_modificar_numero_expediente_afiliado");
            let formData = new FormData(formElement);
            $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: routeModificarNumeroExpedienteAfiliado,
                            type: 'POST',
                            data: formData,
                            success: function (response) {
                                alert('Numero de expediente modificado con exito.');

                                $(`#div_aviso_numero_expediente_${trIdModificarNumeroExpedienteAfiliado}`).remove();
                                let newRowContent = $(`#table_tr_factura_hospital_item_${trIdModificarNumeroExpedienteAfiliado}`).remove().clone();

                                $("#table_a_acreditar tbody").append(newRowContent);

                                $('#btn_close_modal_modificar_numero_expediente_afiliado').click();
                            },
                            error: function (response) {
                                alert('Ah ocurrido un error inesperado!')
                            },
                            cache: false,
                            processData: false,
                            contentType: false
            });
        }
    </script>

    <input type="hidden" value="factura-hospital" id="get-afiliado_formulario" />
    @include('App.Modals.get-afiliado')
    <script type="text/javascript">
    function getAfiliado(numero_expediente,apellido_nombre,numero_documento,entidad_id,afiliado_id,debitar) {
        agregarFacturaHospitalItem(numero_expediente,apellido_nombre,numero_documento,entidad_id,afiliado_id,debitar);
    }
    </script>
    

    @include('App.Modals.search-entidad')
    <script type="text/javascript">
        function fSelectEntidad(entidadId,entidadNombre,entidadTipoDescripcion,entidadSubTipoDescripcion) {
            $('#entidad_nombre').val(entidadNombre);
            $('#entidad_id').val(entidadId);
            $('#entidad_tipo_descripcion').val(entidadTipoDescripcion);
            $('#entidad_sub_tipo_descripcion').val(entidadSubTipoDescripcion);

            $('#title_entidad').html(' - '+entidadNombre);
        }
    </script>

    <script type="text/javascript">

        const userRole = {!! json_encode($user->role) !!}
        const item = {!! json_encode( isset($viewData['item']) ? $viewData['item'] : null ) !!}
        const factura_hospital_item = [];
        const files = [];
        const files_tipo_archivo = [];
        const tipo_archivo = {!! json_encode($viewData['tipo_archivo']) !!};
        let indexFacturaHospitalItem = {!! json_encode( isset($viewData['item']) ? count($viewData['item']['factura_hospital_item'])-1 : -1 ) !!};
        let indexADebitar = -1;
        let indexAPagar = -1;

        async function submitForm(){

            let flagFile = false;

            let factura = tipo_archivo.find(element => element['descripcion'] == 'Factura')

            files_tipo_archivo.forEach(element => {
                if (element == factura.id) {
                    flagFile = true;
                }
            });

            if (item || flagFile) {
                if ($('#form_factura').valid() && $('#entidad_nombre').val()) {
                    if (confirm('¿Seguro que desea enviar el formulario?')) {
                        let formElement = document.getElementById("form_factura");
                        let formData = new FormData(formElement);

                        files.forEach((element,index) => {
                            formData.append(`file[]`, element);
                            formData.append(`files_tipo_archivo[]`, files_tipo_archivo[index]);
                        });

                        formData.append('totalFacturaHospitalItem',indexFacturaHospitalItem);

                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: "{{route('factura.store-update-hospital')}}",
                            type: 'POST',
                            data: formData,
                            success: function (response) {
                                window.location.href = `<?php
                                                            if (isset($viewData['item'])) 
                                                                echo route('factura.show-hospital',['factura_id'=>$viewData['item']['id']]);
                                                            else
                                                                echo route('factura.get-lista');
                                                        ?>`;
                            },
                            error: function (response) {
                                window.location.href = "<?php echo route('novedades.get-index',['sub_page'=>'recibidas']) ?>";
                            },
                            cache: false,
                            processData: false,
                            contentType: false
                        });
                    }
                } else {
                    alert('Uno o mas campos tienen errores o estan vacios.');
                }
            } else {
                alert('Debe subir un archivo de tipo Factura para enviar el formulario.');
            }
        }

        let routecheckActivoAfiliadoSistema = "{{route('check-activo-afiliado-sistema',['afiliado_id'=>'p_afiliado_id'])}}";

        function agregarFacturaHospitalItem(numero_expediente,apellido_nombre,numero_documento,entidad_id,afiliado_id,debitar) {
            indexFacturaHospitalItem += 1;

            let readonly = entidad_id != '0' ? 'readonly' : ''
            if (numero_expediente == 'null' || numero_expediente == '') numero_expediente = false;

            let afiliado_falta_resolver = !readonly || !numero_expediente;

            let newRowContent = `
                <tr id="table_tr_factura_hospital_item_${indexFacturaHospitalItem}">
                    <td>
                        ${!readonly && debitar == '0' ? 
                            `<span class="float-left" title="Afiliado inexistente. Se envia a Afiliaciones para su resolucion." style="background-color: red; padding: 6px; margin-right: 6px; color: yellow; border: 1px solid black; border-radius: 50%;"><b>?</b></span>`
                        : ''}
                        ${readonly && !numero_expediente && debitar == '0'? 
                            `<div class="d-flex float-left" id="div_aviso_numero_expediente_${indexFacturaHospitalItem}">
                                <span title="Afiliado sin numero de expediente. Se envia a Mesa de Entrada para su resolucion." style="background-color: red; padding: 6px; margin-right: 6px; color: yellow; border: 1px solid black; border-radius: 50%;"><b>?</b></span>
                                ${userRole == '40' ? `
                                <button type="button" class="btn btn-success mr-1" onclick="fOpenModalNumeroExpedienteAfiliado('${afiliado_id}','${indexFacturaHospitalItem}')">+ Nro. Exp.</button>
                                ` : ''}
                            </div>`
                        : ''}
                        <input style="width: max-content;" class="form-control float-left" type="date" id="factura_hospital_item_fecha_${indexFacturaHospitalItem}" name="factura_hospital_item_fecha_${indexFacturaHospitalItem}" required />
                    </td>
                    <td><input value="${numero_documento}"`+ readonly +` class="form-control" type="text" minlength="8" maxlength="8" id="factura_hospital_item_numero_documento_${indexFacturaHospitalItem}" name="factura_hospital_item_numero_documento_${indexFacturaHospitalItem}" required /></td>
                    <td><input value="${apellido_nombre}"`+ readonly +` class="form-control" type="text" maxlength="100" id="factura_hospital_item_apellido_nombre_${indexFacturaHospitalItem}" name="factura_hospital_item_apellido_nombre_${indexFacturaHospitalItem}" required /></td>
                    <td><textarea row="3" class="form-control" type="text" maxlength="60000" id="factura_hospital_item_detalle_${indexFacturaHospitalItem}" name="factura_hospital_item_detalle_${indexFacturaHospitalItem}"></textarea></td>
                    <td><input class="form-control" type="number" onchange="fCalcularMontoTotal();" id="factura_hospital_item_total_${indexFacturaHospitalItem}" name="factura_hospital_item_total_${indexFacturaHospitalItem}" required /></td>
                    <td class="text-center"><button class="btn btn-danger" type="button" id="remove_factura_hospital_item_${indexFacturaHospitalItem}" onclick="remove_factura_hospital_item(${indexFacturaHospitalItem})">-</button>
                    </td>
                    <input type="hidden" id="factura_hospital_item_removed_${indexFacturaHospitalItem}" name="factura_hospital_item_removed_${indexFacturaHospitalItem}" value="0"/>
                    <input value="${entidad_id}" type="hidden" id="factura_hospital_item_entidad_id_${indexFacturaHospitalItem}" name="factura_hospital_item_entidad_id_${indexFacturaHospitalItem}"/>
                    <input value="${debitar}" type="hidden" id="factura_hospital_item_debitar_${indexFacturaHospitalItem}" name="factura_hospital_item_debitar_${indexFacturaHospitalItem}"/>
                </tr>
            `;

            if (debitar == '0') {
                if (!readonly || !numero_expediente) {
                    $("#table_afiliado_falta_resolver tbody").append(newRowContent);
                } else {
                    $("#table_a_acreditar tbody").append(newRowContent);
                }
            } else {
                $("#table_a_debitar tbody").append(newRowContent);
            }

            if (afiliado_id != '0') {
                let route = routecheckActivoAfiliadoSistema.replace('p_afiliado_id',afiliado_id)

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: route,
                    type: 'GET',
                    success: function (response) {
                        if (!response.activo && response.fechaLastBaja) {
                            let fecha = new Date(response.fechaLastBaja);
                            $(`#factura_hospital_item_detalle_${indexFacturaHospitalItem}`).val('BAJA '+(fecha.getDate()+1)+'/'+(fecha.getMonth()+1)+'/'+fecha.getFullYear());
                        }
                    },
                    error: function (response) {
                        alert('Ah ocurrido un error inesperado!')
                    },
                });
            }
        };

        function remove_factura_hospital_item(indexFacturaHospitalItem){
            $('#table_tr_factura_hospital_item_'+indexFacturaHospitalItem).remove();
            $('#factura_hospital_item_removed_'+indexFacturaHospitalItem).val('1');
        }

        $('#btn_add_file').click(function() {
            if ($('#select_tipo_archivo').val() != '') {
                $('#input_file').click();
            } else {
                alert('Debe seleccionar un tipo de archivo.');
            }
        });

        $('#input_file').change(function() {
            if ($('#input_file').val() != '') {
                files.push($('#input_file')[0].files[0]);
                files_tipo_archivo.push($('#select_tipo_archivo').val());
            }
            drawFileList();
            $('#input_file').val('');
            $('#select_tipo_archivo').val('');
        });

        const urlIconTrash = "{{asset('storage/images/icon-trash.png')}}";
        function drawFileList() {
            $('#list_files').empty();
            if (files) {
                files.forEach((file,index) => {
                    let fileElement = $(`<div id="file-element-${index}"></div>`);
                    let fileElementIconTrash = $(`<img src="${urlIconTrash}" width="25" class="d-inline" style="margin-top: -5px; cursor:pointer;"/>`)
                    fileElement.append(fileElementIconTrash);
                    fileElement.append(`${tipo_archivo.find(element => element.id == files_tipo_archivo[index]).descripcion} - ${file.name}`)
                    let br = $('<br class="mt-2"/>');
                    fileElementIconTrash.data('fileIndex', index);
                    $('#list_files').append(fileElement);
                    $('#list_files').append(br);
                    
                    fileElementIconTrash.click(function(event) {
                        let fileElementIconTrash = $(event.target);
                        files.splice(fileElementIconTrash.data('fileIndex'), 1);
                        files_tipo_archivo.splice(fileElementIconTrash.data('fileIndex'), 1);
                        $('#file-element-'+fileElementIconTrash.data('fileIndex')).remove();
                        fileElement.remove();
                        br.remove();
                    });
                });
            }
        }

        function fCalcularMontoTotal(debitar) {

            let totalDebitar = 0;
            let totalAcreditar = 0;
            
            for (let index = 0; index <= indexFacturaHospitalItem; index++) {
                if ( $(`#factura_hospital_item_removed_${index}`).val() != '1') {
                    if ($(`#factura_hospital_item_debitar_${index}`).val() == '0') {
                        totalAcreditar += parseInt($(`#factura_hospital_item_total_${index}`).val());
                    }
                    if ($(`#factura_hospital_item_debitar_${index}`).val() == '1') {
                        totalDebitar += parseInt($(`#factura_hospital_item_total_${index}`).val());
                    }
                }
            }

            $('#monto_total_acreditar').val(totalAcreditar);
            $('#monto_total_debitar').val(totalDebitar);

        }

        
    </script>
</x-app-layout>