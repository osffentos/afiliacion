<!-- Modal -->
<div class="modal fade" id="modal_date_aceptados_rechazados_sss" role="dialog" aria-labelledby="modal_date_aceptados_rechazados_sss_label" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal_date_aceptados_rechazados_sss_label">Periodo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <form id="form_file_import_sss_aceptado_rechazado" action=""  method="POST" enctype="multipart/form-data">
                    @csrf
                    <input id="modal_date_aceptados_rechazados_sss" name="fecha" type="month" /><br/>
                    <input hidden type="file" id="input_file_import_sss_aceptado_rechazado" name="input_file_import_sss_aceptado_rechazado" />
                </form>
            </div>
            <div class="modal-footer">
                <button id="btn_modal_date_aceptados_rechazados_sss" type="button" class="btn btn-success">Cargar</button>
                <button id="btn_moda_date_aceptados_rechazados_sss-close" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    let routeImportarAceptadosRechazadosSSS = "{{route('file-sss-aceptados-rechazados.import')}}";
    $('#btn_modal_date_aceptados_rechazados_sss').click(function() {
        $('#input_file_import_sss_aceptado_rechazado').click();
    });

    $('#input_file_import_sss_aceptado_rechazado').change(function() {
        let route = routeImportarAceptadosRechazadosSSS.replace('p_fecha',$('#modal_date_aceptados_rechazados_sss').val());
        
        if ($('#input_file_import_sss_aceptado_rechazado').val() != '') {
            $('#form_file_import_sss_aceptado_rechazado').attr('action', route);
            $('#form_file_import_sss_aceptado_rechazado').submit();
        }
    });
</script>