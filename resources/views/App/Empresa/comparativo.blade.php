<x-app-layout>
    <?php
        session(['referer'=> url()->full()]);
        $view_id = 'comparativo_empresa_afip_osffentos';
        //dd($viewData['items'][0]);
    ?>
    <style>
        #table_{{$view_id}} td, #table_{{$view_id}} th, #table_{{$view_id}} tr {
            min-width:100%;
            white-space:nowrap;
        }
        #table_{{$view_id}} table {
            height: 100%;
        }
    </style>
    <x-slot name="header">
      <h2>
        Comparativo - AFIP / OSFFENTOS
      </h2>
    </x-slot>
    <div class="shadow p-3 my-3 bg-white rounded">
        <form method="GET" action="{{route('empresa.comparativo')}}" >
            <div class="input-group mb-3" style="width: 400px;">
                <input type="text" class="form-control" placeholder="CUIT | Denominacion" aria-label="Recipient's username" aria-describedby="basic-addon2" name="search">
                <div class="input-group-append">
                  <button class="btn btn-success" type="submit">Buscar</button>
                </div>
              </div>
        </form>
        <div class="table-responsive spacious-container" data-fl-scrolls>
            <table class="table" id="table_{{$view_id}}">
                <thead class="thead-dark">
                    <th>CUIT</th>
                    <th>OSFFENTOS Fantasia</th>
                    <th>OSFFENTOS Denominacion</th>
                    <th>AFIP Denominacion</th>
                </thead>
                <tbody>
                    @foreach ($viewData['items'] as $item)
                        <tr>
                            <td>{{$item['cuit']}}</td>
                            <td>{{$item['fantasia_osffentos']}}</td>
                            <td>{{$item['denominacion_osffentos']}}</td>
                            <td>{{$item['denominacion_afip'] ? $item['denominacion_afip'] : 'Sin Datos'}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $viewData['items']->withQueryString()->links() }}
        </div>
    </div>
</x-app-layout>