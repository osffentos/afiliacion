<x-app-layout>
    <?php
    //dd($viewData['contactos']);
    ?>
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
    <x-slot name="header">
        <h2>
            Banco Nacion - Panel Trasnferencias Masivas
        </h2>
    </x-slot>
    <div class="shadow p-3 my-3 bg-white rounded">

        <div class="d-flex">
            <div style="width: fit-content">
                <div class="d-flex">
                    <div class="mx-2" style="width: fit-content">
                        <table id="tableTrasnferencias" class="table border" style="white-space: nowrap;">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($viewData['tm'] as $key => $tm)
                                    <tr class="{{isset($viewData['tmItems'][0]) && $tm->formatted_deleted_at == $viewData['tmItems'][0]['deleted_at']->format('Y-m-d H:i') ? 'bg-success text-white' : ''}}"
                                        style="cursor: pointer;"
                                        data-href="{{ route('aportes.banco-nacion.panel', ['date' => $tm->formatted_deleted_at, 'type' => 1]) }}">
                                        <td>{{ $tm['formatted_deleted_at'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div>
                @if (count($viewData['tmItems']))
                    <table class="table" style="font-size: small;">
                        <thead class="thead-dark">
                            <tr>
                                <th>CBU_DEBITO</th>
                                <th>CBU_CREDITO</th>
                                <th>ALIAS_CBU_DEBITO</th>
                                <th>ALIAS_CBU_CREDITO</th>
                                <th style="min-width: 200px;">IMPORTE</th>
                                <th>CONCEPTO</th>
                                <th>MOTIVO</th>
                                <th>REFERENCIA</th>
                                <th style="width: 150px; display: table-cell;">EMAIL</th>
                                <th style="min-width: 200px;">TITULARES</th>
                            </tr>
                        </thead>
                        <tbody id="bodyTable">
                            <?php $importeTotal = 0; ?>
                            @foreach ($viewData['tmItems'] as $key => $item)
                                <tr>
                                    <td class="p-0">
                                        <input readonly class="form-control" value="{{ $item['CBU_DEBITO'] }}" />
                                    </td>
                                    <td class="p-0">
                                        <input readonly class="form-control" value="{{ $item['CBU_CREDITO'] }}" />
                                    </td>
                                    <td class="p-0">
                                        <input readonly class="form-control" value="{{ $item['ALIAS_CBU_DEBITO'] }}" />
                                    </td>
                                    <td class="p-0">
                                        <input reaodnly class="form-control" value="{{ $item['ALIAS_CBU_CREDITO'] }}" />
                                    </td>
                                    <?php
                                    $importe = substr($item['IMPORTE'], 0, strlen($item['IMPORTE']) - 2) . '.' . substr($item['IMPORTE'], strlen($item['IMPORTE']) - 2, strlen($item['IMPORTE']));
                                    $importe = (float) $importe;
                                    $importeTotal += $importe;
                                    ?>
                                    <td class="p-0">
                                        <input readonly class="form-control importe" step=".01"
                                            value="{{ $importe }}" />
                                    </td>
                                    <td class="p-0">
                                        <input readonly class="form-control"value="{{ $item['CONCEPTO'] }}" />
                                    </td>
                                    <td class="p-0">
                                        <input readonly class="form-control" value="{{ $item['MOTIVO'] }}" />
                                    </td>
                                    <td class="p-0">
                                        <input readonly class="form-control" value="{{ $item['REFERENCIA'] }}" />
                                    </td>
                                    <td class="p-0" style="width: 150px; display: table-cell;"
                                        title="{{ $item['EMAIL'] }}">
                                        <input readonly class="form-control" value="{{ $item['EMAIL'] }}" />
                                    </td>
                                    <td class="p-0">
                                        <input readonly class="form-control d-none" value="{{ $item['TITULARES'] }}" />
                                    </td>
                                </tr>
                            @endforeach
                            <tr id="tableImporteTotal">
                                <td colspan="9"></td>
                                <td>
                                    <label><b>Importe Total:</b></label>
                                    <div class="text-right">
                                        <input readonly class="form-control" value="{{ $importeTotal }}"
                                            style="min-width: 200px;" step=".01" />
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Selecciona todas las filas
            const rows = document.querySelectorAll('#tableTrasnferencias tr[data-href]');
            

            rows.forEach(row => {
                row.addEventListener('click', function() {
                    console.log(this.getAttribute('data-href'));
                    // Redirige a la URL especificada en el atributo data-href
                    window.location.href = this.getAttribute('data-href');
                });
            });
        });
    </script>

</x-app-layout>
