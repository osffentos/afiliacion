<div class="modal fade" id="modal-subir-archivo-particular" tabindex="-1" role="dialog" aria-labelledby="modal-subir-archivo-particular-label" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-subir-archivo-particular-label">Subir Archivo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
                <div class="modal-body">
                    <form 
                        id="form-upload-file-particular" 
                        class="w-100" 
                        method="POST" 
                        enctype="multipart/form-data"
                        action="{{ 
                            $user->role == "admin" || 
                            $user->role == 10 || 
                            $user->role == 20 || 
                            $user->role == 0 
                            ? route('afiliado.upload-file',['afiliado_id'=>$viewData['afiliado']->id]) : ''
                        }}" >
                        @csrf
                        <input hidden name="afiliado_id" value="{{$viewData['afiliado']->id}}" />
                        <div class="row no-gutters">
                            <div class="col-12 my-1">
                                <div class="form-check">
                                    <input name="ficha_principal" class="form-check-input" type="checkbox" id="ficha_principal">
                                    <label class="form-check-label" for="ficha_principal">
                                        Ficha Principal
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 my-1">
                                <select id="select_tipo_file_particular" class="form-control" style="width: max-content;" name="tipo_file_particular">
                                    <option value="" hidden>Seleccionar</option>
                                    @foreach ($viewData['tipo_archivo'] as $key => $fr_item)
                                        <option value="{{$fr_item['id']}}" >{{$fr_item['descripcion']}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 my-1">
                                <button class="btn btn-success" type="button" onclick="seleccionarArchivoParticular()">Seleccionar Archivo</button>
                            </div>
                            <div class="col-12 my-1">
                                <label id="label-name-file">Sin archivo.</label>
                                <input hidden id="input-file" name="file_particular" type="file"/>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button id="btn-submit-modal-agregar-archivo" type="submit" class="btn btn-primary" onclick="submitFormUploadFile()">Aceptar</button>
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

    $('#input-file').change(function(){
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