
<div 
    class="modal fade" 
    id="modalCertificadoDiscapacidad" 
    tabindex="-1" 
    role="dialog" 
    aria-labelledby="modalCertificadoDiscapacidad" 
    aria-hidden="true"
    >
    <?php 
        $fechaVencimiento;
        if  ( intval(date('m')) >= 4 && intval(date('m')) <= 7 ) {
            $fechaVencimiento = date('Y').'-'.'08-01';
        }
        if  ( intval(date('m')) >= 8 && intval(date('m')) <= 12 ) {
            $year = intval(date('Y'))+1;
            $fechaVencimiento = $year.'-'.'04-01';
        }
        if ( intval(date('m')) <= 3 ) {
            $fechaVencimiento = date('Y').'-'.'04-01';
        }
    ?>
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modal-advise-consulta-user-label">
                    Certificado de Discapacidad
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
                            id="certificado_discapacidad_fecha_carga" 
                            name="certificado_discapacidad_fecha_carga" 
                            type="date" 
                            class="form-control w-100" />
                    </div>
                    <div class="col-12 col-md-4">
                        <label>Emision</label>
                        <input 
                            id="certificado_discapacidad_fecha_emision" 
                            name="certificado_discapacidad_fecha_emision" 
                            type="date" 
                            class="form-control w-100" />
                    </div>
                    <div class="col-12 col-md-4">
                        <label>Vencimiento</label>
                        <input 
                            id="certificado_discapacidad_fecha_vencimiento" 
                            name="certificado_discapacidad_fecha_vencimiento" 
                            type="date" 
                            class="form-control w-100" 
                            required />
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12">
                        <input 
                            id="certificado_discapacidad_archivo" 
                            name="certificado_discapacidad_archivo" 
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