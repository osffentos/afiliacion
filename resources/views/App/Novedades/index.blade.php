<x-app-layout>
    <?php
    $user = Illuminate\Support\Facades\Auth::user();
    ?>
    @if ($user->role != 'consulta_padron')
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Novedades
                {{ $user->filial != '99' ? \App\Models\Filial::where('codigo', '=', $user->filial)->first()->descripcion : '' }}
            </h2>

            <!-- <a class="btn btn-danger" href="{{ route('novedades.test-email') }}">Test Mail (No Tocar)</a> -->

            <ul class="nav nav-tabs">

                <li class="nav-item">
                    <a class="nav-link {{ $viewData['sub_page'] == 'recibidas' ? 'active' : '' }}"
                        href="{{ route('novedades.get-index', ['sub_page' => 'recibidas']) }}">Recibidas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $viewData['sub_page'] == 'enviadas' ? 'active' : '' }}"
                        href="{{ route('novedades.get-index', ['sub_page' => 'enviadas']) }}">Enviadas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $viewData['sub_page'] == 'archivadas' ? 'active' : '' }}"
                        href="{{ route('novedades.get-index', ['sub_page' => 'archivadas']) }}">Archivadas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $viewData['sub_page'] == 'consulta' ? 'active' : '' }}"
                        href="{{ route('novedades.get-index', ['sub_page' => 'consulta']) }}">Mensajes</a>
                </li>
                @if (Auth::user()->role == '9010' || Auth::user()->role == 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ $viewData['sub_page'] == 'consulta' ? 'active' : '' }}"
                        href="{{ route('novedades.get-index-abm', ['sub_page' => 'consulta']) }}">
                        ABM
                    </a>
                </li>
                @endif
            </ul>
        </x-slot>

        <div class="mt-4">
            <div class="container">
                <form class="w-100" action="{{ route('novedades.post-index', ['sub_page' => $viewData['sub_page']]) }}"
                    method="POST">
                    @csrf
                    <div class="row no-gutters">
                        <div class="col-12 col-md-4">
                            <div class="mx-1">
                                <label>Categoria</label>
                                <select class="form-control" name="movimiento">
                                    <option value="">Todas</option>
                                    <option
                                        {{ isset($viewData['request']['movimiento']) && $viewData['request']['movimiento'] == 'alta' ? 'selected=true' : '' }}
                                        value="alta">Altas</option>
                                    <option
                                        {{ isset($viewData['request']['movimiento']) && $viewData['request']['movimiento'] == 'baja' ? 'selected=true' : '' }}
                                        value="baja">Bajas</option>
                                    <option
                                        {{ isset($viewData['request']['movimiento']) && $viewData['request']['movimiento'] == 'modificacion' ? 'selected=true' : '' }}
                                        value="modificacion">Modificaciones</option>
                                    <option
                                        {{ isset($viewData['request']['movimiento']) && $viewData['request']['movimiento'] == 'certificado-discapacidad' ? 'selected=true' : '' }}
                                        value="certificado-discapacidad">Certificado de Discapacidad</option>
                                    <option
                                        {{ isset($viewData['request']['movimiento']) && $viewData['request']['movimiento'] == 'certificado-estudio' ? 'selected=true' : '' }}
                                        value="certificado-estudio">Certificado de Estudio</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="mx-1">
                                <label>Desde</label>
                                <input class="form-control" type="date" name="date_desde"
                                    value="{{ isset($viewData['request']['date_desde']) ? $viewData['request']['date_desde'] : '' }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="mx-1">
                                <label>Hasta</label>
                                <input class="form-control" type="date" name="date_hasta"
                                    value="{{ isset($viewData['request']['date_hasta']) ? $viewData['request']['date_hasta'] : '' }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-3 d-none">
                            <div class="mx-1">
                                <label>Area</label>
                                <select disabled class="form-control" name="area">
                                    <option value="">Seleccionar</option>
                                    @foreach ($viewData['areas'] as $item)
                                        <option value="{{ $item->id }}"
                                            {{ isset($viewData['request']['area']) && $viewData['request']['area'] == $item->id ? 'selected=true' : '' }}>
                                            {{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12 my-2">
                            <button type="submit" class="btn btn-success float-right">Filtrar</button>
                        </div>
                    </div>
                </form>
            </div>
            @if (count($viewData['items']) > 0)
                <table class="table" style="margin-bottom: 75px">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col">Fecha</th>
                            <th scope="col">Area</th>
                            @if ($viewData['sub_page'] != 'consulta')
                                <th scope="col">Envio</th>
                            @else
                                <th scope="col">Referencia</th>
                            @endif
                            <th scope="col">Afiliado</th>
                            @if ($viewData['sub_page'] != 'consulta')
                                <th scope="col">Observaciones</th>
                            @else
                                <th scope="col">Mensaje</th>
                            @endif
                            @if ($viewData['sub_page'] != 'consulta')
                                <th scope="col">Estado</th>
                            @endif
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($viewData['items'] as $item)
                            <tr>
                                {{-- FECHA --}}
                                <td>
                                    @if (isset($item->updated_at) && $item->updated_at && isset($item->created_at) && $item->created_at)
                                        @if ($item->updated_at->format('Y-m-d H:i') != $item->created_at->format('Y-m-d H:i'))
                                            Creado:
                                            {{ Datetime::createFromFormat('Y-m-d H:i:s', $item->created_at)->format('d-m-Y H:i') }}<br />
                                            Actualizado:
                                            {{ Datetime::createFromFormat('Y-m-d H:i:s', $item->updated_at)->format('d-m-Y H:i') }}
                                        @else
                                            {{ Datetime::createFromFormat('Y-m-d H:i:s', $item->updated_at)->format('d-m-Y H:i') }}
                                        @endif
                                    @endif
                                </td>
                                {{-- AREA --}}
                                <td>{{ $item->area ? $item->area : 'Sistema' }}</td>
                                {{-- ENVIO --}}
                                @if ($viewData['sub_page'] != 'consulta')
                                    <td>
                                        <?php
                                        $descripcion = '';
                                        if (isset($viewData['request']['movimiento']) && ($viewData['request']['movimiento'] == 'certificado-discapacidad' || $viewData['request']['movimiento'] == 'certificado-estudio')) {
                                            $descripcion = $viewData['request']['movimiento'];
                                        } else {
                                            $descripcion = $item->descripcion;
                                        }
                                        ?>
                                        {{ $descripcion }}
                                    </td>
                                @else
                                    <td>{{ $item->item_table }}</td>
                                @endif
                                {{-- Afiliado --}}
                                <td>{{ isset($item['afiliado_apellido_nombre']) ? $item['afiliado_apellido_nombre'] : '' }}
                                </td>
                                {{-- OBSERVACION --}}
                                <td>
                                    {{ $item['observacion'] && !$item['mu_observacion'] ? $item['observacion'] : '' }}
                                    {{ $item['mu_observacion'] ? $item['mu_observacion'] : '' }}
                                </td>
                                <?php
                                $textColor = 'text-success';
                                
                                if ($item->status == 'pendiente') {
                                    $textColor = 'text-primary';
                                }
                                if ($item->status == 'revision') {
                                    $textColor = 'text-primary';
                                }
                                if ($item->status == 'rechazado') {
                                    $textColor = 'text-danger';
                                }
                                
                                //dd($item);
                                ?>
                                @if ($viewData['sub_page'] != 'consulta')
                                    <td class="{{ $textColor }} font-weight-bold border text-center p-4"
                                        style="background-color: #bbffb5">{{ $item->status }}</td>
                                @endif
                                <td class="d-flex justify-content-around">
                                    @if ($viewData['sub_page'] == 'enviadas' || $viewData['sub_page'] == 'recibidas')
                                        <a class="btn btn-warning"
                                            href="{{ route('novedades.ok', ['id' => $item->mu_id]) }}">Archivar</a>
                                    @endif
                                    @if ($viewData['sub_page'] == 'archivadas')
                                        <a class="btn btn-success"
                                            href="{{ route('novedades.up', ['id' => $item->mu_id]) }}">Restaurar</a>
                                    @endif
                                    @if ($item->descripcion == 'formulario-modificacion-afiliado')
                                        {{-- TODO: VERIFICAR item_id CORRECTO --}}
                                        <a class="btn btn-primary"
                                            href="{{ route('afiliado-movimiento.show', ['id' => $item->id]) }}">Ver</a>
                                    @elseif ($item->item_table == 'afiliado')
                                        <a class="btn btn-primary"
                                            href="{{ route('afiliado.show', ['afiliado_id' => $item->item_id]) }}">Ver</a>
                                    @endif
                                    @if ($item->table == 'consulta')
                                        {{-- TODO: refence_id NO SE USA MAS --}}
                                        @if ($item->sub_origen == 'movimiento')
                                            <a class="btn btn-primary"
                                                href="{{ route('afiliado-movimiento.show', ['id' => $item->reference_id]) }}">Ver</a>
                                        @endif
                                        @if ($item->sub_origen == 'afiliado')
                                            <a class="btn btn-primary"
                                                href="{{ route('afiliado.show', ['afiliado_id' => $item->reference_id]) }}">Ver</a>
                                        @endif
                                        @if ($item->sub_origen == 'reintegro')
                                            <a class="btn btn-primary"
                                                href="{{ route('afiliado.formularios.reintegro.show', ['afiliado_id' => $item->afiliado_id, 'reintegro_id' => $item->reference_id]) }}">Ver</a>
                                        @endif
                                        @if ($item->sub_origen == 'reintegro_movimiento')
                                            <a class="btn btn-primary"
                                                href="{{ route('afiliado.formularios.reintegro.show-movimiento', ['afiliado_id' => $item->afiliado_id, 'reintegro_movimiento_id' => $item->reference_id]) }}">Ver</a>
                                        @endif
                                    @endif
                                    
                                    @if ($item->item_table == 'alta_baja_afiliado_sistema')
                                        
                                        <a class="btn btn-primary"
                                            href="{{ route('afiliado.show', ['afiliado_id' => $item->afiliado_id]) }}">Ver</a>
                                    @endif
                                    {{--
                                    @if ($item->item_table == 'alta_baja_afiliado_sistema')
                                        <a class="btn btn-primary"
                                            href="{{ route('afiliado-movimiento.show', ['id' => $item->reference_id]) }}">Ver</a>
                                        <a class="btn btn-primary"
                                            href="{{ route('afiliado.alta-baja-afiliado-sistema.panel', ['afiliado_id' => $item->afiliado_id, 'tipo' => 'historial']) }}">Ver</a>
                                    @endif
                                    --}}
                                    @if ($item->table == 'alta_baja_afiliado_sss')
                                        <a class="btn btn-primary"
                                            href="{{ route('afiliado.alta-baja-afiliado-sss.panel', ['afiliado_id' => $item->reference_id, 'tipo' => 'historial']) }}">Ver</a>
                                    @endif
                                    @if ($item->table == 'file_afiliado')
                                        <a class="btn btn-primary"
                                            href="{{ route('afiliado.expediente', ['afiliado_id' => $item->reference_id, 'orden' => 'fecha']) }}">Ver</a>
                                    @endif
                                    @if (
                                        ($item->status == 'pendiente-falta_nro_expediente' || $item->status == 'aprobado-falta_nro_expediente') &&
                                            $item->afiliado_id)
                                        <a class="btn btn-primary"
                                            href="{{ route('afiliado.show', ['afiliado_id' => $item->afiliado_id]) }}">Ver</a>
                                    @else
                                        @if ($item->item_table == 'reintegro_afiliado_movimiento')
                                            <a class="btn btn-primary"
                                                href="{{ route('afiliado.formularios.reintegro.show-movimiento', ['afiliado_id' => $item->afiliado_id, 'reintegro_movimiento_id' => $item->item_id]) }}">Ver</a>
                                        @endif
                                        @if ($item->item_table == 'reintegro_afiliado')
                                            <a class="btn btn-primary"
                                                href="{{ route('afiliado.formularios.reintegro.show', ['afiliado_id' => $item->afiliado_id, 'reintegro_id' => $item->item_id]) }}">Ver</a>
                                        @endif
                                    @endif
                                    @if ($item['item_table'] == 'orden_pago')
                                        @if ($item['sub_item_table'] == 'reintegro_afiliado')
                                            <a class="btn btn-primary"
                                                href="{{ route('orden-pago.reintegros.ver', ['orden_pago_id' => $item['item_id']]) }}">Ver</a>
                                        @endif
                                    @endif
                                    @if ($item['item_table'] == 'liquidacion')
                                        @if ($item['sub_item_table'] == 'reintegro_afiliado')
                                            <a class="btn btn-primary"
                                                href="{{ route('liquidacion.reintegro.show', ['liquidacion_id' => $item['item_id']]) }}">Ver</a>
                                        @endif
                                        @if ($item['sub_item_table'] == 'factura_hospital')
                                            <a class="btn btn-primary"
                                                href="{{ route('liquidacion.factura-hospital.show', ['liquidacion_id' => $item['item_id']]) }}">Ver</a>
                                        @endif
                                    @endif
                                    @if ($item->item_table == 'factura_hospital')
                                        <a class="btn btn-primary"
                                            href="{{ route('factura.show-hospital', ['factura_id' => $item['item_id']]) }}">Ver</a>
                                    @endif
                                    @if ($item->item_table == 'entidad')
                                        <a class="btn btn-primary"
                                            href="{{ route('manage-entidad.edit', ['id' => $item['item_id']]) }}">Ver</a>
                                    @endif
                                    @if ($item->table == 'aviso-internacion')
                                        <a class="btn btn-primary"
                                            href="{{ route('aviso-internacion.show', ['id' => $item['reference_id']]) }}">Ver</a>
                                    @endif
                                    @if ($item->item_table == 'certificado_estudio')
                                        <a class="btn btn-primary"
                                            href="{{ route('afiliado.certificado-estudio.show', ['afiliado_id' => $item['afiliado_id'], 'certificado_estudio_id' => $item['item_id']]) }}">Ver</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mb-3 mr-4 ml-4 fixed-bottom">
                    {{ $viewData['items']->links() }}
                </div>
            @endif
        </div>
    @else
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Sistema OSFFENTOS
            </h2>
        </x-slot>
    @endif
</x-app-layout>
