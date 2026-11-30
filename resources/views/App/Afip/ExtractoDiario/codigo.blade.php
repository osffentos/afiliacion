<x-app-layout>
    <x-slot name="header">
      <h2>
        AFIP - Extracto Diario - Codigos
      </h2>
    </x-slot>
    <div class="shadow p-3 my-3 bg-white rounded">
        <form method="POST" action="{{route('afip.extracto-diario.codigo-post')}}">
            @csrf
            <table class="table">
                <thead class="thead-dark">
                    <th>Fecha</th>
                    <th>Debito / Credito</th>
                    <th>Concepto</th>
                    <th>Descripcion</th>
                    <th>Importe</th>
                    <th></th>
                </thead>
                <tbody>
                    @foreach ($viewData['items'] as $item)
                        <tr>
                            <td>{{$item['fecha']}}</td>
                            <td>{{$item['indicador_db_cr']}}</td>
                            <td><input class="form-control" name="codigo[]" readonly value="{{$item['concepto']}}" /></td>
                            <td><input class="form-control" name="descripcion[]" required/> </td>
                            <td>{{number_format(substr_replace( $item['transferencia'], '.', (strlen($item['transferencia'])-2), 0 ),2,',','.')}}</td>
                            <td>
                                @if ($item['imagen_path'])
                                <a href="#" onclick="window.open('{{route('afip.open-file',['path'=>$item['imagen_path']]) }}');return false;">Imagen</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <button type="submit" class="btn btn-success float-right">Aceptar</button>
            <div style="clear: both;"></div>
        </form>
    </div>
    <script type="text/javascript">
        alert('Debe completar las descripciones de los codigos.');
    </script>
</x-app-layout>