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
            O.S.S.E. - Archivos
        </h2>
    </x-slot>

    <div class="mx-auto" style="width: fit-content;">
        <div id="spinnerLoading" class="spinner-border text-primary d-none" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <div id="containerPage" class="container">
        <div class="row">
            <div class="col-4">
                <div class="input-group float-left">
                    <input id="fechaReporte" type="month" class="form-control" style="max-width: min-content;">
                    <div class="input-group-append">
                        <a class="btn btn-success" href="#" id="reporte">Reportes</a>
                    </div>
                </div>
                Reportes a descargar:<br/>
                1. Afiliados activos sin aportes<br/>2. Afiliados inactivos con aportes<!--<br/>3. Afiliados activos-->
            </div>
            <div class="col-8">
                <form id="formAportesOsse" action="{{ route('aportes.osse.importar') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input id="inputFileAportesOsse" type="file" hidden name="archivos[]"
                        onchange="$('#buttonSubmitAportesOsse').prop('disabled',true);$('#formAportesOsse').submit();"
                        multiple="multiple" />
                    <button id="buttonSubmitAportesOsse" type="button" class="btn btn-success float-right"
                        onclick="$('#inputFileAportesOsse').click();">Importar Archivo</button>
                </form>
                <a class="btn btn-primary mr-2 float-right" href="{{route('aportes.osse.enlazar-afiliado')}}" onclick="$('#containerPage').addClass('d-none'); $('#spinnerLoading').removeClass('d-none');">
                    Actualizar Vinculo de Aportes OSSE con Afiliados OSFFENTOS
                </a>
            </div>
        </div>
        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Periodo</th>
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
                                onclick="window.open('{{ route('aportes.osse.open-file', ['id' => $item['id']]) }}');return false;">{{ $item['name'] }}</a>
                        </td>
                        <td><a class="btn btn-danger float-right"
                                href="{{ route('aportes.osse.delete-file', ['id' => $item['id']]) }}"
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
				window.open('/aportes/osse/control?submit=exportar&control=1&fecha='+year+'-'+month+'-'+day);
				window.open('/aportes/osse/control?submit=exportar&control=2&fecha='+year+'-'+month+'-'+day);
                //window.open('/aportes/osse/control?submit=exportar&control=3&fecha='+year+'-'+month+'-'+day);
			}
		});
	</script>
</x-app-layout>
