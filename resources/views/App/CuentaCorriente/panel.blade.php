<x-app-layout>
    <?php
    $view_id = 'cuenta-corriente';
    ?>
    <x-slot name="header">
        <h2>
            Panel
        </h2>
    </x-slot>

    <div class="shadow py-3 px-5 my-3 bg-white">

        <form id="f_{{ $view_id }}" action="{{ route('cuenta-corriente.panel') }}" method="GET">

            <div class="row mx-4 justify-content-center">
                <div class="border p-1 text-center col">
                    <label><b>Pto Venta / Factura Nro.</b></label>
                    <input readlonly type="text" class="form-control mx-auto" name="factura_numero"
                        style="width: 200px;"
                        value="{{ isset($viewData['filtros']['factura_numero']) ? $viewData['filtros']['factura_numero'] : '' }}" />
                </div>
                <div class="border p-1 text-center col">
                    <label><b>CUIT</b></label>
                    <input readlonly type="text" class="form-control mx-auto" name="cuit" style="width: 200px;"
                        value="{{ isset($viewData['filtros']['cuit']) ? $viewData['filtros']['cuit'] : '' }}" />
                </div>
                <div class="border p-1 text-center col">
                    <label><b>Razon Social</b></label>
                    <input readlonly type="text" class="form-control mx-auto" name="apellido_nombre"
                        style="width: 200px;"
                        value="{{ isset($viewData['filtros']['apellido_nombre']) ? $viewData['filtros']['apellido_nombre'] : '' }}" />
                </div>
                <div class="border p-1 text-center col">
                    <div class="d-flex justify-content-center">
                        <div class="text-center">
                            <div>
                                <label style="width: max-content;"><b>FECHA DESDE</b></label>
                                <input type="date" name="fecha_desde" class="form-control mx-1"
                                    style="max-width: max-content;"
                                    value="{{ isset($viewData['filtros']['fecha_desde']) ? $viewData['filtros']['fecha_desde'] : '' }}" />
                            </div>
                        </div>
                        <div class="text-center" style="min-width: fit-content;">
                            <div>
                                <label><b>FECHA HASTA</b></label>
                                <input type="date" name="fecha_hasta" class="form-control mx-1"
                                    style="max-width: max-content;"
                                    value="{{ isset($viewData['filtros']['fecha_hasta']) ? $viewData['filtros']['fecha_hasta'] : '' }}" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border p-1 text-center col">
                    <label><b>Periodo</b></label>
                    <input readlonly type="month" class="form-control mx-auto" name="periodo" style="width: 200px;"
                        value="{{ isset($viewData['filtros']['periodo']) ? $viewData['filtros']['periodo'] : '' }}" />
                </div>
            </div>
            @if (count($viewData['filtros']) == 0)
                <button class="btn btn-success float-right mt-2" type="submit" name="submit"
                    value="filtrar">FILTRAR</button>
            @else
                <a href="{{ route('cuenta-corriente.panel') }}" class="btn btn-success float-right mt-2 mr-2">NUEVA
                    BUSQUEDA</a>
            @endif

            <script type="text/javascript">
                // SET VALUE SUBMIT
                $("#f_{{ $view_id }} button[type=submit]").click(function() {
                    $("button[type=submit]", $(this).parents("#f_{{ $view_id }}")).removeAttr("clicked");
                    $(this).attr("clicked", "true");
                });

                // SUBMIT
                $('#f_{{ $view_id }}').submit(function(e) {

                    if ($("#f_{{ $view_id }} button[type=submit][clicked=true]").val() == 'exportar_debito_credito' &&
                        !$("#f_{{ $view_id }}").find('input[name="FECPROC"').val()) {
                        e.preventDefault();
                        alert('Debe elegir un periodo');
                    } else {
                        // TO NOT SEND EMPTY
                        $("form#f_{{ $view_id }} input").each(function(index, input) {
                            if ($(input).val() == "") {
                                $(input).prop("disabled", true);
                            }
                        });
                        $("form#f_{{ $view_id }} select").each(function(index, input) {
                            if ($(input).val() == "") {
                                $(input).prop("disabled", true);
                            }
                        });

                        // FILTRAR
                        if (($("#f_{{ $view_id }} button[type=submit][clicked=true]").val()).includes('filtrar')) {
                            $('#f_{{ $view_id }}').attr('target', '');
                        }
                    }


                });
            </script>
            <div style="clear: both;"></div>
        </form>
        <span class="bg-warning">Sin Finalizar carga de factura</span>
        <div class="table-responsive mt-4">
            <table class="table">
                <thead class="thead-dark">
                    <tr>
                        <th>Fecha Registracion</th>
                        <th>Fecha Recepcion</th>
                        <th>Pto.Vta - F.Nro</th>
                        <th>Tipo</th>
                        <th>CUIT</th>
                        <th>Razon Social</th>
                        <th>Importe</th>
                        {{--
                        <th>Debe</th>
                        <th>Haber</th>
                        <th>Saldo</th>
                        --}}
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $saldo = 0;
                    ?>
                    @foreach ($viewData['items'] as $item)
                        <tr >
                            <td class="{{!$item->finalizado ? 'bg-warning' : ''}}">
                                {{ $item['fecha_registracion'] ? date('d/m/Y', strtotime($item['fecha_registracion'])) : '' }}
                            </td>
                            <td class="{{!$item->finalizado ? 'bg-warning' : ''}}">
                                {{ $item['fecha_recepcion'] ? date('d/m/Y', strtotime($item['fecha_recepcion'])) : '' }}
                            </td>
                            <td class="{{!$item->finalizado ? 'bg-warning' : ''}}">{{ $item['factura_numero'] }}</td>
                            <td class="{{!$item->finalizado ? 'bg-warning' : ''}}">{{ $item['type'] }}</td>
                            <td class="{{!$item->finalizado ? 'bg-warning' : ''}}">{{ $item['cuit'] }}</td>
                            <td class="{{!$item->finalizado ? 'bg-warning' : ''}}">{{ $item['razon_social'] }}</td>
                            <td class="{{!$item->finalizado ? 'bg-warning' : ''}}">{{ $item['type'] == 'factura' || $item['type'] == 'factura_hospital' ? number_format($item['importe'], 2, ',', '.') : '' }}
                            </td>
                            <td class="{{!$item->finalizado ? 'bg-warning' : ''}}">{{ $item['type'] == 'orden_pago' ? number_format($item['importe'], 2, ',', '.') : '' }}
                            </td>
                            {{--
                            <td>{{ count($viewData['filtros']) == 0 ? number_format($item['saldo'],2,',','.') : '' }}</td>                            
                            --}}
                            <td class="text-right {{!$item->finalizado ? 'bg-warning' : ''}}" >
                                @if ($item['observacion'])
                                    <button disabled class="btn btn-primary btn-sm rounded-circle" 
                                        style="font-size: 18px; width: 40px; height: 40px;" 
                                        title="{{$item['observacion']}}">
                                        ?
                                    </button>
                                @endif
                                @if ($item['type'] == 'factura_hospital')
                                    
                                    <a class="btn btn-success"
                                        href="{{ route('factura-hospital.edit-factura', ['id' => $item['id']]) }}">
                                        Editar
                                    </a>
                                @else
                                    <a class="btn btn-danger"
                                        href="{{ route('cuenta-corriente.delete', ['id' => $item['id']]) }}"
                                        onclick="return confirm('¿Confirma que quiere borrar la factura con numero {{ $item['factura_numero'] }} factura?');">
                                        Eliminar
                                    </a>
                                
                                <a class="btn btn-success"
                                    href="{{ $item['type'] == 'factura' ? route('cuenta-corriente.create-factura', ['id' => $item['id']]) : route('cuenta-corriente.create-orden-pago', ['id' => $item['id']]) }}">
                                    Editar
                                </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <script type="text/javascript">
        let filtros = "{{ count($viewData['filtros']) == 0 ? 0 : 1 }}";
        if (filtros == '0') {
            $('#f_{{ $view_id }}').each(function() {
                $(this).find(':input').attr('readonly', false);
                $(this).find(':checkbox').attr('disabled', false);
            });
        } else {
            $('#f_{{ $view_id }}').each(function() {
                $(this).find(':input').attr('readonly', true);
                $(this).find(':checkbox').attr('disabled', true);
            });
        }
        $("#f_{{ $view_id }}").find('button').attr('disabled', false);
    </script>
</x-app-layout>
