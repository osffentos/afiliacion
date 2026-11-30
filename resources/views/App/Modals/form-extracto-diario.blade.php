<!-- Form Date Month - {{$id_form}} -->
<div class="modal fade" id="modal_form_{{$id_form}}" role="dialog" aria-labelledby="modal_form_{{$id_form}}_label" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal_form_{{$id_form}}_label">{{$title}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="{{$id_form}}" action="{{$action}}" method="POST" enctype="multipart/form-data" accept-charset="utf-8">
                @csrf
                <div class="modal-body">
                    <label><b><u>Periodo</u></b></label><br/>
                    <input id="inputFechaImagen" type="month" class="form-control float-left" name="fecha" style="max-width: max-content;" required/>
                    <button id="buttonImportarImagen" class="btn btn-success float-left mx-2" onclick="if ($('#inputFechaImagen').val()) {$('#inputFileImagen').click()} else {alert('Debe seleccionar un periodo')}">Importar</button>
                    <div style="clear: both;"></div>
                    <input hidden class="form-control" type="file" name="imagen[]" required multiple id="inputFileImagen" onchange="$('#buttonImportarImagen').prop('disabled',true);$('#{{$id_form}}').submit();"/>
                </div>
                <div class="modal-footer">
                    {{--<button id="modal_form_btn_aceptar_{{$id_form}}" type="submit" class="btn btn-success">Aceptar</button>--}}
                    <button id="modal_form_btn_close_{{$id_form}}" type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>