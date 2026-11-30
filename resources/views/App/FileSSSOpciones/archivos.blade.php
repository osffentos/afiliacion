<x-app-layout>
  <x-slot name="header">
    <h2>
      S. S. Salud - Archivos Opciones
    </h2>
  </x-slot>
  
  <div class="container">
      <button class="btn btn-success float-right my-3" data-toggle="modal" data-target="#modal_date_opciones_sss">Importar Archivo</button>
      <table class="table mt-4">
          <thead class="thead-dark">
            <tr>
              <th scope="col">Periodo</th>
              <th scope="col">Nombre</th>
              <th scope="col">Tipo</th>
            </tr>
          </thead>
          <tbody>
              @foreach ($viewData['file_sss'] as $item)
              <tr>
                <td>{{date("m/Y", strtotime($item->fecha))}}</td>
                <td>
                  <a href="" onclick="window.open('{{route('open-file.sss-index',['path'=>str_replace('importSSS/','',$item->path)]) }}');return false;">{{$item['name']}}</a>
                </td>
                <td>{{$item['tipo']}}</td>
              </tr>
              @endforeach
          </tbody>
      </table>
  </div>

  <!-- Modal Search-->
  <div class="modal fade" id="modal_date_opciones_sss" role="dialog" aria-labelledby="modal_date_opciones_sss_label" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal_date_opciones_sss_label">Importacion Archivo Opciones</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form_file_import_sss_opciones" action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row no-gutters">
                      <div class="col-12 col-md-6 p-2">
                        <label>Periodo</label>
                        <input id="fOpcinesPeriodo" class="form-control" name="fecha" type="month" required/><br/>
                      </div>
                      <div class="col-12 col-md-6 p-2">
                        <label>Tipo</label>
                        <select id="fOpcionesTipo" class="form-control" name="tipo" required >
                          <option value="" hidden>Seleccionar</option>
                          <option value="rg_a">RG (a) - Altas</option>
                          <option value="rg_b">RG (b) - Bajas</option>
                          <option value="rg_e">RG (e) - Expediente</option>
                          <option value="m_a">M (a) - Altas</option>
                          <option value="m_b">M (b) - Bajas</option>
                          <option value="m_n">M (n)- Adhesion Afip</option>
                          <option value="m_b15">M (b15) - Bajas Afip</option>
                          <option value="m_ef">M (ef) - Efector Social</option>
                          <option value="m_fa">M (fa) - Familiar</option>
                        </select>
                      </div>
                    </div>
                    <input hidden type="file" id="input_file_import_sss_opciones" name="input_file_import_sss_opciones" required/>
                </form>
            </div>
            <div class="modal-footer">
                <button id="btn_modal_date_opciones_sss" type="button" class="btn btn-success">Cargar</button>
                <button id="btn_moda_date_opciones_sss-close" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
  </div>

  <script type="text/javascript">
    let route = "{{route('file-sss-opciones.import')}}";
    $('#btn_modal_date_opciones_sss').click(function() {
      if ($('#fOpcinesPeriodo').val() == '') {
        alert('Debe ingresar el periodo');
      } else if ($('#fOpcionesTipo').val() == '') {
        alert('Debe seleccionar el tipo');
      } else {
        $('#input_file_import_sss_opciones').click();
      }
    });

    $('#input_file_import_sss_opciones').change(function() {

      if ($('#input_file_import_sss_opciones').val() != '') { 
        $('#form_file_import_sss_opciones').attr('action', route);
        $('#form_file_import_sss_opciones').submit();
      }
    });
  </script>
</x-app-layout>