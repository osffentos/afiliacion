{{-- 
    APORTE       FileSSSExportacion
    APORTESA     FileSSSExportacionSearchAfiliado
    APORTESAR    FileSSSExportacionSearchAfiliadoResult
--}}
<div>
    <!-- Modal Search-->
    <div class="modal fade" id="APORTESAModal" tabindex="-2" role="dialog" aria-labelledby="APORTESAModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="APORTESAModalLabel">Buscar Afiliado</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="APORTESAForm" onkeydown="if(event.keyCode == 13){$('#APORTESAFormInputSubmit').click();}; return event.key != 'Enter';">
                    <div class="modal-body">
                        <p>Ingrese el nombre (vacio para ver todos los afiliados de la empresa)</p>
                        <input id="APORTESAFormInput" type="text" class="form-control" maxlength="100" />
                    </div>
                    <div class="modal-footer">
                        <button id="APORTESAFormInputClose" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button id="APORTESAFormInputSubmit" type="button" class="btn btn-primary" onclick="APORTESubmitFunc()">Buscar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Result Search-->
    <div class="modal fade" id="APORTESARModal" tabindex="-1" role="dialog" aria-labelledby="APORTESARModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="min-width: calc(100vw - 50px);">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="APORTESARModalLabel">Buscar Afiliado</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modal-body-factura">
                    <div id="APORTESARNotFound" class="m-2 p-2 rounded bg-danger mx-auto text-center text-white" style="width: max-content;">
                        <h4 class="m-0">Afiliado no encontrado</h4>
                    </div>
                    <div style="height: calc(100vh - 300px); overflow-y: scroll;">
                        <table id="APORTESARTable" class="table">
                            <thead class="thead-dark">
                                <tr>
                                    <th></th>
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" onclick="addAfiliadoSearch(); $('#APORTESARClose').click()">Agregar</button>
                    <button id="APORTESARClose" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">

        $('#APORTESAModal').on('shown.bs.modal', function() {
            $('#APORTESAFormInput').focus();
        })
        $('#APORTESAFormInput').keypress(function(event){
            if(event.keyCode == 13){
                $('#APORTESAFormInputSubmit').click();
            }
        });

        function APORTESubmitFunc() {
            
            let routeGetAfiliado = "<?php echo route('search-afiliado-empresa', ['search' => 'p_search', 'cuit' => 'p_cuit']); ?>";
            routeGetAfiliado = routeGetAfiliado.replace('p_search',$('#APORTESAFormInput').val());
            routeGetAfiliado = routeGetAfiliado.replace('p_cuit',cuitEmpresa);

            $('#APORTESARTable tbody').empty();

            $('#APORTESAForm').ajaxSubmit({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: routeGetAfiliado,
                type: 'GET',
                success: function (response) {

                    if (response.length > 0) {
                        $('#APORTESARNotFound').hide();
                        $('#APORTESARTableContainer').show();
                    } else {
                        $('#APORTESARTableContainer').hide();
                        $('#APORTESARNotFound').show();
                    }
                    if (response.length > 0) {

                        $('#APORTESARTable tbody tr').remove();

                        response.forEach(item => {
                            $('#APORTESARTable tbody').append(`
                                <tr>
                                    <td><input type="checkbox" onclick="selectAfiliadoSearch('${item.cuil_titular}','${item.apellido_nombre}')"/></td>
                                    <td>${item.cuil_titular}</td>
                                    <td>${item.tipo_parentesco_code}</td>
                                    <td>${item.numero_documento}</td>
                                    <td>${item.apellido_nombre}</td>
                                    <td>${item.filial_code}</td>
                                    <td>${item.grupo_code}</td>
                                    <td>${item.alta}</td>
                                    <td>${item.baja ? item.baja : ''}</td>` +
                                    /*
                                    <td class="text-center">
                                        <button 
                                            class="btn btn-success"
                                            onclick="
                                                APORTEAddAfiliado('${item.cuil_titular}','${item.apellido_nombre}');
                                                $('#APORTESARClose').click();
                                        ">
                                            Seleccionar
                                        </button>
                                    </td>*/
                                `</tr>
                                <button class="btn btn-success" onclick="getAfiliado('${item.id}');$('#APORTESARClose').click();" >Seleccionar</button>
                            `);
                        });
                    }

                    $('#APORTESAModal').modal('hide');
                    $('#APORTESARModal').modal('show');
                },
                error: function(error) {
                    console.log('Error!');
                    console.log(error);
                }
            });
        }
    </script>
</div>