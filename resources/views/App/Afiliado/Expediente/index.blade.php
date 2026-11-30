<x-app-layout>
    <?php 
        $user = Illuminate\Support\Facades\Auth::user();
    ?>
    <x-slot name="header">
        @include('App.Partials.navbar-afiliado', [
            'action'=>'afiliado-show',
            'active'=>'expediente',
            'afiliado_id'=>$viewData['afiliado']->id,
            'userRole'=>$user->role,
            'filial_code'=>$viewData['afiliado']['filial_code'],
            ])
    </x-slot>
    <div class="container">
        <div class="mt-4 mb-3">

            <h2><u>{{$viewData['afiliado']->apellido_nombre}}</u></h2>
            
            <div class="row">
                <div class="col-12 col-md-6">
                    <h5 class="d-inline">Mostrar:</h5>
                    <a href="{{ route('afiliado.expediente',['afiliado_id'=>$viewData['afiliado']->id, 'orden'=>'fecha'])}}">
                        <u>Fechas</u>
                    </a>
                    <span> / </span>
                    <a href="{{ route('afiliado.expediente',['afiliado_id'=>$viewData['afiliado']->id, 'orden'=>'tipo'])}}">
                        <u>Tipo de Archivo</u>
                    </a>
                    <span> / </span>
                    <a href="{{ route('afiliado.expediente',['afiliado_id'=>$viewData['afiliado']->id, 'orden'=>'formulario'])}}">
                        <u>Tipo de Formulario</u>
                    </a>
                </div>
                
                <div class="col-12 col-md-6">
                    <button 
                        data-toggle="modal" 
                        data-target="#modal-subir-archivo-particular" 
                        class="float-right btn {{
                            $user->role == "admin" || 
                            $user->role == 10 || 
                            $user->role == 20 || 
                            $user->role == 0 
                            ? 'btn-success' : 'btn-secondary'
                        }}" 
                        {{
                            $user->role == "admin" || 
                            $user->role == 10 || 
                            $user->role == 20 || 
                            $user->role == 0 
                            ? '' : 'disabled=true'
                        }}>
                        Subir Archivo
                    </button>
                </div>
            </div>
        </div>
        
        {{-- TODO: refactor --}}
        @if (
                (
                    $viewData['orden'] == 'fecha'
                ) &&
                $viewData['archivo'] != 'reintegro' &&
                $viewData['archivo'] != 'orden-pago' &&
                $viewData['archivo'] != 'nueva-alta-modificacion' &&
                $viewData['archivo'] != 'aviso-internacion' &&
                $viewData['archivo'] != 'certificado-estudio'
            )
        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Descripcion</th>
                    <th>Observacion</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                <tr>
                    @switch($item['origen'])
                        @case('altaModificacion')
                            <td>
                                <a href="{{route('afiliado-movimiento.show',['id'=>$item['item_id']])}}" target="_blank">{{$item['updated_at']->format('d/m/Y')}}</a>
                            </td>
                            <td>{{$item->descripcion}}</td>
                            @break
                        @case('certificadoEstudio')
                            <td>
                                <a href="{{route('afiliado.certificado-estudio.show',['afiliado_id' => $viewData['afiliado']['id'],'certificado_estudio_id' => $item['item_id']])}}" target="_blank" >{{$item['updated_at']->format('d/m/Y')}}</a>
                            </td>
                            <td>{{$item->descripcion}}</td>
                            @break
                        @case('certificadoDiscapacidad')
                            <td>
                                <a href="{{route('afiliado.certificado-discapacidad.show',['afiliado_id' => $viewData['afiliado']['id'],'certificado_discapacidad_id' => $item['item_id']])}}" target="_blank" >{{$item['updated_at']->format('d/m/Y')}}</a>
                            </td>
                            <td>{{$item->descripcion}}</td>
                            @break
                        @default
                    @endswitch
                    </td>
                    <td>{{$item->observacion}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
        @if ($viewData['orden'] == 'tipo' && !$viewData['archivo'] )
        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Tipo de Archivo</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <a href="{{ route('afiliado.expediente-archivo',['afiliado_id'=>$viewData['afiliado']->id, 'orden'=>'tipo', 'archivo'=>'todos'])}}">Todos</a>
                    </td>
                </tr>
                @foreach ($viewData['tipo_archivo'] as $item)
                <tr>
                    <td>
                        <a href="{{ route('afiliado.expediente-archivo',['afiliado_id'=>$viewData['afiliado']->id, 'orden'=>'tipo', 'archivo'=>$item['id']])}}">{{$item['descripcion']}}</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
        @if ($viewData['orden'] == 'tipo' && $viewData['archivo'] )
        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Descripcion</th>
                    <th>Observacion</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                <tr>
                    <td>
                        <a href="{{route('open-file.index',['path' => str_replace('documentos/','',$item->path)])}}" target="_blank" >{{$item['updated_at']->format('d/m/Y')}}</a>
                    </td>
                    <td>Archivo - {{$item->descripcion}}</td>
                    <td>{{$item->observacion}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
        @if ($viewData['orden'] == 'formulario' && !$viewData['archivo'] )
        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Tipo de Formulario</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <a href="{{ route('afiliado.expediente-archivo',['afiliado_id'=>$viewData['afiliado']->id, 'orden'=>'formulario', 'archivo'=>'nueva-alta-modificacion'])}}">Afiliacion - Modificaciones</a>
                    </td>
                </tr>
                <tr>
                    <td>
                        <a href="{{ route('afiliado.expediente-archivo',['afiliado_id'=>$viewData['afiliado']->id, 'orden'=>'formulario', 'archivo'=>'alta-baja'])}}">Altas y Bajas</a>
                    </td>
                </tr>
                <tr>
                    <td>
                        <a href="{{ route('afiliado.expediente-archivo',['afiliado_id'=>$viewData['afiliado']->id, 'orden'=>'formulario', 'archivo'=>'reintegro'])}}">Reintegro</a>
                    </td>
                </tr>
                <tr>
                    <td>
                        <a href="{{ route('afiliado.expediente-archivo',['afiliado_id'=>$viewData['afiliado']->id, 'orden'=>'formulario', 'archivo'=>'orden-pago'])}}">Orden de Pago</a>
                    </td>
                </tr>
                <tr>
                    <td>
                        <a href="{{ route('afiliado.expediente-archivo',['afiliado_id'=>$viewData['afiliado']->id, 'orden'=>'formulario', 'archivo'=>'aviso-internacion'])}}">Aviso Internacion</a>
                    </td>
                </tr>
                <tr>
                    <td>
                        <a href="{{ route('afiliado.expediente-archivo',['afiliado_id'=>$viewData['afiliado']->id, 'orden'=>'formulario', 'archivo'=>'certificado-estudio'])}}">Certificado de Estudio</a>
                    </td>
                </tr>
            </tbody>
        </table>
        @endif
        @if ($viewData['archivo'] == 'nueva-alta-modificacion')
        <table class="table">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Tipo de Formulario</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td><a href="{{route('afiliado-movimiento.show',['id'=>$item['id']])}}">{{$item['updated_at']->format('d/m/Y')}}</a></td>
                        <td>{{$item['descripcion']}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif
        @if ($viewData['archivo'] == 'certificado-estudio')
        <table class="table">
            <thead class="thead-dark">
                <tr>
                    <th>Tipo de Formulario</th>
                    <th>Fecha Vencimiento</th>
                    <th>Archivo</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td>certificado-estudio</td>
                        <td>
                            {{$item['fecha_vencimiento']}}
                        </td>
                        <td>
                            @if ($item->path)
                            <a href="{{route('open-file.index',['path' => str_replace('documentos/','',$item->path)])}}" target="_blank" >{{$item->name}}</a>
                            @endif
                        </td>
                        <td>
                            <a class="btn btn-primary" href="{{route('afiliado.certificado-estudio.show',['afiliado_id'=>$item['afiliado_id'],'certificado_estudio_id' => $item['id']])}}" target="_blank" >Detalle</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif
        @if ($viewData['archivo'] == 'reintegro')
        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Formularios Reintegro</th>
                    <th>Monto Otorgado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                <tr>
                    <td>{{$item['updated_at']->format('d/m/Y')}}</td>
                    <td>
                        <a href="{{ route('afiliado.formularios.reintegro.show',['afiliado_id'=>$viewData['afiliado']->id,'reintegro_id'=>$item->id])}}">{{$item->updated_at->format('d/m/Y')}}</a>
                    </td>
                    <td>
                        {{$item->monto_otorgado}}
                    </td>
                </tr>    
                @endforeach
            </tbody>
        </table>
        @endif
        @if ($viewData['archivo'] == 'orden-pago')
        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Formularios Orden de Pago</th>
                    <th>Monto Otorgado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                
                <tr>
                    <td>{{$item['updated_at']->format('d/m/Y')}}</td>
                    <td>
                        <a href="{{route('open-file.index',['path' => str_replace('documentos/','',$item['file_path'])])}}" target="_blank" >{{$item['file_name']}}</a>
                    </td>
                    <td>
                        {{$item->monto}}
                    </td>
                </tr>    
                @endforeach
            </tbody>
        </table>
        @endif
        @if ($viewData['archivo'] == 'aviso-internacion')
        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha Aviso</th>
                    <th>Fecha Internacion</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                
                <tr>
                    <td>{{( new \DateTime($item['fecha_mail']))->format('d/m/Y')}}</td>
                    <td>{{( new \DateTime($item['fecha_internacion']))->format('d/m/Y')}}</td>
                    <td>
                        <a class="btn btn-primary" href="{{route('aviso-internacion.show',['id'=>$item['id']])}}">Ver</a>
                    </td>
                </tr>    
                @endforeach
            </tbody>
        </table>
        @endif
        @if (count($viewData['items']))
        <div class="mb-3 mr-4 ml-4 fixed-bottom">
            {{ $viewData['items']->links() }}
        </div>
        @endif
    </div>

    @include('App.Afiliado.Expediente.ModalSubirArchivo');
</x-app-layout>