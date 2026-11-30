<x-app-layout>
    <x-slot name="header">
        <h2>
            AFIP - Villa Mercedes - Archivos
        </h2>
    </x-slot>

    <div class="container mt-2">
        <div class="row">
            <div class="col-6">
                <div class="input-group float-left">
                    <input id="fechaReporte" type="month" class="form-control" style="max-width: min-content;">
                    <div class="input-group-append">
                        <a class="btn btn-success" href="#" id="reporte">Reportes</a>
                    </div>
                </div>
                Reportes a descargar:<br/>
                1. Afiliados activos sin aportes<br/>2. Afiliados inactivos con aportes<!--<br/>3. Afiliados activos-->
            </div>
            <div class="col-6">
                <button class="btn btn-success float-right" data-toggle="modal"
                    data-target="#modal_form_date_file_f_aportes_villa_mercedes">Importar</button>
            </div>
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
                                onclick="window.open('{{ route('aportes.villa-mercedes.open-file', ['id' => $item['id']]) }}');return false;">{{ $item['name'] }}</a>
                        </td>
                        <td><a class="btn btn-danger float-right"
                                href="{{ route('aportes.villa-mercedes.delete-file', ['id' => $item['id']]) }}"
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
    @include('App.Aportes.VillaMercedes.form-date-month-file', [
        'id_form' => 'f_aportes_villa_mercedes',
        'action' => route('aportes.villa-mercedes.importar'),
        'title' => 'APORTES - Villa Mercedes',
    ])
    <script type="text/javascript">
      $('#reporte').click(function(e) {
        e.preventDefault();
        let fecha = $('#fechaReporte').val();
        if (!fecha) {
          alert('Debe ingresar una fecha');
        } else {
          //console.log(fecha);
          let year = Number(fecha.substring(0,4));
          let month = Number(fecha.substring(5,7));
          let day = new Date(year, month, 0).getDate();
  
          month = String(month);
          month = month.length == 1 ? '0'+month : month;
          window.open('/aportes/villa-mercedes/control?submit=exportar&control=1&fecha='+year+'-'+month+'-'+day);
          window.open('/aportes/villa-mercedes/control?submit=exportar&control=2&fecha='+year+'-'+month+'-'+day);
          //window.open('/aportes/villa-mercedes/control?submit=exportar&control=3&fecha='+year+'-'+month+'-'+day);
        }
      });
    </script>
</x-app-layout>
