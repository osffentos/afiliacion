<x-app-layout>
    <x-slot name="header">
        <h2>
            Facturas
        </h2>
    </x-slot>
    <div class="p-3 mb-5 mt-4">
        <div class="d-flex justify-content-around">
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle btn btn-success text-white" href="#" role="button"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Ingresos
                </a>
                <ul class="dropdown-menu">
                    <li class="dropdown-submenu">
                        <a href="#" role="button" data-toggle="dropdown"
                            class="dropdown-item dropdown-toggle">Facturacion</a>
                        <ul class="dropdown-menu">
                            <li class="dropdown-submenu">
                            <li><a class="dropdown-item"
                                    href="{{ route('factura-hospital.create-factura') }}">Hospital</a></li>

                            {{--
                                        <a href="#" role="button" data-toggle="dropdown" class="dropdown-item dropdown-toggle">Cta. Cc.</a>
                                        <ul class="dropdown-menu">                                            
                                            <li><a class="dropdown-item" href="{{ route('factura-hospital.panel-get') }}">Buscar Factura</a></li>
                                            <li><a class="dropdown-item" href="{{ route('hospital.create-institucion') }}">Alta Emisor</a></li>
                                            <li><a class="dropdown-item" href="{{ route('hospital.listado-institucion') }}">Listado Emisores</a></li>
                                            --}}
                        </ul>
                    </li>
                    {{--
                    <li>
                        <a class="dropdown-item" href="{{ route('cuenta-corriente.create-factura') }}">Cta. Cc</a>
                    </li>
                    --}}
                </ul>
            </div>
            <div class="nav-item">
                <a class="nav-link btn btn-danger text-white ml-2" href="{{route('cuenta-corriente.create-orden-pago')}}">
                    Egresos
                </a>
            </div>            
        </div>
        <div class="text-center">
            <a class="btn btn-primary" style="width: 200px;" href="{{ route('cuenta-corriente.panel') }}">Consultar</a>
        </div>
    </div>
</x-app-layout>
