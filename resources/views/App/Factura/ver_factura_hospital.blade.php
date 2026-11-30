<x-app-layout>
    <?php $user = Illuminate\Support\Facades\Auth::user() ?>
    <x-slot name="header">
        <h3>Formulario Factura Hospital<span> - {{$viewData['item']['razon_social_nombre_comercial']}}</span></h3>
    </x-slot>

    <div class="shadow p-3 bg-white rounded mt-4 mx-4 mb-4">


        @if ($user && $user->role == 30)
        <a class="btn btn-primary float-right" href="{{route('factura.create-mail',['factura_id'=>$viewData['item']['id']])}}"><b>ENVIAR MAIL -></b></a>
        @endif

        <div class="text-center">
            <h5><b><u>Detalle</u></b></h5>
        </div>

        <div style="clear: both;"></div>
        
        <div class="row no-gutters">

            <div class="col-12 col-md-4 px-4 mt-2">
                <label>Fecha Ingreso</label>
                <input required readonly value="{{ (new \DateTime($viewData['item']['fecha_ingreso']))->format('Y-m-d')}}" type="date" class="form-control"/>
            </div>

            <div class="col-12 col-md-4 px-4 mt-2">
                <label>Fecha Factura</label>
                <input required readonly value="{{ (new \DateTime($viewData['item']['fecha_factura']))->format('Y-m-d')}}" type="date" class="form-control"/>
            </div>

            <div class="col-12 col-md-4 px-4 mt-2">
                <label>Fecha Vencimiento</label>
                <input required readonly value="{{ (new \DateTime($viewData['item']['fecha_vencimiento']))->format('Y-m-d')}}" type="date" class="form-control"/>
            </div>

            <div class="col-12 col-md-4 px-4 mt-2">
                <label>Numero Factura</label>
                <input readonly type="number" value="{{$viewData['item']['numero']}}" class="form-control"/>
            </div>

            <div class="col-12 col-md-4 px-4 mt-2">
                <label>Monto Total A Acreditar</label>
                <input readonly id="monto_total_acreditar" value="{{$viewData['item']['monto_total_acreditar']}}" class="form-control"/>
            </div>

            <div class="col-12 col-md-4 px-4 mt-2">
                <label>Monto Total A Debitar</label>
                <input readonly value="{{$viewData['item']['monto_total_debitar']}}" class="form-control"/>
            </div>

            <div class="col-12 col-md-4 px-4 mt-2">
                <label>Nombre Entidad</label>
                <input readonly value="{{$viewData['item']['nombre']}}" class="form-control"/>
            </div>

            <div class="col-12 col-md-4 px-4 mt-2">
                <label>Categoria</label>
                <input readonly type="text" value="{{$viewData['item']['entidad_tipo_descripcion']}}" class="form-control"/>
            </div>

            <div class="col-12 col-md-4 px-4 mt-2">
                <label>Sub Categoria</label>
                <input readonly type="text" value="{{$viewData['item']['entidad_sub_tipo_descripcion']}}" class="form-control"/>
            </div>

            <div class="col-12 px-4 text-center">
                <label class="mt-2"><b><u>Con cargo a:</u></b></label>
            </div>
            <div class="col-12 col-md-4 px-4">
                <label>SCIS</label>
                <input {{$viewData['item']['sub_status'] == 'aprobado' && $viewData['item']['status'] == 'pendiente' && $user->role == 30 ? '' : 'readonly'}} id="scis" type="number" name="scis" class="form-control" value="{{$viewData['item']['scis']}}"/>
            </div>
            <div class="col-12 col-md-4 px-4">
                <label>20 de Octubre</label>
                <input {{$viewData['item']['sub_status'] == 'aprobado' && $viewData['item']['status'] == 'pendiente' && $user->role == 30 ? '' : 'readonly'}} id="20_de_octubre" type="number" name="20_de_octubre" class="form-control" value="{{$viewData['item']['20_de_octubre']}}"/>
            </div>
            <div class="col-12 col-md-4 px-4">
                <label>Prevension Salud</label>
                <input {{$viewData['item']['sub_status'] == 'aprobado' && $viewData['item']['status'] == 'pendiente' && $user->role == 30 ? '' : 'readonly'}} id="prevension_salud" type="number" name="prevension_salud" class="form-control" value="{{$viewData['item']['prevension_salud']}}"/>
            </div>
        </div>
        <hr/>
    
        <div class="mx-auto" style="width: max-content;">
            <div class="text-center">
                <h5><b><u>Archivos</u></b></h5>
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

        <hr/>

        <div class="text-center">
            <h5><b><u>Items</u></b></h5>
        </div>

        <h5>
            <b>AFILIADOS FALTA RESOLVER</b>
        </h5>

        <table id="table_afiliado_falta_resolver" class="table">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>DNI</th>
                    <th>Ap. Nom.</th>
                    <th>Detalle</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
        <?php $indexFacturaHospitalItem = -1; ?>
        @foreach ($viewData['item']['factura_hospital_item'] as $key => $item)
            @if ($item['tipo'] == 'acreditar' && $item['status'] != 'aprobado')
                <tr id="{{'table_tr_factura_hospital_item_'.$indexFacturaHospitalItem}}">
                    <td class="d-flex">
                        @if ($item['status'] == 'falta-afiliado')
                            <span title="Afiliado inexistente. Se envia a Afiliaciones para su resolucion." style="background-color: red; padding: 6px; margin-right: 6px; color: yellow; border: 1px solid black; border-radius: 50%;">!</span>
                            @if ($user->role == 10)
                                <button onclick="fResolverFaltaAfiliado('{{$item['entidad_id']}}','{{$item['id']}}');" type="button" class="btn btn-success mr-1" data-toggle="modal" data-target="#resolver_afiliado">
                                    Resolver
                                </button>
                            @endif
                        @endif
                        @if ($item['status'] == 'falta-numero-expediente')
                        <div class="d-flex" id="{{'div_aviso_numero_expeidnete_'.$indexFacturaHospitalItem}}">
                            <span title="Afiliado sin numero de expediente. Se envia a Mesa de Entrada para su resolucion." style="background-color: red; padding: 6px; margin-right: 6px; color: yellow; border: 1px solid black; border-radius: 50%;"><b>?</b></span>
                            @if ($user->role == 40)
                            <button type="button" class="btn btn-success mr-1" onclick="fOpenModalNumeroExpedienteAfiliado('{{$item['afiliado_id']}}','{{$indexFacturaHospitalItem}}')">Agregar Nº Exp.</button>
                            @endif
                        </div>
                        @endif
                        {{( new \DateTime($item['fecha']))->format('Y-m-d')}}
                    </td>
                    <td>{{$item['numero_documento']}}</td>
                    <td>{{$item['nombre']}}</td>
                    <td><textarea readonly row="3" class="form-control" type="text" maxlength="60000" id="{{'factura_hospital_item_detalle_'.$indexFacturaHospitalItem}}" name="{{'factura_hospital_item_detalle_'.$indexFacturaHospitalItem}}" >{{$item['detalle']}}</textarea></td>
                    <td>{{$item['monto_total']}}</td>
                </tr>
            @endif
        @endforeach
            </tbody>
        </table>

        <h5><b>A Acreditar</b></h5>
    
        <table id="table_a_acreditar" class="table w-100">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>DNI</th>
                    <th>Ap. Nom.</th>
                    <th>Detalle</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
        @foreach ($viewData['item']['factura_hospital_item'] as $item)
            @if ($item['tipo'] == 'acreditar' && $item['status'] == 'aprobado')
                <tr>
                    <td>{{( new \DateTime($item['fecha']))->format('d/m/Y')}}</td>
                    <td>{{$item['numero_documento']}}</td>
                    <td>{{$item['nombre']}}</td>
                    <td><textarea class="form-control" row="3" readonly>{{$item['detalle']}}</textarea></td>
                    <td>{{$item['monto_total']}}</td>
                </tr>
            @endif
        @endforeach
            </tbody>
        </table>

        <h5><b>A Debitar </b></h5>
    
        <table id="table_a_debitar" class="table w-100">
            <thead class="bg-danger text-white">
                <tr>
                    <th>Fecha</th>
                    <th>DNI</th>
                    <th>Ap. Nom.</th>
                    <th>Detalle</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
        @foreach ($viewData['item']['factura_hospital_item'] as $item)
            @if ($item['tipo'] == 'debitar')
                <tr>
                    <td>{{( new \DateTime($item['fecha']))->format('d/m/Y')}}</td>
                    <td>{{$item['numero_documento']}}</td>
                    <td>{{$item['nombre']}}</td>
                    <td><textarea class="form-control" row="3" readonly>{{$item['detalle']}}</textarea></td>
                    <td>{{$item['monto_total']}}</td>
                </tr>
            @endif
        @endforeach
            </tbody>
        </table>

    @if ($user->role == 50 && $viewData['item']['checked_contaduria'] == false && $viewData['item']['status'] == 'aprobado') 
        <a class="btn btn-success float-right ml-2" href="{{route('contaduria.factura.checked',['id'=>$viewData['item']['id']])}}">Contabilizado</a>
    @endif
    @if  ($viewData['item']['status'] == 'pendiente')
        @if ($user->role == 30 || $user->role == 40)
        <a class="btn btn-warning float-right ml-2" href="{{ route('factura.edit-hospital',['factura_id'=>$viewData['item']['id']]) }}">Modificar</a>
        @endif
        @if ($user->role == 30)
            @if ($viewData['item']['sub_status'] == 'aprobado')
        <button type="button" onclick="fApprove()" class="btn btn-success float-right ml-2">Aprobar</button>
        <script type="text/javascript">
            routeApprove = "{!! route('factura.approve-hospital',['factura_id'=>$viewData['item']['id'],'scis'=>'p_scis','20_de_octubre'=>'p_20_de_octubre','prevension_salud'=>'p_prevension_salud']) !!}"
            function fApprove() {
                if ( parseFloat($('#scis').val()) + parseFloat($('#20_de_octubre').val()) + parseFloat($('#prevension_salud').val()) == $('#monto_total_acreditar').val()) {
                    routeApprove = routeApprove.replace('p_scis',$('#scis').val());
                    routeApprove = routeApprove.replace('p_20_de_octubre',$('#20_de_octubre').val());
                    routeApprove = routeApprove.replace('p_prevension_salud',$('#prevension_salud').val());
                    window.location.href = routeApprove;
                } else {
                    alert('Los montos no concuerdan.');
                }
            }
        </script>
            @endif
        <a class="btn btn-danger float-right ml-2" href="{{ route('factura.reject-hospital',['factura_id'=>$viewData['item']['id']]) }}">Rechazar</a>
        @endif
    @endif
        <a class="btn btn-secondary float-right" href="{{ route('novedades.get-index',['sub_page'=>'recibidas']) }}">Cancelar</a>
        <div style="clear: both;"></div> 
    </div>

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

                                alert('Numero de expeidnte modificado con exito.');
                                location.reload();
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
    
    <!-- Modal -->
    <div class="modal fade" id="resolver_afiliado" tabindex="-1" role="dialog" aria-labelledby="resolver_afiliado_label" aria-hidden="true">
        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body text-center">
                <h5>Nuevo Afiliado</h5>
                <a class="btn btn-success" id="a_resolver_falta_afiliado_titular">Titular</a>
                <button onclick="$('#btn_close_resolver_afiliado').click();alert('Debera buscar primero al afiliado Titular y seleccionarlo.');" type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalGetAfiliado">Int. Grup. Fam.</button>
                <hr/>
                <h5>Afiliado Inexistente</h5>
                <a id="a_resolver_falta_afiliado_debitar" class="btn btn-danger">A Debtiar</a>
            </div>
            <div class="modal-footer">
                <button id="btn_close_resolver_afiliado" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
        </div>
    </div>

    <input type="hidden" value="factura-hospital_resolver-afiliado" id="get-afiliado_formulario" />
    @include('App.Modals.get-afiliado')

    <script type="text/javascript">
        routeResolverFaltaAfiliadoAdherente = "{{route('afiliado-movimiento.crear-igf',['titular_id'=>'p_titular_id','entidad_id'=>'p_entidad_id'])}}";
        routeResolverFaltaAfiliadoTitular = "{{route('afiliado-movimiento.create-titular',['entidad_id'=>'p_entidad_id'])}}";
        routeResolverFaltaAfiliadoDebitar = "{{route('factura-hospital.resolver-item-debitar',['item_id'=>'p_item_id'])}}";

        let entidad_id = null;
        let item_id = null;

        function getAfiliado(titular_id) {
            let route = routeResolverFaltaAfiliadoAdherente.replace('p_titular_id',titular_id);
            route = route.replace('p_entidad_id',entidad_id);
            window.location.href = route;
        }       

        function fResolverFaltaAfiliado(p_entidad_id,p_item_id) {
            entidad_id = p_entidad_id;
            item_id = p_item_id;
            $("#a_resolver_falta_afiliado_titular").attr("href", routeResolverFaltaAfiliadoTitular.replace('p_entidad_id',entidad_id));
            $("#a_resolver_falta_afiliado_debitar").attr("href", routeResolverFaltaAfiliadoDebitar.replace('p_item_id',item_id));
        };
    </script>
</x-app-layout>