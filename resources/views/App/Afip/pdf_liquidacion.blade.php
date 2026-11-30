<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    </head>
    <body>
        <style>
            table, th {
                border-collapse: collapse;
                font-size: 10px;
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
            p {
                margin: 0;
            }
        </style>

        <div style="height: 70px;">
            <div style="width: 70px; float: right;">
                <p class="m-0">{{date('d/m/Y')}}</p>
                <p class="m-0">{{date('H:i:s')}}</p>
            </div>
            <div style="position: absolute;">
                <?php
                    $path = public_path('storage/images/logo-osffentos.jpg');
                    $type = pathinfo($path, PATHINFO_EXTENSION);
                    $data = file_get_contents($path);
                    $base64 = 'data:image/JPG' . ';base64,' . base64_encode($data);
                ?>
                <img src="{{ $base64 }}" style="width: 150px;"/>
            </div>
            <h4 style="text-align: center;"><u>{{$viewData['grupo']['descripcion']}}</u></h4>
        </div>

        <table>
            <thead>
                <th>Codigo</th>
                <th>Descripcion</th>
                <th>Debito</th>
                <th>Credito</th>
            </thead>
            <tbody>
                <?php 
                    $debito = 0;
                    $credito = 0;
                ?>
                @foreach ($viewData['items'] as $item)
                    <?php
                        $debito = $debito + ($item['INDDBCR'] == 'D' ? floatval($item['IMPORTE']) : 0);
                        $credito = $credito + ($item['INDDBCR'] == 'C' ? floatval($item['IMPORTE']) : 0);
                    ?>
                    <tr>
                        <td>{{$item['CODCONC']}}</td>
                        <td>{{$item['descripcion']}}</td>
                        <td>{{number_format(floatval($item['INDDBCR'] == 'D' ? $item['IMPORTE'] : ''),2,',','.')}}</td>
                        <td>{{number_format(floatval($item['INDDBCR'] == 'C' ? $item['IMPORTE'] : ''),2,',','.')}}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="2"></td>
                    <td ><?php echo number_format($debito,2,',','.'); ?></td>
                    <td><?php echo number_format($credito,2,',','.'); ?></td>
                </tr>
            </tbody>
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