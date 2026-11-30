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
            Banco Nacion - Panel Trasnferencias Masivas 2
        </h2>
    </x-slot>
    <div class="shadow p-3 my-3 bg-white rounded">

        <div class="d-flex">
            <div style="width: fit-content">
                <div class="d-flex">
                    <div class="mx-2" style="width: fit-content">
                        <h5 class="text-center">Transferencias Masivas 2</h5>
                        <table id="tableTrasnferencias" class="table border" style="white-space: nowrap;">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($viewData['tm2'] as $tm)
                                    <tr class="{{isset($viewData['tm2Items'][0]) && $tm->formatted_deleted_at == $viewData['tm2Items'][0]['deleted_at']->format('Y-m-d H:i') ? 'bg-success text-white' : ''}}"
                                        style="cursor: pointer;"
                                        data-href="{{ route('aportes.banco-nacion.panel', ['date' => $tm->formatted_deleted_at, 'type' => 2]) }}">
                                        <td>{{ $tm['formatted_deleted_at'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <div>
                @if (count($viewData['tm2Items']))
                    <table class="table" style="font-size: small;">
                        <thead class="thead-dark">
                            <tr>
                                <th>CBU_CREDITO</th>
                                <th>IMPORTE</th>
                                <th>CONCEPTO</th>
                                <th>REFERENCIA</th>
                                <th>EMAIL</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $importeTotal = 0; ?>
                            @foreach ($viewData['tm2Items'] as $key => $item)
                                <tr>
                                    <td class="p-0">
                                        <input readonly class="form-control" value="{{ $item['CBU_CREDITO'] }}" />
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
                                        <input readonly class="form-control" value="{{ $item['CONCEPTO'] }}" />
                                    </td>
                                    <td class="p-0">
                                        <input readonly class="form-control" value="{{ $item['REFERENCIA'] }}" />
                                    </td>
                                    <td class="p-0">
                                        <input readonly class="form-control" value="{{ $item['EMAIL'] }}" />
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="4"></td>
                                <td>
                                    <label><b>Importe Total:</b></label>
                                    <div class="text-right">
                                        <input readonly class="form-control" style="min-width: 200px;" step=".01"
                                            value="{{ $importeTotal }}" />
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
