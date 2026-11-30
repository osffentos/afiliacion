<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 7px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 3px; text-align: left; }
        th { background-color: #f2f2f2; }
        .highlight { background-color: #ffc000; }
    </style>
</head>
<body>
    <h3>Exportación {{ ucfirst($tipo) }}</h3>
    <table>
        <thead>
            <tr>
                <th>CUIT Empleador</th>
                <th>CUIL Titular</th>
                <th>Tipo Parentesco</th>
                <th>CUIL</th>
                <th>Tipo Documento</th>
                <th>Número Documento</th>
                <th>Apellido y Nombre</th>
                <th>Sexo</th>
                <th>Estado Civil</th>
                <th>Fecha Nacimiento</th>
                <th>Localidad</th>
                <th>Provincia</th>
                <th>Situación</th>
                <th>Incapacidad</th>
                <th>Beneficiario</th>
                <th>Fecha Alta</th>
                <th>Fecha Movimiento</th>
                <th>Filial</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                @php
                    switch ($tipo) {
                        case 'alta':
                            $fechaMovimiento = $item->fecha_cierre_presentacion ? date('d/m/Y', strtotime($item->fecha_cierre_presentacion)) : '';
                            break;
                        case 'baja':
                            $fechaMovimiento = $item->baja ? date('d/m/Y', strtotime($item->baja)) : '';
                            break;
                        case 'modificacion':
                            $fechaMovimiento = $item->modificacion ? date('d/m/Y', strtotime($item->modificacion)) : '';
                            break;
                        default:
                            $fechaMovimiento = '';
                            break;
                    }
                @endphp
                <tr class="{{ $item->edito ? 'highlight' : '' }}">
                    <td>{{ $item->cuit_empleador }}</td>
                    <td>{{ $item->cuil_titular }}</td>
                    <td>{{ $item->tipo_parentesco_code }}</td>
                    <td>{{ $item->cuil }}</td>
                    <td>{{ $item->tipo_documento_code }}</td>
                    <td>{{ $item->numero_documento }}</td>
                    <td>{{ $item->apellido_nombre }}</td>
                    <td>{{ $item->tipo_sexo_code }}</td>
                    <td>{{ $item->estado_civil_code }}</td>
                    <td>{{ $item->fecha_nacimiento ? date('d/m/Y', strtotime($item->fecha_nacimiento)) : '' }}</td>
                    <td>{{ $item->localidad }}</td>
                    <td>{{ $item->provincia_code }}</td>
                    <td>{{ $item->tipo_situacion_code }}</td>
                    <td>{{ $item->tipo_incapacidad_code }}</td>
                    <td>{{ $item->tipo_beneficiario_code }}</td>
                    <td>{{ $item->fecha_alta_sistema ? date('d/m/Y', strtotime($item->fecha_alta_sistema)) : '' }}</td>
                    <td>{{ $fechaMovimiento }}</td>
                    <td>{{ $item->filial_code }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
