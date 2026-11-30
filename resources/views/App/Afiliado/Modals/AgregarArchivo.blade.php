<div 
    id="afiliado-agregar-archivo"  
    class="modal fade" 
    tabindex="-1" 
    role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAdherenteLabel">Tipo de Archivo</h5>
                <button 
                    id="btn-afiliado-agregar-archivo-close"
                    type="button" 
                    class="close" 
                    data-dismiss="modal" 
                    aria-label="Cancelar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-check my-1">
                    <input name="ficha_principal" class="form-check-input" type="checkbox" checked="true" id="ficha_principal">
                    <label class="form-check-label" for="ficha_principal">
                        Ficha Principal
                    </label>
                </div>
                <select 
                    id="select_tipo_archivo" 
                    class="form-control my-1" 
                    name="tipo_file_particular" 
                    onchange="seleccionarArchivoChange()">
                    <option 
                        value="" 
                        hidden>
                        Seleccionar
                    </option>
                    @foreach ($viewData['tipo_archivo'] as $key => $fr_item)
                        <option value="{{ $fr_item['id'] }}">
                            {{ $fr_item['descripcion'] }}
                        </option>
                    @endforeach
                </select>
                
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    function seleccionarArchivoChange() {
        let inputFile = $('#afiliado-input-files');
        if (inputFile.val() != '') {
            
            files.push(inputFile[0].files[0]);
            files[files.length - 1].tipo_archivo = $('#select_tipo_archivo').val();
            files[files.length - 1].ficha_principal = $('#ficha_principal').is(':checked');

            $('#select-files-owner').val(0)
            drawFileList();
            inputFile.val('');
            $('#select_tipo_archivo').val('');
            $('#btn-afiliado-agregar-archivo-close').click();
        }
    };
</script>