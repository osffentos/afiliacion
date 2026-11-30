{{--
VARIABLES
    $id_form
    $action
    $title
--}}

<!-- Form Date Month - {{$id_form}} -->
<div class="modal fade" id="modal_form_cuil_date_{{$id_form}}" role="dialog" aria-labelledby="modal_form_cuil_date_{{$id_form}}_label" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal_form_cuil_date_{{$id_form}}_label">{{$title}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="{{$id_form}}" action="{{$action}}" method="GET" target="_blank">
                <div class="modal-body text-center">
                    <input name="cuil" minlength="11" maxlength="11" type="text" class="form-control w-50 mx-auto my-2" required placeholder="CUIL"/>
                    <div class="input-group my-2 justify-content-center w-50 mx-auto">
                        <div class="input-group-append">
                            <span class="input-group-text">Desde</span>
                        </div>
                        <input name="desde" type="month" class="form-control" style="max-width: min-content;" required>
                    </div>
                    <div class="input-group my-2 justify-content-center w-50 mx-auto">
                        <div class="input-group-append">
                            <span class="input-group-text">Hasta</span>
                        </div>
                        <input name="hasta" type="month" class="form-control" style="max-width: min-content;" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="modal_form_cuil_date_btn_aceptar_{{$id_form}}" type="submit" class="btn btn-success">Aceptar</button>
                    <button id="modal_form_cuil_date_btn_close_{{$id_form}}" type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
    <script type="text/javascript">
        $('#modal_form_cuil_date_btn_aceptar_{{$id_form}}').click(function() {
            @if (!$action)
                alert('Herramienta en desarrollo.');
            @else
                $('#modal_form_cuil_date_file_{{$id_form}}').click();
            @endif
        });
    </script>
</div>