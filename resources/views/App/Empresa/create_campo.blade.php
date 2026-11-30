<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Alta Nuevo Campo
        </h2>
    </x-slot>
    <div class="container bg-white border my-2">
        <form method="POST" action="{{route('empresa.store-campo')}}" >
            @csrf
            <div class="row no-gutters">
                <div class="col-12 col-md-6 p-2">
                    <label>Codigo</label>
                    <input class="form-control" type="number" name="codigo" required>
                </div>
                <div class="col-12 col-md-6 p-2">
                    <label>Descripcion</label>
                    <input class="form-control" type="text" name="descripcion">
                </div>
                <div class="col-12 col-md-6 p-2">
                    <label>Fecha Alta</label>
                    <input class="form-control" type="date" name="fechaAlta">
                </div>
                <div class="col-12 col-md-6 p-2">
                    <label>Fecha Aprobacion Pres.</label>
                    <input disabled class="form-control" type="date" name="fechaAprobacion">
                </div>
                <div class="col-12 p-2">
                    <button class="btn btn-success float-right" type="submit">Aceptar</button>
                    <div style="clear: both;"></div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
