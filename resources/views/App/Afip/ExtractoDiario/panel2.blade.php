<x-app-layout>
    <?php
    session(['referer' => url()->full()]);
    $view_id = 'afip_extracto_diario_panel';
    //dd($viewData['itemsResult'][0]);
    ?>
    <style>
        #table_{{ $view_id }} td,
        #table_{{ $view_id }} th,
        #table_{{ $view_id }} tr {
            min-width: 100%;
            white-space: nowrap;
        }

        #table_{{ $view_id }} table {
            height: 100%;
        }
    </style>
    <x-slot name="header">
        <h2>
            AFIP - Extracto Diario | Acreditacion Banco - Panel
        </h2>
    </x-slot>

    {{-- Filtros --}}
    <div>
        <div class="shadow p-3 my-3 bg-white rounded">
            <h4 class="text-center"><b><u>FILTROS</u></b></h4>
            <div class="text-center">
                @if ($viewData['itemsResult'])
                    @if (count($viewData['itemsResult']) == 0)
                        <script type="text/javascript">
                            alert('SIN REGISTROS');
                        </script>
                    @else
                        {{ count($viewData['itemsResult']) }} Items
                    @endif
                @endif
            </div>
            <form id="f_{{ $view_id }}" action="{{ route('afip.extracto-diario.panel-2') }}" method="GET">

                <div class="row mx-4 justify-content-center">
                    <div class="border p-1 text-center col">
                        <div class="d-flex justify-content-center">
                            <div class="text-center">
                                <div>
                                    <label title="FECPROC" style="width: max-content;"><b>FECHA TRANS.
                                            (desde)</b></label>
                                    <input id="fechaDesde" type="date" name="fecha_desde" class="form-control mx-1"
                                        style="max-width: max-content;"
                                        value="{{ isset($viewData['filtros']['fecha_desde']) ? $viewData['filtros']['fecha_desde'] : '' }}" 
                                        onchange="onChangeFecha()"/>
                                </div>
                            </div>
                            <div class="text-center" style="min-width: fit-content;">
                                <div>
                                    <label title="FECPROC"><b>FECHA TRANS. (hasta)</b></label>
                                    <input id="fechaHasta" type="date" name="fecha_hasta" class="form-control mx-1"
                                        style="max-width: max-content;"
                                        value="{{ isset($viewData['filtros']['fecha_hasta']) ? $viewData['filtros']['fecha_hasta'] : '' }}" 
                                        onchange="onChangeFecha()"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <a id="routePanelDetallado" class="btn btn-success float-left mt-2 ml-2" href="{{ route('afip.extracto-diario.panel') }}">Panel
                    Detallado</a>
                <script>
                    let routePanelDetallado = "{{ route('afip.extracto-diario.panel') }}";

                    function onChangeFecha() {
                        newRoutePanelDetallado = routePanelDetallado + '?';
                        if ($('#fechaDesde').val()) {
                            newRoutePanelDetallado += 'fecha_desde=' + $('#fechaDesde').val() + '&';
                        }
                        if ($('#fechaHasta').val()) {
                            newRoutePanelDetallado += 'fecha_hasta=' + $('#fechaHasta').val() + '&';
                        }
                        newRoutePanelDetallado += 'submit=filtrar';
                        $('#routePanelDetallado').prop('href', newRoutePanelDetallado);
                    }
                </script>
                <button class="btn btn-success float-right mt-2" type="submit" name="submit"
                    value="filtrar">FILTRAR</button>
                <button class="btn btn-success float-right mt-2 mx-2" type="submit" name="submit"
                    value="exportar">EXPORTAR</button>

                <script type="text/javascript">
                    // SET VALUE SUBMIT
                    $("#f_{{ $view_id }} button[type=submit]").click(function() {
                        $("button[type=submit]", $(this).parents("#f_{{ $view_id }}")).removeAttr("clicked");
                        $(this).attr("clicked", "true");
                    });

                    // SUBMIT
                    $('#f_{{ $view_id }}').submit(function(e) {

                        if ($("#f_{{ $view_id }} button[type=submit][clicked=true]").val() == 'exportar_debito_credito' &&
                            !$("#f_{{ $view_id }}").find('input[name="FECPROC"').val()) {
                            e.preventDefault();
                            alert('Debe elegir un periodo');
                        } else {
                            // TO NOT SEND EMPTY
                            $("form#f_{{ $view_id }} input").each(function(index, input) {
                                if ($(input).val() == "") {
                                    $(input).prop("disabled", true);
                                }
                            });
                            $("form#f_{{ $view_id }} select").each(function(index, input) {
                                if ($(input).val() == "") {
                                    $(input).prop("disabled", true);
                                }
                            });

                            // FILTRAR
                            if (($("#f_{{ $view_id }} button[type=submit][clicked=true]").val()).includes('filtrar')) {
                                $('#f_{{ $view_id }}').attr('target', '');
                            }
                        }


                    });
                </script>
                <div style="clear: both;"></div>
            </form>
        </div>
        {{-- TABLE --}}
        @if ($viewData['itemsResult'] && count($viewData['itemsResult']))
            <div class="table-responsive spacious-container px-3" data-fl-scrolls>
                <table class="table" id="table_{{ $view_id }}" style="border: 1px solid black;">
                    <thead class="thead-dark">
                        <tr>
                            <th>Fecha</th>
                            @foreach ($viewData['conceptos'] as $item)
                                <th>{{ $item['descripcion'] }}</th>
                            @endforeach
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="bodyTableExtracto">
                        <?php
                        $reversionesSIJP = 0;
                        $distribuciónNormalSIJP = 0;
                        $distribuciónPFPSIJP = 0;
                        $hospitales = 0;
                        $comisiones = 0;
                        $diarias = 0;
                        $neto = 0;
                        $acreditado = 0;
                        ?>
                        @foreach ($viewData['itemsResult'] as $fechaKey => $fecha)
                            <?php
                            $reversionesSIJP += $fecha['Reversiones SIJP'];
                            $distribuciónNormalSIJP += $fecha['Distribución normal SIJP'];
                            $distribuciónPFPSIJP += $fecha['Distribución P.F.P. SIJP'];
                            $hospitales += $fecha['Hospitales'];
                            $comisiones += $fecha['Comisiones diarias'];
                            $neto += $fecha['Neto'];
                            $acreditado += $fecha['Acreditado Banco'];
                            ?>
                            <form method="POST" action="{{ route('afip.extracto-diario.panel-2-banco') }}">
                                @csrf
                                <tr>
                                    <td><a target="blank_"
                                            href="{{ route('afip.extracto-diario.panel', ['fecha_desde' => $fechaKey, 'fecha_hasta' => $fechaKey, 'submit' => 'filtrar']) }}">
                                            {{ $fechaKey }}
                                        </a>
                                    </td>
                                    <input hidden name="fecha" class="form-control" value="{{ $fechaKey }}" />
                                    <td>{{ number_format($fecha['Reversiones SIJP']) }}</td>
                                    <td>{{ number_format($fecha['Distribución normal SIJP']) }}</td>
                                    <td>{{ number_format($fecha['Distribución P.F.P. SIJP']) }}</td>
                                    <td>{{ number_format($fecha['Hospitales']) }}</td>
                                    <td>{{ number_format($fecha['Comisiones diarias']) }}</td>
                                    <td>{{ number_format($fecha['Neto']) }}</td>
                                    <td><input class="form-control" name="acreditacionBanco"
                                            value="{{ $fecha['Acreditado Banco'] }}" type="number" step='0.01' />
                                    </td>
                                    <td><button class="btn btn-success">Actualizar</button></td>
                                </tr>
                            </form>
                        @endforeach
                        <script type="text/javascript">
                            $('#bodyTableExtracto').prepend(`
                            <tr class="bg-secondary text-white">
                                <td class="text-center"><b>Totales</b></td>
                                <td>{{ number_format($reversionesSIJP) }}</td>
                                <td>{{ number_format($distribuciónNormalSIJP) }}</td>
                                <td>{{ number_format($distribuciónPFPSIJP) }}</td>
                                <td>{{ number_format($hospitales) }}</td>
                                <td>{{ number_format($comisiones) }}</td>
                                <td>{{ number_format($neto) }}</td>
                                <td>{{ number_format($acreditado) }}</td>
                                <td></td>
                            </tr>
                        `);
                        </script>
                    </tbody>
                </table>
            </div>
    </div>
    @endif
    <script type="text/javascript">
        let filtros = "{{ count($viewData['filtros']) == 0 ? 0 : 1 }}";
    </script>
    <style>
        td {
            padding: 0 !important;
        }
    </style>
</x-app-layout>
