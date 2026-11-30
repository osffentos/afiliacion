<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
        $view_id = 'padron_sss_panel';
        //dd($viewData['items'][0]);
    ?>
    <style>
        #table_{{$view_id}} td, #table_{{$view_id}} th, #table_{{$view_id}} tr {
            min-width:100%;
            white-space:nowrap;
        }
        #table_{{$view_id}} table {
            height: 100%;
        }
    </style>
    <x-slot name="header">
      <h2>
        Padron SSS - Padron OSSFFENTOS - Afiliados con alta hasta Junio de 2023 (inclusive)
      </h2>
    </x-slot>
    
    {{-- Filtros --}}
    <div>
        <div class="shadow p-3 my-3 bg-white rounded">
            <div class="text-center">{{count($viewData['items'])}} Afiliados</div>
        <div>
            <a href="{{route('padron.panel-sss', ['filtro' => '1'])}}"><input type="radio" name="filtro" value="1" {{isset($viewData['filtro']) && $viewData['filtro'] == '1' ? 'checked' : ''}} /><label>Afiliados activos en Padron OSSFFENTOS que no estan en Padron SSS</label><br/>
            <a href="{{route('padron.panel-sss', ['filtro' => '2'])}}"><input type="radio" name="filtro" value="2" {{isset($viewData['filtro']) && $viewData['filtro'] == '2' ? 'checked' : ''}} />Afiliados en Padron SSS que no estan en Padron OSSFFENTOS</a><br/>
            <a href="{{route('padron.panel-sss', ['filtro' => '3'])}}"><input type="radio" name="filtro" value="3" {{isset($viewData['filtro']) && $viewData['filtro'] == '3' ? 'checked' : ''}} />Afiliado en Relacion de Dependencia (01) o Pasante (02) con diferente CUIT Empleador</a><br/>
            <a href="{{route('padron.panel-sss', ['filtro' => '4'])}}"><input type="radio" name="filtro" value="4" {{isset($viewData['filtro']) && $viewData['filtro'] == '4' ? 'checked' : ''}} />Afiliados con Discapacidad en Padron OSSFFENTOS y no en Padron SSS</a><br/>
            <a href="{{route('padron.panel-sss', ['filtro' => '5'])}}"><input type="radio" name="filtro" value="4" {{isset($viewData['filtro']) && $viewData['filtro'] == '5' ? 'checked' : ''}} />Afiliados con Discapacidad en Padron SSS y no en Padron OSSFFENTOS</a><br/>
            <a href="{{route('padron.panel-sss', ['filtro' => $viewData['filtro'], 'submit' => 'exportar'])}}"><button class="btn btn-success">Exportar</button></a><br/>
        </div>
        </div>
        {{-- TABLE --}}
        @if ($viewData['items'] && count($viewData['items']))
        <div class="table-responsive spacious-container" data-fl-scrolls>
            <table class="table" id="table_{{$view_id}}">
                <thead class="thead-dark">
                    <tr>
                        @switch($viewData['filtro'])
                            @case('1')
                                <th>Cuil Titular</th>
                                <th>Cuil</th>
                                <th>Apellido Nombre</th>
                                @break
                            @case('2')
                                <th>Cuil Titular</th>
                                <th>Cuil</th>
                                <th>Apellido Nombre</th>
                                @break
                            @case('3')
                                <th>cuit_osffentos</th>
                                <th>cuit_sss</th>
                                <th>Cuil Titular</th>
                                <th>Cuil</th>
                                <th>Apellido Nombre</th>
                                @break
                            @case('4')
                                <th>Cuil Titular</th>
                                <th>Cuil</th>
                                <th>Apellido Nombre</th>
                                @break
                            @case('5')
                                <th>Cuil Titular</th>
                                <th>Cuil</th>
                                <th>Apellido Nombre</th>
                                @break
                            @default
                                
                        @endswitch
                        
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['items'] as $item)
                    <tr>
                        @switch($viewData['filtro'])
                            @case('1')
                                <td>{{$item['cuil_titular']}}</td>
                                <td><a target="_blank" href="{{route('afiliado.show', ['afiliado_id' => $item['id']])}}">{{$item['cuil']}}</a></td>
                                <td>{{$item['apellido_nombre']}}</td>
                                @break
                            @case('2')
                                <td>{{$item['cuil_titular']}}</td>
                                <td>{{$item['cuil']}}</td>
                                <td>{{$item['apellido_nombre']}}</td>
                                @break
                            @case('3')
                                <td>{{$item['cuit_osffentos']}}</td>
                                <td>{{$item['cuit_sss']}}</td>
                                <td>{{$item['cuil_titular']}}</td>
                                <td><a target="_blank" href="{{route('afiliado.show', ['afiliado_id' => $item['id']])}}">{{$item['cuil']}}</a></td>
                                <td>{{$item['apellido_nombre']}}</td>
                                @break
                            @case('4')
                                <td>{{$item['cuil_titular']}}</td>
                                <td><a target="_blank" href="{{route('afiliado.show', ['afiliado_id' => $item['id']])}}">{{$item['cuil']}}</a></td>
                                <td>{{$item['apellido_nombre']}}</td>
                                @break
                            @case('5')
                                <td>{{$item['cuil_titular']}}</td>
                                <td><a target="_blank" href="{{route('afiliado.show', ['afiliado_id' => $item['id']])}}">{{$item['cuil']}}</a></td>
                                <td>{{$item['apellido_nombre']}}</td>
                                @break
                            @default
                                
                        @endswitch
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</x-app-layout>