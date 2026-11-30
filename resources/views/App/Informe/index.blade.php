<x-app-layout>
    <x-slot name="header">
        <h3>Informe</h3>
    </x-slot>

    <div class="container">

        <form id="form_search" class="shadow p-3 mb-5 mt-4 bg-white rounded" method="POST" action="{{route('indexPost')}}">
            @csrf
            
            <div class="d-flex">
                <div class="mr-3">
                    <label>Fecha Inicio</label>
                    <input type="date" class="form-control" name="fecha_inicio" value="{{isset($viewData['fecha_inicio']) ? $viewData['fecha_inicio'] : ''}}"/>
                </div>
                <div class="mr-3">
                    <label>Fecha Fin</label>
                    <input type="date" class="form-control" name="fecha_fin" value="{{isset($viewData['fecha_fin']) ? $viewData['fecha_fin'] : ''}}"/>
                </div>
                <div class="d-flex align-items-end justify-content-end mt-2">
                    <button class="btn btn-success" type="submit">Generar Informe</button>
                </div>
            </div>

            <div class="row no-gutters mt-2">
                <div class="col-12 col-md-6">
                    <div class="p-4 m-2 border">
                        <label><b>Liquidaciones - Monto Otorgado: ${{isset($viewData) ? $viewData['monto_otorgado_liquidacion'] : '0'}}</b></label>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="p-4 m-2 border">
                        <label><b>Reintegros - Monto Autorizado: ${{isset($viewData) ? $viewData['monto_otorgado_reintegro'] : '0'}}</b></label>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="p-4 m-2 border">
                        <label><b>Reintegros - Monto Solicitado: ${{isset($viewData) ? $viewData['monto_solicitado_reintegro'] : '0'}}</b></label>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="p-4 m-2 border">
                        <label><b>Reintegros - Cantidad Aprobados: {{isset($viewData) ? $viewData['cantidad_aprobado_reintegro'] : '0'}}</b></label>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>