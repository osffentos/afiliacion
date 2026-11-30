<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ver Filiales') }}
        </h2>
    </x-slot>
        
    <div class="mx-4 mt-4">
        <div class="d-flex justify-content-end mb-4">
            <a class="btn btn-success" href="{{ route('manage-filial.create') }}">Nueva Filial</a>
        </div>
        <table class="table mb-3">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Codigo</th>
                    <th scope="col">Descripcion</th>
                    <th scope="col">Calle</th>
                    <th scope="col">Numero</th>
                    <th scope="col">Piso</th>
                    <th scope="col">Codigo Postal</th>
                    <th scope="col">Telefono</th>
                    <th scope="col">Localidad</th>
                    <th scope="col">Provincia</th>
                    <th scope="col">Responsable</th>
                    <th scope="col">S. General</th>
                    <th scope="col" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $responsables = []; ?>
                @foreach ($viewData['items'] as $item)
                <tr>
                    <td>{{$item->codigo}}</td>
                    <td>{{$item->descripcion}}</td>
                    <td>{{$item->calle}}</td>
                    <td>{{$item->numero}}</td>
                    <td>{{$item->piso}}</td>
                    <td>{{$item->cod_postal}}</td>
                    <td>{{$item->telefono}}</td>
                    <?php
                        $localidadIndex = array_search($item->localidad_code, array_column($viewData['localidades']->toArray(), 'codigo'));
                    ?>
                    <td>{{$item->localidad}}</td>
                    <?php
                        $provinciaIndex = array_search($item->provincia_code, array_column($viewData['provincias']->toArray(), 'codigo'));
                    ?>
                    <td>{{ is_numeric($provinciaIndex) ? $viewData['provincias'][$provinciaIndex]['codigo'] . ' - ' . $viewData['provincias'][$provinciaIndex]['descripcion'] : ''}}</td>
                    <?php 
                        $responsable = ($item->responsable ? \App\Models\User::find($item->responsable) : '');
                        $responsables[$item->responsable] = $responsable;
                        
                    ?>
                    <td>{{$item->responsable}}</td>
                    <!--
                    <td><a href="" data-toggle="modal" data-target="#exampleModal" onclick="setUser({{$item->responsable}})">
                        {{$responsable ? $responsable['name'] : ''}}
                    </a></td>
                    -->
                    <td>{{$item->sgeneral}}</td>
                    <td style="width:1px; white-space:nowrap;">
                        <!-- {{--
                        <form class="d-inline" method="POST" action="{{ route('manage-filial.destroy', $item->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Seguro que quiere eliminar el registro con codigo {{ $item->codigo }}?');">Borrar</button>
                        </form>
                        --}} -->
                        <a class="btn btn-warning" href="{{ route('manage-filial.edit', $item->id) }}">Modificar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mb-3">
            {{ $viewData['items']->links() }}
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Informacion de Usuario</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                
                    <div class="modal-body">
                        <div>
                            <label for="user-name">Nombre</label>
                            <input id="user-name" class="block mt-1 w-full form-control" type="text" disabled/>
                        </div>
            
                        <div class="mt-4">
                            <label for="user-email">E-Mail</label>
                            <input id="user-email" class="block mt-1 w-full form-control" type="email" disabled/>
                        </div>
            
                        <div class="mt-4">
                            
                        </div>
            
                        <div class="mt-4">
                            <label for="user-telefono">Telefono</label>
                            <input id="user-telefono" class="block mt-1 w-full form-control" type="text" disabled/>
                        </div>
            
                        <div class="mt-4">
                            <label for="user-direccion">Direccion</label>
                            <input id="user-direccion" class="block mt-1 w-full form-control" type="text" disabled />
                        </div>
            
                        <div class="mt-4">
                            <label for="user-localidad">Localidad</label>
                            <input id="user-localidad" class="block mt-1 w-full form-control" type="text" disabled />
                        </div>
            
                        <div class="mt-4">
                            <label for="user-provincia">Provincia</label>
                            <input id="user-provincia" class="block mt-1 w-full form-control" type="text" disabled />
                        </div>
                        
                    </div>
                    <div class="modal-footer">
                        <a id="link-edit-user" class="btn btn-primary">Editar</a>
                        <button id="btn-modal-close" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                
            </div>
        </div>
    </div>
</x-app-layout>

<script type="text/javascript">
    var roles = {!! json_encode($viewData['roles']) !!};
    var responsables = {!! json_encode($responsables) !!};
    var route = {!! json_encode(route('manage-user.edit', ['manage_user'=>'id-user'])) !!};
    var provincias = {!! json_encode($viewData['provincias']->toArray()) !!};
    var localidades = {!! json_encode($viewData['localidades']->toArray()) !!};
    function setUser(idResponsable) {
        $('#user-name').val(responsables[idResponsable].name);
        $('#user-email').val(responsables[idResponsable].email);
        $('#user-telefono').val(responsables[idResponsable].telefono);
        $('#user-direccion').val(responsables[idResponsable].direccion);
        const localidad = localidades.find(o => o.codigo === responsables[idResponsable].localidad_code);
        $('#user-localidad').val(localidad.codigo + ' - ' + localidad.descripcion);
        const provincia = provincias.find(o => o.codigo === responsables[idResponsable].provincia_code);
        $('#user-provincia').val(provincia.codigo + ' - ' + provincia.descripcion);
        route = route.replace('id-user',idResponsable)
        $("#link-edit-user").attr("href", route);
    }

</script>