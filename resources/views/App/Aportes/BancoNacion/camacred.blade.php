<x-app-layout>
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
        <h2>
            Aportes - Banco Nacion - Camacred
        </h2>
    </x-slot>
    <form method="POST" action="{{ route('aportes.banco-nacion.camacred-export') }}">
        @csrf
        <div class="shadow p-3 my-3 bg-white rounded">
            <div class="row no-gutters">
                <div class="col-12">
                    <button class="btn btn-success float-right" type="button" onclick="newRowTable()">Agregar +</button>
                </div>
                <div class="col-12 mt-2">
                    <table class="table">
                        <thead class="thead-dark">
                            <tr>
                                <th>CBU_CREDITO</th>
                                <th>ALIAS_CBU_CREDITO</th>
                                <th>ID_TIPO_CLAVE</th>
                                <th>CUIT_CUIL_CDI</th>
                                <th>TIPO_CUENTA</th>
                                <th>REFERENCIA</th>
                                <th>EMAIL</th>
                                <th>TITULARES</th>
                            </tr>
                        </thead>
                        <tbody id="bodyTable">
                        </tbody>
                    </table>
                </div>
                <div class="col-12">
                    <button class="btn btn-success float-right" type="submit">Aceptar</button>
                    <div style="clear: both;"></div>
                </div>
            </div>
        </div>
    </form>
    <script type="text/javascript">
        let rowsBodyTable = 0;

        function newRowTable() {
            let element = `
          <tr id="rowBodyTable` + rowsBodyTable + `">
            <td class="p-0"><input class="form-control" type="number" maxlength="22" name="CBU_CREDITO[]" /></td>
            <td class="p-0"><input class="form-control" type="text" maxlength="22" name="ALIAS_CBU_CREDITO[]" /></td>
            <td class="p-0"><input class="form-control" type="number" maxlength="1" name="ID_TIPO_CLAVE[]" /></td>
            <td class="p-0"><input class="form-control" type="number" maxlength="11" name="CUIT_CUIL_CDI[]" /></td>
            <td class="p-0"><input class="form-control" type="number" maxlength="2" name="TIPO_CUENTA[]" /></td>
            <td class="p-0"><input class="form-control" type="text" maxlength="30" name="REFERENCIA[]" /></td>
            <td class="p-0"><input class="form-control" type="text" maxlength="50" name="EMAIL[]" /></td>
            <td class="p-0"><input class="form-control" type="text" maxlength="1" name="TITULARES[]" /></td>
            
            <td class="p-0"><button class="btn btn-danger" type="button" onclick="$('#rowBodyTable` + rowsBodyTable + `').remove();">-</button></td>
          </tr>
        `;
            rowsBodyTable += 1;
            $('#bodyTable').append(element);
        };
    </script>
</x-app-layout>
