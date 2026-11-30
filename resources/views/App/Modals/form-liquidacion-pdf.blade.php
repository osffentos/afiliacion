<div class="modal fade" id="modal_form_{{$id_form}}" role="dialog" aria-labelledby="modal_form_{{$id_form}}_label" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal_form_{{$id_form}}_label">{{$title}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="{{$id_form}}" action="{{$action}}" method="GET" target="_blank">
                <div class="modal-body">
                    <div class="col-12 my-2">
                        <label>Periodo</label>
                        <input required class="form-control" type="month" name="periodo" />
                    </div>
                    <div class="col-12 my-2">
                        <select name="grupo" class="form-control" required>
                            <option value="" hidden>Seleccionar Grupo</option>
                            @foreach ($grupo as $item)
                                <option value="{{$item['codigo']}}">{{$item['codigo']}} - {{$item['descripcion']}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="modal_form_btn_aceptar_{{$id_form}}" type="submit" class="btn btn-success">Aceptar</button>
                    <button id="modal_form_btn_close_{{$id_form}}" type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
    <script type="text/javascript">
        $('#modal_form_btn_aceptar_{{$id_form}}').click(function() {
            @if (!$action)
                alert('Herramienta en desarrollo.');
            @else
                $('#modal_form_file_{{$id_form}}').click();
            @endif
        });
    </script>
</div>