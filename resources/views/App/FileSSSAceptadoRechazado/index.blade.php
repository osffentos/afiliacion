<x-app-layout>
    <x-slot name="header">
        <h2>
            S. S. Salud - Archivos Aceptados y Rechazados
        </h2>
    </x-slot>

    <div class="container">
        <form id="form_file_import_sss_aceptado_rechazado" action="{{ route('file-sss-aceptados-rechazados.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input hidden type="file" id="input_file_import_sss_aceptado_rechazado" name="input_file_import_sss_aceptado_rechazado" />
            <button class="btn btn-success float-right my-3" type="button"
                onclick="$('#input_file_import_sss_aceptado_rechazado').click();">Importar: Archivo Aceptados y
                Rechazados</button>
        </form>

        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Periodo</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Tipo</th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['file_sss'] as $item)
                    <tr>
                        <td>{{ date('m/Y', strtotime($item->fecha)) }}</td>
                        <td>
                            <a target="blank_"
                                href="{{ route('open-file.sss-index', ['path' => str_replace('importSSS/', '', $item->path)]) }}">{{ $item['name'] }}</a>
                        </td>
                        <td>{{ $item->tipo }}</td>
                        <td><a class="btn btn-danger float-right"
                                href="{{ route('file-sss-aceptados-rechazados.delete', ['fileId' => $item->id]) }}">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <script>
            $('#input_file_import_sss_aceptado_rechazado').change(function() {
              $('#form_file_import_sss_aceptado_rechazado').submit();
            });
        </script>
    </div>
</x-app-layout>
