<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
    ?>
    <style>
        #table_opciones td, #table_opciones th, #table_oprciones tr {
            min-width:100%;
            white-space:nowrap;
        }
        #table_opciones table {
            height: 100%;
        }
    </style>
    <x-slot name="header">
      <h2>
        S. S. Salud - Opciones
      </h2>
    </x-slot>
    
    <div class="my-4 shadow p-3 bg-white rounded">
        <h4 class="text-center"><b><u>FILTROS</u></b></h4>
        <div class="text-center">{{$viewData['items'] ? $viewData['items']->total() : 0}} items</div>
        <form id="f_fileSssOpciones" action="{{route('file-sss-opciones.panel')}}" method="GET">
            <div class="row no-gutters justify-content-md-center">
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Periodo</label>
                        <input type="month" class="form-control" name="periodo" value="{{isset($viewData['filtros']['periodo']) ? $viewData['filtros']['periodo'] : ''}}"/>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Estado</label>
                        <select class="form-control" name="status">
                            <option value="" {{!isset($viewData['filtros']['status']) ? 'selected_true' : ''}}>Todos</option>
                            <option value="pendiente" {{isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == 'pendiente' ? 'selected=true' : ''}}>Pendiente</option>
                            <option value="resuelto" {{isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == 'resuelto' ? 'selected=true' : ''}}>Resuelto</option>
                            <option value="nov-revision" {{isset($viewData['filtros']['status']) && $viewData['filtros']['status'] == 'nov-revision' ? 'selected=true' : ''}}>nov-revision</option>
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Tipo de Opcion</label>
                        <select class="form-control" name="tipo">
                            <option value="" hidden>Seleccionar</option>
                            <option value="rg_a" {{isset($viewData['filtros']['tipo']) && $viewData['filtros']['tipo'] == 'rg_a' || !isset($viewData['filtros']['tipo']) ? 'selected=true' : ''}}>RG (a) - Altas</option>
                            <option value="rg_b" {{isset($viewData['filtros']['tipo']) && $viewData['filtros']['tipo'] == 'rg_b' ? 'selected=true' : ''}}>RG (b) - Bajas</option>
                            <option value="rg_e" {{isset($viewData['filtros']['tipo']) && $viewData['filtros']['tipo'] == 'rg_e' ? 'selected=true' : ''}}>RG (e) - Expediente</option>
                            <option value="m_a" {{isset($viewData['filtros']['tipo']) && $viewData['filtros']['tipo'] == 'm_a' ? 'selected=true' : ''}}>M (a) - Altas</option>
                            <option value="m_b" {{isset($viewData['filtros']['tipo']) && $viewData['filtros']['tipo'] == 'm_b' ? 'selected=true' : ''}}>M (b) - Bajas</option>
                            <option value="m_n" {{isset($viewData['filtros']['tipo']) && $viewData['filtros']['tipo'] == 'm_n' ? 'selected=true' : ''}}>M (n)- Adhesion Afip</option>
                            <option value="m_b15" {{isset($viewData['filtros']['tipo']) && $viewData['filtros']['tipo'] == 'm_b15' ? 'selected=true' : ''}}>M (b15) - Bajas Afip</option>
                            <option value="m_ef" {{isset($viewData['filtros']['tipo']) && $viewData['filtros']['tipo'] == 'm_ef' ? 'selected=true' : ''}}>M (ef) - Efector Social</option>
                            <option value="m_fa" {{isset($viewData['filtros']['tipo']) && $viewData['filtros']['tipo'] == 'm_fa' ? 'selected=true' : ''}}>M (fa) - Familiar</option>
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Apellido Nombre</label>
                        <input class="form-control" name="apellido_nombre" value="{{isset($viewData['filtros']['apellido_nombre']) ? $viewData['filtros']['apellido_nombre'] : ''}}"/>
                    </div>
                </div>
                <div class="col-12 col-md-2">
                    <div class="mx-2">
                        <label>Cuil</label>
                        <input class="form-control" name="cuil" value="{{isset($viewData['filtros']['cuil']) ? $viewData['filtros']['cuil'] : ''}}"/>
                    </div>
                </div>
            </div>
            <button class="btn btn-success float-right mt-2" type="submit">Filtrar</button>
            <div style="clear: both;"></div>
        </form>
        <script type="text/javascript">
            $("#f_fileSssOpciones").submit(function(){
                $("input").each(function(index, input){
                    if($(input).val() == "") {
                        $(input).prop( "disabled", true );
                    }
                });
                $("select").each(function(index, input){
                    if($(input).val() == "") {
                        $(input).prop( "disabled", true );
                    }
                });
            });
        </script>
    </div>
    {{-- Table --}}
    @if (count($viewData['items']) >= 1)
    <div class="table-responsive spacious-container" data-fl-scrolls>
        <table id="table_opciones" class="table" style="margin-bottom: 40px;">
            <thead class="thead-dark">
                <th scope="col" style="min-width: 160px; position: sticky; left: 0px;"></th>
                <th scope="col" style="min-width: 100px ; position: sticky; left: 160px;"></th>
                <th></th>
                <?php $keys = array_keys($viewData['items'][0]->toArray()); ?>
                @for ($i = 3; $i < count($keys)-4; $i++)
                    <th>{{$keys[$i]}}</th>
                @endfor
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $key => $item)
                <?php
                    $afiliadoDuplicado = ($key != 0 && $viewData['items'][$key]['id'] == $viewData['items'][$key-1]['id']) || ($key != count($viewData['items'])-1 && $viewData['items'][$key]['id'] == $viewData['items'][$key+1]['id']);
                    $statusColor = '';
                    switch ($item['status']) {
                        case 'pendiente':
                            $statusColor = 'text-primary';
                            break;
                        case 'nov-revision':
                            $statusColor = 'text-danger';
                            break;
                        case 'resuelto':
                            $statusColor = 'text-success';
                            break;
                        default: break;
                    }
                ?>
                <tr class="{{ $afiliadoDuplicado ? 'bg-warning' : ''}}" title="{{$afiliadoDuplicado ? 'Afiliado duplicado' : ''}}">
                    <td style="min-width: 160px; position: sticky; left: 0px; background-color: whitesmoke;">
                        <select class="form-control" style="width: max-content;" onchange="selectOnchangeFileSSSOpciones(this.value,'{{$item['id']}}')">
                            <option value="" hidden>Seleccionar</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="resuelto">Resuelto</option>
                            <option value="nov-revision">nov-revision</option>
                        </select>                
                    </td>
                    <td class="{{$statusColor}}" style="min-width: 100px ; position: sticky; left: 160px; background-color: whitesmoke;"><b>{{$item['status']}}</b></td>
                    <td>
                        @if ($item['afiliado_id'])
                            <a target="_blank"href="{{route('afiliado.show',['afiliado_id'=>$item['afiliado_id']])}}">Link</a>
                        @endif
                    </td>
                    @for ($i = 3; $i < count($keys)-4; $i++)
                        <td>{{$item[$keys[$i]]}}</td>
                    @endfor
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $viewData['items']->withQueryString()->links() }}
    </div>
    @endif
    <script type="text/javascript">
        let filtroTipo = "{{isset($viewData['filtros']['tipo']) ? $viewData['filtros']['tipo'] : 'rg_a'}}"
        let rawRouteUpdateDetalle = ("{{ route('file-sss-opciones.update-status',['origen'=>'pOrigen','itemId'=>'pItemId','status'=>'pStatus']) }}").replace(/amp;/g,'');

        function selectOnchangeFileSSSOpciones(status,itemId) {
            route = rawRouteUpdateDetalle.replace('pOrigen',filtroTipo);
            route = route.replace('pItemId',itemId);
            route = route.replace('pStatus',status);
            window.location.href = route;
        }
    </script>
</x-app-layout>