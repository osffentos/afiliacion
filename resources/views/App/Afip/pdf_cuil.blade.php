<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <style>
        body {
            font-size: 12px;
        }

        table,
        th {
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

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body style="font-family: Arial, Helvetica, sans-serif;">    
    @if (count($viewData['items']) == 0)
        <div style="height: 70px;">
            <div style="width: 70px; float: right;">
                <p class="m-0">{{ date('d/m/Y') }}</p>
                <p class="m-0">{{ date('H:i:s') }}</p>
            </div>
            <div style="position: absolute;">
                <?php
                $path = public_path('storage/images/logo-osffentos.jpg');
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64 = 'data:image/JPG' . ';base64,' . base64_encode($data);
                ?>
                <img src="{{ $base64 }}" style="width: 150px;" />
            </div>
            @if (isset($viewData['afiliado']) && !$viewData['afiliado'])
                <h1 style="text-align: center;"><u>Reporte de Aportes por CUIT</u></h1>
            @else
                <h1 style="text-align: center;"><u>Reporte de Aportes por CUIL</u></h1>
            @endif
            @if (isset($viewData['afiliado']) && !$viewData['afiliado'])
                <div style="text-align: center; color: red;">CUIL titular afiliado no está en base de datos OSSFENTOS</div>
            @endif
        </div>
        <div>
            @if ($viewData['afiliado'])
                <h4>Sin datos para el Afiliado {{ $viewData['afiliado']['cuil_titular'] }} -
                    {{ $viewData['afiliado']['apellido_nombre'] }}
                </h4>
            @endif
        </div>
    @endif
    @foreach ($viewData['items'] as $keyCuit => $cuit)
        <div style="height: 70px;">
            <div style="width: 70px; float: right;">
                <p class="m-0">{{ date('d/m/Y') }}</p>
                <p class="m-0">{{ date('H:i:s') }}</p>
            </div>
            <div style="position: absolute;">
                <?php
                $path = public_path('storage/images/logo-osffentos.jpg');
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64 = 'data:image/JPG' . ';base64,' . base64_encode($data);
                ?>
                <img src="{{ $base64 }}" style="width: 150px;" />
            </div>
            @if (!$viewData['afiliado'])
                <h1 style="text-align: center;"><u>Reporte de Aportes por CUIT</u></h1>
            @else
                <h1 style="text-align: center;"><u>Reporte de Aportes por CUIL</u></h1>
            @endif
            @if (isset($viewData['afiliado']) && !$viewData['afiliado'])
                <div style="text-align: center; color: red;">CUIL titular afiliado no está en base de datos OSSFENTOS</div>
            @endif
            <h5 style="text-align: center;">
                <span
                    style="background-color: #FFA500; border: 1px solid black; width: 15px; height: 10px;">&nbsp;&nbsp;&nbsp;&nbsp;</span>
                <span>F. AF.: Fuera de AFIP </span>
                <span style="border: 1px solid black; width: 15px; height: 10px;">&nbsp;&nbsp;&nbsp;&nbsp;</span>
                <span>AF.: AFIP </span>
                <span
                    style="background-color: yellow; border: 1px solid black; width: 15px; height: 10px;">&nbsp;&nbsp;&nbsp;&nbsp;</span>
                <span>A.I.: Acta Insepcción</span>
            </h5>
        </div>
        @if (isset($viewData['afiliado']))
            <div
                style="margin-top: 5px; margin-bottom: 5px; background-color: lightgray; border: 1px solid black; padding: 5px; display: inline-block;">
                <label>
                    AFILIADO: {{ $viewData['afiliado']['cuil_titular'] }} - {{ $viewData['afiliado']['apellido_nombre'] }} -
                    {{ $viewData['afiliado']['tipo_beneficiario_descripcion'] }}
                </label>
            </div>
        @endif
        <br />
        <div
            style="margin-top: 5px; margin-bottom: 5px; background-color: lightgray; border: 1px solid black; padding: 5px; display: inline-block;">
            <label>
                EMPLEADOR: {{ $keyCuit }} - {{ $viewData['empresas'][$keyCuit]['denominacion'] }}
            </label><br />
        </div>
        @if (isset($viewData['afiliado']))
            <div style="font-weight: bold;">
                <div style="width: 33%; display: inline-flex;">
                    <label><span style="text-decoration: underline;">Grupo:</span>
                        {{ $viewData['afiliado']['grupo_codigo'] }} -
                        {{ $viewData['afiliado']['grupo_descripcion'] }}</label>
                </div>
                <div style="width: 33%; display: inline-flex;">
                    <label><span style="text-decoration: underline;">Provincia:</span>
                        {{ $viewData['afiliado']['provincia_codigo'] }} -
                        {{ $viewData['afiliado']['provincia_descripcion'] }}</label>
                </div>
                <div style="width: 33%; display: inline-flex;">
                    <label><span style="text-decoration: underline;">Filial:</span>
                        {{ $viewData['afiliado']['filial_codigo'] }} -
                        {{ $viewData['afiliado']['filial_descripcion'] }}</label>
                </div>
            </div>
        @endif
        <table>
            <tr>
                <th rowspan="2">PERIODO</th>
                <th rowspan="2">CODIGO</th>
                <th rowspan="2">DESC</th>
                <th colspan="3">TRANSFERENCIAS</th>
                @if (isset($viewData['afiliado']))
                    <th rowspan="2">CONTRIBUCION</th>
                @else
                    <th rowspan="2">CUIL</th>
                @endif
                <!-- <th rowspan="2">Apellido Nombre</th> -->
                <th colspan="2">BANCO</th>
                <th rowspan="2">SEC</th>
                <th colspan="3">SUBSIDIOS</th>
                <th rowspan="2">REMUNER DECLAR</th>
                <th rowspan="2">IMP OS ADIC</th>
                <th rowspan="2">GRUPO FAMIL</th>
                <th rowspan="2">APORTE AD OBRA SOC</th>
                <th rowspan="2">ORIGEN</th>
            </tr>
            <tr>
                <th>F.Trans</th>
                <th>F.Rec.</th>
                <!-- <th>Cuil</th> -->
                @if (isset($viewData['afiliado']))
                    <th>Importe</th>
                @else
                    <th>Aporte</th>
                @endif
                <th>Cod</th>
                <th>Nombre</th>
                <th>Aporte</th>
                <th>Contrib</th>
                <th>Subs</th>
            </tr>
            <?php
            $remosimp = [];
            /*
            for ($i = count($cuit) - 1; $i >= 0; $i--) {
                $periodo = substr($cuit[$i]['PERIODO'], 2, 2) . substr($cuit[$i]['PERIODO'], 5, 2);
                $nextPeriod = $i != 0 ? substr($cuit[$i - 1]['PERIODO'], 2, 2) . substr($cuit[$i - 1]['PERIODO'], 5, 2) : null;
            
                if (!isset($remosimp[$periodo])) {
                    $remosimp[$periodo] = 0;
                }
                if ($cuit[$i]['REMOSIMP']) {
                    $remosimp[$periodo] += floatval($cuit[$i]['REMOSIMP']);
                }
            
                $cuit[$i]['REMOSIMP'] = $nextPeriod != $periodo ? $remosimp[$periodo] : floatval($cuit[$i]['REMOSIMP']);
            }
            */

                
                $importeTotal = 0;
            ?>
            @foreach ($cuit as $key => $item)
                <?php 
                    if (($item['cuil'] == '00000000000' || $viewData['origen'] == 'cuil') || !$viewData['afiliado']) {
                        $importeTotal += floatval($item['IMPORTE']);
                    }
                ?>
                <tr style="{{ $item['tipo'] == 'noAfip' ? 'background-color: #FFA500' : '' }} {{$item['cuil'] == '00000000000' ? 'background-color: lightgray;' : ''}};">
                    <td>{{ substr($item['PERIODO'], 2, 2) . substr($item['PERIODO'], 5, 2) }}</td>
                    <td>{{ $item['CODCONC'] }}</td>
                    <td></td>
                    <td>{{ $item['FECPROC'] ? date('d/m/Y', strtotime($item['FECPROC'])) : '' }}</td>
                    <td>{{ $item['FECREC'] ? date('d/m/Y', strtotime($item['FECREC'])) : '' }}</td>
                    <!-- <td></td> -->
                    <td>{{ $item['IMPORTE'] }}</td>
                    @if (isset($viewData['afiliado']))
                        <td>{{ isset($item['contribucion']) && $item['contribucion'] ? $item['contribucion'] : '' }}</td>
                    @else
                        <td>{{ $item['cuil'] == '00000000000' ? $keyCuit : $item['cuil'] }}</td>
                    @endif
                    {{-- <td>{{ $item['apellido_nombre'] }}</td> --}}
                    <td>{{ $item['BANCO'] }}</td>
                    <td>{{ $item['banco_descripcion'] }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{ $item['REMOSIMP'] ? round($item['REMOSIMP'], 2) : '' }}</td>
                    <td>{{ isset($item['familiar']) && $item['familiar'] ? $item['familiar'] : '' }}</td>
                    <td></td>
                    <td></td>
                    <td>
                        <span>{{ $item['tipo'] == 'noAfip' ? 'F. AF.' : 'AF.' }}</span>
                    </td>
                </tr>
            @endforeach
            <tr>
                <td colspan="6" style="text-align: right;">
                    <b>PERIODO:</b> ({{$viewData['desde']}} / {{$viewData['hasta']}}) | <b>TOTAL:</b> ${{ number_format($importeTotal, 2, ',', '.') }}
                </td>
                <td colspan="12">
                </td>
            </tr>
        </table>
        @if ($keyCuit != array_key_last($viewData['items']))
            <div class="page-break"></div>
        @endif
    @endforeach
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
