<x-app-layout>
    <?php
    session(['referer' => url()->full()]);
    $view_id = 'afip_extracto_diario_panel';
    //dd($viewData['items'][0]);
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
            AFIP - Extracto Diario - Panel
        </h2>
    </x-slot>

    {{-- Filtros --}}
    <div>
        <div class="shadow p-3 my-3 bg-white rounded">
            <h4 class="text-center"><b><u>FILTROS</u></b></h4>
            <div class="text-center">
                @if ($viewData['items'])
                    @if ($viewData['items']->total() == 0)
                        <script type="text/javascript">
                            alert('SIN REGISTROS');
                        </script>
                    @else
                        {{ $viewData['items']->total() }} Items
                    @endif
                @endif
            </div>
            <form id="f_{{ $view_id }}" action="{{ route('afip.extracto-diario.panel') }}" method="GET">

                <div class="row mx-4 justify-content-center">
                    <div class="border p-1 text-center col">
                        <label><b>Debito / Credito</b></label>
                        <select class="form-control" readonly name="indicador_db_cr">
                            <option value=""
                                {{ !isset($viewData['filtros']['indicador_db_cr']) || $viewData['filtros']['indicador_db_cr'] == '' ? 'selected=true' : '' }}>
                                Todos</option>
                            <option value="D"
                                {{ isset($viewData['filtros']['indicador_db_cr']) && $viewData['filtros']['indicador_db_cr'] == 'D' ? 'selected=true' : '' }}>
                                Debito</option>
                            <option value="C"
                                {{ isset($viewData['filtros']['indicador_db_cr']) && $viewData['filtros']['indicador_db_cr'] == 'C' ? 'selected=true' : '' }}>
                                Credito</option>
                        </select>
                    </div>
                    <div class="border p-1 text-center col">
                        <label><b>Concepto</b></label>
                        <input readlonly type="text" class="form-control mx-auto" name="concepto"
                            style="width: 200px;"
                            value="{{ isset($viewData['filtros']['concepto']) ? $viewData['filtros']['concepto'] : '' }}" />
                    </div>
                    <div class="border p-1 text-center col">
                        <div class="d-flex justify-content-center">
                            <div class="text-center">
                                <div>
                                    <label title="FECPROC" style="width: max-content;"><b>FECHA DESDE</b></label>
                                    <input id="fechaDesde" type="date" name="fecha_desde" class="form-control mx-1"
                                        style="max-width: max-content;"
                                        value="{{ isset($viewData['filtros']['fecha_desde']) ? $viewData['filtros']['fecha_desde'] : '' }}" />
                                </div>
                            </div>
                            <div class="text-center" style="min-width: fit-content;">
                                <div>
                                    <label title="FECPROC"><b>FECHA HASTA</b></label>
                                    <input id="fechaHasta" type="date" name="fecha_hasta" class="form-control mx-1"
                                        style="max-width: max-content;"
                                        value="{{ isset($viewData['filtros']['fecha_hasta']) ? $viewData['filtros']['fecha_hasta'] : '' }}" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <a id="routePanelDetallado" class="btn btn-success float-left mt-2 ml-2" href="{{ route('afip.extracto-diario.panel-2') }}">Panel
                    Resumen</a></li>
                @if (count($viewData['filtros']) == 0)
                    <button class="btn btn-success float-right mt-2" type="submit" name="submit"
                        value="filtrar">FILTRAR</button>
                @else
                    <a href="{{ route('afip.extracto-diario.panel') }}"
                        class="btn btn-success float-right mt-2 mr-2">NUEVA BUSQUEDA</a>
                @endif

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
        @if ($viewData['items'] && count($viewData['items']))
            <div class="table-responsive spacious-container px-3" data-fl-scrolls>
                <table class="table" id="table_{{ $view_id }}" style="border: 1px solid black;">
                    <thead class="thead-dark">
                        <tr>
                            <th>Fecha</th>
                            <th>Debito / Credito</th>
                            <th>Concepto</th>
                            <th>Concepto Descripcion</th>
                            <th>Importe Debito</th>
                            <th>Importe Credito</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $fecha = null;
                        $totalCredito = 0;
                        $totalDebito = 0;
                        ?>
                        @foreach ($viewData['items'] as $item)
                            @if ($fecha && $fecha != $item['fecha'])
                                <tr>
                                    <td colspan="4"></td>
                                    <td class="text-right">{{ number_format($totalDebito, 2, ',', '.') }}</td>
                                    <td class="text-right">{{ number_format($totalCredito, 2, ',', '.') }}</td>
                                </tr>
                                <?php $totalDebito = 0;
                                $totalCredito = 0; ?>
                            @endif
                            <?php
                            $importe = substr_replace($item['transferencia'], '.', strlen($item['transferencia']) - 2, 0);
                            if ($item['indicador_db_cr'] == 'C') {
                                $totalCredito += (float) $importe;
                            } else {
                                $totalDebito += (float) $importe;
                            }
                            ?>
                            <tr style="{{ $fecha && $fecha != $item['fecha'] ? 'border-top: 2px solid black;' : '' }}">
                                <td>{{ $item['fecha'] }}</td>
                                <td>{{ $item['indicador_db_cr'] }}</td>
                                <td>{{ $item['concepto'] }}</td>
                                <td>{{ $item['descripcion_concepto'] }}</td>
                                <td class="text-right">
                                    {{ $item['indicador_db_cr'] == 'D' ? number_format($importe, 2, ',', '.') : '' }}</td>
                                <td class="text-right">
                                    {{ $item['indicador_db_cr'] == 'C' ? number_format($importe, 2, ',', '.') : '' }}</td>
                            </tr>
                            <?php $fecha = $item['fecha']; ?>
                        @endforeach
                    </tbody>
                </table>
            </div>
    </div>
    <div class="p-4">
        {{ $viewData['items']->withQueryString()->links() }}
    </div>
    @endif
    <script type="text/javascript">
        let filtros = "{{ count($viewData['filtros']) == 0 ? 0 : 1 }}";
        if (filtros == '0') {
            $('#f_{{ $view_id }}').each(function() {
                $(this).find(':input').attr('readonly', false);
                $(this).find(':checkbox').attr('disabled', false);
            });
        } else {
            $('#f_{{ $view_id }}').each(function() {
                $(this).find(':input').attr('readonly', true);
                $(this).find(':checkbox').attr('disabled', true);
            });
        }
        $("#f_{{ $view_id }}").find('button').attr('disabled', false);
    </script>
    <style>
        td {
            padding: 0 !important;
        }
    </style>

</x-app-layout>
