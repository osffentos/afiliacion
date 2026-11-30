<x-app-layout>
    <?php if (!isset($viewData['item'])) $viewData['item'] = false; ?>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ ($viewData['action'] == 'edit' ? 'Editar' : 'Crear') . ' Entidad' }}
        </h2>
    </x-slot>
        
    <div class="border shadow-lg p-3 m-3 bg-white rounded">

        <form class="" id="formRegister" method="POST" action="{{ $viewData['item'] ? route('manage-entidad.update', $viewData['item']->id) : route('manage-entidad.store') }}">
            @csrf
            @if($viewData['item'])
                @method('PUT')
            @endif

            <div class="row no-gutters">

                <div class="col-4 px-2 mt-4">
                    <label>Numero Expediente</label>
                    <input maxlength="100" class="form-control" type="text" name="numero_expediente" value="{{ $viewData['item'] ? $viewData['item']['numero_expediente'] : '' }}"/>
                </div>

                <div class="col-4 px-2 mt-4">
                    <label>Cuit</label>
                    <input minlength="11" maxlength="11" class="form-control" type="text" name="cuil_cuit" value="{{ $viewData['item'] ? $viewData['item']['cuil_cuit'] : '' }}" required />
                </div>

                <div class="col-4 px-2 mt-4">
                    <label>Razon Social / Nombre Comercial</label>
                    <input maxlength="100" class="form-control" type="text" name="nombre" value="{{ $viewData['item'] ? $viewData['item']['nombre'] : '' }}" required />
                </div>

                <div class="col-4 px-2 mt-4">
                    <label>Categoria</label>
                    <select class="form-control" name="entidad_tipo_id" required>
                        <option value="" hidden>Seleccionar</option>
                    @foreach ($viewData['entidad_tipo'] as $item)
                        <option value="{{$item['id']}}" {{$viewData['item'] && $viewData['item']['entidad_tipo_id'] == $item['id'] ? 'selected=true' : '' }}>{{$item['descripcion']}}</option>
                    @endforeach
                    </select>
                </div>

                <div class="col-4 px-2 mt-4">
                    <label>Sub Categoria</label>
                    <select class="form-control" name="entidad_sub_tipo_id" required>
                        <option value="" hidden>Seleccionar</option>
                    @foreach ($viewData['entidad_sub_tipo'] as $item)
                        <option value="{{$item['id']}}" {{$viewData['item'] && $viewData['item']['entidad_sub_tipo_id'] == $item['id'] ? 'selected=true' : '' }}>{{$item['descripcion']}}</option>
                    @endforeach
                    </select>
                </div>

            </div>
            
            <div class="float-right mt-2">
                <a class="btn btn-danger" href="{{ route('novedades.get-index',['sub_page'=>'recibidas']) }}">Cancelar</a>
                <button class="btn btn-success ml-2" type="submit">
                    Guardar
                </button>
            </div>
            <div style="clear: both;"></div>
            
        </form>


        @if ($viewData['item'])
            <button type="button" id="btn_create_entidad_contacto" class="btn btn-success mt-2">+ Agregar Contacto</button>
            <form id="form_entidad_contacto_store" method="POST" action="{{route('manage-entidad-contacto.store')}}">@csrf</form>
            <form id="form_entidad_contacto_update" method="POST" action="{{route('manage-entidad-contacto.update')}}">@csrf</form>
            <table id="table_entidad_contacto" class="table mt-2">
                <thead class="thead-dark">
                    <tr>
                        <th>Area</th>
                        <th>Contacto</th>
                        <th>Mail</th>
                        <th>Whatsapp</th>
                        <th>Telefono</th>
                        <th>Direccion</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($viewData['entidad_contacto'] as $item)
                    <tr>
                        <input name="id" type="hidden" form="form_entidad_contacto_update" class="form-control" value="{{$item['id']}}"/>
                        <input name="entidad_id" type="hidden" form="form_entidad_contacto_update" class="form-control" value="{{$item['entidad_id']}}"/>
                        <td>
                            <input name="area" form="form_entidad_contacto_update" type="text" maxlength="100" class="form-control" value="{{$item['area']}}"/>
                        </td>
                        <td>
                            <input name="contacto" form="form_entidad_contacto_update" type="text" maxlength="100" class="form-control" value="{{$item['contacto']}}"/>
                        </td>
                        <td>
                            <input name="mail" form="form_entidad_contacto_update" type="text" maxlength="100" class="form-control" value="{{$item['mail']}}"/>
                        </td>
                        <td>
                            <input name="whatsapp" form="form_entidad_contacto_update" type="text" maxlength="100" class="form-control" value="{{$item['whatsapp']}}"/>
                        </td>
                        <td>
                            <input name="telefono" form="form_entidad_contacto_update" type="text" maxlength="100" class="form-control" value="{{$item['telefono']}}"/>
                        </td>
                        <td>
                            <input name="direccion" form="form_entidad_contacto_update" type="text" maxlength="100" class="form-control" value="{{$item['direccion']}}"/>
                        </td>
                        <td class="text-center">
                            <button form="form_entidad_contacto_update" class="btn btn-warning" type="submit">Modificar</button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif

        @if ($viewData['item'])
            <button type="button" id="btn_create_entidad_banco" class="btn btn-success mt-2">+ Agregar Banco</button>
            <form id="form_entidad_banco_store" method="POST" action="{{route('manage-entidad-banco.store')}}">@csrf</form>
            <form id="form_entidad_banco_update" method="POST" action="{{route('manage-entidad-banco.update')}}">@csrf</form>
            <table id="table_entidad_banco" class="table mt-2">
                <thead class="thead-dark">
                    <tr>
                        <th>Nombre</th>
                        <th>CBU</th>
                        <th>Alias</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($viewData['entidad_banco'] as $item)
                    <tr>
                        <input name="id" type="hidden" form="form_entidad_banco_update" class="form-control" value="{{$item['id']}}"/>
                        <input name="entidad_id" type="hidden" form="form_entidad_banco_update" class="form-control" value="{{$item['entidad_id']}}"/>
                        <td>
                            <input name="nombre" form="form_entidad_banco_update" type="text" maxlength="100" class="form-control" value="{{$item['nombre']}}"/>
                        </td>
                        <td>
                            <input name="cbu" form="form_entidad_banco_update" type="text" maxlength="100" class="form-control" value="{{$item['cbu']}}"/>
                        </td>
                        <td>
                            <input name="alias" form="form_entidad_banco_update" type="text" maxlength="100" class="form-control" value="{{$item['alias']}}"/>
                        </td>
                        <td class="text-center">
                            <button form="form_entidad_banco_update" class="btn btn-warning" type="submit">Modificar</button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <script type="text/javascript">
        
        $('#btn_create_entidad_contacto').click(function(){

            let newRowTableEntidadContacto = `
                <tr>
                    <input form="form_entidad_contacto_store" type="hidden" value="{{$viewData['item']['id']}}" name="entidad_id"}}" />
                    <td>
                        <input form="form_entidad_contacto_store" name="area" type="text" maxlength="100" class="form-control"/>
                    </td>
                    <td>
                        <input form="form_entidad_contacto_store" name="contacto" type="text" maxlength="100" class="form-control"/>
                    </td>
                    <td>
                        <input form="form_entidad_contacto_store" name="mail" type="text" maxlength="100" class="form-control"/>
                    </td>
                    <td>
                        <input form="form_entidad_contacto_store" name="whatsapp" type="text" maxlength="100" class="form-control"/>
                    </td>
                    <td>
                        <input form="form_entidad_contacto_store" name="telefono" type="text" maxlength="100" class="form-control"/>
                    </td>
                    <td>
                        <input form="form_entidad_contacto_store" name="direccion" type="text" maxlength="100" class="form-control"/>
                    </td>
                    <td class="text-center">
                        <button form="form_entidad_contacto_store" class="btn btn-warning" type="submit">Guardar</button>
                    </td>
                </tr>
            `;

            $("#table_entidad_contacto").find('tbody').append($(newRowTableEntidadContacto));
        });

        $('#btn_create_entidad_banco').click(function(){

            let newRowTableEntidadBanco = `
                <tr>
                    <input form="form_entidad_banco_store" type="hidden" value="{{$viewData['item']['id']}}" name="entidad_id"}}" />
                    <td>
                        <input form="form_entidad_banco_store" name="nombre" type="text" maxlength="100" class="form-control"/>
                    </td>
                    <td>
                        <input form="form_entidad_banco_store" name="cbu" type="text" maxlength="100" class="form-control"/>
                    </td>
                    <td>
                        <input form="form_entidad_banco_store" name="alias" type="text" maxlength="100" class="form-control"/>
                    </td>
                    <td class="text-center">
                        <button form="form_entidad_banco_store" class="btn btn-warning" type="submit">Guardar</button>
                    </td>
                </tr>
            `;

            $("#table_entidad_banco").find('tbody').append($(newRowTableEntidadBanco));
        });

    </script>
</x-app-layout>