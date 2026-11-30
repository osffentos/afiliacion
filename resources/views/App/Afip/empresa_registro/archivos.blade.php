<x-app-layout>
  <?php 
    if ($viewData['tipo'] != 'EXTRACTO-DIARIO') {
      // Create a new MessageBag instance flashed to the session.
      $messageBag = session()->get('messageBag') ?? new Illuminate\Support\MessageBag;
      request()->session()->flash('messageBag', $messageBag);
      $messageBag->add('warning', 'Maxima cantidad de archivos por importacion: 20');
    }
  ?>
  <x-slot name="header">
    <h2>
      AFIP - DDJJ Empresas   - Archivos
    </h2>
  </x-slot>
  
  <div class="container">
      <?php 
        $route = route('afip.empresa-ddjj.importar');
      ?>
      <form id="f_afip_aportes_archivo" action="{{$route}}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" hidden name="archivos[]" id="i_afip_archivo" onchange="$('#b_afip_archivo').prop('disabled',true);$('#f_afip_aportes_archivo').submit();" multiple="multiple"/>
        <button type="button" class="btn btn-success float-right my-3" id="b_afip_archivo" onclick="$('#i_afip_archivo').click();">Importar Archivo</button>
      </form>
      <table class="table mt-4">
          <thead class="thead-dark">
            <tr>
              <th scope="col">Fecha</th>
              <th scope="col">Nombre</th>
              <th scope="col"></th>
            </tr>
          </thead>
          <tbody>
              @foreach ($viewData['items'] as $item)
              <tr>
                <td>{{ date('d/m/Y', strtotime($item['fecha'])) }}</td>
                <td>
                  <a href="#" onclick="window.open('{{route('afip.empresa-ddjj.open-file',['path'=>$item['path']]) }}');return false;">{{$item['nombre']}}</a>
                </td>
                <td><a class="btn btn-danger float-right" href="{{route('afip.empresa-ddjj.delete-file', ['id' => $item['id']])}}" onclick="return confirm('Esta por eliminar el archivo {{$item['name']}} con fecha {{$item['fecha']}} ¿Desea continuar?')">Eliminar</a></td>
              </tr>
              @endforeach
          </tbody>
      </table>
      <div class="mb-3">
        {{ $viewData['items']->links() }}
      </div>
  </div>
</x-app-layout>