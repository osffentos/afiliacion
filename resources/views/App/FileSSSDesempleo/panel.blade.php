<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
    ?>
    <style>
        #tableSSSDesempleo td, #tableSSSDesempleo tr {
            min-width:100%;
            white-space:nowrap;
        }
        #tableSSSDesempleo table {
            height: 100%;
        }
    </style>
    <x-slot name="header">
      <h2>
        S. S. Salud - Desempleo
      </h2>
    </x-slot>
    
    <div class="m-4 shadow p-3 bg-white rounded">
        <h4 class="text-center"><b><u>FILTROS</u></b></h4>
        <div class="text-center">
            @if ($viewData['items'])
                @if ($viewData['total'] == 0)
                <script type="text/javascript">alert('SIN REGISTROS');</script>
                @else
                {{$viewData['total']}} Items
                @endif
            @endif
        </div>
        <form id="f_fileSssDesempleo" action="{{route('file-sss-desempleo.panel')}}" method="GET">
            <div class="row no-gutters justify-content-md-center">
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>En Base de Datos</label>
                        <select class="form-control" name="existente">
                            <option value="">Todos</option>
                            <option value="si" {{isset($viewData['filtros']['existente']) && $viewData['filtros']['existente'] == 'si' ? 'selected=true' : ''}}>Existente</option>
                            <option value="no" {{isset($viewData['filtros']['existente']) && $viewData['filtros']['existente'] == 'no' ? 'selected=true' : ''}}>No Existente</option>
                            <option value="activo" {{isset($viewData['filtros']['existente']) && $viewData['filtros']['existente'] == 'activo' ? 'selected=true' : ''}}>Existente Activo</option>
                            <option value="inactivo" {{isset($viewData['filtros']['existente']) && $viewData['filtros']['existente'] == 'inactivo' ? 'selected=true' : ''}}>Existente Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Retroactivo al</label>
                        <input class="form-control" name="periodo" value="{{ isset($viewData['filtros']['periodo']) ? (new \DateTime($viewData['filtros']['periodo']))->format('Y-m') : ''}}" type="month" />
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Fecha Archivo</label>
                        <input class="form-control" name="fecha" value="{{ isset($viewData['filtros']['fecha']) ? $viewData['filtros']['fecha'] : ''}}" type="date" />
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <label>Tipo</label>
                    <div class="mx-2">
                        <select class="form-control" name="tipo">
                            <option value="">Todos</option>
                            <option value="capidese" {{isset($viewData['filtros']['tipo']) && $viewData['filtros']['tipo'] == 'capidese' ? 'selected=true' : ''}}>Capidese</option>
                            <option value="desempleo" {{isset($viewData['filtros']['tipo']) && $viewData['filtros']['tipo'] == 'desempleo' ? 'selected=true' : ''}}>Desempleo</option>
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>PGM</label>
                        <input class="form-control" name="pgm" value="{{isset($viewData['filtros']['pgm']) ? $viewData['filtros']['pgm'] : ''}}" />
                    </div>
                </div>
            </div>
            <div class="row no-gutters justify-content-md-center mt-2">
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Afiliado - Nombre</label>
                        <input class="form-control" name="nombre" value="{{isset($viewData['filtros']['nombre']) ? $viewData['filtros']['nombre'] : ''}}"/>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Afiliado - Cuil</label>
                        <input class="form-control" name="cuil" value="{{isset($viewData['filtros']['cuil']) ? $viewData['filtros']['cuil'] : ''}}"/>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Afiliado - Fecha</label>
                        <input class="form-control" name="afiliado_fecha" value="{{isset($viewData['filtros']['afiliado_fecha']) ? $viewData['filtros']['afiliado_fecha'] : ''}}" type="date"/>
                    </div>
                </div>
            </div>
            <button class="btn btn-success float-right mt-2" type="submit">Filtrar</button>
            <div style="clear: both;"></div>  
        </form>
    </div>
    <script type="text/javascript">
        $("#f_fileSssDesempleo").submit(function(){
            $("#f_fileSssDesempleo input").each(function(index, input){
                if($(input).val() == "") {
                    $(input).prop( "disabled", true );
                }
            });
            $("#f_fileSssDesempleo select").each(function(index, input){
                if($(input).val() == "") {
                    $(input).prop( "disabled", true );
                }
            });
        });
    </script>
    {{-- Table --}}
    @if (count($viewData['items']) >= 1)
    <div class="table-responsive spacious-container" data-fl-scrolls>
        <table class="table" id="tableSSSDesempleo">
            <thead class="thead-dark">
                <tr>
                    <th>Retroactivo al</th>
                    <th>Tipo</th>
                    <th>Nombre</th>
                    <th>Cuil</th>
                    <th>Fecha</th>
                    <th></th>
                    {{--
                    <th></th>
                    <th></th>
                    --}}
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    @foreach ($item['file_sss_detalle_desempleo_afiliado'] as $detalle)
                <tr>
                    <td>{{(new \DateTime($item['periodo']))->format('m-Y')}}</td>
                    <td>{{$item['tipo']}}</td>
                    <td>
                    @if ($detalle['afiliado_id'])
                        <a href="{{route('afiliado.show',['afiliado_id'=>$detalle['afiliado_id']])}}">{{$detalle['nombre']}}</a>
                    @else
                        {{$detalle['nombre']}}
                    @endif
                    <td>{{$detalle['cuil']}}</td>
                    <td>{{(new \DateTime($detalle['fecha']))->format('d-m-Y')}}</td>
                    <?php
                        $textColor;
                        if ($detalle['status'] == 'pendiente') $textColor = 'text-primary';
                        if ($detalle['status'] == 'nov-revision') $textColor = 'text-danger';
                        if ($detalle['status'] == 'baja-a') $textColor = 'text-success';
                    ?>
                    {{--
                    <td class="{{$textColor}}">
                        <b>{{$detalle['status']}}</b>
                    </td>                        
                    <td>
                        <select class="form-control" onchange="selectOnchangeFileSSSDesempleo(this.value,'{{$detalle['id']}}','{{$detalle['afiliado_id']}}');">
                            <option value="">Seleccionar</option>
                            @if ($detalle['afiliado_id'])
                            <option value="baja-a">baja-a (Baja Af.)</option>
                            @endif
                            <option value="nov-revision">nov-revision</option>
                        </select>
                    </td>
                    --}}
                    <td>
                        <a target="blank_" class="btn btn-success" href="{{route('file-sss-desempleo.detalle',['file_id'=>$item['id']])}}">
                            <img src="{{ asset('storage/images/icon-send.png') }}" width="25"/>
                        </a>
                    </td>
                </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
    {{--
    <div class="p-4">
        {{ $viewData['items']->withQueryString()->links() }}
    </div>
    --}}
    @endif
    {{--
    <script type="text/javascript">

        let rawRouteBaja = "{{route('afiliado.alta-baja-afiliado-sistema.panel',['origen'=>'desempleo','item_id'=>'p_item_id','afiliado_id'=>'p_afiliado_id','tipo'=>'baja','status'=>'baja-a'])}}";
        let rawRouteUpdateDetalle = "{{route('file-sss-detalle.update-status',['origen'=>'desempleo','status'=>'p_status','item_id'=>'p_item_id'])}}";
        function selectOnchangeFileSSSDesempleo(value,item_id,afiliado_id) {
            let route;
            if (value == 'baja-a') {
                route = rawRouteBaja.replace('p_afiliado_id',afiliado_id);
                route = route.replace('p_item_id',item_id);
                route = route.replace(/amp;/g,'');
                window.location.href = route;
            }
            if (value == 'nov-revision') {
                route = rawRouteUpdateDetalle.replace('p_item_id',item_id);
                route = route.replace('p_status',value);
                window.location.href = route.replace(/amp;/g,'');
            }
        }
    </script>
    --}}
</x-app-layout>