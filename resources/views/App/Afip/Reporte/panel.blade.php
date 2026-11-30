<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
        $view_id = 'afip_reporte';
        $alertDiff = 'sin-alerta';
        //dd($viewData['items'][0]);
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
        AFIP - Extr. Diario | Transf. Diarias | Transf. Externas - Panel
      </h2>
    </x-slot>
    
    {{-- Filtros --}}
    <div>
        <div class="shadow p-3 my-3 bg-white rounded">
            <h4 class="text-center"><b><u>FILTROS</u></b></h4>
            <div class="text-center">
                @if ($viewData['items'])
                    @if (count($viewData['items']) == 0)
                    <script type="text/javascript">alert('SIN REGISTROS');</script>
                    @else
                    {{count($viewData['items'])}} Items
                    @endif
                @endif
            </div>
            <form id="f_{{$view_id}}" action="{{route('afip.reporte.panel')}}" method="GET">
                <div class="row mx-4 justify-content-center">
                    <div class="border p-1 text-center col">
                        <label>Perido</label>
                        <input type="month" name="periodo" class="form-control mx-auto" style="max-width: max-content;" value="{{isset($viewData['filtros']['periodo']) ? $viewData['filtros']['periodo'] : ''}}"/>
                    </div>
                    <div class="border p-1 text-center col">
                        <input id="reporteAsc" type="radio" name="reporteOrder" value="asc" checked/>
                        <label for="reporteAsc">Fecha Ascendente</label>
                        <br/>
                        <input id="reporteDesc" type="radio" name="reporteOrder" value="desc"/>
                        <label for="reporteDesc">Fecha Descendente</label>
                    </div>
                </div>
                <button class="btn btn-success float-right mt-2" type="submit" name="submit" value="filtrar" onclick="$('#f_{{$view_id}}').attr('target','')">FILTRAR</button>
                @if (count($viewData['items']) != 0)
                <button class="btn btn-success float-right mt-2 mx-2" type="submit" name="submit" value="exportar" onclick="$('#f_{{$view_id}}').attr('target','_blank')">EXPORTAR PDF</button>
                @endif
                <div style="clear: both;"></div>
            </form>
        </div>
        {{-- TABLE --}}
        @if ($viewData['items'] && count($viewData['items']))
        <div class="table-responsive spacious-container" data-fl-scrolls>
            <table class="table" id="table_{{$view_id}}">
                <thead class="thead-dark">
                    <tr>
                        <th>FECHA</th>
                        <th class="text-right">DEBITO TRANSF</th>
                        <th class="text-right">CREDITO TRANSF</th>
                        <th class="text-right">SALDO TRANSF</th>
                        <th class="text-right">DEBITO AUTOGESTION</th>
                        <th class="text-right">SALDO TOTAL</th>
                        <th class="text-right">EXTRACTO DIARIO NETO</th>
                        <th class="text-left">CORRECCION NETO</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $totalDebito  = 0;
                        $totalCredito = 0;
                        $totalSaldoTransferencia = 0;
                        $totalDebitoExterno = 0;
                        $totalSaldoTotal = 0;
                    ?>
                @foreach ($viewData['items'] as $key => $item)
                    <?php
                        $exportar = true;
                        $totalCredito += $item['credito'];
                        $totalDebito += $item['debito'];
                            $saldoTransferencia = $item['credito'] - $item['debito'];
                        $totalSaldoTransferencia += $saldoTransferencia;
                        $totalDebitoExterno += $item['debito_externo'];
                            $saldoTotal = $saldoTransferencia - $item['debito_externo'];
                        $totalSaldoTotal += $saldoTotal;
                        $epsilon = 0.00001;
                        if (!isset($item['extracto_neto']) || abs($item['extracto_neto'] - $saldoTotal) > $epsilon) { 
                            $exportar = false;
                            $alertDiff = 'con-alerta';
                        }
                    ?>
                    <tr class="{{!$exportar ? 'bg-warning' : ''}}">
                        <td>{{ (new \DateTime($key))->format('d/m/Y')}}</td>
                        <td style="text-align: right;">${{number_format($item['debito'], 2, ',', '.')}}</td>
                        <td style="text-align: right;">${{number_format($item['credito'], 2, ',', '.')}}</td>
                        {{--<td style="text-align: right;">${{number_format($item['TRFNOM'], 2, ',', '.')}}</td>--}}
                        <td style="text-align: right;">${{number_format($saldoTransferencia, 2, ',', '.')}}</td>
                        <td style="text-align: right;">${{number_format($item['debito_externo'], 2, ',', '.')}}</td>
                        <td style="text-align: right;">${{number_format($saldoTotal, 2, ',', '.')}}</td>
                        <td style="text-align: right;">{{isset($item['extracto_neto']) ? '$'.number_format($item['extracto_neto'], 2, ',', '.') : ''}}</td>                        
                        <form method="POST" action="{{route('afip.reporte.store-update-neto')}}">
                            @csrf
                            <td><input class="form-control" type="number" step="0.01" name="neto" value="{{$item['neto_corregido']}}"/></td>
                            <td><input hidden name="fecha" value="{{$key}}" />
                            <button type="submit" class="btn btn-success">Actualizar</button>
                        </form>
                    </tr>
                @endforeach
                    <tr style="border: 3px solid black;">
                        <td style="border: 3px solid black; text-align: right;">TOTALES </td>
                        <td style="border: 3px solid black; text-align: right;">${{number_format($totalDebito, 2, ',', '.')}}</td>
                        <td style="border: 3px solid black; text-align: right;">${{number_format($totalCredito, 2, ',', '.')}}</td>
                        {{--<td style="border: 3px solid black; text-align: right;">${{number_format($totalTRFNOM, 2, ',', '.')}}</td>--}}
                        <td style="border: 3px solid black; text-align: right;">${{number_format($totalSaldoTransferencia, 2, ',', '.')}}</td>
                        <td style="border: 3px solid black; text-align: right;">${{number_format($totalDebitoExterno, 2, ',', '.')}}</td>
                        <td style="border: 3px solid black; text-align: right;">${{number_format($totalSaldoTotal, 2, ',', '.')}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    @endif
    <script type="text/javascript">
        let alertDiff = @json($alertDiff);
        console.log(alertDiff);
        if (alertDiff == 'con-alerta') {
            alert('Hay Saldos que no coinciden con el Extracto Diario. Revisar filas naranjas.');
        }
        let isAlert = "{{ (isset($viewData['items']) && count($viewData['items']) != 0) || !isset($viewData['filtros'])}}";
        if (!isAlert) {
            alert('Sin registros!');
        }
    </script>
</x-app-layout>