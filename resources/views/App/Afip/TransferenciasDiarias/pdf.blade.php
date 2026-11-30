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
        <div style="position: absolute; right: 0;"><b>FECHA: </b>{{$viewData['periodo'] ? $viewData['periodo'] : date('d/m/Y')}}</div>
        <h1 style="text-align: center;"><u>AFIP - TRANSFERENCIAS DIARIAS</u></h1>
        <table>
            <tr>
                <th>FECHA</th>
                <th>DEBITO</th>
                <th>CREDITO</th>
                <!--<th>TRFNOM</th>-->
                <th>SALDO</th>
            </tr>
            <?php
                $totalDebito  = 0;
                $totalCredito = 0;
                $totalTransferencia = 0;
                //$totalTRFNOM = 0;
            ?>
            @foreach ($viewData['items'] as $item)
            <?php
                $totalDebito += $item['debito'];
                $totalCredito += $item['credito'];
                //$totalTRFNOM += $item['TRFNOM'];
                $saldoTransferencia = $item['credito'] - $item['debito'];

                $totalTransferencia += $saldoTransferencia;
                
            ?>
            <tr>
                <td>{{$item['FECPROC']}}</td>
                <td style="text-align: right;">${{number_format($item['debito'], 2, ',', '.')}}</td>
                <td style="text-align: right;">${{number_format($item['credito'], 2, ',', '.')}}</td>
                {{--<td style="text-align: right;">${{number_format($item['TRFNOM'], 2, ',', '.')}}</td>--}}
                <td style="text-align: right;">${{number_format($totalTransferencia, 2, ',', '.')}}</td>
            </tr>
            @endforeach
            <tr style="border: 3px solid black;">
                <td style="border: 3px solid black; text-align: right;">TOTALES </td>
                <td style="border: 3px solid black; text-align: right;">${{number_format($totalDebito, 2, ',', '.')}}</td>
                <td style="border: 3px solid black; text-align: right;">${{number_format($totalCredito, 2, ',', '.')}}</td>
                {{--<td style="border: 3px solid black; text-align: right;">${{number_format($totalTRFNOM, 2, ',', '.')}}</td>--}}
                <td style="border: 3px solid black; text-align: right;">${{number_format($totalTransferencia, 2, ',', '.')}}</td>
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