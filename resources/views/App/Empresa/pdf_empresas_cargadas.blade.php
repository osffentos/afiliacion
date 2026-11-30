<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    </head>
    <body>
        <style>
            table {
                font-size: 10px;
                border-collapse: collapse;
            }
            table td, table th {
                border: 1px solid;
            }
        </style>
        <div style="height: 70px;">
            <div style="width: 70px; float: right;">
                <p class="m-0" style="margin: 0;">{{date('d/m/Y')}}</p>
                <p class="m-0" style="margin: 0;">{{date('H:i:s')}}</p>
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
            <h4 style="text-align: center;">
                <u>Empresas Cargadas</u><br/>
                {{$viewData['items']->count()}}
            </h4>
        </div>
        <table>
            <thead>
                <tr>
                    <th>CUIT</th>
                    <th>Razon Social</th>
                    <th>Filial</th>
                    <th>Provincia</th>
                    <th>Campo</th>
                    <th>Fecha Aprob</th>
                    <th>Fecha Alta</th>
                    <th>Fecha Baja</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td>{{$item['cuit']}}</td>
                        <td>{{$item['denominacion']}}</td>
                        <td>{{$item['filial_codigo'] ? $item['filial_codigo'].' - '.$item['filial_descripcion'] : ''}}</td>
                        <td>{{$item['provincia_codigo'] ? $item['provincia_codigo'].' - '.$item['provincia_descripcion'] : ''}}</td>
                        <td>{{$item['codigo_empresa_campo']}}</td>
                        <td style="white-space: nowrap;">{{ $item['fecha_aproboacion'] }}</td>
                        <td style="white-space: nowrap;">{{ $item['fecha_alta'] }}</td>
                        <td style="white-space: nowrap;">{{ $item['fecha_baja'] }}</td>
                    </tr>
                @endforeach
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