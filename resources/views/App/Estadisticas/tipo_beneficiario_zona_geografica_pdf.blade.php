
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <style>
            body {
                font-family: "Lucida Console", "Courier New", monospace;
            }
            tr.items td {
                font-size: 12px;
                border: solid;
            }
        </style>

    </head>
    <body>
        <table>
            <tr>
                <td style="width: 25%; text-align: center;">
                    <h4 style="margin-bottom: 2px; margin-top: 2px;">OSFFENTOS</h4>
                    <p style="margin: 0; font-size: 11px;">Obra Social Federal de la Federacion Nacional de Trabajadores de Obras Sanitarias</p>
                    <p style="margin: 0;">R.N.O.S. 1-2530-1</p>
                </td>
                <td style="width: 50%; vertical-align: bottom; text-align: center;">
                    <h4 style="margin: 0;">PADRON DE AFILIADOS SEGUN TIPO DE BENEFICIARIO Y ZONA GEOGRAFICA</h4>
                </td>
                <td style="width: 25%; text-align: right; vertical-align: top;">
                    {{date('d-m-Y')}}
                    {{date('H:i:s')}}
                </td>
            </tr>
        </table>

        <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
            <thead>
                <tr style="background-color: lightgray; font-size: 10px;">
                    <th></th>
                    <th colspan=2>RELACION DE DEPENDENCIA</th>
                    <th colspan={{count($viewData['tipo_beneficiario']) - 1}}></th>
                </tr>
                <tr style="background-color: lightgray; font-size: 10px;">
                    <th></th>
                @foreach ($viewData['tipo_beneficiario'] as $item)
                    <th>{{$item}}</th>
                @endforeach
                    <th>TOTAL</th>
                </tr>
            </thead>
            <tbody>
            <?php 
                $totales = [];
                $totales['total'] = 0;
            ?>
            @foreach ($viewData['items'] as $key => $item)
                @if ($item['total'] != 0)
                <?php $flagRealacionDependencia = false; ?>
                <tr class="items">
                    <td>{{$key}}</td>
                @foreach ($viewData['tipo_beneficiario'] as $tipo_beneficiario)
                    <td style="text-align: right;">{{isset($item[$tipo_beneficiario]) ? $item[$tipo_beneficiario] : 0}}</td>
                    <?php 
                        if (!isset($totales[$tipo_beneficiario])) {
                            $totales[$tipo_beneficiario] = 0;
                        }
                        if (isset($item[$tipo_beneficiario])) {
                            $totales[$tipo_beneficiario] += $item[$tipo_beneficiario];
                        }
                    ?>
                @endforeach
                    <td style="text-align: right;">{{$item['total']}}</td>
                    <?php $totales['total'] += $item['total']; ?>
                </tr>
                @endif
            @endforeach
                <tr class="items">
                    <td style="text-align: right;"><b>TOTALES</b></td>
                    @foreach ($viewData['tipo_beneficiario'] as $tipo_beneficiario)
                    <td style="text-align: right;">{{$totales[$tipo_beneficiario]}}</td>
                    @endforeach
                    <td style="text-align: right;">{{$totales['total']}}</td>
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