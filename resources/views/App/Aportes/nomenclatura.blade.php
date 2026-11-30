<x-app-layout>
    <x-slot name="header">
        <h2>
            Aportes - Banco Nacion - Camacred
        </h2>
    </x-slot>
    <div class="shadow bg-white mt-4">
        <div class="container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripcion</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['nomenclaturas'] as $nomenclatura)
                    <form method="POST" action="{{route('aportes.nomenclatura.update')}}">
                        <input hidden name="id" value="{{$nomenclatura['id']}}" />
                        @csrf
                        <tr>
                            <td>
                                <input disabled class="form-control" value="{{$nomenclatura->name}}" />
                            </td>
                            <td>
                                <input name="descripcion" value="{{$nomenclatura->descripcion}}" class="form-control" />
                            </td>
                            <td class="text-center">
                                <button class="btn btn-success" type="submit">Actualizar</button>
                            </td>
                        </tr>
                    </form>
                    @endforeach                
                </tbody>
            </table>
        </div>
    </div>

</x-app-layout>