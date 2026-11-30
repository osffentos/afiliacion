<x-app-layout>
    <?php 
        $view_id = 'osde_panel';
    ?>
    <style>
        #table_{{$view_id}} td, #table_{{$view_id}} th, #table_{{$view_id}} tr {
            min-width:100%;
            white-space:nowrap;
        }
        #table_{{$view_id}} table {
            height: 100%;
        }
    </style>
    <x-slot name="header">
        <h2>
          OSDE - Panel
        </h2>
    </x-slot>
    <div class="shadow p-3 my-3 bg-white rounded">
        <h4 class="text-center"><b><u>FILTROS</u></b></h4>
        <div class="text-center">
            @if ($viewData['items'])
                @if ($viewData['items']->count() == 0)
                <script type="text/javascript">alert('SIN REGISTROS');</script>
                @else
                {{$viewData['items']->count()}} Items
                @endif
            @endif
        </div>
        <form id="f_{{$view_id}}" action="{{route('osde.panel')}}" method="GET">
            <div class="row mx-4 justify-content-center">
                <div class="col border p-1 text-center">
                    <label><b>Tipo Busqueda Liquidaciones</b></label><br/>
                    <div class="d-flex justify-content-center">
                        <div class="mx-1">
                            <label class="m-0">TOTALES</label><br/>
                            <input disabled type="radio" value="totales" name="tipo_table" {{isset($viewData['filtros']['tipo_table']) && $viewData['filtros']['tipo_table'] == 'totales' || !isset($viewData['filtros']['tipo_table']) ? 'checked=true' : ''}}/>
                        </div>
                        <div class="mx-1">
                            <label class="m-0">DETALLE</label><br/>
                            <input disabled type="radio" value="detalle" name="tipo_table" {{isset($viewData['filtros']['tipo_table']) && $viewData['filtros']['tipo_table'] == 'detalle' ? 'checked=true' : ''}}/>
                        </div>
                    </div>
                </div>
                <div class="col border p-1">
                    <div class="d-flex justify-content-center">
                        <div class="text-center">
                            <div>
                                <label style="width: max-content;"><b>FECHA DESDE</b></label>
                                <input type="date" name="fecha_desde" class="form-control mx-1" style="max-width: max-content;" value="{{isset($viewData['filtros']['fecha_desde']) ? $viewData['filtros']['fecha_desde'] : '' }}" />
                            </div>
                        </div>
                        <div class="text-center">
                            <div>
                                <label><b>FECHA HASTA</b></label>
                                <input type="date" name="fecha_hasta" class="form-control mx-1" style="max-width: max-content;" value="{{isset($viewData['filtros']['fecha_hasta']) ? $viewData['filtros']['fecha_hasta'] : '' }}" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col border p-1">
                    <div class="justify-content-center text-center">
                        <label><b>PERIODO</b></label>
                        <div class="d-flex">
                            <input readonly type="month" name="periodo" class="form-control m-auto" style="max-width: max-content;" value="{{isset($viewData['filtros']['periodo']) ? $viewData['filtros']['periodo'] : '' }}" />
                        </div>
                    </div>
                </div>
                <div class="col border p-1">
                    <div class="justify-content-center text-center">
                        <label><b>CUIL</b></label>
                        <div class="d-flex">
                            <input readonly type="number" name="cuil" class="form-control m-auto" style="max-width: max-content;" value="{{isset($viewData['filtros']['cuil']) ? $viewData['filtros']['cuil'] : '' }}" />
                        </div>
                    </div>
                </div>
            </div>
            @if (count($viewData['filtros']) == 0)
                <button class="btn btn-success float-right mt-2" type="submit" name="submit" value="filtrar">FILTRAR</button>
            @else
                <a href="{{route('osde.panel')}}" class="btn btn-success float-right mt-2 mr-2">NUEVA BUSQUEDA</a>
            @endif
            @if (
                    isset($viewData['filtros']['tipo_table']) && 
                    $viewData['filtros']['tipo_table'] == 'detalle' && 
                    !isset($viewData['filtros']['fecha_desde']) && 
                    !isset($viewData['filtros']['fecha_hasta']) && 
                    isset($viewData['filtros']['periodo'])
                )
                <button type="submit" name="submit" value="pdf" class="btn btn-success float-right mt-2 mx-2" formtarget="_blank">PDF</button>
                <button type="submit" name="submit" value="excel" class="btn btn-success float-right mt-2 mx-2" formtarget="_blank">EXCEL</button>
            @endif
            <div style="clear: both;"></div>
        </form>
    </div>
    @if ($viewData['items'] && count($viewData['items']))
        @if ($viewData['filtros']['tipo_table'] == 'totales')
            <div class="table-responsive spacious-container" data-fl-scrolls>
                <table class="table" id="table_{{$view_id}}">
                    <thead class="thead-dark">
                        <tr>
                            <th>Periodo</th>
                            <th>Total</th>
                            <th>Pago Efectuado</th>
                            <th>Impuesto Cheque</th>
                            <th>Saldo Subsidio Desempleo</th>
                            <th>Saldo Subsidio Automatico</th>
                            <th>Total Final Liq.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $totales = [
                            'total' => 0,
                            'pago_efectuado' => 0,
                            'impuesto_cheque' => 0,
                            'saldo_subsidio_desempleo' => 0,
                            'saldo_subsidio_automatico' => 0,
                            'total_liq' => 0
                        ]; ?>
                        @foreach ($viewData['items'] as $item)
                        <?php 
                            $totales['total'] += $item['total'];
                            $totales['pago_efectuado'] += $item['pago_efectuado'];
                            $totales['impuesto_cheque'] += $item['impuesto_cheque'];
                            $totales['saldo_subsidio_desempleo'] += $item['saldo_subsidio_desempleo'];
                            $totales['saldo_subsidio_automatico'] += $item['saldo_subsidio_automatico'];
                            $totales['total_liq'] += $item['total'] + $item['pago_efectuado'] + $item['impuesto_cheque'] + $item['saldo_subsidio_desempleo'] + $item['saldo_subsidio_automatico'];
                        ?>
                            <tr>
                                <td>{{$item['fecha']}}</td>
                                <td>{{$item['total']}}</td>
                                <td>{{$item['pago_efectuado']}}</td>
                                <td>{{$item['impuesto_cheque']}}</td>
                                <td>{{$item['saldo_subsidio_desempleo']}}</td>
                                <td>{{$item['saldo_subsidio_automatico']}}</td>
                                <td>{{$item['total'] + $item['pago_efectuado'] + $item['impuesto_cheque'] + $item['saldo_subsidio_desempleo'] + $item['saldo_subsidio_automatico']}}</td>
                            </tr>
                        @endforeach
                        <tr class="border">
                            <td class="border border-dark">Totales:</td>
                            <td class="border border-dark">{{$totales['total']}}</td>
                            <td class="border border-dark">{{$totales['pago_efectuado']}}</td>
                            <td class="border border-dark">{{$totales['impuesto_cheque']}}</td>
                            <td class="border border-dark">{{$totales['saldo_subsidio_desempleo']}}</td>
                            <td class="border border-dark">{{$totales['saldo_subsidio_automatico']}}</td>
                            <td class="border border-dark">{{$totales['total_liq']}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
        @if ($viewData['filtros']['tipo_table'] == 'detalle')
            <div class="table-responsive spacious-container" data-fl-scrolls>
                <table class="table" id="table_{{$view_id}}">
                    <thead class="thead-dark">
                        <tr>
                            <th>CUIL</th>
                            <th>Apellido Nombre</th>
                            <th>Periodo</th>
                            <th>Importe</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $total = 0; ?>
                        @foreach ($viewData['items'] as $item)
                        <?php $total += $item['importe'];?>
                            <tr>
                                <td>{{$item['cuil']}}</td>
                                <td>{{$item['apellido_nombre']}}</td>
                                <td>{{$item['periodo']}}</td>
                                <td>{{$item['importe']}}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="border border-dark">Total</td>
                            <td class="border border-dark">{{$total}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    @endif
    <script type="text/javascript">
        let filtros = "{{count($viewData['filtros']) == 0 ? 0 : 1}}";
        if (filtros == '0') {
            $('#f_{{$view_id}}').each(function() {
                $(this).find(':input').attr('readonly', false);
                $(this).find(':checkbox').attr('disabled', false);
                $(this).find(':radio').attr('disabled', false);
                //setInputs();
            });
        } else {
            $('#f_{{$view_id}}').each(function() {
                $(this).find(':input').attr('readonly', true);
                $(this).find(':checkbox').attr('disabled', true);
                $(this).find(':radio').attr('disabled', true);
            });
        }
        $("#f_{{$view_id}}").find('button').attr('disabled',false);
    </script>
</x-app-layout>