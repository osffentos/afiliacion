<x-app-layout>
    
    <x-slot name="header">
      <h2>
        Actualizacion Localidades
      </h2>
    </x-slot>

    <div>
        <div class="shadow p-3 my-3 bg-white rounded p-4">
            <form class="d-flex" method="POST" action="{{route('update-localidad.agregar')}}">
                @csrf
                <select class="form-control" name="provincia_code" required>
                    @foreach ($viewData['provincias'] as $item)
                        <option value="{{$item['codigo']}}">{{$item['descripcion']}}</option>
                    @endforeach
                </select>
                <input class="form-control" width="8" type="number" name="codigoPostal" required placeholder="Codigo Postal">
                <input class="form-control" name="localidad" width="15" required placeholder="Localidad">
                <button class="btn btn-success">Agregar</button>
            </form>
            <h3 class="text-center"><u>Total a Verificar: {{$viewData['faltantes']}} Afiliados Activos (incluye grupo familiar)</u></h3>
            <form method="POST" action="{{route('update-localidad.store')}}">
                @csrf
                    <table class="table">
                        <thead class="thead-dark">
                            <th>Cuil</th>
                            <th>Apellido Nombre</th>
                            <th>Provincia</th>
                            <th>Codigo Postal</th>
                            <th>Localidad Vieja</th>
                            <th>Localidad Nueva</th>
                        </thead>
                        <tbody>
                            @foreach ($viewData['afiliados'] as $key => $afiliado)
                            <tr>
                                <input hidden name="afiliadoId[]" value="{{$afiliado['id']}}" />
                                <td><input disabled class="form-control" value="{{$afiliado['cuil']}}" /></td>
                                <td><input disabled class="form-control" value="{{$afiliado['apellido_nombre']}}" /></td>
                                <td class="bg-info">
                                    <select readonly id="{{$key}}selectProvincia" name="provincia[]" class="form-control" required style="pointer-events: none;">
                                        @foreach ($viewData['provincias'] as $item)
                                            <option value="{{$item['codigo']}}" {{$afiliado['provincia_code'] == $item['codigo'] ? 'selected=true' : ''}}>{{$item['descripcion']}}</option>
                                        @endforeach
                                    </select>
                                </td>

                                <td class="bg-info">
                                    <select title="{{$afiliado['codigo_postal']}}" id="{{$key}}selectCodigoPostal" name="codigoPostal[]" class="form-control" onchange="selectCodigoPostalChange(this.value, '{{$key}}')" required>
                                        <option hidden value=""></option>
                                        @foreach($viewData['localidades'] as $codigo => $item)
                                        <option value="{{$codigo}}" {{$afiliado['codigo_postal'] == $codigo ? 'selected=true' : ''}}>{{$codigo}}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input disabled class="form-control" value="{{$afiliado['localidad']}}" /></td>
                                <td class="bg-info d-flex">
                                    <input id="{{$key}}inputLocalidad" class="form-control" type="text" name="localidadId[]" hidden disabled required/>
                                    <select id="{{$key}}selectLocalidad" class="form-control" name="localidadId[]" required>
                                        <option hidden value=""></option>
                                        @foreach ($afiliado['localidades'] as $localidad)
                                            <option value="{{$localidad['id']}}" {{$localidad['localidad'] == $afiliado['localidad'] ? 'selected=true' : ''}}>{{$localidad['localidad']}}</option>
                                        @endforeach
                                    </select>
                                    <button hidden id="{{$key}}buttonAdd" class="btn btn-success" type="button" onclick="setInput('{{$key}}selectLocalidad', '{{$key}}inputLocalidad', '{{$key}}buttonAdd', '{{$key}}buttonRemove')">+</button>
                                    <button hidden id="{{$key}}buttonRemove" class="btn btn-danger" type="button" onclick="setSelect('{{$key}}selectLocalidad', '{{$key}}inputLocalidad', '{{$key}}buttonAdd', '{{$key}}buttonRemove')">-</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                <div class="row no-gutters">
                    <div class="col-12 p-2">
                        <button class="btn btn-success float-right" type="submit">Siguiente</button>
                    </div>
                </div>
            </form>
            <div class="row no-gutters">
                <div class="col-12 p-2">
                    <div class="input-group mb-3 float-left" style="max-width: 250px;">
                        <input type="text" class="form-control" id="localidadSearch">
                        <div class="input-group-append">
                            <button class="btn btn-success" type="button" onclick="localidadSearch()">Buscar</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div id="listLocalidades">
            </div>
        </div>
    </div>
    <script type="text/javascript">
        let codigoPostalList = @json($viewData['localidades']);
        let provincias = @json($viewData['provincias']);

        /*
        function selectProvinciaChange(provinciaCodigo, key) {
            $('#'+key+'selectLocalidad').empty();            
            $('#'+key+'selectCodigoPostal').empty();
            
            Object.keys(codigoPostalList[provinciaCodigo]).forEach(index => {
                $('#'+key+'selectCodigoPostal').append("<option value='"+index+"'>"+index+"</option>");
            });
        }
        */
        
        function selectCodigoPostalChange(codigo, key) {
            console.log(codigoPostalList[codigo][0]['provincia_codigo']);
            $('#'+key+'selectProvincia').val(codigoPostalList[codigo][0]['provincia_codigo'])
            $('#'+key+'selectLocalidad').empty();
            $('#'+key+'selectLocalidad').append("<option hidden value=''></option>")
            codigoPostalList[codigo].forEach(element => {
                $('#'+key+'selectLocalidad').append("<option value='"+element.id+"'>"+element.localidad+"</option>");
            });
        }

        function setInput(select, input, buttonAdd, buttonRemove) {
            $('#'+select).attr('disabled',true);
            $('#'+select).attr('hidden', true);
            $('#'+input).removeAttr('disabled');
            $('#'+input).removeAttr('hidden');
            $('#'+buttonAdd).attr('hidden', true);
            $('#'+buttonRemove).removeAttr('hidden');
            $('#'+input).focus();
        }
        function setSelect(select, input, buttonAdd, buttonRemove) {
            $('#'+select).removeAttr('disabled');
            $('#'+select).removeAttr('hidden');
            $('#'+input).attr('disabled',true);
            $('#'+input).attr('hidden', true);
            $('#'+buttonAdd).removeAttr('hidden');
            $('#'+buttonRemove).attr('hidden', true);
        }
        
        $("#localidadSearch").keyup(function(event) {
            if (event.keyCode === 13) {
                localidadSearch();
            }
        });
        function localidadSearch() {
            $('#listLocalidades').empty();
            let result = [];
            for (let index in codigoPostalList) {
                let codigoPostal = codigoPostalList[index];
                codigoPostal.forEach((localidad) => {
                    if ((localidad.localidad.toLowerCase()).includes(($('#localidadSearch').val()).toLowerCase())) {
                        result.push(localidad.provincia + ' | ' + localidad.localidad + ' | ' + localidad.codigo+"<br/>");
                    }
                })
            }

            $('#listLocalidades').append(result);
        }
    </script>
</x-app-layout>