<x-app-layout>

    <style>
        th,
        td {
            white-space: nowrap;
        }

        .scis-repetido {
            background-color: #fff3cd !important;
        }

        .scis-no-existe {
            background-color: #fce4e4 !important;
        }

        .scis-tiene-baja {
            background-color: #e3f2fd !important;
        }
    </style>

    <div class="">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <x-slot name="header">
                <h2>
                    Panel SCIS - Archivo
                </h2>
            </x-slot>
        </div>


        <div class="card">
            <div class="card-body">
                <div class="text-right">
                    <a href="{{ route('scis.descargar-archivo-scis', ['id' => $scisSemanal->id]) }}"
                        class="btn btn-primary btn-sm mb-3">
                        <i class="fas fa-download"></i> Descargar archivo original
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Nº SCIS</th>
                                <th>CUIL</th>
                                <th>Parentesco</th>
                                <th>Tipo Parentesco</th>
                                <th>DNI</th>
                                <th>N° Socio</th>
                                <th>Apellido y Nombre</th>
                                <th>Fecha Nacimiento</th>
                                <th>Incapacidad</th>
                                <th>Localidad</th>
                                <th>Provincia</th>
                                <th>Filial</th>
                                <th>Grupo</th>
                                <th>Fecha Alta</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($afiliados as $afiliado)
                                <?php
                                $rowClasses = [];
                                $rowTitles = [];
                                
                                if ($afiliado->repetido) {
                                    $rowClasses[] = 'scis-repetido';
                                    $rowTitles[] = 'DNI repetido en base de datos OSFFENTOS';
                                }
                                
                                if (!$afiliado->existe_afiliado) {
                                    $rowClasses[] = 'scis-no-existe';
                                    $rowTitles[] = 'No existe en base de datos OSFFENTOS';
                                }
                                
                                if ($afiliado->tiene_baja) {
                                    $rowClasses[] = 'scis-tiene-baja';
                                    $rowTitles[] = 'Afiliado con baja';
                                }
                                
                                $rowClass = implode(' ', $rowClasses);
                                $rowTitle = implode(' | ', $rowTitles);
                                ?>
                                <tr class="{{ $rowClass }}" title="{{ $rowTitle }}">
                                    <td>{{ $afiliado->afiliado_id }}</td>
                                    <td>{{ $afiliado->cuil }}</td>
                                    <td>{{ $afiliado->parentesco_codigo }}</td>
                                    <td>{{ $afiliado->tipo_parentesco_descripcion }}</td>
                                    <td>
                                        <a class="{{ $afiliado->repetido ? 'text-white' : '' }}"
                                            href="{{ url('search-afiliado-result?search=' . $afiliado->numero_documento) }}"
                                            target="blank">
                                            {{ $afiliado->numero_documento }}
                                        </a>
                                    </td>
                                    <td>{{ $afiliado->numero_socio }}</td>
                                    <td>{{ $afiliado->apellido_nombre_afiliado }}</td>
                                    <td>{{ $afiliado->fecha_nacimiento ? \Carbon\Carbon::parse($afiliado->fecha_nacimiento)->format('d/m/Y') : '' }}
                                    </td>
                                    <td>{{ $afiliado->incapacidad }}</td>
                                    <td>{{ $afiliado->localidad }}</td>
                                    <td>{{ $afiliado->provincia }}</td>
                                    <td>{{ $afiliado->filial }}</td>
                                    <td>{{ $afiliado->grupo }}</td>
                                    <td>{{ $afiliado->fecha_alta ? \Carbon\Carbon::parse($afiliado->fecha_alta)->format('d/m/Y') : '' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center">
                                        No hay afiliados para esta importación.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
