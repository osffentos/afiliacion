<x-app-layout>
    <style>
        .option-separator {
            font-weight: bold;
            background-color: #f8f9fa; /* Color de fondo más claro */
            color: #343a40; /* Texto en color oscuro */
            text-transform: uppercase; /* Texto en mayúsculas */
            cursor: default; /* Cursor no interactivo */
            padding: 5px 10px; /* Añadir algo de relleno */
        }
    </style>
    <x-slot name="header">
        <h2>
            Cuenta Corriente - Ingresar Documento
        </h2>
    </x-slot>

    <div class="my-4 p-4 bg-white border shadow">
        
        <form id="formCuentaCorriente" method="POST" action="{{route('cuenta-corriente.create-document')}}">
            @csrf

            <div class="row">
                <div class="col-12 col-md-4">
                    <label>Tipo de Documento</label>
                    <select class="form-control" name="type_document" onchange="$('#formCuentaCorriente').submit()">
                        <option value="" hidden selected>Seleccionar Documento</option>
                        <option disabled class="option-separator">Creditos</option>
                        <option value="factura-hospital">Factura Hospital</option>
                        <option value="factura-cuenta-corriente">Factura Cta. Cc</option>
                        <option disabled class="option-separator">Debitos</option>
                        <option value="orden-pago">Orden de Pago</option>
                    </select>
                </div>
            </div>        
        </form>
    </div>
</x-app-layout>