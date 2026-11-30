<x-app-layout>
    <x-slot name="header">
        <h2>
            AFIP - RIO IV EMOS - Archivos
        </h2>
    </x-slot>

    <div class="container">
        <div class="row">
            <div class="col-4">
                <div class="input-group float-left">
                    <input id="fechaReporte" type="month" class="form-control" style="max-width: min-content;">
                    <div class="input-group-append">
                        <a class="btn btn-success" href="#" id="reporte">Reporte</a>
                    </div>
                </div>
            </div>
            <div class="col-8">
                <button class="btn btn-success float-right ml-2" data-toggle="modal"
                    data-target="#modal_form_date_file_f_aportes_rio4" onclick="$('#type_emos').val('892 aportes'); $('#modal_form_date_file_f_aportes_rio4_label').text('892 APORTES - RIO IV');">
                    Imp. Aportes (892)
                </button>
                <button class="btn btn-success float-right ml-2" data-toggle="modal"
                    data-target="#modal_form_date_file_f_aportes_rio4" onclick="$('#type_emos').val('896 familiares a cargo'); $('#modal_form_date_file_f_aportes_rio4_label').text('896 FAMILIARES A CARGO - RIO IV');">
                    Imp. Fam. a Cargo (896)
                </button>
                <button class="btn btn-success float-right ml-2" data-toggle="modal"
                    data-target="#modal_form_date_file_f_aportes_rio4" onclick="$('#type_emos').val('915 contribuciones'); $('#modal_form_date_file_f_aportes_rio4_label').text('915 CONTRIBUCIONES - RIO IV');">
                    Imp. Contribuciones (915)
                </button>                
            </div>
            <div class="col-12 mt-2">
                <button class="btn btn-primary float-right ml-2" data-toggle="modal"
                    data-target="#modal_form_date_file_f_aportes_rio4" onclick="$('#type_emos').val('SAC aportes'); $('#modal_form_date_file_f_aportes_rio4_label').text('892 APORTES - RIO IV');">
                    Imp. Aportes SAC (892)
                </button>
                <button class="btn btn-primary float-right" data-toggle="modal"
                    data-target="#modal_form_date_file_f_aportes_rio4" onclick="$('#type_emos').val('SAC contribuciones'); $('#modal_form_date_file_f_aportes_rio4_label').text('915 CONTRIBUCIONES - RIO IV');">
                    Imp. Contribuciones SAC (915)
                </button>
            </div>
        </div>
        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Fecha</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Nombre</th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td>{{ date('m/Y', strtotime($item['fecha'])) }}</td>
                        <td>{{ $item['type'] }}</td>
                        <td>
                            <a href="#"
                                onclick="window.open('{{ route('aportes.rio4.open-file', ['id' => $item['id']]) }}');return false;">{{ $item['name'] }}</a>
                        </td>
                        <td>
                            <a class="btn btn-danger float-right"
                                href="{{ route('aportes.rio4.delete-file-emos', ['id' => $item['id']]) }}"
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
    @include('App.Afip.Rio4.form-date-month-file-emos', [
        'id_form' => 'f_aportes_rio4',
        'action' => route('aportes.rio4.importar-emos'),
        'title' => '',
    ])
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
          window.open('/aportes/rio4/control-emos?submit=exportar&control=1&fecha='+year+'-'+month+'-'+day);
          window.open('/aportes/rio4/control-emos?submit=exportar&control=2&fecha='+year+'-'+month+'-'+day);
        }
      });
    </script>
</x-app-layout>
