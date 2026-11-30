<x-app-layout>
    <?php $user = Illuminate\Support\Facades\Auth::user() ?>
    <x-slot name="header">
        <h3>Lista de Aviso de Internaciones</h3>
    </x-slot>

    <div class="container">

        <form method="POST" action="{{route('aviso-internacion.post-list')}}" class="mt-4">
            @csrf

            <div style="width: max-content;">
                <h5><u>Fecha de Aviso:</u></h5>
                <div style="width: 200px;" class="float-left">
                    <label>Desde: </label>
                    <input type="date" class="form-control" name="start" value="{{$viewData['start']}}"/>
                </div>
                
                <div style="width: 200px;" class="float-left ml-2">
                    <label>Hasta: </label>
                    <input type="date" class="form-control" name="end" value="{{$viewData['end']}}"/>
                </div>
                <div style="clear: both;"></div>

                <button type="submit" class="btn btn-primary float-right mt-2">Filtrar</button>
                <div style="clear: both;"></div>
            </div>
        </form>

        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha Aviso</th>
                    <th>Fecha Internacion</th>
                    <th>Nro. Doc.</th>
                    <th>Ap. Nom.</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td>
                            @if ($item['file']['file_path'])
                            <a href="{{route('open-file.index',['path' => str_replace('documentos/','',$item['file']['file_path'])])}}" target="_blank" >
                                {{ (new \DateTime($item['fecha_mail']))->format('Y-m-d') }}
                            </a>
                            @else
                                {{ (new \DateTime($item['fecha_mail']))->format('Y-m-d') }}
                            @endif
                        </td>
                        <td>{{ (new \DateTime($item['fecha_internacion']))->format('Y-m-d') }}</td>
                        <td>{{$item['afiliado_numero_documento']}}</td>
                        <td>{{$item['afiliado_apellido_nombre']}}</td>
                        <td>
                            <a class="btn btn-success" target="_blank" href="{{route('aviso-internacion.show',['id'=>$item['id']])}}">
                                Detalle
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>