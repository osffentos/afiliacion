<x-app-layout>
    <style>
        td, th, tr {
            border: 1px solid black !important;
        }
    </style>

    <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight d-inline">
        Estadisticas - Exportacion PDF por Localidad
    </h2>
    </x-slot>
    <div class="shadow p-3 my-3 bg-white rounded">
        <form id="formLocalidades" method="POST" action="{{route('estadisticas.localidades-post')}}" target="_blank">
            @csrf

            <div class="row no-gutters">
                <div class="col-12">
                    <button type="submit" class="btn btn-success float-right my-2 mx-4" >Exportar PDF</button>
                    <div style="clear: both;"></div>
                </div>
                <div class="col-12">
                    <table class="table text-center" style="width: 100%;">
                        <thead class="thead-dark">
                            <th><input id="selectCategoria1" style="position: relative; top: 5px; border: 0px; width: 25px; height: 25px;" type="radio" checked name="selectCategoria" value="provincia"><label for="selectCategoria1" class="ml-1" style="cursor: pointer;">Provincia</label></th>
                            <th><input id="selectCategoria2" style="position: relative; top: 5px; border: 0px; width: 25px; height: 25px;" type="radio" name="selectCategoria" value="filial" /><label for="selectCategoria2" class="ml-1" style="cursor: pointer;">Filial</label></th>
                            <th><input id="selectCategoria3" style="position: relative; top: 5px; border: 0px; width: 25px; height: 25px;" type="radio" name="selectCategoria" value="grupo" /><label for="selectCategoria3" class="ml-1" style="cursor: pointer;">Grupo</label></th>
                            {{--
                            <th colspan="2">
                                <select id="selectCategoria" class="form-control text-center">
                                    <option selected value="provincia">Provincias</option>
                                    <option value="filial">Filiales</option>
                                    <option value="grupo">Grupos</option>
                                </select>
                            </th>
                            --}}
                        </thead>
                    </table>
                </div>
                
                <div class="col-12 col-md-5">
                    <table class="table text-center" style="width: 100%;">
                        <thead>
                            <tr>
                                <th><u><span id="titleOrigen">Provincias</span></u></th>
                            </tr>
                        </thead>
                        <tbody id="tableBodyOrigen">
                            @foreach ($viewData['provincia'] as $item)
                                
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="col-12 col-md-2 text-center">
                    <button type="button" class="btn btn-primary my-2" onclick="selectedToRight()">-></button><br/>
                    <button type="button" class="btn btn-primary my-2" onclick="selectedToLeft()"><-</button>
                </div>
                <div class="col-12 col-md-5">
                    <table class="table text-center" style="width: 100%;">
                        <thead>
                            <tr>
                                <th><u><span id="titleResult">Provincias Seleccionadas</span></u></th>
                            </tr>
                        </thead>
                        <tbody id="tableBodyResult">
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    </div>
    <script type="text/javascript">
        const provincia = @json($viewData['provincia']);
        const filial = @json($viewData['filial']);
        const grupo = @json($viewData['grupo']);

        let selectedLeft = [];
        let selectedRight = [];

        function selectProvincia() {
            $('#titleOrigen').html('Provincias');
            $('#titleResult').html('Provincias Seleccionadas');
            selectedLeft = [];
            selectedRight = [];
            $('#tableBodyOrigen').empty();
            $('#tableBodyResult').empty();

            provincia.forEach(element => {
                $('#tableBodyOrigen').append(`
                    <tr id="tr`+element.codigo+`" ">
                        <td style="cursor: pointer;" onclick="trItemClicked('tr`+element.codigo+`')">`+
                            element.descripcion+`<span class="float-right"></span>`+
                            `<input id="inputtr`+element.codigo+`" hidden type="checkbox" name="provincia[]" value="`+element.codigo+`" form="formLocalidades"/>`+
                        `</td>
                        
                    </tr>
                `);
            });
        }
        function selectFilial() {
            $('#titleOrigen').html('Filiales');
            $('#titleResult').html('Filiales Seleccionadas');
            selectedLeft = [];
            selectedRight = [];
            $('#tableBodyOrigen').empty();
            $('#tableBodyResult').empty();

            filial.forEach(element => {
                $('#tableBodyOrigen').append(`
                    <tr id="tr`+element.codigo+`" ">
                        <td style="cursor: pointer;" onclick="trItemClicked('tr`+element.codigo+`')">`+
                            element.descripcion+
                            `<input id="inputtr`+element.codigo+`" hidden type="checkbox" name="filial[]" value="`+element.codigo+`" form="formLocalidades"/>`+
                        `</td>
                        
                    </tr>
                `);
            });
        }
        function selectGrupo() {
            $('#titleOrigen').html('Grupos');
            $('#titleResult').html('Grupos Seleccionados');
            selectedLeft = [];
            selectedRight = [];
            $('#tableBodyOrigen').empty();
            $('#tableBodyResult').empty();

            grupo.forEach(element => {
                $('#tableBodyOrigen').append(`
                    <tr id="tr`+element.codigo+`" ">
                        <td style="cursor: pointer;" onclick="trItemClicked('tr`+element.codigo+`')">`+
                            element.descripcion+
                            `<input id="inputtr`+element.codigo+`" hidden type="checkbox" name="grupo[]" value="`+element.codigo+`" form="formLocalidades"/>`+
                        `</td>
                        
                    </tr>
                `);
            });
        }
        selectProvincia();

        
        $('input[name="selectCategoria"]').on('click', function() {
            switch ($('input[name="selectCategoria"]:checked').val()) {
                case 'provincia': selectProvincia(); break;
                case 'filial': selectFilial(); break;
                case 'grupo': selectGrupo(); break;
                default: break;
            }
        })

        function selectedToRight() {
            selectedLeft.forEach((item) => {
                $('#input'+item.attr('id')).attr('checked', true);
                item.css('background-color','');
                item.attr('checked',true);
                $('#tableBodyResult').append(item);
            });
            selectedLeft = [];
            orderBody('tableBodyResult');
        }
        function selectedToLeft() {
            selectedRight.forEach((item) => {
                $('#input'+item.attr('id')).removeAttr('checked');
                item.css('background-color','');
                $('#tableBodyOrigen').append(item);
            });
            selectedRight = [];
            orderBody('tableBodyOrigen');
        }

        function orderBody(main) {
            var main = document.getElementById(main);

            [].map.call( main.children, Object ).sort( function ( a, b ) {
                return +a.id.match( /\d+/ ) - +b.id.match( /\d+/ );
            }).forEach( function ( elem ) {
                main.appendChild( elem );
            });
        }

        function trItemClicked(item) {

            if ($('#'+item).closest('tbody').attr('id') == 'tableBodyOrigen') {
                if (item == 'trall') {
                    $('#tableBodyOrigen').empty();
                    $('#tableBodyResult').empty();

                    if ($('input[name="selectCategoria"]:checked').val() == 'provincia') {
                        provincia.forEach(element => {
                            $('#tableBodyResult').append(`
                                <tr id="tr`+element.codigo+`" ">
                                    <td style="cursor: pointer;" onclick="trItemClicked('tr`+element.codigo+`')">`+
                                        element.descripcion+
                                        `<input id="inputtr`+element.codigo+`" hidden type="checkbox" name="provincia[]" value="`+element.codigo+`" checked form="formLocalidades"/>`+
                                    `</td>
                                    
                                </tr>
                            `);
                        });
                    }
                    if ($('input[name="selectCategoria"]:checked').val() == 'filial') {
                        filial.forEach(element => {
                            $('#tableBodyResult').append(`
                                <tr id="tr`+element.codigo+`" ">
                                    <td style="cursor: pointer;" onclick="trItemClicked('tr`+element.codigo+`')">`+
                                        element.descripcion+
                                        `<input id="inputtr`+element.codigo+`" hidden type="checkbox" name="filial[]" value="`+element.codigo+`" checked form="formLocalidades"/>`+
                                    `</td>
                                </tr>
                            `);
                        });
                    }
                    if ($('input[name="selectCategoria"]:checked').val() == 'grupo') {
                        grupo.forEach(element => {
                            $('#tableBodyResult').append(`
                                <tr id="tr`+element.codigo+`" ">
                                    <td style="cursor: pointer;" onclick="trItemClicked('tr`+element.codigo+`')">`+
                                        element.descripcion+
                                        `<input id="inputtr`+element.codigo+`" hidden type="checkbox" name="grupo[]" value="`+element.codigo+`" checked form="formLocalidades"/>`+
                                    `</td>
                                    
                                </tr>
                            `);
                        });
                    }
                } else {
                    //$('#input'+item).attr('checked', true);
                    //$('#'+item).css('background','orange');
                    
                    if ($('#'+item).css('background-color') == 'rgb(255, 165, 0)') {
                        $('#'+item).css('background-color','');
                        selectedLeft.forEach((element, index) => {
                            if (element.attr('id') == item) {
                                selectedLeft.splice(index,1);
                            }
                        });
                    } else {
                        $('#'+item).css('background-color','rgb(255, 165, 0)');
                        selectedLeft.push($('#'+item));
                    }

                    //$('#tableBodyResult').append($('#'+item));
                }
            } else {
                if (item == 'trall') {
                    $('#tableBodyOrigen').empty();
                    $('#tableBodyResult').empty();

                    if ($('input[name="selectCategoria"]:checked').val() == 'provincia') {
                        provincia.forEach(element => {
                            $('#tableBodyOrigen').append(`
                                <tr id="tr`+element.codigo+`" ">
                                    <td style="cursor: pointer;" onclick="trItemClicked('tr`+element.codigo+`')">`+element.descripcion+`</td>
                                    <input id="inputtr`+element.codigo+`" hidden type="checkbox" name="provincia[]" value="`+element.codigo+`" form="formLocalidades"/>
                                </tr>
                            `);
                        });
                    }
                    if ($('input[name="selectCategoria"]:checked').val() == 'filial') {
                        filial.forEach(element => {
                            $('#tableBodyOrigen').append(`
                                <tr id="tr`+element.codigo+`" ">
                                    <td style="cursor: pointer;" onclick="trItemClicked('tr`+element.codigo+`')">`+element.descripcion+`</td>
                                    <input id="inputtr`+element.codigo+`" hidden type="checkbox" name="filial[]" value="`+element.codigo+`" form="formLocalidades"/>
                                </tr>
                            `);
                        });
                    }
                    if ($('input[name="selectCategoria"]:checked').val() == 'grupo') {
                        grupo.forEach(element => {
                            $('#tableBodyOrigen').append(`
                                <tr id="tr`+element.codigo+`" ">
                                    <td style="cursor: pointer;" onclick="trItemClicked('tr`+element.codigo+`')">`+element.descripcion+`</td>
                                    <input id="inputtr`+element.codigo+`" hidden type="checkbox" name="grupo[]" value="`+element.codigo+`" form="formLocalidades"/>
                                </tr>
                            `);
                        });
                    }
                } else {
                    //$('#input'+item).removeAttr('checked');
                    //$('#tableBodyOrigen').append($('#'+item));
                    if ($('#'+item).css('background-color') == 'rgb(255, 165, 0)') {
                        $('#'+item).css('background-color','');
                        selectedRight.forEach((element, index) => {
                            if (element.attr('id') == item) {
                                selectedRight.splice(index,1);
                            }
                        });
                    } else {
                        selectedRight.push($('#'+item));
                        $('#'+item).css('background-color','rgb(255, 165, 0)');
                    }
                }
            }
            
        }
    </script>
</x-app-layout>