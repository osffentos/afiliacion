<!-- Modals -->
<div>
    <button style="display: none;" id="btnOpenResultSearchEntidadContacto" class="btn btn-primary" type="button" data-toggle="modal" data-target="#modal_result_search_entidad_contacto">Ver Entidad Contacto</button>
    <!-- Modal -->
    <div class="modal fade" id="modal_result_search_entidad_contacto" tabindex="-2" role="dialog" aria-labelledby="label_modal_result_search_entidad_contacto" aria-hidden="true">
        <div class="modal-dialog" role="document" style="min-width: calc(100vw - 50px); max-height: calc(100vh - 50px)">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="label_modal_result_search_entidad_contacto">Seleccionar Contacto</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div>
                        <table id="table_result_search_entidad_contacto" class="table">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Area</th>
                                    <th>Contacto</th>
                                    <th>Mail</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="btnCloseResultSearchEntidadContacto" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">

        routeEntidadContactoGet = "{{route('entidad-contacto.get',['entidad_id'=>'p_entidad_id'])}}";

        function fEntidadContactoGet(entidadId) {

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: routeEntidadContactoGet.replace('p_entidad_id',entidadId),
                type: 'GET',
                success: function (response) {
                    
                    $('#btnCloseSearchEntidad').click();
                    $('#btnOpenResultSearchEntidadContacto').click();
                    $('#table_result_search_entidad_contacto tbody').empty();

                    response.forEach(element => {
                        
                        let newRowTableGetEntidadContacto = `
                            <tr>
                                <td>${element.area}</td>
                                <td>${element.contacto}</td>
                                <td>${element.mail}</td>
                                <td>
                                    <button
                                        type="button"
                                        class="btn btn-success float-right"
                                        onclick="$('#btnCloseResultSearchEntidadContacto').click(); fSelectEntidadContacto('${element.area}','${element.contacto}','${element.mail}');">
                                    Seleccionar
                                    </button>
                                </td>
                            </tr>
                        `;

                        $('#table_result_search_entidad_contacto tbody').append(newRowTableGetEntidadContacto);
                    });
                }
            });
        }
            
    </script>
</div>