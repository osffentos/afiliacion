
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <style>
            body {
                font-family: "Lucida Console", "Courier New", monospace;
            }
            tr.border_bottom td {
                border-bottom: dotted;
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
                <td style="width: 50%; vertical-align: bottom;  text-align: center;">
                    <h4 style="margin: 0;">PADRON DE AFILIADOS SEGUN FILIAL</h4>
                </td>
                <td style="width: 25%; text-align: right; vertical-align: top;">
                    {{date('d-m-Y')}}
                    {{date('H:i:s')}}
                </td>
            </tr>
        </table>
        <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
            <thead>
                <tr style="background-color: lightgray;">
                    <th style="border: solid 1px;">FILIAL</th>
                    <th style="border: solid 1px;">NOMBRE</th>
                    <th style="border: solid 1px;">TITULARES</th>
                    <th style="border: solid 1px;">FAMILIARES</th>
                    <th style="border: solid 1px;">TOTALES</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($viewData['items'] as $item)
                <tr class="border_bottom">
                    <td>{{$item['filial_code']}}</td>
                    <td>{{$item['descripcion']}}</td>
                    <td style="text-align: right;">{{$item['titular']}}</td>
                    <td style="text-align: right;">{{$item['familiar']}}</td>
                    <td style="text-align: right;">{{$item['total']}}</td>
                </tr>
            @endforeach
                <tr style="text-align: right; font-weight: bold;">
                    <td colspan="2">TOTALES</td>
                    <td>{{$viewData['totales']['titular']}}</td>
                    <td>{{$viewData['totales']['familiar']}}</td>
                    <td>{{$viewData['totales']['total']}}</td>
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