<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Novedades - Consultas
        </h2>
    </x-slot>
        
    <div class="container mt-4">
        @if ($viewData['consultaUser'])
        <table class="table mb-3">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Usuario</th>
                    <th scope="col">Descripcion</th>                    
                    <th scope="col">Nombre Afiliado</th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['consultaUser'] as $item)
                <tr>
                    <td>{{ \App\Models\User::find($item->user_id)->name}}</td>
                    <td>{{ $item->descripcion }}</td>
                    <?php
                        if ($item->tipo == 'mov') {
                            // TODO: en afiliado-movimiento no resuelto/cerrado, utilizar id afiliado_movimiento (ahora id movimiento)
                            $href = route('afiliado-movimiento.show',['id'=>$item->owner_id]);
                        } else if ($item->tipo == 'afi') {
                            $href = route('afiliado.show',['afiliado_id'=>$item->owner_id]);
                        }
                    ?>
                    <td>{{$item->apellido_nombre}}</td>
                    <td><a class="btn btn-primary" href="{{$href}}">Ver</a></td>
                    
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</x-app-layout>