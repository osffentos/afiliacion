<x-app-layout>
    <?php 
        $user = Illuminate\Support\Facades\Auth::user();
        
        if ($user->email == 'afiaportes') {
            $userRole = 10;
        } else {
            $userRole = $user->role; 
        }
    ?>
    <x-slot name="header">
        @include('App.Partials.navbar-afiliado', [
            'action'=>'afiliado-show',
            'active'=>'historial-a/b',
            'afiliado_id'=>$viewData['afiliado']->id,
            'userRole'=>$user->role,
            'filial_code'=>$viewData['afiliado']['filial_code'],
            ])
    </x-slot>
    <h3 class="mt-4 text-center"><u>
        Fechas SSS Presentacion<br/>
        @if ($viewData['tipo'] == 'historial')
            Altas - Bajas - Modificaciones
        @endif
        {{$viewData['tipo'] == 'alta' ? 'Altas ' : ''}}
        {{$viewData['tipo'] == 'baja' ? 'Bajas ' : ''}}
        {{$viewData['tipo'] == 'modificacion' ? 'Modificaciones ' : ''}}
    </u></h3>
    <div class="mt-4">
        <a class="text-center" href={{route('afiliado.show', ['afiliado_id'=>$viewData['afiliado']->id])}}>
            <h3>{{ $viewData['afiliado']->apellido_nombre}}</h3>
            <h3>{{$viewData['afiliado']->cuil}}</h3>
        </a>
    </div>
    @if ($userRole == 10 || $userRole == 0)
    <div class="d-flex justify-content-center mt-4">
        <?php if (!isset($viewData['item'])) $viewData['item'] = false; ?>
        <form class="max-w-md w-100 mb-3" id="formRegister" method="POST" action="{{ route('alta-baja-afiliado-sss.store') }}">
            @csrf
            @if($viewData['item'])
                @method('PUT')
            @endif
            <div>
                <label for="motivo">Motivo</label>
                <textarea id="motivo" class="form-control" style="resize: none;" rows="5" name="motivo" autofocus>{{old('motivo')}}</textarea>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <label for="descripcion">Fecha</label>
                    <input required type="date" name="fecha" class="form-control" value="{{ old('fecha') }}"/>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <label for="descripcion">Accion</label>
                    <select name="tipo" class="form-control" required>
                        <option value="">Seleccionar</option>
                        <option value="alta" {{isset($viewData['tipo']) && $viewData['tipo'] == 'alta' ? 'selected=true' : ''}}>Alta</option>
                        <option value="baja" {{isset($viewData['tipo']) && $viewData['tipo'] == 'baja' ? 'selected=true' : ''}}>Baja</option>
                        <option value="modificacion" {{isset($viewData['tipo']) && $viewData['tipo'] == 'modificacion' ? 'selected=true' : ''}}>Modificacion</option>
                    </select>
                </div>
            </div>
            <input hidden value={{$viewData['afiliado']->id}} name="afiliado_id"/>
            <div class="flex items-center justify-end mt-4">
                <button type="button" class="btn btn-danger mr-2" onclick="window.history.back();">Cancelar</button>
                <button class="btn btn-success" type="submit">
                    Enviar
                </button>
            </div>
        </form>
    </div>
    @endif
    @if (isset($viewData['items']))
    <div class="container mt-4">
        <table class="table mb-3">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Tipo</th>
                    <th scope="col">Motivo</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Area Origen</th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                <tr>
                    <td>{{$item->tipo}} presentacion</td>
                    <td>{{$item->motivo}}</td>
                    <td>
                        <form id="abasUpdate" action="{{route('alta-baja-afiliado-sss.update',['id'=>$item['id'], 'action'=>'update'])}}" method="POST">
                            @csrf
                            <input hidden name="action" value="update" />
                            <input class="form-control" name="fecha" type="date" value="{{$item->fecha ? $item->fecha : ''}}" style="min-width: fit-content;"/>
                        </form>
                    </td>
                    <td>{{$item->user_create}}</td>
                    <td>
                        @if ($item['status'] == 'aprobado')
                            <div class="d-flex">
                                @if ($user->role == 0 || $user->role == 10)
                                <form id="abasDelete" action="{{route('alta-baja-afiliado-sss.update',['id'=>$item['id'], 'action'=>'delete'])}}" method="POST">
                                    @csrf
                                    <input hidden name="action" value="delete" />
                                    <button type="submit" class="btn btn-danger mx-1">Borrar</button>
                                </form>
                                <button type="submit" form="abasUpdate" class="btn btn-success mx-1">Guardar</button>
                                @endif
                            </div>
                        {{--
                            @if ($userRole == 0 || $userRole == 10)
                            <a class="btn {{$item['anulado'] ? 'btn-success' : 'btn-danger'}}" href="{{route('alta-baja-afiliado-sss.change-anulado',['id'=>$item['id']])}}">{{$item['anulado'] ? 'Restaurar' : 'Anular'}}</a>
                            @else
                                @if ($item['anulado'])
                            <button disabled class="btn btn-danger">Anulado</button>
                                @endif
                            @endif
                        --}}
                        @endif
                        <a class="btn btn-danger" href="{{route('alta-baja-afiliado-sss.delete', ['id' => $item['id']])}}">Eliminar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mb-3">
            {{ $viewData['items']->links() }}
        </div>
        @endif
    </div>
</x-app-layout>