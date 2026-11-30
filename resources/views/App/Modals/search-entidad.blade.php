<!-- Modals -->
<div>
    <!-- Modal Search-->
    <div class="modal fade" id="searchEntidad" tabindex="-2" role="dialog" aria-labelledby="searchEntidadLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchEntidadLabel">Buscar Entidad</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formSearchEntidad" onkeydown="if(event.keyCode == 13){$('#btn-modal-search-submit').click();}; return event.key != 'Enter';">
                    
                    <div class="modal-body">
                        <p>Ingrese el numero de expediente, cuit o nombre de la entidad.</p>
                        <input id="input-search-entidad" name="input-search-entidad" type="text" class="form-control" maxlength="100" />
                    </div>
                    <div class="modal-footer">
                        <button id="btnCloseSearchEntidad" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="searchEntidad()">Buscar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Result Search-->
    <div class="modal fade" id="resultSearchEntidad" tabindex="-1" role="dialog" aria-labelledby="resultSearchEntidadLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="min-width: calc(100vw - 50px);">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resultSearchEntidadLabel">Buscar Entidad</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div style="height: calc(100vh - 250px); overflow-y: scroll;">
                        <table id="tableSearchEntidad" class="table">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Nro. Exp.</th>
                                    <th>Cuit</th>
                                    <th>Nombre</th>
                                    <th>Categoria</th>
                                    <th>Sub Categoria</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="btnCloseResultSearchEntidad" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <button id="btnOpenResultSearchEntidad" hidden class="nav-link" data-toggle="modal" data-target="#resultSearchEntidad">-</button>
    <script type="text/javascript">
        $('#searchEntidad').on('shown.bs.modal', function() {
            $('#input-search-entidad').focus();
        })
        $('#input-search-entidad').keypress(function(event){
            if(event.keyCode == 13){
                $('#btn-modal-search-submit').click();
            }
        });

        let routeSearchEntidad = "<?php echo route('entidad.search', ['search' => 'p_search']); ?>";
    
        let searchEntidad = () => {
            let p_search = $('#input-search-entidad').val();
            if (!p_search) p_search = '$ALL';
            newRouteSearchEntidad = routeSearchEntidad.replace('p_search',p_search);
            $('#formSearchEntidad')
                .ajaxSubmit({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: newRouteSearchEntidad,
                    type: 'GET',
                    success: function (response) {
                        if (response) {

                            $('#btnCloseSearchEntidad').click();
                            $('#tableSearchEntidad tbody').empty();

                            response.forEach(element => {
                                let newRowTableSearchEntidad = `
                                    <tr>
                                        <td>${element.numero_expediente}</td>
                                        <td>${element.cuil_cuit}</td>
                                        <td>${element.nombre}</td>
                                        <td>${element.entidad_tipo_descripcion}</td>
                                        <td>${element.entidad_sub_tipo_descripcion}</td>
                                        <td>
                                            <button id="btnSelectEntidad" onclick="$('#btnCloseResultSearchEntidad').click();fSelectEntidad(
                                                '${element.id}',
                                                '${element.nombre}',
                                                '${element.entidad_tipo_descripcion}',
                                                '${element.entidad_sub_tipo_descripcion}'
                                            );" type="button" class="btn btn-success float-right">Seleccionar</button>
                                        </td>
                                    </tr>
                                `;

                                $('#tableSearchEntidad tbody').append(newRowTableSearchEntidad);
                            });
                            
                            $('#btnOpenResultSearchEntidad').click();
                        }
                    }
                })
        }

    </script>
</div>