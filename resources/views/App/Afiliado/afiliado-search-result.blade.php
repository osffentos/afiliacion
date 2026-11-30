<x-app-layout>
    <x-slot name="header">
        <h5>Resultado de Busqueda de Afiliado (máximo 500): <span><b>{{count($viewData['items'])}}</b></span></h5>
    </x-slot>

    <table id="table-search-afiliados" class="table">
        <thead class="thead-dark">
            <tr>
                <th scope="col">Cuil Titular</th>
                <th scope="col">Parentesco</th>
                <th scope="col">Nro. Documento</th>
                <th scope="col">Apellido y Nombre</th>
                <th scope="col">Filial</th>
                <th scope="col">Grupo</th>
                <th scope="col">Tipo Beneficiario</th>
                <th scope="col">Incap.</th>
                <th scope="col">Fecha Alta</th>
                <th scope="col">Fecha Baja</th>
                <th scope="col"></th>
                <th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($viewData['items'] as $item)
                <?php 
                    $fecha_alta_sistema = dateTime::createFromFormat('Y-m-d', $item["fecha_alta_sistema"]); 
                    $fecha_baja_sistema = dateTime::createFromFormat('Y-m-d', $item["fecha_baja_sistema"]);
                    //$afiliadoDown = $fecha_baja_sistema && $fecha_baja_sistema > $fecha_alta_sistema;
                ?>
                <tr class={{ !$item['activo'] ? 'bg-warning' : '' }}>
                    <td>{{ $item["cuil_titular"]}}</td>
                    <td>{{ $item["tipo_parentesco"]}}</td>
                    <td>{{ $item["numero_documento"]}}</td>
                    <td>{{ $item["apellido_nombre"]}}</td>
                    <td>{{ $item["filial"]}}</td>
                    <td>{{ $item["grupo"]}}</td>
                    <td>{{ $item["tipo_beneficiario"]}}</td>
                    <td>{{ $item["tipo_incapacidad_code"]}}</td>
                    <td style="white-space: nowrap;">{{ $fecha_alta_sistema ? $fecha_alta_sistema->format('d/m/Y') : '' }}</td>
                    <td style="white-space: nowrap;">{{ $fecha_baja_sistema && !$item['activo'] ? $fecha_baja_sistema->format('d/m/Y') : '' }}</td>
                    <td>
                        <a 
                            class="float-right btn btn-danger mr-2"
                            href="{{ route('afiliado.generate-pdf', ['afiliado_id' => $item['id_titular']]) }}"
                            target="_blank">
                            PDF
                        </a>
                    </td>
                    <td>
                        <a href="{{route('afiliado.show', ['afiliado_id' => $item['id']])}}" class='btn btn-primary'>
                            Ver
                        </a>
                    </td>
                </tr>
            @endforeach
            @if (!count($viewData['items']))
                <tr>
                    <td colspan="12" class="text-center">
                        No se reportan datos para: <b>{{ $viewData['search'] }}</b>
                    </td>
                </tr>

            @endif
        </tbody>
    </table>
</x-app-layout>