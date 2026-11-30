<x-app-layout>
    <?php
    // Create a new MessageBag instance flashed to the session.
    $messageBag = session()->get('messageBag') ?? new Illuminate\Support\MessageBag();
    request()
        ->session()
        ->flash('messageBag', $messageBag);
    $messageBag->add('warning', 'Maxima cantidad de archivos por importacion: 20');
    ?>
    <x-slot name="header">
        <h2>
            Justo Daract - Archivos
        </h2>
    </x-slot>

    <div class="container">
        <div class="row">
            <div class="col-6">
                <div class="input-group float-left">
                    <input id="fechaReporte" type="month" class="form-control" style="max-width: min-content;">
                    <div class="input-group-append">
                        <a class="btn btn-success" href="#" id="reporte">Reporte</a>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <form id="formAportes" action="{{ route('aportes.justo-daract.importar') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="input-group mb-3 float-right" style="width: max-content;">
                        <input id="archivoFecha" name="fecha" type="month" class="form-control">
                        <div class="input-group-append">
                            <input id="inputFileAportes" type="file" hidden name="archivos[]"
                                onchange="$('#buttonSubmitAportes').prop('disabled',true);$('#formAportes').submit();"
                                multiple="multiple" />
                            <input id="inputFileSAC" type="file" hidden name="archivosSAC[]"
                                onchange="$('#buttonSubmitAportes').prop('disabled',true);$('#formAportes').submit();"
                                multiple="multiple" />
                            <button id="buttonSubmitAportes" type="button" class="btn btn-success float-right"
                                onclick="importarArchivoOnClick()">Importar Aporte</button>
                            <button id="buttonSubmitAportes" type="button" class="btn btn-primary float-right"
                                onclick="importarArchivoSACOnClick()">Importar SAC</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Periodo</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Nombre</th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td>{{ date('m/Y', strtotime($item['fecha'])) }}</td>
                        <td>{{$item['tipo']}}</td>
                        <td>
                            <a href="#"
                                onclick="window.open('{{ route('aportes.justo-daract.open-file', ['id' => $item['id']]) }}');return false;">{{ $item['name'] }}</a>
                        </td>
                        <td><a class="btn btn-danger float-right"
                                href="{{ route('aportes.justo-daract.delete-file', ['id' => $item['id']]) }}"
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
            if (!$('#archivoFecha').val()) {
                alert('Debe ingresar un periodo');
            } else {
                $('#inputFileAportes').click();
            }            
        }

        function importarArchivoSACOnClick() {
            if (!$('#archivoFecha').val()) {
                alert('Debe ingresar un periodo');
            } else {
                $('#inputFileSAC').click();
            }            
        }

		$('#reporte').click(function(e) {
			e.preventDefault();
			let fecha = $('#fechaReporte').val();
			if (!fecha) {
				alert('Debe ingresar una fecha');
			} else {
				console.log(fecha);
				let year = Number(fecha.substring(0,4));
				let month = Number(fecha.substring(5,7));
				let day = new Date(year, month, 0).getDate();

				month = String(month);
				month = month.length == 1 ? '0'+month : month;
				window.open('/aportes/justo-daract/control?submit=exportar&control=1&fecha='+year+'-'+month+'-'+day);
				window.open('/aportes/justo-daract/control?submit=exportar&control=2&fecha='+year+'-'+month+'-'+day);
			}
		});
	</script>
</x-app-layout>
