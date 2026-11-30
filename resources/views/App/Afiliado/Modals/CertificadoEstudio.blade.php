
<div 
    class="modal fade" 
    id="modalCertificadoEstudio" 
    tabindex="-1" 
    role="dialog" 
    aria-labelledby="modalCertificadoEstudio" 
    aria-hidden="true"
    >
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modal-advise-consulta-user-label">
                    Certificado de Estudio
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cancelar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        
            <div class="modal-body">
                <div class="row">
                    <div class="col-12 col-md-4">
                        <label>Carga</label>
                        <input 
                            id="certificado_estudio_fecha_carga" 
                            name="certificado_estudio_fecha_carga" 
                            type="date" 
                            class="form-control w-100" />
                    </div>
                    <div class="col-12 col-md-4">
                        <label>Emision</label>
                        <input 
                            id="certificado_estudio_fecha_emision" 
                            name="certificado_estudio_fecha_emision" 
                            type="date" 
                            class="form-control w-100" />
                    </div>
                    <div class="col-12 col-md-4">
                        <label>Vencimiento</label>
                        <input 
                            id="certificado_estudio_fecha_vencimiento" 
                            name="certificado_estudio_fecha_vencimiento" 
                            type="date" 
                            class="form-control w-100" 
                            required />
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12">
                        <input 
                            id="certificado_estudio_archivo" 
                            name="certificado_estudio_archivo" 
                            type="file" 
                            class="form-control" />
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button 
                    data-dismiss="modal" 
                    type="button" 
                    class="btn btn-success"
                    onclick="drawFileList();">
                        Enviar
                </button>
            </div>
        </div>
    </div>
</div>