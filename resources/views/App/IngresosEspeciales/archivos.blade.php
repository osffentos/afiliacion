<x-app-layout>
    <x-slot name="header">
        <h2>
            Ingresos Especiales - Archivos
        </h2>
    </x-slot>

    <div class="container">
        <div class="float-right my-2">
            <form id="formAportes" action="{{ route('ingresos-especiales.importar') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <input id="inputFile" type="file" hidden name="archivos[]"
                    onchange="$('#buttonSubmitAportes').prop('disabled',true);$('#formAportes').submit();"
                    multiple="multiple" />
                <button id="buttonSubmitAportes" type="button" class="btn btn-success float-right"
                    onclick="importarArchivoOnClick()">Importar Archivo</button>
                <div class="input-group mb-3 float-right" style="width: max-content;">
                    <div class="input-group-append">
                        
                    </div>
                </div>
            </form>
        </div>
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
                        <td>{{ date('m/Y', strtotime($item['fecha'])) }}</td>
                        <td>
                            <a href="#"
                                onclick="window.open('{{ route('ingresos-especiales.open-file', ['id' => $item['id']]) }}');return false;">{{ $item['name'] }}</a>
                        </td>
                        <td>
                            <a class="btn btn-danger float-right"
                                href="{{ route('ingresos-especiales.delete-file', ['id' => $item['id']]) }}"
                                onclick="return confirm('Esta por eliminar el archivo {{ $item['name'] }} con fecha {{ $item['fecha'] }} ¿Desea continuar?')">Eliminar</a>                            
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mb-3">
            {{ $viewData['items']->links() }}
        </div>
    </div>
	<script type="text/javascript">
        function importarArchivoOnClick() {
            $('#inputFile').click();
        }
	</script>
</x-app-layout>
