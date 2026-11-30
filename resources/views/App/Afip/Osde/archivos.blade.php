<x-app-layout>
  <x-slot name="header">
    <h2>
      OSDE - Archivos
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
        <a class="btn btn-success float-right" href="{{route('osde.importar-view')}}">Importar Archivo</a>
        <div style="clear: both;"></div>
      </div>
      <table class="table mt-4">
          <thead class="thead-dark">
            <tr>
              <th>Fecha</th>
              <th>Nombre</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
              @foreach ($viewData['items'] as $item)
              <tr>
                <td>{{$item['fecha']}}</td>
                <td>
                  <a href="#" onclick="window.open('{{route('osde.open-file',['path'=>$item['path']]) }}');return false;">{{$item['name']}}</a>
                </td>
                <td>
                  <a class="btn btn-success" href="{{route('osde.editar-view',['periodo' => $item['periodo']])}}">Editar</a>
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
				window.open('/aportes/osde/control?submit=exportar&control=1&fecha='+year+'-'+month+'-'+day);
				window.open('/aportes/osde/control?submit=exportar&control=2&fecha='+year+'-'+month+'-'+day);
			}
		});
	</script>
</x-app-layout>