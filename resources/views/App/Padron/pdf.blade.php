<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        
        <link rel="stylesheet" type="text/css" href="<?php echo public_path('css/bootstrap.min.css') ?>" /> 
        {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous"> --}}
    </head>
    <body style="font-family: Arial, Helvetica, sans-serif;">
        <style>
            body {
                font-size: 12px;
            }
        </style>
        <div style="height: 70px;">
            <div style="width: 33%; float: left;">
                <img src="{{ public_path('storage/images/logo-osffentos.jpg') }}" style="width: 150px;"/>
            </div>
            <div style="width: 33%; float: left;">
                <div class="text-center">
                    <h4><u>MOVIMIENTO DE {{strtoupper($tipo)}}</u></h4>
                    <h5>{{count($items)}} {{strtoupper($tipo)}}</h5>
                </div>
            </div>
            <div style="width: 33%; float: left;">
                <div class="text-right">
                    {{date_format(date_create($fecha_desde),'d/m/Y')}} - {{date_format(date_create($fecha_hasta),'d/m/Y')}}
                </div>
            </div>
        </div>
        <div >
            <table class="table table-striped table-sm" style="margin-top: 5mm;">
                <thead>
                    <tr style="font-size: 9px;">
                        <th>CUIL</th>
                        <th>PAR.</th>
                        <th>DESCRIPCION</th>
                        <th>Nº DOC.</th>
                        <th>APELLIDO Y NOMBRE</th>
                        <th>FECHA NAC.</th>
                        <th>INCAP.</th>
                        <th>LOCALIDAD</th>
                        <th>PROVINCIA</th>
                        <th>FILIAL</th>
                        <th>GRUPO</th>
                        <th>ALTA</th>
                        @if ($tipo == 'Modificaciones')
                            <th>MODIFICACION</th>
                            <th>MODIFICADO</th>
                        @endif
                        @if ($tipo == 'Bajas')
                            <th>BAJA</th>
                            <th>MOTIVO</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                    <tr style="font-size: 11px;">
                        <td>{{$item['cuil']}}</td>
                        <td>{{$item['parentesco_codigo']}}</td>
                        <td>{{$item['tipo_parentesco_descripcion']}}</td>
                        <td>{{$item['numero_documento']}}</td>
                        <td>{{$item['apellido_nombre_afiliado']}}</td>
                        <td>{{$item['fecha_nacimiento']}}</td>
                        <td>{{$item['incapacidad']}}</td>
                        <td>{{$item['localidad']}}</td>
                        <td>{{$item['provincia']}}</td>
                        <td>{{$item['filial']}}</td>
                        <td>{{$item['grupo']}}</td>
                        <td>{{$item['fecha_alta']}}</td>
                        @if ($tipo == 'Modificaciones')
                            <td>{{$item['fecha_modificacion']}}</td>
                            <td>{{$item['modificado']}}</td>
                        @endif
                        @if ($tipo == 'Bajas')
                            <td>{{$item['fecha_baja']}}</td>
                            <td>{{$item['motivo']}}</td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </body>
</html>
