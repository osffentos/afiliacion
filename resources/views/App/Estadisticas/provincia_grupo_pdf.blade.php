
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <style>
            @page {
                margin-top: 120px;
            }
            .header,
            .footer {
                width: 100%;
                text-align: center;
                position: fixed;
            }
            .header {
                top: -100px;
                height: 100px;
            }
            .footer {
                bottom: 0px;
            }
            .pagenum:before {
                content: counter(page);
            }
            body {
                font-family: "Lucida Console", "Courier New", monospace;
            }
            table, th, td {
                border: 1px solid;
            }
            table {
                border-collapse: collapse;
            }
            .page-break {
                page-break-after: always;
            }
        </style>
    </head>
    <body>
        <div class="header">
            <div style="width: 70px; float: right;">
                <p class="m-0">{{date('d/m/Y')}}</p>
                <p class="m-0">{{date('H:i:s')}}</p>
            </div>
            <div style="float: left;">
                <?php
                    $path = public_path('storage/images/logo-osffentos.jpg');
                    $type = pathinfo($path, PATHINFO_EXTENSION);
                    $data = file_get_contents($path);
                    $base64 = 'data:image/JPG' . ';base64,' . base64_encode($data);
                ?>
                <img src="{{ $base64 }}" style="width: 150px;"/>
            </div>
        </div>
        <?php 
            $total1 = 0;
            $total2 = 0;
        ?>
        @foreach ($items as $provincia => $provinciaItem)
            <h4><u>{{$title}} {{$provincia ? $provincia : 'Sin Clasificar'}}</u></h4>
            <table>
                <thead>
                    <tr>
                        <th>{{$all_grupo ? 'Grupo - ' : ''}}Localidad</th>
                        <th>Cod. Postal</th>
                        <th>Titulares</th>
                        <th>Familiares</th>
                        <th>SubTotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $totalTitulares = 0;
                        $totalIntegrantes = 0;
                    ?>
                    @foreach ($provinciaItem as $localidad => $localidadItem)
                        @if ($all_grupo)
                            @foreach ($localidadItem as $grupo => $grupoItem)
                                <?php 
                                    $totalTitulares += $grupoItem['titulares'];
                                    $totalIntegrantes += $grupoItem['integrantes'];
                                ?>
                                <tr>
                                    <td>{{$grupo}} - {{$localidad ? $localidad : 'Sin Clasificar'}}</td>
                                    <td style="text-align: center;">{{$grupoItem['codigo']}}</td>
                                    <td style="text-align: center;">{{$grupoItem['titulares']}}</td>
                                    <td style="text-align: center;">{{$grupoItem['integrantes']}}</td>
                                    <td style="text-align: center;">{{$grupoItem['titulares']+$grupoItem['integrantes']}}</td>
                                </tr>
                            @endforeach
                        @else
                            <?php 
                                $totalTitulares += $localidadItem['titulares'];
                                $totalIntegrantes += $localidadItem['integrantes'];
                            ?>
                            <tr>
                                <td>{{$localidad ? $localidad : 'Sin Clasificar'}}</td>
                                <td style="text-align: center;">{{$localidadItem['codigo']}}</td>
                                <td style="text-align: center;">{{$localidadItem['titulares']}}</td>
                                <td style="text-align: center;">{{$localidadItem['integrantes']}}</td>
                                <td style="text-align: center;">{{$localidadItem['titulares']+$localidadItem['integrantes']}}</td>
                            </tr>
                        @endif
                    @endforeach
                    <tr style="font-weight: bold;">
                        <td>Total</td>
                        <td></td>
                        <td style="text-align: center;">{{$totalTitulares}}</td>
                        <td style="text-align: center;">{{$totalIntegrantes}}</td>
                        <td style="text-align: center;">{{$totalTitulares+$totalIntegrantes}}</td>
                        <?php $total1 += $totalTitulares; $total2 += $totalIntegrantes ?>
                    </tr>
                </tbody>
            </table>
            @if ($provincia != array_key_last($items) )
                <div class="page-break"></div>
            @endif
        @endforeach
        {{-- Titulares: {{$total1}} Familiares: {{$total2}} --}}
    </body>
</html>