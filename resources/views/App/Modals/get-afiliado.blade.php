<!-- Modals -->
<div>
    <!-- Modal Search-->
    <div class="modal fade" id="modalGetAfiliado" tabindex="-2" role="dialog" aria-labelledby="modalGetAfiliadoLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalGetAfiliadoLabel">Buscar Afiliado</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formGetAfiliado" onkeydown="if(event.keyCode == 13){$('#btn-modal-search-submit-factura').click();}; return event.key != 'Enter';">
                    
                    <div class="modal-body">
                        <p>Ingrese el numero de documento, cuil o nombre del afiliado.</p>
                        <input id="input-get-afiliado" type="text" class="form-control" maxlength="100" />
                    </div>
                    <div class="modal-footer">
                        <button id="btn-modal-search-close-factura" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button id="btn-modal-search-submit-factura" type="button" class="btn btn-primary" onclick="btnGetAfiliado()">Buscar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Result Search-->
    <div class="modal fade" id="resultGetAfiliado" tabindex="-1" role="dialog" aria-labelledby="resultGetAfiliadoLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="min-width: calc(100vw - 50px);">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resultGetAfiliadoLabel">Buscar Afiliado</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modal-body-factura">
                    <div id="modal-get-afiliado-eValueSearch" class="text-center"></div>
                    <div id="modal-get-afiliado-noAfiliado" class="m-2 p-2 rounded bg-danger mx-auto text-center text-white" style="width: max-content;">
                        <h4 class="m-0">Afiliado no encontrado.</h4>
                    </div>
                    <div id="div-table-search-afiliados-factura" style="height: calc(100vh - 250px); overflow-y: scroll;">
                        <table id="table-search-afiliados-factura" class="table">
                            <thead class="thead-dark">
                                <tr>
                                    <th scope="col">Cuil Titular</th>
                                    <th scope="col">Parentesco</th>
                                    <th scope="col">Nro. Documento</th>
                                    <th scope="col">Apellido y Nombre</th>
                                    <th scope="col">Filial</th>
                                    <th scope="col">Grupo</th>
                                    <th scope="col">Fecha Alta</th>
                                    <th scope="col">Fecha Baja</th>
                                    <th scope="col"></th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer" id="modal_search_afiliado_footer">
                    <button id="btn-modal-close-factura" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <button id="btnOpenResultGetAfiliado" hidden class="nav-link" data-toggle="modal" data-target="#resultGetAfiliado">-</button>
    <script type="text/javascript">

        if ($('#get-afiliado_formulario').val() == 'factura-hospital') {
            let elements = 
                //`<button class="btn btn-danger" onclick="getAfiliado('','','','0','0','1');$('#btn-modal-close-factura').click();" >Debitar</button>`+
                `<button class="btn btn-success" onclick="getAfiliado('','','','0','0','0');$('#btn-modal-close-factura').click();" >Acreditar</button>`
            ;
            $('#modal_search_afiliado_footer').prepend(elements);
        }

        $('#modalGetAfiliado').on('shown.bs.modal', function() {
            $('#input-get-afiliado').focus();
        })
        $('#input-get-afiliado').keypress(function(event){
            if(event.keyCode == 13) {
                $('#btn-modal-search-submit-factura').click();
            }
        });

        const routeGetAfiliado = "<?php echo route('search-afiliado', ['search' => 'p_search']); ?>";

        const btnGetAfiliado = () => {
            
            let p_search_factura = $('#input-get-afiliado').val();
            let newrouteGetAfiliado = routeGetAfiliado.replace('p_search',p_search_factura);
            $('#formGetAfiliado')
                .ajaxSubmit({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: newrouteGetAfiliado,
                    type: 'GET',
                    success: function (response) {
                        
                        $('#modal-get-afiliado-eValueSearch').empty();
                        $('#modal-get-afiliado-eValueSearch').append(`Busqueda: <b>${$('#input-get-afiliado').val()}</b>`);

                        if (response.length > 0) {
                            $('#modal-get-afiliado-noAfiliado').hide();
                            $('#div-table-search-afiliados-factura').show();
                            
                            const tableBody = document.getElementById("table-search-afiliados-factura").getElementsByTagName('tbody')[0];
                            tableBody.innerHTML = "";

                            response.forEach(item => {
                                let row = tableBody.insertRow();
                                let cuil_titular = row.insertCell(0);
                                cuil_titular.innerHTML = item.cuil_titular;
                                let tipo_parentesco = row.insertCell(1);
                                tipo_parentesco.innerHTML = item.tipo_parentesco;
                                let numero_documento = row.insertCell(2);
                                numero_documento.innerHTML = item.numero_documento;
                                let apellido_nombre = row.insertCell(3);
                                apellido_nombre.innerHTML = item.apellido_nombre;
                                let filial = row.insertCell(4);
                                filial.innerHTML = item.filial;
                                let grupo = row.insertCell(5);
                                grupo.innerHTML = item.grupo;


                                let newDate = item.alta;
                                let fecha_alta_sistema = row.insertCell(6);
                                if (item.fecha_alta_sistema) {
                                    let date = newDate.substring(8,10);
                                    let month = newDate.substring(5,7);
                                    let year = newDate.substring(0,4);
                                    fecha_alta_sistema.innerHTML = date+'/'+month+'/'+year;
                                } else {
                                    fecha_alta_sistema.innerHTML = ''
                                }

                                newDate = item.baja;
                                let fecha_baja_sistema = row.insertCell(7);
                                if (item.fecha_baja_sistema) {
                                    let date = newDate.substring(8,10);
                                    let month = newDate.substring(5,7);
                                    let year = newDate.substring(0,4);
                                    fecha_baja_sistema.innerHTML = date+'/'+month+'/'+year;
                                } else {
                                    fecha_baja_sistema.innerHTML = '';
                                }

                                if ($('#get-afiliado_formulario').val() == 'exportacion-sss') {
                                    let btn_agregar = row.insertCell(8);
                                    btn_agregar.className = "text-center";
                                    btn_agregar.innerHTML = `<button class="btn btn-success" onclick="getAfiliado('${item.id}');$('#btn-modal-close-factura').click();" >Seleccionar</button>`;
                                }

                                if ($('#get-afiliado_formulario').val() == 'factura-hospital') {
                                    let btn_agregar = row.insertCell(8);
                                    btn_agregar.className = "text-center";
                                    btn_agregar.innerHTML = `<button class="btn btn-success" onclick="getAfiliado('${item.numero_expediente}','${item.apellido_nombre}','${item.numero_documento}','${item.entidad_id}','${item.id}','0');$('#btn-modal-close-factura').click();" >Acreditar</button>`;

                                    /*
                                    let btn_debitar = row.insertCell(9);
                                    btn_debitar.className = "text-center";
                                    btn_debitar.innerHTML = `<button class="btn btn-danger" onclick="getAfiliado('${item.numero_expediente}','${item.apellido_nombre}','${item.numero_documento}','${item.entidad_id}','${item.id}','1');$('#btn-modal-close-factura').click();" >Debitar</button>`;
                                    */
                                }

                                if ($('#get-afiliado_formulario').val() == 'factura-hospital_resolver-afiliado') { 
                                    let btn_agregar = row.insertCell(8);
                                    btn_agregar.className = "text-center"
                                    btn_agregar.innerHTML = `<button class="btn btn-success" onclick="getAfiliado('${item.id}');$('#btn-modal-close-factura').click();">Seleccionar</button>`;
                                }

                                if ($('#get-afiliado_formulario').val() == 'aviso-internacion') {
                                    let btn_agregar = row.insertCell(8);
                                    btn_agregar.className = "text-center"
                                    btn_agregar.innerHTML = `<button class="btn btn-success" onclick="getAfiliado('${item.apellido_nombre}','${item.numero_documento}','${item.id}');$('#btn-modal-close-factura').click();" >Seleccionar</button>`;
                                }
                            });
                        } else {
                            $('#div-table-search-afiliados-factura').hide();
                            $('#modal-get-afiliado-noAfiliado').show();
                        }

                        $('#btn-modal-search-close-factura').click();
                        $('#btnOpenResultGetAfiliado').click();
                    }
                })
        }
    </script>
</div>