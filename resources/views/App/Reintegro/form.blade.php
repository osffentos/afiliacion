<x-app-layout>
    <?php 
        $user = Illuminate\Support\Facades\Auth::user();
        $isAdmin = $user->role == 30 ? true : false;

        $isPendiente = isset($viewData['movimiento']) && $viewData['movimiento']->status == 'pendiente' ? true : false;
        $isInRevision = isset($viewData['movimiento']) && $viewData['movimiento']->status == 'revision' ? true : false;
        $isInCreation = isset($viewData['movimiento']) && $viewData['movimiento']->status == 'creacion' ? true : false;

        $editing =  
                    (
                        isset($viewData['movimiento']) &&
                        (
                            $viewData['movimiento']->status == 'pendiente' ||
                            $viewData['movimiento']->status == 'revision' ||
                            $viewData['movimiento']->status == 'creacion'
                        )
                    ) ||
                    $viewData['action'] == 'create'
                    
                    ? true : false;
    ?>

    <style>
        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
    <x-slot name="header">
        @include('App.Partials.navbar-afiliado', [
            'action'=>'afiliado-show',
            'active'=>'formularios',
            'afiliado_id'=>$viewData['afiliado']->id,
            'userRole'=>$user->role,
            'filial_code'=>$viewData['afiliado']->filial_code,
            ])
    </x-slot>

    <div class="container border shadow-lg p-3 mb-5 bg-white rounded mt-4 position-relative" style="background-color: whitesmoke">

        @if (isset($viewData['movimiento']))
        <div class="text-center position-absolute" style="left: 15px;">
            <h4 class="bg-dark p-2 
                {{$viewData['movimiento']->status == 'aprobado' ? 'text-success' : ''}}
                {{$viewData['movimiento']->status == 'creacion' ? 'text-success' : ''}}
                {{$viewData['movimiento']->status == 'pendiente' ? 'text-primary' : ''}}
                {{$viewData['movimiento']->status == 'revision' ? 'text-warning' : ''}}
                {{$viewData['movimiento']->status == 'rechazado' ? 'text-danger' : ''}}
                ">
            <b>Formulario 
                {{$viewData['movimiento']->status == 'revision' ? 'en revision' : ''}}
                {{$viewData['movimiento']->status == 'creacion' ? 'en creacion' : '' }}
                {{  $viewData['movimiento']->status != 'creacion' &&
                    $viewData['movimiento']->status != 'revision' ? $viewData['movimiento']->status : ''}}
            </b>
            </h4>
        </div>
        @endif
        @if ($viewData['action'] == 'show')
        <div class="text-center position-absolute" style="left: 15px;">
            <h4 class="bg-dark p-2 text-white">
                <b>{{$viewData['item']['pagado'] ? 'Pagado' : 'No Pagado'}}</b>
            </h4>
        </div>
        @endif
        <div class="text-center position-absolute" style="right: 15px;">
            <h4 class="bg-danger text-white p-2">Exp: {{$viewData['afiliado']->numero_expediente}}</h4>
        </div>

        <h3 class="text-center">Formulario - Reintegro </h3>

        <a class="text-center" href={{route('afiliado.show', ['afiliado_id'=>$viewData['afiliado']->id])}}>
            <h3>DELEGACION {{$viewData['afiliado']->filial_descripcion}}</h3>
            <h3>{{$viewData['afiliado']->apellido_nombre}}</h3>
            <h3>{{$viewData['afiliado']->cuil}}</h3>
        </a>

            <form id="form_reintegro" action="" method="POST" enctype="multipart/form-data">
                @csrf
            @if (isset($viewData['movimiento']))
                <input hidden name="movimiento_id" value="{{$viewData['movimiento']->id}}">
            @endif

            @if (isset($viewData['movimiento']) && $isAdmin)
                <input hidden name="submit_value" id="submit_value" />
            @endif

                <div class="max-w-md w-100 m-auto">
                    <label>CBU - ALIAS</label>
                    <input maxlength="100" class="form-control" type="text" name="cbu" required value="{{isset($viewData['item']) ? $viewData['item']->cbu : ''}}" {{ ($isAdmin && $viewData['action'] != 'create') || !$editing ? 'readonly=true' : ''}}/>

                    <label>Titular Cuenta</label>
                    <input maxlength="100" class="form-control" type="text" name="titular_cuenta" required value="{{isset($viewData['item']) ? $viewData['item']->titular_cuenta : ''}}" {{ ($isAdmin && $viewData['action'] != 'create') || !$editing ? 'readonly=true' : ''}}/>

                    <label>Banco</label>
                    <input maxlength="100" class="form-control" type="text" name="banco" required value="{{isset($viewData['item']) ? $viewData['item']->banco : ''}}" {{ ($isAdmin && $viewData['action'] != 'create') || !$editing ? 'readonly=true' : ''}}/>

                    <label class="mt-2">Monto Solicitado</label>
                    <input class="form-control" type="number" name="monto" id="monto" required value="{{isset($viewData['item']) ? $viewData['item']->monto : ''}}" {{ ($isAdmin && $viewData['action'] != 'create') || !$editing ? 'readonly=true' : ''}}/>

                    <label class="mt-2"><b><u>Correo</u></b></label>
                    <input class="form-control" type="text" name="afiliado_correo" value="{{isset($viewData['afiliado']['correo']) ? $viewData['afiliado']['correo'] : ''}}" {{ ($isAdmin && $viewData['action'] != 'create') || !$editing ? 'readonly=true' : ''}}/>

                    <label class="mt-2"><b><u>Fecha Solicitud</u></b></label>
                    <input type="date" value="{{ isset($viewData['item']->fecha_solicitud) ? \DateTime::createFromFormat('Y-m-d H:i:s',$viewData['item']->fecha_solicitud)->format('Y-m-d')
                        : date('Y-m-d')}}" readonly class="form-control"/>

                </div>

            @if (isset($viewData['files']))
            <div class="text-center">
                <h5 class="mt-4">Lista de Archvios</h5>
                <table class="table mt-3 mb-0">
                    <thead>

                    </thead>
                    <tbody>
                    <?php $keyFiles = 0; ?>
                    @foreach ($viewData['files'] as $key => $file)
                        <tr>
                            <td>
                                <a href="{{route('open-file.index',['path' => str_replace('documentos/','',$file->path)])}}" target="_blank" >{{$file->tipo_file_descripcion . ' - ' .$file->name}}</a>
                            </td>
                        </tr>
                    <?php $keyFiles += 1; ?>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
                <div class="max-w-md w-100 m-auto">

                    <label class="d-block mt-4"><b><u>Datos de Comprobante de Pago</u></b></label>
                    <label class="mt-2">Fecha</label>
                    <input class="form-control" type="date" id="cp_fecha" name="cp_fecha" required value="{{isset($viewData['item']) ? $viewData['item']['cp_fecha'] : ''}}" {{ ($isAdmin && $viewData['action'] != 'create') || !$editing ? 'readonly=true' : ''}}/>

                    <label class="mt-2">Tipo</label>
                    <div id="reintegro_checkbox">
                        <div class="form-check">
                            <input name="cp_factura" id="cp_factura" class="form-check-input" onclick="{{($isAdmin && $viewData['action'] != 'create') || !$editing ? 'return false;' : ''}}" type="checkbox" {{isset($viewData['item']['cp_factura']) && $viewData['item']['cp_factura'] ? 'checked' : ''}}>
                            <label class="form-check-label">
                            Factura
                            </label>
                        </div>
                        <div class="form-check">
                            <input name="cp_ticket" id="cp_ticket" class="form-check-input" onclick="{{($isAdmin && $viewData['action'] != 'create') || !$editing ? 'return false;' : ''}}" type="checkbox" {{isset($viewData['item']['cp_factura']) && $viewData['item']['cp_ticket'] ? 'checked' : ''}}>
                            <label class="form-check-label">
                            Ticket
                            </label>
                        </div>
                    </div>
                    <script type="text/javascript">
                        $('#reintegro_checkbox input[type="checkbox"]').on('change', function() {
                            $('input[type="checkbox"]').not(this).prop('checked', false);
                        });
                    </script>

                    <label class="mt-2">Razon Social / Nombre Comercial</label>
                    <input class="form-control" id="cp_razon_social_nombre_comercial" type="text" maxlength="100" name="cp_razon_social_nombre_comercial" required value="{{isset($viewData['item']) ? $viewData['item']->cp_razon_social_nombre_comercial : ''}}" {{ ($isAdmin && $viewData['action'] != 'create') || !$editing ? 'readonly=true' : ''}}/>

                    <label class="mt-2">Cuil-Cuit</label>
                    <input class="form-control" id="cp_cuil_cuit" type="text" maxlength="11" minlength="11" name="cp_cuil_cuit" required value="{{isset($viewData['item']) ? $viewData['item']->cp_cuil_cuit : ''}}" {{ ($isAdmin && $viewData['action'] != 'create') || !$editing ? 'readonly=true' : ''}}/>

                    <label class="mt-2">Numero</label>
                    <input class="form-control" id="cp_numero" type="number" maxlength="100" name="cp_numero" required value="{{isset($viewData['item']) ? $viewData['item']->cp_numero : ''}}" {{ ($isAdmin && $viewData['action'] != 'create') || !$editing ? 'readonly=true' : ''}}/>

                    <label class="mt-2">Detalle</label>
                    <input class="form-control" type="text" maxlength="100" name="cp_detalle" value="{{isset($viewData['item']) ? $viewData['item']->cp_detalle : ''}}" {{ ($isAdmin && $viewData['action'] != 'create') || !$editing ? 'readonly=true' : ''}}/>

                    <hr/>
                    
                    @if (
                            $viewData['action'] == 'show' || 
                            (
                                $isAdmin && ($isPendiente || $isInRevision)
                            ) || 
                            $isAdmin && $viewData['action'] == 'create'
                        )
                    <label class="mt-2"><b><u>Fecha Aprobacion</u></b></label>
                    <input type="date" value="{{
                        isset($viewData['item']->fecha_aprobacion) && $viewData['item']->fecha_aprobacion != NULL ? \DateTime::createFromFormat('Y-m-d H:i:s',$viewData['item']->fecha_aprobacion)->format('Y-m-d')
                            : date('Y-m-d')}}" {{ ($viewData['action'] == 'create' && $isAdmin) || $isPendiente || $isInRevision ? '' : 'readonly'}} class="form-control" name="fecha_aprobacion" />
                    @endif

                    <div class="text-center mt-3">
                        <label><b><u>¿Abonado a sindicato?</u></b></label>
                        <input type="checkbox" name="abonado_sindicato" id="abonado_sindicato" class="form-control" {{$viewData['item']['abonado_sindicato'] ? 'checked' : ''}} <?php if(($isAdmin && $viewData['action'] != 'create') || !$editing){echo "onclick='return false'";} ?>/>
                    </div>

                    @if ( 
                            $user->role == 30 ||
                            $user->role == 50 ||
                            $user->role == 60 ||
                            $user->role == 70 ||
                            $user->role == 80
                        )

                    <div class="input-group mb-3 mt-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-success text-white" >Autorizado</span>
                        </div>
                        <input value="0" class="form-control" name="monto_otorgado" id="monto_otorgado" maxlength="100" type="number"  value="{{isset($viewData['item']) ? $viewData['item']->monto_otorgado : ''}}" readonly/>
                    </div>

                    <div class="input-group mb-3 mt-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-danger text-white" >No Autorizado</span>
                        </div>
                        <input value="0" type="number" maxlength="100" class="form-control" id="mo_no_autorizado" name="mo_no_autorizado" value="{{isset($viewData['item']) ? $viewData['item']->mo_no_autorizado : ''}}" readonly>
                    </div>

                    <label class="mt-2"><b><u>Con cargo a:</u></b></label><br/>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">SCIS</span>
                        </div>
                        <input type="number" maxlength="100" class="form-control" id="mo_scis" name="mo_scis" {{$isAdmin && $editing ? '' : 'readonly=true'}} value="{{isset($viewData['item']) ? $viewData['item']->mo_scis : ''}}">
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" >20 de octubre</span>
                        </div>
                        <input type="number" maxlength="100" class="form-control" id="mo_20_de_octubre" name="mo_20_de_octubre" {{$isAdmin && $editing ? '' : 'readonly=true'}} value="{{isset($viewData['item']) ? $viewData['item']->mo_20_de_octubre : ''}}">
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" >Prevension Salud</span>
                        </div>
                        <input type="number" maxlength="100" class="form-control" id="mo_prevision_salud" name="mo_prevision_salud" {{$isAdmin && $editing ? '' : 'readonly=true'}} value="{{isset($viewData['item']) ? $viewData['item']->mo_prevision_salud : ''}}">
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" >OSFFENTOS</span>
                        </div>
                        <input type="number" maxlength="100" class="form-control" id="mo_osffentos" name="mo_osffentos" {{$isAdmin && $editing ? '' : 'readonly=true'}} value="{{isset($viewData['item']) ? $viewData['item']->mo_osffentos : ''}}">
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" >Abonado a sindicato</span>
                        </div>
                        <input readonly type="number" maxlength="100" class="form-control" id="mo_abonado_sindicato" name="mo_abonado_sindicato" {{$isAdmin && $editing ? '' : 'readonly=true'}} value="{{isset($viewData['item']) ? $viewData['item']->mo_abonado_sindicato : ''}}">
                    </div>
                    <button class="btn btn-primary float-right" type="button">Balancear</button>
                    <div style="clear: both;"></div>
                    <script type="text/javascript">

                        $('#abonado_sindicato').change(function() {
                            if ($('#abonado_sindicato').is(":checked")) {
                                $('#mo_scis').val(0)
                                $('#mo_20_de_octubre').val(0)
                                $('#mo_prevision_salud').val(0)
                                $('#mo_osffentos').val(0)
                                $('#mo_scis').prop('readonly', true);
                                $('#mo_20_de_octubre').prop('readonly', true);
                                $('#mo_prevision_salud').prop('readonly', true);
                                $('#mo_osffentos').prop('readonly', true);
                                $('#mo_abonado_sindicato').prop('readonly', false);
                            } else {
                                $('#mo_abonado_sindicato').val(0)
                                $('#mo_abonado_sindicato').prop('readonly', true);
                                $('#mo_scis').prop('readonly', false);
                                $('#mo_20_de_octubre').prop('readonly', false);
                                $('#mo_prevision_salud').prop('readonly', false);
                                $('#mo_osffentos').prop('readonly', false);
                            }
                        });

                        $('#abonado_sindicato').trigger('change');

                        if (!{!! json_encode($isAdmin && $editing) !!}) {
                            $('#mo_scis').prop('readonly', true);
                            $('#mo_20_de_octubre').prop('readonly', true);
                            $('#mo_prevision_salud').prop('readonly', true);
                            $('#mo_osffentos').prop('readonly', true);
                            $('#mo_abonado_sindicato').prop('readonly', true);
                        }


                        const sumarMontos = function sumarMontos() {
                            let suma = 
                                ($('#mo_scis').val() ? parseInt($('#mo_scis').val()) : 0) +
                                ($('#mo_20_de_octubre').val() ? parseInt($('#mo_20_de_octubre').val()) : 0) +
                                ($('#mo_prevision_salud').val() ? parseInt($('#mo_prevision_salud').val()) : 0) +
                                ($('#mo_osffentos').val() ? parseInt($('#mo_osffentos').val()) : 0) +
                                ($('#mo_abonado_sindicato').val() ?parseInt($('#mo_abonado_sindicato').val()) : 0);
                            $('#monto_otorgado').val(suma);

                            $('#mo_no_autorizado').val((parseInt($('#monto').val()) ? parseInt($('#monto').val()) : 0) - suma)
                        }

                        sumarMontos();

                        $('#monto').change(sumarMontos);
                        $('#mo_scis').change(sumarMontos);
                        $('#mo_20_de_octubre').change(sumarMontos);
                        $('#mo_prevision_salud').change(sumarMontos);
                        $('#mo_osffentos').change(sumarMontos);
                        $('#mo_abonado_sindicato').change(sumarMontos);
                    </script>
                    @endif
                </div>

            @if ( 
                    $viewData['action'] == 'create' || 
                    (
                        ($isInRevision || $isPendiente) &&
                        !$isAdmin
                    )
                )
                <div class="max-w-md w-100 m-auto">
                    <label class="mt-4">Tipo de Archivo</label>
                    <div class="form-inline">
                        <select id="select_tipo_archivo" class="form-control mr-2">
                            <option value="" hidden>Seleccionar</option>
                            @foreach ($viewData['tipo_archivo'] as $key => $fr_item)
                                <option value="{{$fr_item['id']}}" >{{$fr_item['descripcion']}}</option>
                            @endforeach
                        </select>
                        <button id="btn_add_file" type="button" class="btn btn-success" onclick="$('#input_files').click();"> + Agregar Archivos</button>
                    </div>
                

                    <label class="mt-4">Lista de Archivos Nuevos</label>

                    <input id="input_file" type="file" style="display:none" />
                </div>
                <div id="list_files" class="mt-2 text-center"></div>
                
            @endif
            </form>
            @if ( isset($viewData['afiliado']->numero_expediente) && $viewData['afiliado']->numero_expediente )
            <h3 class="text-center mt-3">Observaciones a enviar:</h3>
            <div class="p-2 border rounded bg-secondary mt-4">
                
                <div id="box-consultas" class="border p-2 bg-white" style="overflow-y: scroll; height:300px;">
                    @if (isset($viewData['itemConsultas']))
                        @foreach ($viewData['itemConsultas'] as $item)
                        <?php
                            $myConsulta = false;
                            $otherConsulta = false;
                            if ($item['user_id'] == $user->id) {
                                $myConsulta = '[' . Datetime::createFromFormat('Y-m-d H:i:s',  $item['created_at'])->format('d-m-Y H:i') . '] <b>' . $item['name'] . '</b><br/>' . $item['descripcion'];
                            } else {
                                $otherConsulta = '[' . Datetime::createFromFormat('Y-m-d H:i:s',  $item['created_at'])->format('d-m-Y H:i') . '] <b>' . $item['name'] . '</b><br/>' . $item['descripcion'];
                            }
                        ?>
                        
                            @if ($myConsulta)
                            <div class="text-right"><?php echo $myConsulta ?></div>
                            @endif
                            @if ($otherConsulta)
                            <div><?php echo $otherConsulta ?></div>
                            @endif
                            <br/>
                        @endforeach
                    @endif
                </div>
                <script type="text/javascript">
                    //scroll to the bottom of "#myDiv"
                    let myDiv = document.getElementById("box-consultas");
                        myDiv.scrollTop = myDiv.scrollHeight;
                </script>
                <form id="formConsulta">
                    
                    <input hidden name="item_table" value="{{ $viewData['action'] == 'show-movimiento' || $viewData['action'] == 'create'  ? 'reintegro_afiliado_movimiento' : 'reintegro_afiliado' }}" />

                    <input hidden name="item_id" value="{{$viewData['item']['id']}}" />

                    <div class="position-relative">
                    <textarea class="form-control" style="resize: none; width: calc(100% - 80px);" rows="3"  name="consulta_descripcion" id="consulta_descripcion"></textarea>
                    <img src="{{asset('storage/images/icon-send.png')}}" class="position-absolute text-success" style="bottom: 18px; right: 13px; background-color:rgb(0, 169, 0); border-radius: 50%; padding: 7px;" data-toggle="modal" data-target="#modal-advise-consulta-user" type="button" id="open-modal-advise-consulta-user" />
                    </div>
                </form>
            </div>
            @endif
            <div class="mt-2 text-center" style="min-height: 50px;">
        @if (
                $viewData['action'] == 'create' || 
                (($isInRevision || $isPendiente || $isInCreation) && !$isAdmin)
            )
                <button class="btn btn-success" type="button" id="btn_submit">Enviar</button>
        @endif
        @if ($user->role == 50 && $viewData['item']['checked_contaduria'] == false) 
            <a class="btn btn-success ml-4" href="{{route('contaduria.reintegro.checked',['reintegro_id'=>$viewData['item']['id']])}}">Contabilizado</a>
        @endif
                <a class="btn btn-warning ml-4" href="{{route('afiliado.show',['afiliado_id'=>$viewData['afiliado']->id])}}" onclick="return confirm('¿Confirma que desea cancelar?')">Cancelar</a>
        @if (($isPendiente || $isInRevision) && $isAdmin)
                <button class="btn btn-danger ml-4" type="button" value="rechazado" onclick="storeMovimiento(event)">
                    Rechazar Formulario
                </button>
                <button class="btn btn-success ml-4" type="button" value="aprobado" onclick="storeMovimiento(event)">
                    Aprobar Formulario
                </button>
                <button class="btn {{$isPendiente ? 'btn-primary' : 'btn-secondary'}} ml-4" type="button" value="revision" onclick="storeMovimiento(event)" {{!$isPendiente ? 'disabled=true' : ''}}>
                    Mandar a Revision Formulario
                </button>
        @endif
            </div>
        </div>
    </div>

    <!-- Modal User Consulta-->
    <div class="modal fade" id="modal-advise-consulta-user" tabindex="-1" role="dialog" aria-labelledby="modal-advise-consulta-user-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-advise-consulta-user-label">Enviar observacion a:</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cancelar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                    <div class="modal-body d-flex justify-content-center">
                        <div class="border p-2 mt-1 bg-secondary text-white">
                        @foreach ($viewData['user'] as $item)
                            @if(
                                    $user->id != $item->id &&
                                    (
                                        $item->role != 20 || $viewData['afiliado']['filial_code'] == $item->filial
                                    )
                                )
                            <div class="form-check">
                                <input form="form-consulta" class="form-check-input" type="checkbox" value="{{$item->id}}" name="userConsulta[]" id="userConsulta">
                                <label class="form-check-label">
                                    {{$item->name}}
                                </label>
                            </div>
                            @endif
                        @endforeach
                            
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button data-dismiss="modal" type="button" class="btn btn-success" id="btn_cons_submit">Enviar</button>
                    </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">

    let files = [];
    let files_tipo_archivo = [];
    let action = "<?php echo $viewData['action']; ?>";
    const user_id = "<?php echo $user->id; ?>"
    const tipo_archivo = {!! json_encode($viewData['tipo_archivo']) !!};
    const isAdmin = {!! json_encode($isAdmin) !!};

    // Submit for consulta
    $('#btn_cons_submit').on('click', function btn_cons_submit(){

        let formElement = document.getElementById("formConsulta");
        let formData = new FormData(formElement);
        let users = [];
        $.each($("input[name='userConsulta[]']:checked"), function() {
            users.push($(this).val());
        });

        formData.append('users', users);

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "<?php echo route('consulta.store'); ?>",
            type: 'POST',
            data: formData,
            success: function (response) {
                $('#cons-btn-modal-close').trigger('click');
                $('#consulta_descripcion').val('');

                $('#box-consultas').html('');
                response.forEach(consulta => {
                    let my_consulta = false;
                    let other_consulta = false;
                    let date = new Date(consulta.created_at);
                    if (consulta.user_id == user_id) {
                        $myConsulta = 
                            '<div class="text-right">' +
                                '[' + date.getDate() + '-' + date.getMonth() + '-' + date.getFullYear() + ' ' + date.getHours() + ':' + date.getMinutes() + ':' + date.getSeconds() + '] <b>' + consulta.name + '</b><br/>' + consulta.descripcion +
                            '</div>';
                            $('#box-consultas').append($myConsulta);
                    } else {
                        $otherConsulta = 
                            '<div>' +
                                '[' + date.getDate() + '-' + date.getMonth() + '-' + date.getFullYear() + ' ' + date.getHours() + ':' + date.getMinutes() + ':' + date.getSeconds() + '] <b>' + consulta.name + '</b><br/>' + consulta.descripcion +
                            '</div>';
                            $('#box-consultas').append($otherConsulta);
                    }
                    
                });
            },
            cache: false,
            processData: false,
            contentType: false
        });
    });

    // Submits for Admin
    async function storeMovimiento(e){
        e.preventDefault();

        if ($('#cp_ticket').is(':checked') || $('#cp_factura').is(':checked')) {
            if (checkMontos()) {
                if ($('#form_reintegro').valid()) {
                    let checked = await checkTicketFactura();
                    if (checked == '200') {
                        $('#submit_value').val(e.target.value);
                        let result;
                        if (e.target.value == 'aprobado' || e.target.value == 'alta')
                            result = confirm("¿Confirma que desea aprobar el formulario?")
                        if (e.target.value == 'rechazado')
                            result = confirm("¿Confirma que desea rechazar el formulario?")
                        if (e.target.value == 'revision')
                            result = confirm("¿Confirma que desea mandar a revision el formulario?")
                        if (result == true) {
                            $("#form_reintegro").attr('action',"<?php if (isset($viewData['movimiento'])) echo route('afiliado.formularios.reintegro.resolver',['afiliado_id'=>$viewData['afiliado']->id,'movimiento_id'=>$viewData['movimiento']->id]); ?>");
                            $("#form_reintegro").submit();
                        }
                    } else {
                        alert('Comprobante de pago duplicado.');
                    }
                } else {
                    alert('Uno o mas campos tienen errores o estan vacios.');
                }
            } else {
                alert('Los montos no concuerdan.');
            }
        } else {
            alert("Debe elegir si el comprobante es ticket o factura");
        }
    }

    // Submit Envio
    $('#btn_submit').click(async function(){
        if ($('#cp_ticket').is(':checked') || $('#cp_factura').is(':checked')) {
            if (checkMontos() || !isAdmin) {
                if ($('#form_reintegro').valid() ) {
                    let checked = await checkTicketFactura();
                    if (checked == '200') {

                        let archivos_necesarios = [];
                        tipo_archivo.forEach(original => {
                            if (original.required) {
                                let flag = false;
                                files_tipo_archivo.forEach(to_save => {
                                    if (to_save == original.id) {
                                        flag = true;
                                    }
                                });
                                if (!flag) {
                                    archivos_necesarios.push(original);
                                }
                            }
                        });

                        let submit_flag = true;
                        if (action == 'create') {
                            archivos_necesarios.forEach((element,index) => {
                                alert('El archivo ' + archivos_necesarios[index].descripcion + ' es necesario.')
                                submit_flag = false;
                            });
                        }

                        if (submit_flag) {
                            let result = confirm('¿Seguro que desea enviar el formulario?')
                            if (result == true) {
                                let formElement = document.getElementById("form_reintegro");
                                let formData = new FormData(formElement);
                                
                                files.forEach((element,index) => {
                                    formData.append(`files_afiliado[]`, element);
                                    formData.append(`files_tipo_archivo[]`, files_tipo_archivo[index]);
                                });
                                

                                $.ajax({
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    url: "{{route('afiliado.formularios.reintegro.store',['afiliado_id'=>$viewData['afiliado']->id])}}",
                                    type: 'POST',
                                    data: formData,
                                    success: function (response) {
                                        window.location.href = "<?php echo route('novedades.get-index',['sub_page'=>'recibidas']) ?>";
                                    },
                                    error: function (response) {
                                        alert('Ah ocurrido un error inesperado!')
                                        window.location.href = "<?php echo route('novedades.get-index',['sub_page'=>'recibidas']) ?>";
                                    },
                                    cache: false,
                                    processData: false,
                                    contentType: false
                                });
                            }
                        }
                    } else {
                        alert('Comprobante de pago duplicado.');
                    }
                } else {
                    alert('Uno o mas campos tienen errores o estan vacios.');
                }
            } else {
                alert('Los montos no concuerdan.');
            }
        } else {
            alert("Debe elegir si el comprobante es ticket o factura");
        }
    });

    function checkMontos() {
        if ( parseInt($('#monto_otorgado').val()) >= 0 && parseInt($('#mo_no_autorizado').val()) >= 0) {
            return true;
        } else {
            return false;
        }
        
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

    async function checkTicketFactura() {

        return $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('reintegro.check-ticket-factura')}}",
            type: 'POST',
            dataType: 'json',
            data: {
                'monto' : $('#monto').val(),
                'cp_fecha' : $('#cp_fecha').val(),
                'cp_numero' : $('#cp_numero').val(),
                'cp_cuil_cuit' : $('#cp_cuil_cuit').val(),
                'asd' : 'asd',
            },
            success: function (response) {
                return response;
            },
            error: function (response) {
                alert('Ah ocurrido un error inesperado!')
                window.location.href = "<?php echo route('novedades.get-index',['sub_page'=>'recibidas']) ?>";
            }
        });
    }
    
    </script>
</x-app-layout>