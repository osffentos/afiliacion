<x-app-layout>
    <?php $aceptados = (isset($viewData['items'][0]['codigo_error']) && $viewData['items'][0]['codigo_error'] == '0'); ?>
    <style>
        #table_opciones td, #table_opciones th, #table_oprciones tr {
            min-width:100%;
            white-space:nowrap;
        }
        #table_opciones table {
            height: 100%;
        }
    </style>

    <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight d-inline">
        S. S. Salud - Archivo de Opciones Importado  - {{$viewData['file']['tipo']}} - {{date("m/Y", strtotime($viewData['file']->fecha))}}
    </h2>
    </x-slot>

    <div class="table-responsive spacious-container" data-fl-scrolls>
        <table id="table_opciones" class="table">
            <thead class="thead-dark">
                <th></th>
                <th></th>
                <th>Nro. Form.</th>
                <th>Obra Social Elegida</th>
                <th>Cuil Titular</th>
                <th>Ap. Nomb.</th>
                <th>Telefono Contacto</th>
                <th>Telefono Laboral</th>
                <th>Calle</th>
                <th>Nro. Puerta</th>
                <th>Piso</th>
                <th>Departamento</th>
                <th>Cod. Postal</th>
                <th>Localidad</th>
                <th>Provincia</th>
                <th>Cuit Empleador</th>
                <th>Razon Social Empleador</th>
                <th>Obra Social Origen</th>
                <th>Fecha Eleccion</th>
                <th>Periodo Vigencia</th>
                <th>Fecha Confirmacion</th>
                <th>Correo</th>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                <?php
                    $statusColor = '';
                    switch ($item['status']) {
                        case 'pendiente':
                            $statusColor = 'text-primary';
                            break;
                        case 'alta-r':
                            $statusColor = 'text-danger';
                            break;
                        case 'alta-a':
                        case 'baja-a':
                            $statusColor = 'text-success';
                            break;
                        default: break;
                    }
                ?>
                <tr>
                    <td>
                        <select class="form-control" onchange="selectOnchangeFileSSSDetalleOpciones(this.value,'{{$item['id']}}','{{$item['afiliado_id']}}')" style="width: max-content;">
                            <option hidden value="">Seleccionar</option>
                            <option value="pendiente">Pendiente</option>
                        @if ($viewData['file']['tipo'] == 'ALTAS')
                            @if (!$item['afiliado_id'])
                            <option value="altaTitular">Alta-A</option>
                            @else
                            <option value="alta-a">Alta-A</option>
                            @endif
                            <option value="alta-r">Alta-R</option>
                        @endif
                        @if ($viewData['file']['tipo'] == 'BAJAS')
                            <option value="baja-a">Baja-A</option>
                        @endif
                        </select>
                    </td>
                    <td id="{{'td_FileSSSDetalleOpcionesStatus_'.$item['id']}}" class="{{$statusColor}}"><b>{{$item['status']}}</b></td>
                    <td>{{$item['numero_formulario']}}</td>
                    <td>{{$item['obra_social_elegida']}}</td>
                    <td>{{$item['cuil_titular']}}</td>
                    @if ($item['afiliado_id'])
                        <td><a target="_blank"href="{{route('afiliado.show',['afiliado_id'=>$item['afiliado_id']])}}">{{$item['apellido_nombre']}}</a></td>
                    @else
                        <td>{{$item['apellido_nombre']}}</td>
                    @endif
                    <td>{{$item['telefono_contacto']}}</td>
                    <td>{{$item['telefono_laboral']}}</td>
                    <td>{{$item['calle']}}</td>
                    <td>{{$item['numero_puerta']}}</td>
                    <td>{{$item['piso']}}</td>
                    <td>{{$item['departamento']}}</td>
                    <td>{{$item['codigo_postal']}}</td>
                    <td>{{$item['localidad']}}</td>
                    <td>{{$item['provincia']}}</td>
                    <td>{{$item['cuit_empleador']}}</td>
                    <td>{{$item['razon_social_empleador']}}</td>
                    <td>{{$item['obra_social_origen']}}</td>
                    <td>{{$item['fecha_eleccion']}}</td>
                    <td>{{$item['periodo_vigencia']}}</td>
                    <td>{{$item['fecha_confirmacion']}}</td>
                    <td>{{$item['correo_electronico']}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <script type="text/javascript">

        const rawRouteResolverDetalle = "{{route('file-sss-opciones.resolver-detalle',['detalleId'=>'pDetalleId','status'=>'pStatus'])}}";
        const rawRouteCreateAfiliado = "{{route('file-sss-opciones.create-afiliado',['FileSSSDetalleOpcionesId'=>'pId'])}}";
        const rawRouteShowAfiliado = "{{route('afiliado.show',['afiliado_id'=>'p_afiliado_id'])}}";

        function selectOnchangeFileSSSDetalleOpciones(value,id,afiliado_id) {

            let routeResolverDetalle = rawRouteResolverDetalle.replace('pDetalleId',id);
            routeResolverDetalle = routeResolverDetalle.replace('pStatus',value);

            let routeCreateAfiliado = rawRouteCreateAfiliado.replace('pId',id);

            if (value == 'altaTitular') {
                var win = window.open(routeCreateAfiliado, '_blank');
                if (win) {
                    //Browser has allowed it to be opened
                    win.focus();
                } else {
                    //Browser has blocked it
                    alert('Necesita habilitar las ventanas emergentes en el navegador.');
                }
            } else {
                if (afiliado_id && value != 'pendiente' && value != 'alta-r') {
                    var win = window.open(rawRouteShowAfiliado.replace('p_afiliado_id',afiliado_id), '_blank');
                    if (win) {
                        //Browser has allowed it to be opened
                        win.focus();
                    } else {
                        //Browser has blocked it
                        alert('Necesita habilitar las ventanas emergentes en el navegador.');
                    }
                }
            }
            $.ajax({
                url: routeResolverDetalle,
                type: 'GET',
                success: function (response) {
                    if (response == 200) {
                        $('#td_FileSSSDetalleOpcionesStatus_'+id).attr('class', '');
                        if (value == 'alta-r') {
                            $('#td_FileSSSDetalleOpcionesStatus_'+id).addClass('text-danger');
                        }
                        if (value == 'alta-a' || value == 'baja-a' || value == 'altaTitular') {
                            $('#td_FileSSSDetalleOpcionesStatus_'+id).addClass('text-success');
                        }
                        if (value == 'pendiente') {
                            $('#td_FileSSSDetalleOpcionesStatus_'+id).addClass('text-primary');
                        }
                        if (value == 'altaTitular') {
                            $('#td_FileSSSDetalleOpcionesStatus_'+id+' > b').text('alta-a');
                        } else {
                            $('#td_FileSSSDetalleOpcionesStatus_'+id+' > b').text(value);
                        }
                        
                    }
                },
                error: function (response) {
                    alert('Ah ocurrido un error inesperado!')
                }
                //cache: false,
                //processData: false,
                //contentType: false
            });
        }
    </script>
</x-app-layout>