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
      AFIP - 
      @switch($viewData['tipo'])
          @case('HFTRANSF-DGI')
              Transferencias Diarias
              @break
          @case('DDJJ-NOMINAS')
              DDJJ Nominas
              @break
          @case('HFTEX')
              Transferencias Externas
              @break
          @case('DDJJ-PADRON')
              DDJJ Padron
              @break
          @case('EXTRACTO-DIARIO')
              Extracto Diario
            @break
          @case('OSSE')
            O.S.S.E.
            @break
          @default
      @endswitch
      - Archivos
    </h2>
  </x-slot>
  
  <div class="container">
      <?php 
        $route = null;
        if ($viewData['tipo'] == 'EXTRACTO-DIARIO') {
          $route = route('afip.extracto-diario.importar');
        } else {
          $route = route('afip.importar',['tipo'=>$viewData['tipo']]);
        }
      ?>
      @if ($viewData['tipo'] == 'EXTRACTO-DIARIO')
        <button class="btn btn-success float-right m-3" data-toggle="modal" data-target="#modal_form_extracto_diario">Importar Imagen</button>
      @endif
      <form id="f_afip_aportes_archivo" action="{{$route}}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" hidden name="archivos[]" id="i_afip_aportes_archivo" onchange="$('#b_afip_aportes_archivo').prop('disabled',true);$('#f_afip_aportes_archivo').submit();" multiple="multiple"/>
        <button type="button" class="btn btn-success float-right my-3" id="b_afip_aportes_archivo" onclick="$('#i_afip_aportes_archivo').click();">Importar Archivo</button>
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
                <td>{{ $item->tipo == 'EXTRACTO-DIARIO-IMAGEN' ? date('m/Y', strtotime($item['fecha'])) : date('d/m/Y', strtotime($item['fecha'])) }}</td>
                <td>
                  <a href="#" onclick="window.open('{{route('afip.open-file',['path'=>$item['path']]) }}');return false;">{{$item['name']}}</a>
                </td>
                <td><a class="btn btn-danger float-right" href="{{route('afip.delete-file', ['id' => $item['id']])}}" onclick="return confirm('Esta por eliminar el archivo {{$item['name']}} con fecha {{$item['fecha']}} ¿Desea continuar?')">Eliminar</a></td>
              </tr>
              @endforeach
          </tbody>
      </table>
      <div class="mb-3">
        {{ $viewData['items']->links() }}
      </div>
  </div>
  @include('App.Modals.form-extracto-diario',[
      'id_form' => 'extracto_diario',
      'action' => route('afip.extracto-diario.importar'),
      'title' => 'AFIP - EXTRACTO DIARIO'
  ])
</x-app-layout>