<x-app-layout>
    <?php 
        $user = Illuminate\Support\Facades\Auth::user();

        $editing = isset($viewData['item']);
    ?>
    <x-slot name="header">
        <h3>Formulario Aviso Internacion</h3>
    </x-slot>

    <div class="shadow p-3 bg-white rounded mt-4 mx-4 mb-4">

        <div class="row no-gutters">
            <div class="col-12 col-md-4 px-4">
                <label>Afiliado Nro. Doc.</label>
                <input readonly class="form-control" ype="text" value="{{$viewData['item']['afiliado_numero_documento']}}"/>
            </div>

            <div class="col-12 col-md-4 px-4">
                <label>Afiliado Apellido y Nombre</label>
                <input readonly class="form-control" ype="text" value="{{$viewData['item']['afiliado_apellido_nombre']}}"/>
            </div>

            <div class="col-12 col-md-4 px-4">
                <label>Fecha de Aviso</label>
                <input readonly class="form-control" type="text" value="{{( new \DateTime($viewData['item']['fecham_mail']))->format('d/m/Y')}}"/>
            </div>

            <div class="col-12 col-md-4 px-4">
                <label>Fecha Internacion</label>
                <input readonly class="form-control" type="text" value="{{( new \DateTime($viewData['item']['fecham_internacion']))->format('d/m/Y')}}"/>
            </div>

            <div class="col-12 col-md-12 px-4">
                <label>Detalle</label>
                <textarea readonly class="form-control" rows="10">{{$viewData['item']['detalle']}}</textarea>
            </div>
        </div>

        <hr/>

        <div class="mx-auto" style="width: max-content;">
            <div class="text-center">
                <h5><b><u>Archivos</u></b></h5>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['item']['files'] as $key => $file)
                    <tr>
                        <td>
                            <a href="{{route('open-file.index',['path' => str_replace('documentos/','',$file->file_path)])}}" target="_blank" >{{$file->file_name}}</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if  ($user->role == 30)
        <a class="btn btn-warning float-right ml-2" href="{{ route('aviso-internacion.edit',['id'=>$viewData['item']['id']]) }}">Modificar</a>
        @endif
        <a class="btn btn-danger float-right" href="{{ route('novedades.get-index',['sub_page'=>'recibidas']) }}">Cancelar</a>
        <div style="clear: both;"></div> 

    </div>


</x-app-layout>