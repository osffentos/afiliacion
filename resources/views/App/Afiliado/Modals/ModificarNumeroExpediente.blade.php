<div class="modal fade" id="modal_modificar_numero_expediente" tabindex="-1" role="dialog"
    aria-labelledby="modal_modificar_numero_expediente_label" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal_modificar_numero_expediente_label">Modificar Numero de
                    Expediente</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cancelar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST"
                action="{{ $viewData['item']? route('afiliado.numero-expediente.modificar', ['afiliado_id' => $viewData['item']['id']]): '' }}">
                @csrf
                <div class="modal-body">
                    <label>Numero de expediente:</label>
                    <input class="form-control" type="text" maxlength="100" name="numero_expediente" />
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>