<!-- Modals -->
<div>
    <?php
        $filiales = \App\Models\Filial::all();
        $provincias = \App\Models\Provincia::all();
        $grupos = \App\Models\Grupo::all();
    ?>
    <!-- Modal Search-->
    

    <!-- Modal Result Search-->
    <div>
        <div class="modal fade" id="resultSearchAfiliado" tabindex="-1" role="dialog" aria-labelledby="resultSearchAfiliadoLabel" aria-hidden="true">
            <div class="modal-dialog" role="document" style="min-width: calc(100vw - 50px);">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="resultSearchAfiliadoLabel">Buscar Afiliado</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div style="height: calc(100vh - 250px); overflow-y: scroll;">
                            <table id="table-search-afiliados" class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">Cuil Titular</th>
                                        <th scope="col">Parentesco</th>
                                        <th scope="col">Nro. Documento</th>
                                        <th scope="col" style="white-space: nowrap; width: 100%;">Apellido y Nombre</th>
                                        <th scope="col">Filial</th>
                                        <th scope="col">Grupo</th>
                                        <th scope="col">Tipo Beneficiario</th>
                                        <th scope="col">Incap.</th>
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
                        <div class="d-flex">
                            <button type="button" onclick="searchAfiliado('anterior')" class="btn btn-success mx-1"><</button>
                            <button type="button" onclick="searchAfiliado('siguiente')" class="btn btn-success mx-1">></button>
                        </div>
                        <button id="btn-modal-close" type="button" class="btn btn-dark" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <button id="btnOpenResultSearchAfiliado" hidden class="nav-link" data-toggle="modal" data-target="#resultSearchAfiliado">-</button>
    </div>

    <script type="text/javascript">

        const routeShowAfiliado = "{{route('afiliado.show', ['afiliado_id' => 'p_afiliado_id'])}}";
        const routeSearchAfiliado = "{{route('afiliado.search', ['action'=> " + vSkipPage + "])}}";
        const routeAfiliadoGeneratePDF = "{{ route('afiliado.generate-pdf', ['afiliado_id' => 'p_afiliado_id']) }}";
        let skiptItems = 0;

        const p_search = $('#formSearchAfiliado').find('input[name="input-search"]');

        // FOCUS INPUT SEARCH
        $('#searchAfiliado').on('shown.bs.modal', function() {
            p_search.focus();
        });

        // KEY PRESS INPUT SEARCH
        p_search.keypress(function(event) {
            if (event.keyCode == 13) {
                searchAfiliado();
            }
        });
    
        const searchAfiliado = (skipPages = null) => {

            if (p_search.val()) {
                const p_filial =  $('#formSearchAfiliado').find('input[name="filial"]').val();
                const p_provincia =  $('#formSearchAfiliado').find('input[name="provincia"]').val();
                const p_grupo =  $('#formSearchAfiliado').find('input[name="grupo"]').val();                
                const newRouteSearchAfiliado = routeSearchAfiliado+'?search='+p_search.val()+'&action='+skipPages;
                    +(p_filial      ?('&filial='+p_filial)      :'')
                    +(p_provincia   ?('&provincia='+p_provincia):'')
                    +(p_grupo       ?('&grupo='+p_grupo)        :'');

                $('#formSearchAfiliado')
                    .ajaxSubmit({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: newRouteSearchAfiliado,
                        type: 'GET',
                        success: function (response) {
                            if (response) {
                                skiptItems = skiptItems + response['skiptItems'];
                                console.log(skiptItems)
                                response = response['afiliados'];
                                $('#btn-modal-search-close').click();

                                const tableBody = document.getElementById("table-search-afiliados").getElementsByTagName('tbody')[0];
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
                                    let tipo_beneficiario = row.insertCell(6);
                                    tipo_beneficiario.innerHTML = item.tipo_beneficiario;
                                    let tipo_incapacidad_code = row.insertCell(7);
                                    tipo_incapacidad_code.innerHTML = item.tipo_incapacidad_code;

                                    let newDate = item.fecha_alta_sistema;
                                    let fecha_alta_sistema = row.insertCell(8);
                                    if (item.fecha_alta_sistema) {
                                        let date = newDate.substring(8,10);
                                        let month = newDate.substring(5,7);
                                        let year = newDate.substring(0,4);
                                        fecha_alta_sistema.innerHTML = date+'/'+month+'/'+year;
                                    } else {
                                        fecha_alta_sistema.innerHTML = ''
                                    }

                                    newDate = item.fecha_baja_sistema;
                                    let fecha_baja_sistema = row.insertCell(9);
                                    if (newDate && newDate != '1900-01-01' && newDate != '0000-00-00') {
                                        let date = newDate.substring(8,10);
                                        let month = newDate.substring(5,7);
                                        let year = newDate.substring(0,4);
                                        fecha_baja_sistema.innerHTML = date+'/'+month+'/'+year;
                                    } else {
                                        fecha_baja_sistema.innerHTML = '';
                                    }
                                    if (fecha_baja_sistema.innerHTML == '00/00/0000' || fecha_alta_sistema.innerHTML == '01/01/1900') {
                                        fecha_baja_sistema.innerHTML = '';
                                    }

                                    let newRouteAfiliadoGeneratePDF = routeAfiliadoGeneratePDF.replace('p_afiliado_id',item.id_titular);
                                    let btn_pdf = row.insertCell(10);
                                    btn_pdf.className = "text-center";
                                    btn_pdf.innerHTML = `
                                        <a class="float-right btn btn-danger mr-2"
                                            href="`+newRouteAfiliadoGeneratePDF+`"
                                            target="_blank">
                                            PDF
                                        </a>`

                                    let newRouteShowAfiliado = routeShowAfiliado.replace('p_afiliado_id',item.id);
                                    let btn_show = row.insertCell(11);
                                    btn_show.className = "text-center"
                                    btn_show.innerHTML = "<a href='"+newRouteShowAfiliado+"' class='btn btn-primary' >Ver</a>";
                                });

                                if (skiptItems == 0) {
                                    $('#btnOpenResultSearchAfiliado').click();
                                }
                                
                            } else {
                                alert("SIN DATOS");
                            }
                        }
                    } )
                }
            }
    </script>
</div>