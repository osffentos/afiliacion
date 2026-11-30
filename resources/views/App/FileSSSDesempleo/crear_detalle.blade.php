<x-app-layout>
    <style>
        #f_fileSssDesempleo td input{
            text-align: right;
        }
    </style>

    <x-slot name="header">
    <h2>
        @if(isset($viewData['item']))
        S. S. Salud - Importado Archivo Desempleo
        @else
        S. S. Salud - Importar Archivo Desempleo
        @endif
    </h2>
    </x-slot>

    <div class="container">
        <div class="border shadow-lg p-3 m-3 bg-white rounded">

        @if (!isset($viewData['item']))
            <form id="f_fileSssDesempleo" method="POST" action="{{route('file-sss-desempleo.guardar')}}" enctype="multipart/form-data">
                @csrf
            
                <div class="row no-gutters justify-content-center">
                    <div class="col-12 col-md-6">
                        <div class="mx-2">
                            <label>Archivo - Capitas Pagar Seg. Desemp.</label>
                            <input class="form-control" type="file" name="file_monto" required/>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="mx-2">
                            <label>Archivo - Afiliados</label>
                            <input class="form-control" type="file" name="file_afiliado" required/>
                        </div>
                    </div>
                </div>
        @else
                <div class="row no-gutters justify-content-center">
                    <div class="col-12 col-md-6">
                        <div class="mx-2">
                            <label>Archivo - Capitas Pagar Seg. Desemp.</label><br/>
                            <a taget="blank_" href="{{ route('open-file.sss-index',['path'=>str_replace('importSSS/','',$viewData['item']['path'])])}}">{{$viewData['item']['name']}}</a>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mx-2">
                            <label>Archivo - Afiliados</label><br/>
                            <a taget="blank_" href="{{ route('open-file.sss-index',['path'=>str_replace('importSSS/','',$viewData['item']['file_sss_desempleo_afiliado']['path'])])}}">{{$viewData['item']['file_sss_desempleo_afiliado']['name']}}</a>
                        </div>
                    </div>
                </div>
        @endif
                <div class="row no-gutters justify-content-center mt-2">
                    <div class="col-12 col-md-3">
                        <div class="mx-2">
                            <label>Fecha</label>
                            <input class="form-control" type="date" name="fecha" required value="{{isset($viewData['item']) ? $viewData['item']['fecha'] : old('fecha')}}"/>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <div class="mx-2">
                            <label>Retroactivo al</label>
                            <input class="form-control" type="month" name="periodo" required value="{{isset($viewData['item']) ? ( new \DateTime($viewData['item']['periodo']))->format('Y-m') : old('periodo')}}"/>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <div class="mx-2">
                            <label>Tipo</label>
                            <select class="form-control" name="tipo" required>
                                <option value="">Seleccionar</option>
                                <option value="capidese" {{(isset($viewData['item']) && $viewData['item']['tipo'] == 'capidese') || old('tipo') == 'capidese' ? 'selected=true' : ''}}>Capidese</option>
                                <option value="desempleo" {{(isset($viewData['item']) && $viewData['item']['tipo'] == 'desempleo') || old('tipo') == 'desempleo' ? 'selected=true' : ''}}>Desempleo</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <div class="mx-2">
                            <label>PGM</label>
                            <input class="form-control" name="pgm" maxlength="20" value="{{isset($viewData['item']) ? $viewData['item']['pgm'] : old('pgm')}}"/>
                        </div>
                    </div>
                </div>
            </div>
        @if (isset($viewData['item']))
        </form>
        @endif

            <h4>Masculinos</h4>
            <table class="table">
                <thead class="thead-dark">
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Capitas</th>
                </thead>
                <tbody>
                    <tr>
                        <td>00 A 14</td>
                        <?php 
                            $found_key = -1;
                            if (isset($viewData['item'])) {
                                foreach ($viewData['item']['file_sss_detalle_desempleo'] as $key => $value) {
                                    if ($value['tipo'] == '00_14') {
                                        $found_key = $key;
                                    }
                                }
                            }
                        ?>
                        <td><input form="f_fileSssDesempleo" class="form-control" type="number" name="m00_14cantidad" onchange="fileSssDesempleoMasculinosCantidadTotales();" placeholder="0" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['masculino_cantidad'] : old('m00_14cantidad')}}"/></td>
                        <td><input step="0.01" form="f_fileSssDesempleo" class="form-control" type="number" name="m00_14capitas" onchange="fileSssDesempleoMasculinosCapitasTotales();" placeholder="0.00" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['masculino_capitas'] : old('m00_14capitas')}}"/></td>
                    </tr>
                    <tr>
                        <td>15 A 49</td>
                        <?php 
                            $found_key = -1;
                            if (isset($viewData['item'])) {
                                foreach ($viewData['item']['file_sss_detalle_desempleo'] as $key => $value) {
                                    if ($value['tipo'] == '15_49') {
                                        $found_key = $key;
                                    }
                                }
                            }
                        ?>
                        <td><input form="f_fileSssDesempleo" class="form-control" type="number" name="m15_49cantidad" onchange="fileSssDesempleoMasculinosCantidadTotales();" placeholder="0" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['masculino_cantidad'] : old('m15_49cantidad')}}"/></td>
                        <td><input step="0.01" form="f_fileSssDesempleo" class="form-control" type="number" name="m15_49capitas" onchange="fileSssDesempleoMasculinosCapitasTotales();" placeholder="0.00" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['masculino_capitas'] : old('m15_49capitas')}}"/></td>
                    </tr>
                    <tr>
                        <td>50 A 64</td>
                        <?php 
                            $found_key = -1;
                            if (isset($viewData['item'])) {
                                foreach ($viewData['item']['file_sss_detalle_desempleo'] as $key => $value) {
                                    if ($value['tipo'] == '50_64') {
                                        $found_key = $key;
                                    }
                                }
                            }
                        ?>
                        <td><input form="f_fileSssDesempleo" class="form-control" type="number" name="m50_64cantidad" onchange="fileSssDesempleoMasculinosCantidadTotales();" placeholder="0" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['masculino_cantidad'] : old('m50_64cantidad')}}"/></td>
                        <td><input step="0.01" form="f_fileSssDesempleo" class="form-control" type="number" name="m50_64capitas" onchange="fileSssDesempleoMasculinosCapitasTotales();" placeholder="0.00" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['masculino_capitas'] : old('m50_64capitas')}}"/></td>
                    </tr>
                    <tr>
                        <td>65 EN ADELANTE</td>
                        <?php 
                            $found_key = -1;
                            if (isset($viewData['item'])) {
                                foreach ($viewData['item']['file_sss_detalle_desempleo'] as $key => $value) {
                                    if ($value['tipo'] == '65') {
                                        $found_key = $key;
                                    }
                                }
                            }
                        ?>
                        <td><input form="f_fileSssDesempleo" class="form-control" type="number" name="m65cantidad" onchange="fileSssDesempleoMasculinosCantidadTotales();" placeholder="0" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['masculino_cantidad'] : old('m65cantidad')}}"/></td>
                        <td><input step="0.01" form="f_fileSssDesempleo" class="form-control" type="number" name="m65capitas" onchange="fileSssDesempleoMasculinosCapitasTotales();" placeholder="0.00" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['masculino_capitas'] : old('m65capitas')}}"/></td>
                    </tr>
                    <tr>
                        <td>TOTALES MAS.</td>
                        <td><input type="number" disabled class="form-control" id="m_total_cantidad" placeholder="0"/></td>
                        <td><input step="0.01" type="number" disabled class="form-control" id="m_total_capitas" placeholder="0"/></td>
                    </tr>
                </tbody>
            </table>

            <script tpye="text/javascript">
                const tipos = ['00_14','15_49','50_64','65'];
                function fileSssDesempleoMasculinosCantidadTotales() {
                    let total = 0;
                    tipos.forEach(tipo => {
                        if ($(`input[name="m${tipo}cantidad"]`).val()) {
                            total += parseInt($(`input[name="m${tipo}cantidad"]`).val());
                        }
                    });
                    $('#m_total_cantidad').val(total);
                    fileSssDesempleoCantidadTotales();
                }
                function fileSssDesempleoMasculinosCapitasTotales() {
                    let total = 0;
                    tipos.forEach(tipo => {
                        if ($(`input[name="m${tipo}capitas"]`).val()) {
                            total += parseFloat($(`input[name="m${tipo}capitas"]`).val());
                        }
                    });
                    $('#m_total_capitas').val(total.toFixed(2));
                    fileSssDesempleoCapitasTotales();
                }
            </script>


            <h4>Femeninos</h4>
            <table class="table">
                <thead class="thead-dark">
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Capitas</th>
                </thead>
                <tbody>
                    <tr>
                        <td>00 A 14</td>
                        <?php 
                            $found_key = -1;
                            if (isset($viewData['item'])) {
                                foreach ($viewData['item']['file_sss_detalle_desempleo'] as $key => $value) {
                                    if ($value['tipo'] == '00_14') {
                                        $found_key = $key;
                                    }
                                }
                            }
                        ?>
                        <td><input form="f_fileSssDesempleo" class="form-control" type="number" name="f00_14cantidad" onchange="fileSssDesempleoFemeninosCantidadTotales();" placeholder="0" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['femenino_cantidad'] : old('f00_14cantidad')}}"/></td>
                        <td><input step="0.01" form="f_fileSssDesempleo" class="form-control" type="number" name="f00_14capitas" onchange="fileSssDesempleoFemeninosCapitasTotales();" placeholder="0.00" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['femenino_capitas'] : old('f00_14capitas')}}"/></td>
                    </tr>
                    <tr>
                        <td>15 A 49</td>
                        <?php 
                            $found_key = -1;
                            if (isset($viewData['item'])) {
                                foreach ($viewData['item']['file_sss_detalle_desempleo'] as $key => $value) {
                                    if ($value['tipo'] == '15_49') {
                                        $found_key = $key;
                                    }
                                }
                            }
                        ?>
                        <td><input form="f_fileSssDesempleo" class="form-control" type="number" name="f15_49cantidad" onchange="fileSssDesempleoFemeninosCantidadTotales();" placeholder="0" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['femenino_cantidad'] : old('f15_49cantidad')}}"/></td>
                        <td><input step="0.01" form="f_fileSssDesempleo" class="form-control" type="number" name="f15_49capitas" onchange="fileSssDesempleoFemeninosCapitasTotales();" placeholder="0.00" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['femenino_capitas'] : old('f15_49capitas')}}"/></td>
                    </tr>
                    <tr>
                        <td>50 A 64</td>
                        <?php 
                            $found_key = -1;
                            if (isset($viewData['item'])) {
                                foreach ($viewData['item']['file_sss_detalle_desempleo'] as $key => $value) {
                                    if ($value['tipo'] == '50_64') {
                                        $found_key = $key;
                                    }
                                }
                            }
                        ?>
                        <td><input form="f_fileSssDesempleo" class="form-control" type="number" name="f50_64cantidad" onchange="fileSssDesempleoFemeninosCantidadTotales();" placeholder="0" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['femenino_cantidad'] : old('f50_64cantidad')}}"/></td>
                        <td><input step="0.01" form="f_fileSssDesempleo" class="form-control" type="number" name="f50_64capitas" onchange="fileSssDesempleoFemeninosCapitasTotales();" placeholder="0.00" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['femenino_capitas'] : old('f50_64capitas')}}"/></td>
                    </tr>
                    <tr>
                        <td>65 EN ADELANTE</td>
                        <?php 
                            $found_key = -1;
                            if (isset($viewData['item'])) {
                                foreach ($viewData['item']['file_sss_detalle_desempleo'] as $key => $value) {
                                    if ($value['tipo'] == '65') {
                                        $found_key = $key;
                                    }
                                }
                            }
                        ?>
                        <td><input form="f_fileSssDesempleo" class="form-control" type="number" name="f65cantidad" onchange="fileSssDesempleoFemeninosCantidadTotales();" placeholder="0" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['femenino_cantidad'] : old('f65cantidad')}}"/></td>
                        <td><input step="0.01" form="f_fileSssDesempleo" class="form-control" type="number" name="f65capitas" onchange="fileSssDesempleoFemeninosCapitasTotales();" placeholder="0.00" value="{{isset($viewData['item']) && $found_key != -1 ? $viewData['item']['file_sss_detalle_desempleo'][$found_key]['femenino_capitas'] : old('f65capitas')}}"/></td>
                    </tr>
                    <tr>
                        <td>TOTALES FEM.</td>
                        <td><input type="number" disabled class="form-control" id="f_total_cantidad" placeholder="0"/></td>
                        <td><input type="number" disabled class="form-control" id="f_total_capitas" placeholder="0"/></td>
                    </tr>
                </tbody>
                <thead class="thead-dark">
                    <tr>
                        <th>TOTALES</th>
                        <th>
                            <input class="form-control" disabled id="desempleo_total_cantidad" style="text-align: right;" placeholder="0"/>
                        </th>
                        <th>
                            <input class="form-control" disabled id="desempleo_total_capitas" style="text-align: right;" placeholder="0"/>
                        </th>
                    </tr>
                </thead>
            </table>

            <script tpye="text/javascript">
                function fileSssDesempleoFemeninosCantidadTotales() {
                    let total = 0;
                    tipos.forEach(tipo => {
                        if ($(`input[name="f${tipo}cantidad"]`).val()) {
                            total += parseInt($(`input[name="f${tipo}cantidad"]`).val());
                        }
                    });
                    $('#f_total_cantidad').val(total);
                    fileSssDesempleoCantidadTotales();
                }
                function fileSssDesempleoFemeninosCapitasTotales() {
                    let total = 0;
                    tipos.forEach(tipo => {
                        if ($(`input[name="f${tipo}capitas"]`).val()) {
                            total += parseFloat($(`input[name="f${tipo}capitas"]`).val());
                        }
                    });
                    $('#f_total_capitas').val(total.toFixed(2));
                    fileSssDesempleoCapitasTotales();
                }
            </script>

            <script type="text/javascript">
                function fileSssDesempleoCantidadTotales() {
                    let total = (!isNaN(parseInt($('#m_total_cantidad').val())) ? parseInt($('#m_total_cantidad').val()) : 0) + (!isNaN(parseInt($('#f_total_cantidad').val())) ? parseInt($('#f_total_cantidad').val()) : 0);
                    $('#desempleo_total_cantidad').val(total);
                }
                function fileSssDesempleoCapitasTotales() {
                    let total = (!isNaN(parseFloat($('#m_total_capitas').val())) ? parseFloat($('#m_total_capitas').val()) : 0) + (!isNaN(parseFloat($('#f_total_capitas').val())) ? parseFloat($('#f_total_capitas').val()) : 0);
                    $('#desempleo_total_capitas').val(total.toFixed(2));
                }
            </script>

            @if (!isset($viewData['item']))
            <button type="submit" class="btn btn-success float-right mt-2 mb-4">Importar Archivos</button>
            @endif
            <div style="clear: both;"></div>
        </form>
    </div>

    @if (isset($viewData['item']))
    <script type="text/javascript">
        $('#f_fileSssDesempleo input').attr('disabled',true);
        $('#f_fileSssDesempleo input').attr('form',null);
        $('#f_fileSssDesempleo select').attr('disabled',true);

        const item = @json($viewData['item']);

        fileSssDesempleoMasculinosCantidadTotales();
        fileSssDesempleoMasculinosCapitasTotales();
        fileSssDesempleoFemeninosCantidadTotales();
        fileSssDesempleoFemeninosCapitasTotales();

    </script>
    @endif
</x-app-layout>