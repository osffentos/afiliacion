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
        <h2>
            Banco Nacion - Cuentas Creditos
        </h2>
    </x-slot>
    <div>
        <div class="shadow p-3 my-3 bg-white rounded">
            <a class="btn btn-success float-right my-2 " href="{{ route('aportes.banco-nacion.camatran-v5-panel') }}">Transferencias Masivas</a>
            <div style="clear: both;"></div>
        </div>
        <table class="table">
            <thead class="thead-dark">
                <th style="cursor: pointer;" onclick="orderBy('cbu')">
                    <div>
                        CBU
                        <span id="cbuSortUp" class="d-none float-right">
                            <img width="20" src="{{ asset('storage/images/up-arrow.png') }}" />
                        </span>
                        <span id="cbuSortDown" class="d-none float-right">
                            <img width="20" src="{{ asset('storage/images/down-arrow.png') }}" />
                        </span>                        
                    </div>
                </th>
                <th style="cursor: pointer;" onclick="orderBy('banco')" >
                    <div>
                        BANCO
                        <span id="bancoSortUp" class="d-none float-right">
                            <img width="20" src="{{ asset('storage/images/up-arrow.png') }}" />
                        </span>
                        <span id="bancoSortDown" class="d-none float-right">
                            <img width="20" src="{{ asset('storage/images/down-arrow.png') }}" />
                        </span>
                    </div>
                </th>
                <th style="cursor: pointer;" onclick="orderBy('apellido_nombre')" >
                    <div>
                        APELLIDO NOMBRE
                        <span id="apellido_nombreSortUp" class="d-none float-right">
                            <img width="20" src="{{ asset('storage/images/up-arrow.png') }}" />
                        </span>
                        <span id="apellido_nombreSortDown" class="d-none float-right">
                            <img width="20" src="{{ asset('storage/images/down-arrow.png') }}" />
                        </span>
                    </div>
                </th>
                <th style="cursor: pointer;" onclick="orderBy('mail')" >
                    <div>
                        MAIL
                        <span id="mailSortUp" class="d-none float-right">
                            <img width="20" src="{{ asset('storage/images/up-arrow.png') }}" />
                        </span>
                        <span id="mailSortDown" class="d-none float-right">
                            <img width="20" src="{{ asset('storage/images/down-arrow.png') }}" />
                        </span>
                    </div>
                </th>
                <th style="cursor: pointer;" onclick="orderBy('updated_at')" class="text-center">
                    <div>
                        ACTUALIZACION
                        <span id="updated_atSortUp" class="d-none float-right">
                            <img width="20" src="{{ asset('storage/images/up-arrow.png') }}" />
                        </span>
                        <span id="updated_atSortDown" class="d-none float-right">
                            <img width="20" src="{{ asset('storage/images/down-arrow.png') }}" />
                        </span>
                    </div>
                </th>
                <th></th>
                <th></th>
            </thead>
            <tbody id="tableBodyContactos">
                
            </tbody>
        </table>
    </div>
    <script type="text/javascript">
    let items = @json($viewData['contactos']);
    let sort = true;
    let key = 'apellido_nombre';
    console.log(items[0]);

    function orderBy(column) {

        if (key == column) {
            sort = !sort;            
        } else {
            $('#cbuSortUp').addClass('d-none');
            $('#apellido_nombreSortUp').addClass('d-none');
            $('#bancoSortUp').addClass('d-none');
            $('#mailSortUp').addClass('d-none');
            $('#updated_atSortUp').addClass('d-none');

            $('#cbuSortDown').addClass('d-none');
            $('#apellido_nombreSortDown').addClass('d-none');
            $('#bancoSortDown').addClass('d-none');
            $('#mailSortDown').addClass('d-none');
            $('#updated_atSortDown').addClass('d-none');
            sort = true;
        }
        key = column;

        if (sort) {
            $('#'+column+'SortUp').removeClass('d-none');
            $('#'+column+'SortDown').addClass('d-none');
        } else {
            $('#'+column+'SortDown').removeClass('d-none');
            $('#'+column+'SortUp').addClass('d-none');
        }

        items.sort((a,b) => {
            const name1 = a[column] ? a[column].toLowerCase() : '', name2 = b[column] ? b[column].toLowerCase() : '';
            if (sort) {
                return name1 === name2 ? 0 : name1 < name2 ? -1 : 1;
            } else {
                return name1 === name2 ? 0 : name1 > name2 ? -1 : 1;
            }
            
        });
        
        fillTable();
    }

    function fillTable() {
        let table = $('#tableBodyContactos');
        let tr = null;
        table.empty();

        tr = `
            <tr>
                <td><input form="formAddContato" class="form-control" name="cbu" required/></td>
                <td><input form="formAddContato" class="form-control" name="banco" required/></td>
                <td><input form="formAddContato" class="form-control" name="apellido_nombre" required/></td>
                <td><input form="formAddContato" class="form-control" name="mail" /></td>
                <td></td>
                <td class="text-center"><button form="formAddContato" type="submit" class="btn btn-success">Agregar</td>
                <td hidden>
                    <form id="formAddContato" method="POST" action="{{route('aportes.banco-nacion.contactos-update-insert')}}">
                        @csrf
                    </form>
                </td>
            </tr>
        `;
        table.append(tr);

        let routeDelete = "{{route('aportes.banco-nacion.delete-contact', ['id' => 'id_p'])}}";
        let routeUpdate = "{{route('aportes.banco-nacion.contactos-update-insert')}}";
        
        items.forEach(item => {
            let itemRouteDelete = routeDelete.replace('id_p',item['id']);
            let tr =
            `<tr>`+
                `<td><input form="formContactos`+item['id']+`" class="form-control" name="cbu" value="`+item['cbu']+`" required/></td>`+
                `<td><input form="formContactos`+item['id']+`" class="form-control" name="banco" value="`+item['banco']+`" required/></td>`+
                `<td><input form="formContactos`+item['id']+`" class="form-control" name="apellido_nombre" value="`+item['apellido_nombre']+`" required/></td>`+
                `<td><input form="formContactos`+item['id']+`" class="form-control" name="mail" value="`+(item['mail'] && item['mail'] != 'null' ? item['mail'] : '')+`"/></td>`+
                `<td class="text-center">`+(item['updated_at'] ? item['updated_at'].substring(0,10) : '')+`</td>`+
                `<td class="text-center">`+
                    `<button form="formContactos`+item['id']+`" type="submit" class="btn btn-success">Actualizar</button>`+
                `</td>`+
                `<td><a class="btn btn-danger" href="`+itemRouteDelete+`">Borrar</a></td>`+
                `<td hidden>
                    <form id="formContactos`+item['id']+`" method="POST" action="`+routeUpdate+`">
                        @csrf
                        <input hidden name="id" value="`+item['id']+`" />
                    </form>
                </td>`+
            `</tr>`;

            table.append(tr);
        });        
    }

    fillTable();

    </script>
</x-app-layout>
