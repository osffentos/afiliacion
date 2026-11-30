<!-- Modal -->
<div class="modal fade" id="modal_date_novedades_sss" role="dialog" aria-labelledby="modal_date_novedades_sss_label" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal_date_novedades_sss_label">Periodo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <form id="f_modal_date_novedades_sss" action="{{ route('file-sss.import') }}"  method="POST" enctype="multipart/form-data">
                    @csrf
                    <input id="inputDate_modal_date_novedades_sss" name="inputDate_modal_date_novedades_sss" type="month" />
                    <input hidden type="file" id="input_file_import_sss" name="input_file_import_sss" />
                </form>
            </div>
            <div class="modal-footer">
                <button id="btn_modal_date_novedades_sss" type="button" class="btn btn-success">Cargar</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    let routeImportarNovedadesSSS = "{{route('file-sss.import')}}";
    $('#btn_modal_date_novedades_sss').click(function() {
        $('#input_file_import_sss').click();
    });

    $('#input_file_import_sss').change(function() {
        let route = routeImportarAceptadosRechazadosSSS.replace('p_fecha',$('#inputDate_modal_date_novedades_sss').val());
        
        if ($('#inputDate_modal_date_novedades_sss').val() != '') {
            $('#f_modal_date_novedades_sss').submit();
        }
    });
</script>