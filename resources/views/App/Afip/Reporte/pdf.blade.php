<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <style>
            table, th, td {
                border-top: 1px solid black;
                border-collapse: collapse;
            }
            table {
                width: 100%;
            }
            th {
                text-align: center;
                background-color: gray;
                color: white;
                border: 1px solid black;

            }
        </style>
    </head>
    <body style="font-family: Arial, Helvetica, sans-serif;">
        <div style="position: absolute; right: 0;"><b>FECHA: </b>{{$viewData['periodo']}}</div>
        <h1 style="text-align: center;"><u>AFIP - RECAUDACION DIARIA</u></h1>
        <table>
            <tr>
                <th>FECHA</th>
                <th>DEBITO TRANSF</th>
                <th>CREDITO TRANSF</th>
                <th>SALDO TRANSF</th>
                <th>DEBITO AUTOGESTION</th>
                <th>SALDO TOTAL</th>
                <th>CORRECCION NETO</th>
            </tr>
            <?php
                $totalDebito  = 0;
                $totalCredito = 0;
                $totalSaldoTransferencia = 0;
                $totalDebitoExterno = 0;
                $totalSaldoTotal = 0;

            ?>
            @foreach ($viewData['items'] as $key => $item)
            <?php
                $totalCredito += $item['credito'];
                $totalDebito += $item['debito'];
                    $saldoTransferencia = $item['credito'] - $item['debito'];
                $totalSaldoTransferencia += $saldoTransferencia;
                $totalDebitoExterno += $item['debito_externo'];
                    $saldoTotal = $saldoTransferencia - $item['debito_externo'];
                $totalSaldoTotal += $saldoTotal;
            ?>
            <tr>
                <td>{{ (new \DateTime($key))->format('d/m/Y')}}</td>
                <td style="text-align: right;">${{number_format($item['debito'], 2, ',', '.')}}</td>
                <td style="text-align: right;">${{number_format($item['credito'], 2, ',', '.')}}</td>
                {{--<td style="text-align: right;">${{number_format($item['TRFNOM'], 2, ',', '.')}}</td>--}}
                <td style="text-align: right;">${{number_format($saldoTransferencia, 2, ',', '.')}}</td>
                <td style="text-align: right;">${{number_format($item['debito_externo'], 2, ',', '.')}}</td>
                <td style="text-align: right;">${{number_format($saldoTotal, 2, ',', '.')}}</td>
                <td style="text-align: right;">{{$item['neto_corregido'] ? '$'.number_format($item['neto_corregido'], 2, ',', '.') : ''}}</td>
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
                <td style="border: 3px solid black; text-align: right;"></td>
            </tr>
        </table>
        <script type="text/php">
            if (isset($pdf)) {
                $text = "Pagina {PAGE_NUM} / {PAGE_COUNT}";
                $size = 10;
                $font = $fontMetrics->getFont("Verdana");
                $width = $fontMetrics->get_text_width($text, $font, $size) / 2;
                $x = ($pdf->get_width() - $width);
                $y = $pdf->get_height() - 35;
                $pdf->page_text($x, $y, $text, $font, $size);
            }
        </script>
    </body>
</html>