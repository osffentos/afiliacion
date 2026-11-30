

    <head>
        <style>
            #table_items th {
                text-align: left;
            }
            #table_items table {
                width: 100%;
            }
            #table_items tr.border_bottom td {
                border-bottom: 1px solid black;
            }
            #table_items tr.border_bottom td.no-border {
                border: none;
            }
            #table_items table {
                font-size: 12px;
                transform:rotate(-90deg);
                position: absolute;
                top: 425px;
                left: -400px;
                background-color: whitesmoke;
                width: 1050px;
            }
            p {
                margin: 0;
            }
            table {
                font-family: Arial, Helvetica, sans-serif;
            }
            .orden_pago table, .orden_pago2 table{
                border-collapse:collapse;
                width: 100%;
            }
            .orden_pago table, tr, td{
                padding:0 !important;
                margin:0 !important;
            }
            .orden_pago td {
                border: 1px solid;
            }
        </style>

    </head>
<div>

    <?php 
        $total = 0; 
        $totalNoAutorizado = 0;
        $totalSCIS = 0;
        $totalOsffentos = 0;
        $total20deOctubre = 0;
        $totalPrevencionSalud = 0;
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
            $totalPrevencionSalud = $totalPrevencionSalud + $item['mo_prevision_salud'];
            $totalAbonadoSindicato = $totalAbonadoSindicato + $item['mo_abonado_sindicato'];
        ?>
        @endforeach
        <?php $total = $total + $totalMo ?>
    @endforeach
    <?php
        $totales = [$totalSCIS, $total20deOctubre, $totalPrevencionSalud, $totalAbonadoSindicato, $totalOsffentos];
    ?>

    @if ($viewData['pagado'])
        @foreach ($totales as $key => $item)
            @if ($item != 0)
            <div style="font-size: 18px; text-align: center;">
                <p>OBRA SOCIAL DE LA FEDERACION NACIONAL</p>
                <p>TRABAJDORES DE OBRAS SANITARIAS</p>
                <p style="font-family: Arial, Helvetica, sans-serif;">ODEN DE PAGO Nº {{$viewData['orden_pago']['id']}}</p>
            </div>
        
            <div class="orden_pago">
                <table>
                    <tbody>
                        <tr>
                            <td colspan="2">
                                <div style="padding: 10px;">
                                    <p style="float: left">PAGUESE A:</p>
                                    <p style="margin-left: 100px; padding-left: 15px; border-bottom: 2px dotted;"><b> REINTEGROS</b></p>
                                    <p>POR LOS CONCEPTOS QUE AQUI SE DETALLAN</p>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 55%">
                                <table>
                                    <tbody>
                                        <tr>
                                            <td style="height: 40px; width: 100%; text-align: center">
                                                DETALLE
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="height: 30px; width: 100%; ">
                                                SEGuN LIQUIDACIoN ADJUNTA
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="height: 30px; width: 100%;">
                                                
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="height: 30px; width: 100%;">
                                                
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="height: 30px; width: 100%;">
                                                
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="height: 30px; width: 100%;">
                                                
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="height: 30px; width: 100%;">
                                                POR CUENTA Y ORDEN 
                                                {{$key == 0 ? 'SCIS' : ''}}
                                                {{$key == 1 ? '20 DE OCTUBRE' : ''}}
                                                {{$key == 2 ? 'PREV. SALUD' : ''}}
                                                {{$key == 3 ? 'ABONADO SIND.' : ''}}
                                                {{$key == 4 ? 'OSFFENTOS' : ''}}
                                                ${{$item}}-
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table>
                                    <tr>
                                        <td style="height: 25px; text-align: center;">
                                            EMITIO
                                        </td>
                                        <td style="height: 25px; text-align: center;">
                                            AUTORIZO
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="height: 60px; width: 100%; vertical-align: bottom; text-align: center; font-size: 10px;">
                                            FIRMA
                                        </td>
                                        <td style="height: 60px; width: 100%; vertical-align: bottom; text-align: center; font-size: 10px;">
                                            FIRMA
                                        </td>
                                    </tr>
                                </table>
                            </td>
                            <td style="width: 45%;">
                                <table style="width: 100%">
                                    <tr>
                                        <td style="width: 100%;">
                                            <table>
                                                <tr>
                                                    <td style="height: 18.5px; text-align: center; font-size: 12px;">
                                                        IMPORTE
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <table>
                                                <tr>
                                                    <td style="height: 18.5px; text-align: center; font-size: 12px; width: 100%;">
                                                        BRUTO
                                                    </td>
                                                    <td style="height: 18.5px; text-align: center; font-size: 12px; width: 100%;">
                                                        DESC/RET.
                                                    </td>
                                                    <td style="height: 18.5px; text-align: center; font-size: 12px; width: 100%;">
                                                        NETO
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="height: 30px; width: 100%; text-align: right;">
                                                        {{$item}}
                                                    </td>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                    <td style="height: 30px; width: 100%;">
                                                        
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="height: 30px; width: 100%; text-align: right;">
                                                        {{$item}}
                                                    </td>
                                                    <td style="height: 30px; width: 100%; text-align: right;">
                                                        0.00
                                                    </td>
                                                    <td style="height: 30px; width: 100%; text-align: right;">
                                                        {{$item}}
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                                <table>
                                    <tr>
                                        <td colspan="2" style="height: 25px; text-align: center;">
                                            APROBACION DEL PAGO
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="height: 60px; width: 100%; vertical-align: bottom; text-align: center; font-size: 10px;">
                                            FIRMA
                                        </td>
                                        <td style="height: 60px; width: 100%; vertical-align: bottom; text-align: center; º: 10px;">
                                            <div style="margin-top: -40px; font-size: 24px; top: 10px;">
                                                {{$viewData['orden_pago']['fecha']}}
                                            </div>
                                            FECHA
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="orden_pago2" style="margin-top: 30px;">
                <table style="border: 1px solid;">
                    <tr>
                        <td style="width: 100%;">
                            <div style="padding: 10px;">
                                <h4 style="margin: 0">COMPROBANTE DE PAGO</h4>
                                RECIBIMOS de la OBRA SOCIAL FEDERAL DE LA FEDERACION NACIONAL DE TRABAJADORES DE OBRAS SANITARIAS (OSFFeNTOS) por los conceptos detallados en la Orden de Pago arriba emitida y aprobada, la suma de pesos:
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table>
                                <tr>
                                    <td style="width: 60%">
                                        <div style="height: 60px;">
                                            <p style="margin-left: 15px;"><b>
                                                <?php
                                                    $formatterES = new NumberFormatter("es", NumberFormatter::SPELLOUT);
                                                    $montoString = $formatterES->format($item);
                                                ?>
                                                <span style="border-bottom: 2px dotted;">
                                                    {{strtoupper($montoString)}}
                                                </span>
                                            </b></p>
                                        </div>
                                    </td>
                                    <td style="width: 40%; font-size: 24px; text-align: center; vertical-align: baseline;">
                                        <span style="background-color: lightgray; padding: 10px;">
                                            ${{$item}}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 50%; border: 1px solid;">
                                        <div style="padding: 10px;">
                                            <p>EN LOS SIGUIENTES VALORES:</p>
                                            <div style="height: 30px;">
                                                <span style="float: left; margin-right: 5px;">EFVO. </span><div style="float: left; width: 15px; height: 15px; border: 1px solid;"></div>
                                                <span style="float: left; margin-left: 8px; margin-right: 5px;"> TRANSF. </span><div style="text-align: center; float: left; width: 15px; height: 15px; border: 1px solid;">X</div>
                                                <span style="float: left; margin-left: 8px; margin-right: 5px;"> CHEQ. </span><div style="float: left; width: 15px; height: 15px; border: 1px solid;"></div>
                                                <span style="float: left; margin-left: 8px;"> OTROS. </span><div style="float: left; width: 15px; height: 15px; border: 1px solid;"></div>
                                            </div>
                                            <div style="margin-bottom: 10px;"><p style="float: left;">CON BANCO: </p><p style="margin-left: 110px; text-align: center; border-bottom: 2px dotted;">{{$viewData['orden_pago']['banco']}}</p></div>
                                            <div><p style="float: left;">DOCUMENTOS VTO: </p><p style="margin-left: 170px; text-align: center; border-bottom: 2px dotted;">{{$viewData['orden_pago']['fecha']}}</p></div>
                                        </div>
                                    </td>
                                    <td style="width: 50%;">
                                        <table style="font-size: 10px;">
                                            <tr>
                                                <td style="height: 50px; vertical-align: bottom;">
                                                    <div style="position: absolute; top: 0; padding: 2px 0px 0px 2px;">DE CONFORMIDAD</div>
                                                    <div style="border-bottom: 2px dotted;"> </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="height: 25px; vertical-align: top;">
                                                    <div style="text-align: center;"><b>FIRMA</b></div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="height: 25px; vertical-align: bottom;">
                                                    <div style="border-bottom: 2px dotted;"> </div>
                                                    <div style="text-align: center; margin-top: 5px;"><b>ACLARACION</b></div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <table>
                                                        <tr>
                                                            <td style="width: 50%; vertical-align: bottom; height: 50px;">
                                                                <div style="padding: 5px;"><p>DNI: </p><p style="margin-left: 22px; border-bottom: 2px dotted;"></p></div>
                                                            </td>
                                                            <td style="width: 50%; vertical-align: bottom; height: 50px;">
                                                                <div style="padding: 5px;"><p>FECHA: </p><p style="margin-left: 45px; border-bottom: 2px dotted;"></p></div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        
                    </tr>
                </table>
            </div>
        
            <div style="page-break-before: always;"></div>
            @endif
        @endforeach
    @endif

    <div id="table_items">
        <table>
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
            @foreach ($viewData['items'] as $keyItems => $items)
                @foreach ($items as $keyItem => $item)
                <tr class="{{$keyItem == count($items)-1 ? 'border_bottom' : ''}}">
                    <td class="no-border">{{$keyItem == 0 ? $keyItems+1 : ''}}</td>
                    <td>{{$item['numero_expediente']}}</td>
                    <td>{{$item['cp_detalle']}} - af {{$item['apellido_nombre']}}</td>
                    <td>{{$item['cp_factura'] ? 'fac ' : ''}}{{$item['cp_ticket'] ? 'tk ' : ''}}{{$item['cp_numero']}}</td>
                    <td style="text-align: right;">{{$item['monto_otorgado']}}</td>
                    <td style="text-align: right;">{{$keyItem == count($items)-1 ? $totalMo : ''}}</td>
                    <td>{{$item['cuil']}}</td>
                    <td>{{$item['cbu']}}</td>
                    <td style="text-align: right;">{{$item['mo_no_autorizado']}}</td>
                    <td style="text-align: right;">{{$item['mo_scis']}}</td>
                    <td style="text-align: right;">{{$item['mo_osffentos']}}</td>
                    <td style="text-align: right;">{{$item['mo_20_de_octubre']}}</td>
                    <td style="text-align: right;">{{$item['mo_prevision_salud']}}</td>
                    <td style="text-align: right;">{{$item['mo_abonado_sindicato']}}</td>
                </tr>
                @endforeach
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
                    <td style="text-align: right;">{{$totalPrevencionSalud}}</td>
                    <td style="text-align: right;">{{$totalAbonadoSindicato}}</td>
                </tr>
            </tbody>
        </table>
    </div>
    @foreach ($viewData['archivos'] as $archivo)
    <div style="page-break-before: always;"></div>
    {{--<img src="{{$archivo}}" style="max-width: 100%;max-height: 100%;"/>--}}
    <iframe src="{{$archivo}}" style="max-width: 100%;max-height: 100%;"></iframe>
    @endforeach
</div>
