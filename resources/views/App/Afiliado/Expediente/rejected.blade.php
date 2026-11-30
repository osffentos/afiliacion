<x-app-layout>

    <x-slot name="header">
        @include('App.Partials.navbar-afiliado', [
            'action'=>'afiliado-show',
            'active'=>'expediente',
            'afiliado_id'=>$viewData['afiliado']->id,
            'userRole'=>Illuminate\Support\Facades\Auth::user()->role,
            'filial_code'=>$viewData['afiliado']['filial_code'],
            ])
    </x-slot>

    <div class="container">
        
        <div class="position-relative mt-4">
            <h2><u>{{$viewData['afiliado']->apellido_nombre}}</u></h2>
            <a class="btn btn-primary mr-2 position-absolute" style="right: 0; bottom: 0;" href="{{route('afiliado.expediente',['afiliado_id'=>$viewData['afiliado']->id, 'orden'=>'fecha'])}}">Aprobados</a>
        </div>
            

        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Tipo Documento</th>
                    <th>Nombre</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['files'] as $item)
                <tr>
                    <td>{{$item['created_at']->format('d/m/Y')}}</td>
                    <td>{{$viewData['tipo_file'][$item->tipo_file_id-1]->descripcion}}</td>
                    <td><a href="{{route('open-file.index',['path' => str_replace('documentos/','',$item->path)])}}" target="_blank" >{{$item->name}}</a></td>
                    <td class="text-center">
                        <a class="btn btn-success" href="{{route('afiliado.expediente-rejected.aprobar',['afiliado_id'=>$viewData['afiliado']->id,'file_id'=>$item->id])}}">Aprobar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-app-layout>