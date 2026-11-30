<x-app-layout>
    <?php
    //dd($viewData['']);
    ?>
    <style>
        td {
            padding: 0 !important;
            white-space: nowrap;
        }
    </style>
    <x-slot name="header">
        <h2>
            Listado Emisores de Factura
        </h2>
    </x-slot>

    <div class="table-responsive mt-2 p-3 bg-white">
        <table class="table" id="tableListadoInstituciones">
            <thead class="thead-dark">
                <th>CUIT</th>
                <th>Razon Social</th>
                <!--
                <th class="d-none">Provincia</th>
                <th class="d-none">Localidad</th>
                <th class="d-none">Nombre de Contacto</th>
                -->
                <th>CBU / Alias</th>
                <th>Telefono / Whatsapp</th>
                <th>Email</th>
                <th>Fecha Creacion</th>
                <th></th>
            </thead>
            <tbody>
                @foreach ($viewData['instituciones'] as $item)
                    <tr class="{{ !$item['cbu'] && !$item['alias'] ? 'bg-warning' : '' }}"
                        title="{{ !$item['cbu'] && !$item['alias'] ? 'Faltan informacion de pago' : '' }}">
                        <form method="POST" action="{{ route('institucion.store-update') }}">
                            <td>
                                {{ $item['cuit'] }}
                            </td>
                            <td class="pl-2">
                                {{ $item['razon_social'] }}
                            </td>
                            <!--
                            <td class="d-none">
                                {{ $item['provincia'] }}
                            </td>
                            <td class="d-none">
                                {{ $item['localidad'] }}
                            </td>
                            <td class="d-none">
                                {{ $item['contacto_nombre'] }}
                            </td>
                            -->
                            <td>
                                {{ $item['cbu'] ? $item['cbu'] . ' ' : '' }}
                                {{ $item['cbu'] && $item['alias'] ? '/' : '' }}
                                {{ $item['alias'] ? $item['alias'] : '' }}
                            </td>
                            <td>
                                {{ $item['whatsapp'] }}
                            </td>
                            <td>
                                {{ $item['email'] }}
                            </td>
                            <td>
                                {{ $item['created_at'] }}
                            </td>
                            <td class="text-center p-2">
                                <a class="btn btn-success"
                                    href="{{ route('hospital.create-institucion', ['editarInstitucion' => $item['id']]) }}">Editar
                                    / Detalle</a>
                            </td>
                        </form>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        $(document).ready(function() {
            const table = $('#tableListadoInstituciones').DataTable({
                columnDefs: [{
                    targets: '_all',
                    className: 'text-start'
                }],
                dom: 'Bfrtip',
                buttons: [{
                        text: 'Mostrar sin CBU/Alias',
                        action: function(e, dt, node, config) {
                            dt.rows().every(function() {
                                const row = this.node();
                                if (!$(row).hasClass('bg-warning')) {
                                    $(row).hide();
                                } else {
                                    $(row).show();
                                }
                            });
                        }
                    },
                    {
                        text: 'Mostrar todos',
                        action: function(e, dt, node, config) {
                            dt.rows().every(function() {
                                $(this.node()).show();
                            });
                        }
                    },
                    {
                        extend: 'excelHtml5',
                        title: 'Instituciones sin CBU o Alias',
                        exportOptions: {
                            columns: ':not(:last-child)',
                            rows: function(idx, data, node) {
                                return $(node).is(':visible');
                            }
                        }
                    }
                ]
            });
        });
    </script>
</x-app-layout>
