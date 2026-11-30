<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    </head>
    <body>
        <style>
            .page-break {
                page-break-after: always;
            }
        </style>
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
        <?php 
            $totalAgeRange = [
                ['00-01: ', 0],
                ['02-05: ', 0],
                ['06-10: ', 0],
                ['11-15: ', 0],
                ['16-20: ', 0],
                ['21-25: ', 0],
                ['26-30: ', 0],
                ['31-35: ', 0],
                ['36-40: ', 0],
                ['41-45: ', 0],
                ['46-50: ', 0],
                ['51-55: ', 0],
                ['56-60: ', 0],
                ['61-65: ', 0],
                ['66-70: ', 0],
                ['71-75: ', 0],
                ['+75: ', 0]
            ];

            $totalFem = 0;
            $totalMas = 0;
            $total = 0;
            foreach ($items as $item) {
                $descripcion = $item[0];
                $body = $item[1];
                for ($i=1; $i < count($body)-1; $i++) { 
                    $values = $body[$i];
                    $totalFem += (int) $values[1];
                    $totalMas += (int) $values[2];
                    $total += (int) $values[1] + (int) $values[2];
                    
                    $totalAgeRange[$i-1][1] += (int) $values[1] + (int) $values[2];
                } 
            }

        ?>
        <div>
            <h5>Afiliados por edades:</h5>
            <table class="table table-striped table-bordered table-sm text-wrap">
                <thead>
                    <th>Edad</th>
                    <th>Total</th>
                </thead>
                <tbody>
                <?php for ($i=0; $i < count($totalAgeRange)-1; $i++) { ?>
                    <tr>
                        <td><?php echo $totalAgeRange[$i][0] ?></td>
                        <td><?php echo $totalAgeRange[$i][1] ?></td>
                    </tr>
                <?php } ?>
                    <tr>
                        <td></td>
                        <td><?php echo $total ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="page-break"></div>
        <div>
            <h5>Afiliados por Provincia</h5>
            <table class="table table-striped table-bordered table-sm text-wrap">
                <thead>
                    <th>Provincia</th>
                    <th>Femenino</th>
                    <th>Masculino</th>
                </thead>
                <tbody>
                <?php for ($i=0; $i < count($items)-1; $i++) { $item = $items[$i]; ?>
                    <tr>
                        <td><?php echo $item[0]; ?></td>
                        <td><?php echo $item[1][18][1] ?></td>
                        <td><?php echo $item[1][18][2] ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="page-break"></div>
        <div>
            <?php foreach ($items as $item) { ?>
                <?php 
                    $descripcion = $item[0];
                    $top = $item[1][0];
                    $body = $item[1];
                ?>
                <label><?php echo  $descripcion?></label>
                <table class="table table-striped table-bordered table-sm text-wrap" style="font-size: 15px">
                    <thead>
                        <th style="width: 33%;"><?php echo $top[0] ?></th>
                        <th style="width: 33%;"><?php echo $top[1] ?></th>
                        <th style="width: 33%;"><?php echo $top[2] ?></th>
                    </thead>
                    <tbody>
                        <?php for ($i=1; $i < count($body); $i++) {  ?>
                            <tr>
                                <td style="width: 33%;"><?php echo $body[$i][0] ?></td>
                                <td style="width: 33%;"><?php echo $body[$i][1] ?></td>
                                <td style="width: 33%;"><?php echo $body[$i][2] ?></td>
                            </tr>
                        <?php } ?>
                        @endfor
                    </tbody>
                </table>
                <div class="page-break"></div>
            <?php } ?>
        </div>
    </body>
</html>
