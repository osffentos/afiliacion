<x-app-layout>
  <x-slot name="header">
    <h2>
      S. S. Salud - Archivos Novedades 
    </h2>
  </x-slot>
  
  <div class="container">
    <button class="btn btn-success float-right my-3" data-toggle="modal" data-target="#modal_date_novedades_sss">Importar Archivo</button>
    <table class="table mt-4">
        <thead class="thead-dark">
          <tr>
            <th scope="col">Periodo</th>
            <th scope="col">Nombre</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($viewData['file_sss'] as $item)
            <tr>
              <td>{{date("m/Y", strtotime($item->fecha))}}</td>
              <td>
                <a target="blank_" href="{{ route('open-file.sss-index',['path'=>str_replace('importSSS/','',$item->path)]) }}">{{$item['name']}}</a>
              </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>