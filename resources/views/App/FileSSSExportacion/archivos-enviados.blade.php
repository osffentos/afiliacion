<x-app-layout>
  <x-slot name="header">
    <h2>
      S. S. Salud - Importacion archivo enviado a la SSS
    </h2>
  </x-slot>
  
  <div class="container">
    
      <form id="form_file_import_sss_archivo_enviado" action=""  method="POST" enctype="multipart/form-data">
          @csrf          
          <input hidden type="file" id="input_file_import_sss_archivo_enviado" name="input_file_import_sss_archivo_enviado" />
          <button type="button" class="btn btn-success float-right my-3" onclick="$('#input_file_import_sss_archivo_enviado').click()">Importar</button>
      </form>
      

      <table class="table mt-4">
          <thead class="thead-dark">
            <tr>
              <th>Periodo</th>
              <th scope="col">Nombre</th>
              <th scope="col">Tipo</th>
              <th scope="col"></th>
            </tr>
          </thead>
          <tbody>
              @foreach ($viewData['file_sss'] as $item)
              <tr>
                <td>{{ 
                  $item['periodo'] ?
                  \DateTime::createFromFormat('Y-m-d', $item['periodo'])->format('m/Y') : '' }}</td>
                <td>
                  <a target="blank_" href="{{ route('open-file.sss-index',['path'=>str_replace('importSSS/','',$item->path)]) }}">{{$item['name']}}</a>
                </td>
                <td>{{$item->tipo}}</td>
                <td><a class="btn btn-danger float-right" href="{{route('file-sss-exportacion.delete-enviado',['id' => $item->id])}}">Delete</a></td>
              </tr>
              @endforeach
          </tbody>
      </table>
      <script>
        let routeImportarArchivoEnviadoSSS = "{{route('file-sss-exportacion.importar-enviado')}}";
        $('#input_file_import_sss_archivo_enviado').change(function() {
          let route = routeImportarArchivoEnviadoSSS.replace('p_fecha',$('#modal_date_archivo_enviado_sss').val());
          
          if ($('#input_file_import_sss_archivo_enviado').val() != '') {
              $('#form_file_import_sss_archivo_enviado').attr('action', route);
              $('#form_file_import_sss_archivo_enviado').submit();
          }
      });
      </script>
  </div>
</x-app-layout>