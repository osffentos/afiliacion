

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    </head>

    <body>

        
        <h3 class="">Entidad: {{$viewData['factura']['entidad_sub_tipo_descripcion'].' - '.$viewData['factura']['nombre']}}</h3>
        <h5>Numero de Factura: #{{$viewData['factura']['numero']}}</h5>
        <div class="position-relative">
            <div class="position-absolute text-center">
                <h5>Fecha Ingreso</h5>
                {{(new \DateTime($viewData['factura']['fecha_ingreso']))->format('d/m/Y')}}
            </div>
            <div style="float: left;">
                <h5>Fecha Factura</h5>
                {{(new \DateTime($viewData['factura']['fecha_factura']))->format('d/m/Y')}}
            </div>
            <div class="position-absolute text-right">
                <h5>Fecha Vencimiento</h5>
                
                
                {{(new \DateTime($viewData['factura']['fecha_vencimiento']))->format('d/m/Y')}}
                
                
            </div>
        </div>
        <div style="clear: both;"></div>

        <h3 class="mt-2" style="text-align: center;">Detalle {{$viewData['tipo']}}</h3>

        <table class="table" style="width: 100%; font-size: 12px;">
            <thead >
                <tr>
                    <th>Fecha</th>
                    <th>DNI</th>
                    <th>Detalle</th>
                    <th class="text-right">Total</th>
                    
                </tr>
            </thead>
            <tbody>
        @foreach ($viewData['items'] as $item)
                <tr>
                    <td>{{ (new \DateTime($item['fecha']))->format('d-m-Y')}}</td>
                    <td>{{$item['numero_documento']}}</td>
                    <td>{{$item['detalle']}}</td>
                    <td class="text-right">{{$item['monto_total']}}</td>
                </tr>
        @endforeach
                <tr>
                    <td colspan="4" class="text-right">{{ $viewData['tipo'] == 'debitar' ? $viewData['factura']['monto_total_debitar'] : ''}}{{ $viewData['tipo'] == 'acreditar' ? $viewData['factura']['monto_total_acreditar'] : ''}}</td>
                </tr>
            </tbody>
        </table>
    </body>
</html>