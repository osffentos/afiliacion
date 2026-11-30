<x-app-layout>
  <x-slot name="header">
    @include('App.Partials.navbar-afiliado', [
        'action'=>'afiliado-show',
        'active'=>'sss',
        'afiliado_id'=>$viewData['afiliado']->id,
        'userRole'=>Illuminate\Support\Facades\Auth::user()->role,
        'filial_code'=>$viewData['afiliado']['filial_code'],
        ])
  </x-slot>
  
  <div class="container">
      <table class="table mt-4">
          <thead class="thead-dark">
            <tr>
              <th scope="col">Fecha</th>
              <th scope="col">Nombre</th>
              <th scope="col"></th>
            </tr>
          </thead>
          <tbody>
              @foreach ($viewData['file_sss'] as $item)
              <tr>
                <td>{{date("d/m/Y", strtotime($item->fecha))}}</td>
                <td>{{$item->name}}</td>
                <td>
                  <a href="{{ route('afiliado.file-sss.detalle-afiliado',['afiliado_id'=>$viewData['afiliado']['id'],'file_sss_id'=>$item->file_sss_id])}}"  class="btn btn-primary">Ver Detalle</a>
                </td>
              </tr>
              @endforeach
          </tbody>
      </table>
  </div>
</x-app-layout>