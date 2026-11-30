

    <head>
        <style>
            th {
                text-align: left;
            }
            table {
                width: 100%;
            }
            tr.border_bottom td {
                border-bottom: 1px solid black;
            }
            tr.border_bottom td.no-border {
                border: none;
            }
        </style>

    </head>
    <table  style="font-size: 12px;">
        <thead>
            <tr>
                <th></th>
                <th>EXP</th>
                <th>DETALLE</th>
                <th>FAC/TK</th>
                <th style="text-align: right;">IMPORTE</th>
                <th style="text-align: right;">TOTAL</th>
                <th>CUIT/CUIL</th>
                <th>CBU</th>
                <th style="text-align: right;">NO AUTORIZADO</th>
                <th style="text-align: right;">SCIS</th>
                <th style="text-align: right;">OSFFENTOS</th>
                <th style="text-align: right;">20 OCT.</th>
                <th style="text-align: right;">PREV. SAL.</th>
                <th style="text-align: right;">SIND.</th>
            </tr>
        </thead>
        <tbody>
        <?php 
            $total = 0; 
            $totalNoAutorizado = 0;
            $totalSCIS = 0;
            $totalOsffentos = 0;
            $total20deOctubre = 0;
            $totalPrevisionSalud = 0;
            $totalAbonadoSindicato = 0;
        ?>
        @foreach ($viewData['items'] as $keyItems => $items)        
        <?php 
            $totalMo = 0; 
        ?>
            @foreach ($items as $keyItem => $item)
            <?php 
                $totalMo = $totalMo + $item['monto_otorgado']; 
                $totalNoAutorizado = $totalNoAutorizado + $item['mo_no_autorizado'];
                $totalSCIS = $totalSCIS + $item['mo_scis'];
                $totalOsffentos = $totalOsffentos + $item['mo_osffentos'];
                $total20deOctubre = $total20deOctubre + $item['mo_20_de_octubre'];
                $totalPrevisionSalud = $totalPrevisionSalud + $item['mo_prevision_salud'];
                $totalAbonadoSindicato = $totalAbonadoSindicato + $item['mo_abonado_sindicato'];
            ?>
            <tr class="{{$keyItem == count($items)-1 ? 'border_bottom' : ''}}">
                <td class="no-border">{{$keyItem == 0 ? $keyItems+1 : ''}}</td>
                <td>{{$item['numero_expediente']}}</td>
                <td>{{$item['cp_detalle']}} - af {{$item['apellido_nombre']}}</td>
                <td>{{$item['cp_factura'] ? 'fac ' : ''}}{{$item['cp_ticket'] ? 'tk ' : ''}}{{$item['cp_numero']}}</td>
                <td style="text-align: right;">{{$item['monto_otorgado']}}</td>
                <td style="text-align: right;">{{$keyItem == count($items)-1 ? $totalMo : ''}}</td>
                <td >{{$keyItem == count($items)-1 ? $item['cuil'] : ''}}</td>
                <td>{{$item['cbu']}}</td>
                <td style="text-align: right;">{{$item['mo_no_autorizado']}}</td>
                <td style="text-align: right;">{{$item['mo_scis']}}</td>
                <td style="text-align: right;">{{$item['mo_osffentos']}}</td>
                <td style="text-align: right;">{{$item['mo_20_de_octubre']}}</td>
                <td style="text-align: right;">{{$item['mo_prevision_salud']}}</td>
                <td style="text-align: right;">{{$item['mo_abonado_sindicato']}}</td>
            </tr>
            @endforeach
        <?php $total = $total + $totalMo ?>
        @endforeach
            <tr>
                <td>-</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><b>TOTALES</b></td>
                <td></td>
                <td></td>
                <td style="text-align: right;">{{$total}}</td>
                <td></td>
                <td></td>
                <td style="text-align: right;">{{$totalNoAutorizado}}</td>
                <td style="text-align: right;">{{$totalSCIS}}</td>
                <td style="text-align: right;">{{$totalOsffentos}}</td>
                <td style="text-align: right;">{{$total20deOctubre}}</td>
                <td style="text-align: right;">{{$totalPrevisionSalud}}</td>
                <td style="text-align: right;">{{$totalAbonadoSindicato}}</td>
            </tr>
        </tbody>
    </table>
    @foreach ($viewData['comprobantes'] as $comprobante)
    <img src="{{$comprobante}}" style="max-width: 100%;max-height: 100%;"/>
    @endforeach
