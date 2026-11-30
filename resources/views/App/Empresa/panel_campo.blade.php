<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel Campos de Empresas
        </h2>
    </x-slot>
    <div class="container bg-white border my-2">
        <div class="float-right m-2">
            <a class="btn btn-success" href="{{route('empresa.create-campo',['submit' => 'empresas-cargadas'])}}">Alta Nuevo Campo</a>
        </div>
        <table class="table">
            <thead class="thead-dark">
                <tr>
                    <th>Codigo</th>
                    <th>Descripcion</th>
                    <th>Fecha Alta</th>
                    <th>Fecha Aprobacion Presidencia</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td>{{$item['codigo']}}</td>
                        <td>{{$item['descripcion']}}</td>
                        <td>{{$item['fecha_alta'] ? (\DateTime::createFromFormat('Y-m-d',$item['fecha_alta']))->format('d-m-Y') : ''}}</td>
                        <td>{{$item['fecha_aprobacion'] ? (\DateTime::createFromFormat('Y-m-d',$item['fecha_aprobacion']))->format('d-m-Y') : ''}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>