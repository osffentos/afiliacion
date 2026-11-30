<x-app-layout>
    <?php
    //dd($viewData['contactos']);
    ?>
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            /* display: none; <- Crashes Chrome on hover */
            -webkit-appearance: none;
            margin: 0;
            /* <-- Apparently some margin are still there even though it's hidden */
        }

        input[type=number] {
            -moz-appearance: textfield;
            /* Firefox */
        }
    </style>
    <x-slot name="header">
        <h2 class="bg-success text-white p-2" style="width: fit-content;">
            Banco Nacion - Transferencias Masivas 2
        </h2>
    </x-slot>
    <form id="formBancoNacionTransferencias" method="POST" action="">
        @csrf
        <div class="shadow p-3 my-3 bg-white rounded">
            <div class="row no-gutters">
                <div class="col-12 col-md-6">
                    <div class="input-group mb-3">
                        <input id="answer" class="form-control" list="answers"
                            onchange="newRowTable(this); this.value = ''" placeholder="Buscar...">
                        <datalist id="answers">
                            @foreach ($viewData['contactos'] as $item)
                                <option
                                    data-value="{ cbu: '{{ $item['cbu'] }}', mail: '{{ $item['mail'] }}', apellido_nombre: '{{ $item['apellido_nombre'] }}' }"
                                    value="{{ $item['apellido_nombre'] }}"></option>
                            @endforeach
                        </datalist>
                        {{--
                        <div class="input-group-append">
                            <button class="btn btn-success" type="button" onclick="newRowTable()">Agregar +</button>
                        </div>
                        --}}
                    </div>
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#answer').removeAttr('list');
                            $('#answer').on('keydown', function() {
                                setTimeout(() => {
                                    const input = $(this)
                                    console.log(input.val());
                                    if (input.val().length > 0) {
                                        if (!input.attr('list')) {
                                            input.attr('list', 'answers');
                                        }
                                        //$('#answer').attr('list');
                                    } else {
                                        input.removeAttr('list');
                                    }
                                }, 100);
                            })
                        });
                    </script>
                </div>
                <div class="col-12 col-md-6">
                    <a class="btn btn-success float-right"
                        href="{{ route('aportes.banco-nacion.contactos-panel') }}">Cuentas Creditos</a>
                </div>
                <div class="col-12 mt-2">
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
                        <tbody id="bodyTable">
                        </tbody>
                        <tbody>
                            @foreach ($viewData['transferencias'] as $key => $item)
                                <tr id="rowBodyTable{{ $key }}">
                                    <td class="p-0"><input class="form-control" type="number" maxlength="22"
                                            name="CBU_CREDITO[]" readonly value="{{ $item['CBU_CREDITO'] }}" /></td>
                                    <?php
                                    $importe = substr($item['IMPORTE'], 0, strlen($item['IMPORTE']) - 2) . '.' . substr($item['IMPORTE'], strlen($item['IMPORTE']) - 2, strlen($item['IMPORTE']));
                                    $importe = (float) $importe;
                                    
                                    ?>
                                    <td class="p-0"><input class="form-control importe" type="number" maxlength="12"
                                            name="IMPORTE[]" step=".01" onkeyup="updateImporte()"
                                            value="{{ $importe }}" /></td>
                                    <td class="p-0"><input class="form-control" type="text" maxlength="3"
                                            name="CONCEPTO[]" value="{{ $item['CONCEPTO'] }}" /></td>
                                    <td class="p-0"><input class="form-control" type="text" maxlength="12"
                                            name="REFERENCIA[]"
                                            value="{{ $item['REFERENCIA'] }}" /></td>
                                    <td class="p-0"><input class="form-control" type="text" maxlength="50"
                                            name="EMAIL[]" readonly value="{{ $item['EMAIL'] }}" /></td>
                                    <td class="p-0">
                                        <button class="btn btn-danger" type="button"
                                            onclick="$('#rowBodyTable{{ $key }}').remove(); updateImporte();">-</button>
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="4"></td>
                                <td>
                                    <label><b>Importe Total:</b></label>
                                    <div class="text-right">
                                        <input id="importeTotal" class="form-control" value="0" type="number"
                                            style="min-width: 200px;" step=".01" readonly />
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <button class="btn btn-success ml-2" type="button"
                        onClick="bancoNacionGuardar()">Guardar</button>
                    <button class="btn btn-success ml-2" type="button"
                        onClick="bancoNacionExportar()">Exportar</button>
                    <button class="btn btn-danger ml-2" type="button" onClick="bancoNacionDelete()">
                        Nuevo Bloque
                    </button>
                    <div style="clear: both;"></div>
                    <script type="text/javascript">
                        let urlBancoNacionGuardar = "{{ route('aportes.banco-nacion.transferencia-masiva-2-export-save', ['action' => 'guardar']) }}";
                        let urlBancoNacionExportar =
                            "{{ route('aportes.banco-nacion.transferencia-masiva-2-export-save', ['action' => 'exportar']) }}";
                        let urlBancoNacionDelete = "{{ route('aportes.banco-nacion.transferencia-masiva-2-delete') }}";

                        function bancoNacionGuardar() {
                            $('#formBancoNacionTransferencias').attr('action', urlBancoNacionGuardar);
                            $('#formBancoNacionTransferencias').submit();
                        }

                        function bancoNacionExportar() {
                            $('#formBancoNacionTransferencias').attr('action', urlBancoNacionExportar);
                            $('#formBancoNacionTransferencias').submit();
                        }

                        function bancoNacionDelete() {
                            $('#formBancoNacionTransferencias').attr('action', urlBancoNacionDelete);
                            $('#formBancoNacionTransferencias').submit();
                        }
                    </script>
                </div>
            </div>
        </div>
    </form>
    <script type="text/javascript">
        let rowsBodyTable = {{ count($viewData['transferencias']) }};

        const cbu_debito = "{{ '0110599520000055004327' }}";

        function newRowTable(value) {
            var shownVal = document.getElementById("answer").value;
            var value2send = document.querySelector("#answers option[value='" + shownVal + "']").dataset.value;
            eval('var data=' + value2send);
            data.apellido_nombre = data.apellido_nombre.replace(/Ñ/g, 'N')
            data.apellido_nombre = data.apellido_nombre.substring(0, 12)
            let element = `
            <tr id="rowBodyTable` + rowsBodyTable +
                `">
                <td class="p-0"><input class="form-control" type="number" maxlength="22" name="CBU_CREDITO[]" readonly value="` +
                data.cbu +
                `"/></td>
                <td class="p-0"><input class="form-control importe" type="number" maxlength="12" name="IMPORTE[]" step=".01" onkeyup="updateImporte()"/></td>
                <td class="p-0"><input class="form-control" type="text" maxlength="3" name="CONCEPTO[]"/></td>
                <td class="p-0"><input class="form-control" type="text" maxlength="12" style="width: 100%;" name="REFERENCIA[]" value=""/></td>
                <td class="p-0"><input class="form-control" type="text" maxlength="50" name="EMAIL[]" readonly value="` +
                (data.mail &&
                    data.mail != 'null' ? data.mail : '') + `"/></td>
                
                <td class="p-0">
                    <button class="btn btn-danger" type="button" onclick="$('#rowBodyTable` + rowsBodyTable + `').remove(); updateImporte();">-</button>
                </td>
            </tr>
            `;
            rowsBodyTable += 1;
            $('#bodyTable').append(element);
        };

        function updateImporte(value) {
            let importeTotal = 0;
            $('.importe').each(function() {
                importeTotal += parseFloat(this.value);
            })

            $('#importeTotal').val(importeTotal.toFixed(2));
        }
        updateImporte();
    </script>
</x-app-layout>
