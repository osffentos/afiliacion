{{-- 
    FSSSE       FileSSSExportacion
    FSSSESA     FileSSSExportacionSearchAfiliado
    FSSSESAR    FileSSSExportacionSearchAfiliadoResult
--}}
<div>
    <!-- Modal Search-->
    <div class="modal fade" id="FSSSESAModal" tabindex="-2" role="dialog" aria-labelledby="FSSSESAModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="FSSSESAModalLabel">Buscar Afiliado en Base de Datos OSFFENTOS</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="FSSSESAForm" onkeydown="if(event.keyCode == 13){$('#FSSSESAFormInputSubmit').click();}; return event.key != 'Enter';">
                    
                    <div class="modal-body">
                        <p>Ingrese el numero de documento, cuil o nombre del afiliado.</p>
                        <input id="FSSSESAFormInput" type="text" class="form-control" maxlength="100" />
                        <p class="m-0 mt-1">Seleccione el periodo al que lo ingresara en el listado de exportacion</p>
                        @foreach ($viewData['itemsResult'] as $key => $item)
                            <input id="periodoAfiliado{{$key}}" required type="radio" name="periodoAfiliado" value="{{$key}}"/><label class="ml-2" for="periodoAfiliado{{$key}}">{{$key}}</label><br/>
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button id="FSSSESAFormInputClose" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button id="FSSSESAFormInputSubmit" type="button" class="btn btn-primary" onclick="FSSSESubmitFunc()">Buscar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Result Search-->
    <div class="modal fade" id="FSSSESARModal" tabindex="-1" role="dialog" aria-labelledby="FSSSESARModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="min-width: calc(100vw - 50px);">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="FSSSESARModalLabel">Buscar Afiliado</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modal-body-factura">
                    <div id="FSSSESARNotFound" class="m-2 p-2 rounded bg-danger mx-auto text-center text-white" style="width: max-content;">
                        <h4 class="m-0">Afiliado no encontrado</h4>
                    </div>
                    <div style="height: calc(100vh - 250px); overflow-y: scroll;">
                        <table id="FSSSESARTable" class="table">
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
                <div class="modal-footer">
                    <button id="FSSSESARClose" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">

        $('#FSSSESAModal').on('shown.bs.modal', function() {
            $('#FSSSESAFormInput').focus();
        })
        $('#FSSSESAFormInput').keypress(function(event){
            if(event.keyCode == 13){
                $('#FSSSESAFormInputSubmit').click();
            }
        });

        function FSSSESubmitFunc() {

            const routeGetAfiliado = "<?php echo route('search-afiliado', ['search' => 'p_search']); ?>";

            $('#FSSSESAForm').ajaxSubmit({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: routeGetAfiliado.replace('p_search',$('#FSSSESAFormInput').val()),
                type: 'GET',
                success: function (response) {

                    if (response.length > 0) {
                        $('#FSSSESARNotFound').hide();
                        $('#FSSSESARTableContainer').show();
                    } else {
                        $('#FSSSESARTableContainer').hide();
                        $('#FSSSESARNotFound').show();
                    }
                    if (response.length > 0) {

                        $('#FSSSESARTable tbody tr').remove();

                        response.forEach(item => {
                            $('#FSSSESARTable tbody').append(`
                                <tr>
                                    <td>${item.cuil_titular}</td>
                                    <td>${item.tipo_parentesco_code}</td>
                                    <td>${item.numero_documento}</td>
                                    <td>${item.apellido_nombre}</td>
                                    <td>${item.filial_code}</td>
                                    <td>${item.grupo_code}</td>
                                    <td>${item.alta}</td>
                                    <td>${item.baja ? item.baja : ''}</td>
                                    <td class="text-center">
                                        <button 
                                            class="btn btn-success"
                                            onclick="
                                                FSSSEAddAfiliado('${item.id}');
                                                $('#FSSSESARClose').click();
                                        ">
                                            Seleccionar
                                        </button>
                                    </td>
                                </tr>
                                <button class="btn btn-success" onclick="getAfiliado('${item.id}');$('#FSSSESARClose').click();" >Seleccionar</button>
                            `);
                        });
                    }

                    $('#FSSSESAModal').modal('hide');
                    $('#FSSSESARModal').modal('show');
                },
                error: function(error) {
                    console.log('Error!');
                    console.log(error);
                }
            });
        }
    </script>
</div>