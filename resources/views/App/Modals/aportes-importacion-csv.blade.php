<div class="modal fade" id="importacionAportesNoAfipModal" tabindex="-2" role="dialog" aria-labelledby="importacionAportesNoAfipModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importacionAportesNoAfipModalLabel">Importacion Aportes CSV</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{route('aportes.no-afip.importacion-csv')}}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <label>CUIT</label>
                    <input class="form-control" name="cuit" maxlength="11" minlength="11" required/>
                    <label>Denominacion</label>
                    <input class="form-control" name="denominacion" required/>
                    <label>Archivo CSV</label>
                    <input class="form-control" name="aportesCsv" type="file" required/>
                </div>
                <div class="modal-footer">
                    <button id="importacionAportesNoAfipFormInputClose" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Aceptar</button>
                </div>
            </form>
        </div>
    </div>
</div>