<!-- Modal -->
<div class="modal fade" id="modal_date_archivo_enviado_sss" role="dialog" aria-labelledby="modal_date_archivo_enviado_sss_label" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal_date_archivo_enviado_sss_label">Periodo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <form id="form_file_import_sss_archivo_enviado" action=""  method="POST" enctype="multipart/form-data">
                    @csrf
                    <input id="modal_date_archivo_enviado_sss" name="fecha" type="month" /><br/>
                    <input hidden type="file" id="input_file_import_sss_archivo_enviado" name="input_file_import_sss_archivo_enviado" />
                </form>
            </div>
            <div class="modal-footer">
                <button id="btn_modal_date_archivo_enviado_sss" type="button" class="btn btn-success">Cargar</button>
                <button id="btn_moda_date_aceptados_rechazados_sss-close" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    let routeImportarArchivoEnviadoSSS = "{{route('file-sss-exportacion.importar-enviado')}}";
    $('#btn_modal_date_archivo_enviado_sss').click(function() {
        $('#input_file_import_sss_archivo_enviado').click();
    });

    $('#input_file_import_sss_archivo_enviado').change(function() {
        let route = routeImportarArchivoEnviadoSSS.replace('p_fecha',$('#modal_date_archivo_enviado_sss').val());
        
        if ($('#input_file_import_sss_archivo_enviado').val() != '') {
            $('#form_file_import_sss_archivo_enviado').attr('action', route);
            $('#form_file_import_sss_archivo_enviado').submit();
        }
    });
</script>