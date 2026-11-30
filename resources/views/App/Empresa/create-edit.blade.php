<x-app-layout>
    <?php
        $view_id = 'afip_empresa';
        if (!isset($viewData['item'])) $viewData['item'] = false;
        $noAfip = isset($viewData['noAfip']) && $viewData['noAfip'] ? $viewData['noAfip'] : null;
    ?>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            EMPRESA
        </h2>
    </x-slot>
    <div class="container bg-white border my-2">

        <form id="empresa_store_update" method="POST" action="{{ route('empresa.store-update') }}">
            @csrf
            @if (isset($viewData['item']['id']))
                <input hidden name="id" value="{{$viewData['item']['id']}}" />
            @endif

            <div class="row no-gutters">
                <div class="col-12 col-md-6 p-2">
                    <label>CUIT</label>
                    <input 
                        id="cuit"
                        name="cuit"
                        required
                        class="form-control" 
                        maxlength="11" 
                        type="text" 
                        onchange="changeCuitEmpleador()"
                        value="{{isset($viewData['item']['cuit']) ? $viewData['item']['cuit'] : ($noAfip ? $noAfip : '')}}" />
                </div>
                <div class="col-12 col-md-6 p-2">
                    <label>Razon Social</label>
                    <input 
                        id="denominacion"
                        name="denominacion"
                        required
                        class="form-control" 
                        maxlength="100" 
                        type="text" 
                        value="{{isset($viewData['item']['denominacion']) ? $viewData['item']['denominacion'] : ''}}" />
                </div>
                <div class="col-12 col-md-6 p-2">
                    <label>CAMPO</label>
                    <select 
                        id="codigo_empresa_campo"
                        name="codigo_empresa_campo" 
                        class="form-control form-control" >
                        <option value="" hidden>SELECCIONAR</option>
                        @foreach ($viewData['empresa_campo'] as $key => $value)
                            <option value="{{$value['codigo']}}" {{ (($viewData['item'] && $viewData['item']->codigo_empresa_campo == $value['codigo']) ) ? 'selected=true' : ''}}>{{$value['codigo']}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6 p-2">
                    <label>Fecha Aprobacion Presidencia</label>
                    <input 
                        disabled
                        id="fecha_aprobacion"
                        name="fecha_aprobacion"
                        class="form-control" 
                        type="date" 
                        value="{{isset($viewData['item']['fecha_aprobacion']) ? $viewData['item']['fecha_aprobacion'] : ''}}" />
                </div>
                <div class="col-12 col-md-6 p-2">
                    <label>Fecha Alta</label>
                    <input 
                        id="fecha_alta"
                        name="fecha_alta"
                        class="form-control" 
                        type="date" 
                        value="{{isset($viewData['item']['fecha_alta']) ? $viewData['item']['fecha_alta'] : ''}}" />
                </div>
                <div class="col-12 col-md-6 p-2">
                    <label>Fecha Baja</label>
                    <input 
                        id="fecha_baja"
                        name="fecha_baja"
                        class="form-control" 
                        type="date" 
                        value="{{isset($viewData['item']['fecha_baja']) ? $viewData['item']['fecha_baja'] : ''}}" />
                </div>
                @if (isset($viewData['noAfip']) && $viewData['noAfip']) 
                <div class="col-12 col-md-6 p-2">
                    <label> </label>
                    <div class="form-group form-check">
                        <input type="checkbox" class="form-check-input" id="exampleCheck1" onclick="return false;" checked>
                        <label class="form-check-label" for="exampleCheck1">No Afip</label>
                    </div>
                </div>
                @endif
                <div class="col-12 p-2" >
                    <button class="btn btn-success float-right" type="submit" >
                        Guardar
                    </button>
                </div>
            </div>
        </form>

        <script type="text/javascript">
        function changeCuitEmpleador() {
            var cuit = $('#cuit').val();

            if (cuit.length == 11) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "<?php echo route('empresa.check-cuit-empleador'); ?>" + '?cuit=' + cuit,
                    type: 'GET',
                    success: function(empresa) {
                        console.log(empresa);
                        if (empresa) {
                            $('#cuit').val(empresa.cuit);
                            $('#denominacion').val(empresa.denominacion);
                            $('#codigo_filial').val(empresa.codigo_filial);
                            $('#codigo_grupo').val(empresa.codigo_grupo);
                            $('#codigo_provincia_afip').val(empresa.codigo_provincia_afip);
                            $('#codigo_empresa_campo').val(empresa.codigo_empresa_campo);
                            $('#fecha_alta').val(empresa.fecha_alta);
                            $('#fecha_baja').val(empresa.fecha_baja);
                            $('#fecha_aprobacion').val(empresa.fecha_aprobacion);
                        }
                    },
                    error: function(response) {
                        alert('Ah ocurrido un error inesperado!')
                    },
                    cache: false,
                    processData: false,
                    contentType: false
                });
            }
        }
        </script>
    </div>
</x-app-layout>