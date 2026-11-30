<?php 
    //dd($viewData);
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
        <style>
            body {
                font-size: 12px;
            }
            .c-col-6 {
                width: 50%;
                float: left;
            }
        </style>
    </head>
    <body style="font-family: Arial, Helvetica, sans-serif;">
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
            <h4 style="text-align: center; margin-right: 60px;"><u>FICHA DE BENEFICIARIO Y GRUPO FAMILIAR</u></h4>
        </div>
        <div style="margin-top: 15px; word-wrap: break-word;">
            <div style="float: left; width: 25%;">
                <b><u>DATOS DE LA EMPRESA:</u></b><br/>
                <b>Cuit: </b>{{$viewData['titular']['cuit_empleador']}}<br/>
                <b>Razon Social: </b>{{$viewData['titular']['denominacion']}}<br/>
                <b>Localidad: </b>{{$viewData['titular']['localidad']}}<br/>
            </div>
            <div style="float: left; width: 25%; margin-left: 25px;">
                <b><u>DATOS DEL BENEFICIARIO:</u></b><br/>
                <b>Nro. SCIS: </b>{{$viewData['titular']['codigo_scis']}}<br/>
                <b>Calle: </b>{{$viewData['titular']['calle']}}<br/>
                <b>Nro: </b>{{$viewData['titular']['numero_puerta']}}<br/>
                <b>Codigo Postal: </b>{{$viewData['titular']['codigo_postal']}}<br/>
                <b>Localidad: </b>{{$viewData['titular']['localidad']}}<br/>
            </div>
            <div style="float: left; width: 25%; margin-left: 25px;">
                <b>Telefono: </b>{{$viewData['titular']['telefono']}}<br/>
                <b>Correo: </b>{{$viewData['titular']['correo']}}<br/>
                <b>Provincia: </b>{{$viewData['titular']['provincia']}}<br/>
                <b>Grupo: </b>{{$viewData['titular']['grupo']}}<br/>
                <b>Filial: </b>{{$viewData['titular']['filial']}}<br/>
            </div>
            <div style="float: left; width: 25%; margin-left: 25px;">
                <b>Celular: </b>{{$viewData['titular']['telefono_celular']}}<br/>
            </div>
        </div>
        <div style="clear: both;"></div>
        <br/>
        <table class="table">
            <thead>
                <tr style="font-size: 10px;">
                    @if ($viewData['titular']['codigo_scis'])
                        <th>Nº SCIS</th>
                    @endif
                    <th>Nº CUIL</th>
                    <th>PARENTESCO</th>
                    <th>DENOMINACION</th>
                    <th>APELLIDO Y NOMBRE</th>
                    <th>Nº DOC.</th>
                    <th>NACIMIENTO</th>
                    <th>INCAP.</th>
                    <th>ALTA</th>
                    <th>BAJA</th>
                </tr>
            </thead>
            <tbody>
                <tr style="{{ !$viewData['titular']['activo'] == '1' ? "background: yellow" : ""}}">
                    @if ($viewData['titular']['codigo_scis'])
                        <td>{{$viewData['titular']['codigo_scis']}}</td>
                    @endif
                    <td>{{$viewData['titular']['cuil']}}</td>
                    <td>{{$viewData['titular']['tipo_parentesco_code']}}</td>
                    <td>{{$viewData['titular']['parentesco']}}</td>
                    <td>{{$viewData['titular']['apellido_nombre']}}</td>
                    <td>{{$viewData['titular']['numero_documento']}}</td>
                    <td>{{\DateTime::createFromFormat('Y-m-d', $viewData['titular']['fecha_nacimiento'])->format('d/m/Y')}}</td>
                    <td>{{$viewData['titular']['tipo_incapacidad_code']}}</td>
                    <td>{{$viewData['titular']['alta'] ? \DateTime::createFromFormat('Y-m-d', $viewData['titular']['alta'])->format('d/m/Y') : ''}}</td>
                    <td>{{$viewData['titular']['baja'] && !$viewData['titular']['activo'] ? \DateTime::createFromFormat('Y-m-d', $viewData['titular']['baja'])->format('d/m/Y') : ''}}</td>
                </tr>
                @foreach ($viewData['adherente'] as $adherente)
                <tr style="
                    {{ !$adherente['tipo_incapacidad_code'] == '01' ? "background: yellow;" : ""}}
                    {{ !$adherente['activo'] == '1' ? "background: yellow" : ""}}"
                >
                    @if ($viewData['titular']['codigo_scis'])
                        <td>{{$adherente['codigo_scis']}}</td>
                    @endif
                    <td>{{$adherente['cuil']}}</td>
                    <td>{{$adherente['tipo_parentesco_code']}}</td>
                    <td>{{$adherente['parentesco']}}</td>
                    <td>{{$adherente['apellido_nombre']}}</td>
                    <td>{{$adherente['numero_documento']}}</td>
                    <td>{{\DateTime::createFromFormat('Y-m-d', $adherente['fecha_nacimiento'])->format('d/m/Y')}}</td>
                    <td>{{$adherente['tipo_incapacidad_code']}}</td>
                    <td>{{$adherente['alta'] ? \DateTime::createFromFormat('Y-m-d', $adherente['alta'])->format('d/m/Y') : ''}}</td>
                    <td>{{$adherente['baja'] && !$adherente['activo'] ? \DateTime::createFromFormat('Y-m-d', $adherente['baja'])->format('d/m/Y') : ''}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </body>
</html>
