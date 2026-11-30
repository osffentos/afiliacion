<x-app-layout>
    <x-slot name="header">
      <h2>
        S. S. Salud - Archivos Desempleo
      </h2>
    </x-slot>
    
    <div class="container">
      <a class="btn btn-success float-right my-3" href="{{route('file-sss-desempleo.crear')}}">Importar Archivo</a>
      <table class="table mt-4">
          <thead class="thead-dark">
            <tr>
              <th scope="col">Periodo</th>
              <th scope="col">Tipo</th>
              <th scope="col">Archivo - Capitas Pagar Seg. Desemp.</th>
              <th scope="col">Archivo - Afiliados</th>
            </tr>
          </thead>
          <tbody>
              @foreach ($viewData['archivos'] as $item)
              <tr>
                <td>{{date("m/Y", strtotime($item->fecha))}}</td>
                <td>{{$item['tipo']}}</td>
                <td>
                    <a target="blank_" href="{{ route('open-file.sss-index',['path'=>str_replace('importSSS/','',$item->path)]) }}">{{$item['name']}}</a>
                </td>
                <td>
                    <a target="blank_" href="{{ route('open-file.sss-index',['path'=>str_replace('importSSS/','',$item->file_sss_desempleo_afiliado_path)]) }}">{{$item['file_sss_desempleo_afiliado_name']}}</a>
                </td>
              </tr>
              @endforeach
          </tbody>
      </table>
  </x-app-layout>