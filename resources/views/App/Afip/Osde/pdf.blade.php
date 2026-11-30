<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <style>
            table, th {
                border-collapse: collapse;
                font-size: 13px;
            }
            table {
                width: 100%;
            }
            th {
                text-align: center;
                border: 1px solid black;
            }
            td {
                border: 1px solid black;
                text-align: center;
            }
        </style>
    </head>
    <body style="font-family: Arial, Helvetica, sans-serif;">
        <div style="height: 70px;">
            <div style="width: 70px; float: right;">
                <p class="m-0"><?php echo date('d/m/Y') ?></p>
                <p class="m-0"><?php date('H:i:s') ?></p>
            </div>
            <div style="float: left;">
                <?php
                    $path = public_path('storage/images/logo-osffentos.jpg');
                    $type = pathinfo($path, PATHINFO_EXTENSION);
                    $data = file_get_contents($path);
                    $base64 = 'data:image/JPG' . ';base64,' . base64_encode($data);
                ?>
                <img src="<?php echo $base64 ?>" style="width: 150px;"/>
            </div>
            <div style="clear: both;"></div>
        </div>
        <h1 style="text-align: center; margin: 0;">Liquidación OSDE</h1>
        <div style="text-align: center; margin-bottom: 10px;">Periodo {{substr($viewData['periodo'],5,2).'-'.substr($viewData['periodo'],0,4)}}</div>
        <table>
            <thead>
                <tr>
                    <th>Cuil</th>
                    <th>Apellido Nombre</th>
                    <th>Periodo</th>
                    <th>Importe</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td>{{$item['cuil']}}</td>
                        <td style="text-align: left;">{{$item['apellido_nombre']}}</td>
                        <td>{{$item['periodo']}}</td>
                        <td style="text-align: right;">{{number_format($item['importe'],2,',','.')}}</td>
                    </tr>
                @endforeach
                <tr>
                    <td></td>
                    <td style="text-align: left;"><b>Total</b></td>
                    <td></td>
                    <td style="text-align: right;">{{number_format($viewData['liquidacion']['total'],2,',','.')}}</td>
                </tr>
                <tr>
                    <td></td>
                    <td style="text-align: left;"><b>Pago Efectuado</b></td>
                    <td></td>
                    <td style="text-align: right;">{{number_format($viewData['liquidacion']['pago_efectuado'],2,',','.')}}</td>
                </tr>
                <tr>
                    <td></td>
                    <td style="text-align: left;"><b>Impuesto al cheque</b></td>
                    <td></td>
                    <td style="text-align: right;">{{number_format($viewData['liquidacion']['impuesto_cheque'],2,',','.')}}</td>
                </tr>
                <tr>
                    <td></td>
                    <td style="text-align: left;"><b>Saldo Subsidio Desempleo</b></td>
                    <td></td>
                    <td style="text-align: right;">{{number_format($viewData['liquidacion']['saldo_subsidio_desempleo'],2,',','.')}}</td>
                </tr>
                <tr>
                    <td></td>
                    <td style="text-align: left;"><b>Saldo Subsidio Automatico</b></td>
                    <td></td>
                    <td style="text-align: right;">{{number_format($viewData['liquidacion']['saldo_subsidio_automatico'],2,',','.')}}</td>
                </tr>
                <tr>
                    <td></td>
                    <td style="text-align: left;"><b>Total Final</b></td>
                    <td></td>
                    <?php $totalFinal = $viewData['liquidacion']['total'] + $viewData['liquidacion']['pago_efectuado'] + $viewData['liquidacion']['impuesto_cheque'] + $viewData['liquidacion']['saldo_subsidio_desempleo'] + $viewData['liquidacion']['saldo_subsidio_automatico']; ?>
                    <td style="text-align: right;">{{number_format($totalFinal,2,',','.')}}</td>
                </tr>
            </tbody>
        </table>
    </body>
</html>