{{--
VARIABLES
    $id_form
    $action
    $title
--}}

<!-- Form Date Month - {{$id_form}} -->
<div class="modal fade" id="modal_form_date_{{$id_form}}" role="dialog" aria-labelledby="modal_form_date_{{$id_form}}_label" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal_form_date_{{$id_form}}_label">{{$title}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="{{$id_form}}" action="{{$action}}" method="GET" target="_blank">
                <div class="modal-body text-center">
                    <div class="input-group mb-3 justify-content-center">
                        <div class="input-group-append">
                            <span class="input-group-text">Periodo</span>
                        </div>
                        <input name="periodo" type="month" class="form-control" style="max-width: min-content;" required>
                    </div>
                    <div>
                        <input id="reporteAsc" type="radio" name="reporteOrder" value="asc" checked/>
                        <label for="reporteAsc">Fecha Ascendente</label>
                        <br/>
                        <input id="reporteDesc" type="radio" name="reporteOrder" value="desc"/>
                        <label for="reporteDesc">Fecha Descendente</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="modal_form_date_btn_aceptar_{{$id_form}}" type="submit" class="btn btn-success">Aceptar</button>
                    <button id="modal_form_date_btn_close_{{$id_form}}" type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
    <script type="text/javascript">
        $('#modal_form_date_btn_aceptar_{{$id_form}}').click(function() {
            @if (!$action)
                alert('Herramienta en desarrollo.');
            @else
                $('#modal_form_date_file_{{$id_form}}').click();
            @endif
        });
    </script>
</div>