@if ($viewData['action'] == 'afiliado-show')
    <div class="modal fade" id="modal-subir-archivo-particular" tabindex="-1" role="dialog"
        aria-labelledby="modal-subir-archivo-particular-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-subir-archivo-particular-label">Subir Archivo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cancelar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="form-upload-file-particular" class="w-100" method="POST"
                        action="{{ route('afiliado.upload-file', ['afiliado_id' => $viewData['item']['id']]) }}"
                        enctype="multipart/form-data">
                        @csrf
                        <input hidden name="afiliado_id" value="{{ $viewData['item']['id'] }}" />
                        <div class="row no-gutters">
                            <div class="col-6 text-center"><label>Tipo de Archivo</label></div>
                            <div class="col-6"></div>
                            <div class="col-6">
                                <select id="select_tipo_file_particular" class="form-control"
                                    name="tipo_file_particular">
                                    <option value="" hidden>Seleccionar</option>
                                    @foreach ($viewData['tipo_archivo'] as $key => $fr_item)
                                        <option value="{{ $fr_item['id'] }}">{{ $fr_item['descripcion'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <button class="btn btn-success float-right" type="button"
                                    onclick="seleccionarArchivoParticular()">Seleccionar Archivo</button>
                            </div>
                            <div class="col-12">
                                <label class="mt-3" id="label-name-file">Sin archivo.</label>
                                <input hidden name="file_particular" type="file" id="input-file" />
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button id="btn-submit-modal-agregar-archivo" type="submit" class="btn btn-primary"
                        onclick="submitFormUploadFile()">Aceptar</button>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        function seleccionarArchivoParticular() {
            if ($('#select_tipo_file_particular').val() != '') {
                $('#input-file').click();
            } else {
                alert("Debe seleccionar un tipo de archivo.");
            }
        }

        $('#input-file').change(function() {
            $('#label-name-file').html("Nombre: " + $('#input-file')[0].files[0].name);
        });

        function submitFormUploadFile() {
            if ($('#input-file').val() != '') {
                $("#form-upload-file-particular").submit();
            } else {
                alert("No selecciono ningun archivo.");
            }
        }
    </script>
@endif