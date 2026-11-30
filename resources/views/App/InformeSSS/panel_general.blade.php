<x-app-layout>
    <x-slot name="header">
      <h2>
        SSS - Panel General
      </h2>
    </x-slot>
    <div class="shadow p-3 my-3 bg-white rounded">
        <table class="table">
            <thead class="thead-dark">
                <th>Cuil</th>
                <th>Apellido Nombre</th>
                <th>Fecha</th>
                <th>Envio</th>
                <th>Acept. Recha.</th>
                <th>Novedad</th>
                <th>Opcion</th>
                <th>Desempleo</th>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td>
                            @if ($item['id'])
                                <a target="_blank" href="{{route('afiliado.show', ['afiliado_id' => $item['id']])}}">{{$item['cuil']}}</a>
                            @else
                                {{$item['cuil']}}
                            @endif
                        </td>
                        <td>{{$item['apellido_nombre']}}</td>
                        <td>{{$item['fecha']}}</td>
                        <td>@if ($item['envio']) <span class="btn btn-success"><b>o</b></span> @else <span class="btn btn-danger">x</span> @endif</td>
                        <td>@if ($item['aceptado_rechazado']) <span class="btn btn-success"><b>o</b></span> @else <span class="btn btn-danger">x</span> @endif</td>
                        <td>@if ($item['novedad']) <span class="btn btn-success"><b>o</b></span> @else <span class="btn btn-danger">x</span> @endif</td>
                        <td>@if ($item['opcion']) <span class="btn btn-success"><b>o</b></span> @else <span class="btn btn-danger">x</span> @endif</td>
                        <td>@if ($item['desempleo']) <span class="btn btn-success"><b>o</b></span> @else <span class="btn btn-danger">x</span> @endif</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">
            {{ $viewData['items']->withQueryString()->links() }}
        </div>
    </div>
</x-app-layout>