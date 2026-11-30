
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
            $totalTitular = 0;
            $totalIntegrante = 0;
        ?>
        @foreach ($items as $key => $item)
            <h4><u>{{$title}} {{$key ? $key : 'Sin Clasificar'}}</u></h4>
            <table>
                <thead>
                    <tr>
                        <th>Localidad</th>
                        <th>Codigo Postal</th>
                        <th>Titulares</th>
                        <th>Familiares</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $totalTitulares = 0;
                        $totalIntegrantes = 0;
                    ?>
                    @foreach ($item as $localidad => $total)
                        <?php 
                            $totalTitulares += $total['titulares'];
                            $totalIntegrantes += $total['integrantes'];
                        ?>
                        <tr>
                            <td>{{$localidad ? $localidad : 'Sin Clasificar'}}</td>
                            <td>{{$total['codigo']}}</td>
                            <td>{{$total['titulares']}}</td>
                            <td>{{$total['integrantes']}}</td>
                            <td>{{$total['titulares']+$total['integrantes']}}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td>Total</td>
                        <td></td>
                        <td>{{$totalTitulares}}</td>
                        <td>{{$totalIntegrantes}}</td>
                        <td>{{$totalTitulares+$totalIntegrantes}}</td>
                    </tr>
                </tbody>
            </table>
            @if ($key != array_key_last($items) )
                <div class="page-break"></div>
            @endif
            <?php 
                $totalTitular += $totalTitulares;
                $totalIntegrante += $totalIntegrantes;
            ?>
        @endforeach
        <?php
            //echo 'Titulares: '.$totalTitular;
            //echo 'Integrantes: '.$totalIntegrante;
        ?>

    </body>
</html>