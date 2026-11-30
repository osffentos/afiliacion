<x-app-layout>
    <?php
        //dd($viewData['items']);
        $user = Illuminate\Support\Facades\Auth::user();
        if ($user->name == 'afiaportes') $user->role = 10;
    ?>
    <x-slot name="header">
        @include('App.Partials.navbar-afiliado', [
            'action'=>'afiliado-show',
            'active'=>'historial-a/b',
            'afiliado_id'=>$viewData['afiliado']->id,
            'user->role'=>$user->role,
            'filial_code'=>$viewData['afiliado']['filial_code'],
            ])
    </x-slot>
    <h3 class="mt-4 text-center"><b><u>Historial</u></b></h3>
    <div class="mt-4">
        <a class="text-center" href={{route('afiliado.show', ['afiliado_id'=>$viewData['afiliado']->id])}}>
            <h3>{{ $viewData['afiliado']->apellido_nombre}}</h3>
            <h3>{{$viewData['afiliado']->cuil}}</h3>
        </a>
    </div>

    <div class="mx-4 mt-4">
        <table class="table mb-3">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Fecha</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Descripcion</th>
                    <th scope="col" class="text-center">Estado</th>
                    <th scope="col">Creador</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                <tr>
                    <td>{{(new \DateTime($item->fecha))->format('d/m/Y')}}</td>
                    <td>{{$item->tipo}}</td>
                    <td>{{$item->motivo}}</td>
                    <td class="text-center">
                        <?php
                            $bgColor = '';
                            if ($item->status == 'aprobado' || $item->status == 'confirmado') $bgColor='bg-success';
                            if ($item->status == 'pendiente'  || $item->status == 'revision') $bgColor='bg-primary';
                            if ($item->status == 'rechazado' || $item->status == 'anulado' || $item->status == 'no_confirmado')  $bgColor='bg-danger';
                        ?>
                        <span class="{{'p-2 rounded text-white '.$bgColor}}" style="text-transform: uppercase;">
                            <b>{{str_replace('_',' ',strtoupper($item->status))}}</b>
                        </span>
                    </td>
                    <td>{{$item->created_by}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{--
        <div class="mb-3">
            {{ $viewData['items']->links() }}
        </div>
        --}}
    </div>
</x-app-layout>