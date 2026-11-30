<x-app-layout>

    <div class="">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <x-slot name="header">
                <h2>
                    Panel SCIS - Divergencias
                </h2>
            </x-slot>

        </div>

        <div class="card mb-3">

            <div class="card-body p-0">

                <div class="p-3">

                    <span class="badge badge-secondary">
                        {{ $divergencias->count() }}
                    </span>

                </div>

                @if ($divergencias->isEmpty())

                    <div class="alert alert-success m-3">
                        No se encontraron divergencias.
                    </div>

                @else

                    <table class="table table-bordered table-sm mb-0">

                        <thead class="thead-light">

                            <tr>
                                <th width="150">
                                    Origen
                                </th>

                                <th>
                                    DNI
                                </th>

                                <th>
                                    Apellido y nombre
                                </th>

                                <th>
                                    Código parentesco
                                </th>

                                <th>
                                    Código incapacidad
                                </th>

                                <th>Baja</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($divergencias as $divergencia)

                                @php

                                    $afiliado = $divergencia['afiliado'];
                                    $scis = $divergencia['scis'];

                                    /*
                                     * Divergencia nombre
                                     */
                                    $nombreDiferente =
                                        trim((string) $afiliado->apellido_nombre) !==
                                        trim((string) $scis->apellido_nombre_afiliado);

                                    /*
                                     * Divergencia parentesco
                                     */
                                    $parentescoDiferente =
                                        trim((string) $afiliado->tipo_parentesco_code) !==
                                        trim((string) $scis->parentesco_codigo);

                                    /*
                                     * Divergencia incapacidad
                                     */
                                    $incapacidadDiferente =
                                        trim((string) $afiliado->tipo_incapacidad_code) !==
                                        trim((string) $scis->incapacidad);

                                @endphp


                                {{-- AFILIADO --}}

                                <tr>

                                    <td>
                                        <strong>
                                            OSFFENTOS
                                        </strong>
                                    </td>

                                    <td>
                                        <a href="{{ url('search-afiliado-result?search=' . $afiliado->cuil) }}" target="blank">
                                            {{ substr($afiliado->cuil, 2, 8) }}
                                        </a>
                                    </td>

                                    <td class="{{ $nombreDiferente ? 'table-warning font-weight-bold' : '' }}">
                                        {{ $afiliado->apellido_nombre }}
                                    </td>

                                    <td class="{{ $parentescoDiferente ? 'table-warning font-weight-bold' : '' }}">
                                        {{ $afiliado->tipo_parentesco_code }}
                                    </td>

                                    <td class="{{ $incapacidadDiferente ? 'table-warning font-weight-bold' : '' }}">
                                        {{ $afiliado->tipo_incapacidad_code }}
                                    </td>

                                    <td>
                                        {{ $afiliado->fecha_baja ? \Carbon\Carbon::parse($afiliado->fecha_baja)->format('d/m/Y') : '' }}
                                    </td>

                                </tr>


                                {{-- SCIS --}}

                                <tr>

                                    <td>
                                        <strong>
                                            SCIS
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $scis->numero_documento }}
                                    </td>

                                    <td class="{{ $nombreDiferente ? 'table-warning font-weight-bold' : '' }}">
                                        {{ $scis->apellido_nombre_afiliado }}
                                    </td>

                                    <td class="{{ $parentescoDiferente ? 'table-warning font-weight-bold' : '' }}">
                                        {{ $scis->parentesco_codigo }}
                                    </td>

                                    <td class="{{ $incapacidadDiferente ? 'table-warning font-weight-bold' : '' }}">
                                        {{ $scis->incapacidad }}
                                    </td>

                                    <td></td>

                                </tr>


                                {{-- DIVISOR --}}

                                <tr>
                                    <td colspan="6" class="bg-success p-1"></td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>