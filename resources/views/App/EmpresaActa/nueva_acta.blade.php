<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Empresa - Nueva Acta
        </h2>
    </x-slot>

    <div class="mt-2 bordered bg-white shadow">
        <div class="py-3">

            @if (!$viewData['empresa'])
                <div class="container">
                    <div class="card">
                        <div class="card-header">
                            BUSCAR EMPRESA
                        </div>

                        <div class="card-body">
                            <form action="{{ route('empresa-acta.nueva-acta') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="empresa" name="busquedaEmpresa"
                                            placeholder="Ingrese Razón Social o CUIT de la empresa" required>
                                        <div class="input-group-append">
                                            <button type="submit" name="accion" value="buscar_empresa"
                                                class="btn btn-primary">
                                                Buscar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            @if ($viewData['empresa'])
                <style>
                    .table-nowrap th,
                    .table-nowrap td {
                        white-space: nowrap;
                        min-width: 120px;
                        vertical-align: middle;
                    }

                    .table-nowrap input {
                        min-width: 120px;
                    }

                    .table-nowrap .btn {
                        min-width: auto;
                    }
                </style>

                <form method="POST" action="{{ route('empresa-acta.nueva-acta') }}">
                    @csrf

                    <div class="card">

                        <div class="card-header">
                            ACTAS
                        </div>

                        <div class="card-body">

                            {{-- DATOS EMPRESA --}}
                            <div id="empresa-section">

                                <div class="form-row align-items-end mb-3">

                                    <div class="col-md-2">
                                        <label>CUIT</label>
                                        <input type="text" class="form-control empresa-field" name="cuit"
                                            value="{{ old('cuit', $viewData['empresa']->cuit ?? '') }}">
                                    </div>

                                    <div class="col-md-4">
                                        <label>Empresa</label>
                                        <input type="text" class="form-control empresa-field" name="denominacion"
                                            value="{{ old('denominacion', $viewData['empresa']->denominacion ?? '') }}">
                                    </div>

                                    <div class="col-md-2">
                                        <label>Fecha</label>
                                        <input type="date" class="form-control empresa-field" name="fecha"
                                            value="{{ old('fecha', now()->format('Y-m-d')) }}">
                                    </div>

                                </div>

                                <div class="form-row">

                                    <div class="col-md-4">
                                        <label>Calle</label>
                                        <input type="text" class="form-control empresa-field" name="calle"
                                            value="{{ old('calle', $viewData['empresa']->calle ?? '') }}">
                                    </div>

                                    <div class="col-md-1">
                                        <label>Nro</label>
                                        <input type="text" class="form-control empresa-field" name="numero_puerta"
                                            value="{{ old('numero_puerta', $viewData['empresa']->numero_puerta ?? '') }}">
                                    </div>

                                    <div class="col-md-3">
                                        <label>Localidad</label>
                                        <input type="text" class="form-control empresa-field" name="localidad"
                                            value="{{ old('localidad', $viewData['empresa']->localidad ?? '') }}">
                                    </div>

                                    <div class="col-md-2">
                                        <label>Código Postal</label>
                                        <input type="text" class="form-control empresa-field" name="codigo_postal"
                                            value="{{ old('codigo_postal', $viewData['empresa']->codigo_postal ?? '') }}">
                                    </div>

                                </div>

                                <div class="mt-4">
                                    <button type="button" id="btn-continuar" class="btn btn-primary">
                                        Continuar
                                    </button>
                                </div>

                            </div>

                            {{-- DETALLE ACTA --}}
                            <div id="actas-section" style="display:none;">

                                <div class="d-flex justify-content-between align-items-center mt-4 mb-3">

                                    <h5 class="mb-0">
                                        Períodos
                                    </h5>

                                    <button type="button" id="btn-agregar-item" class="btn btn-success">
                                        + Item
                                    </button>

                                </div>

                                <div class="table-responsive">

                                    <table class="table table-bordered table-sm table-nowrap">

                                        <thead class="thead-light">
                                            <tr>
                                                <th>PERIODO</th>
                                                <th>Fecha Venc</th>
                                                <th>Tot Rem</th>
                                                <th>Ap y Cont</th>
                                                <th>RES 22/91</th>
                                                <th>RES 459/98</th>
                                                <th>RES 306/98</th>
                                                <th>RES 1253/98</th>
                                                <th>RES 110/2002</th>
                                                <th>RES 36/2003</th>
                                                <th>RES 314/04</th>
                                                <th>R.578/04</th>
                                                <th>RES 492/06</th>
                                                <th>RES 84110</th>
                                                <th>SUBTOTAL</th>
                                                <th>Detalle</th>
                                                <th>FI</th>
                                                <th style="min-width:70px;">Acción</th>
                                            </tr>
                                        </thead>

                                        <tbody id="items-body">
                                        </tbody>

                                    </table>

                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        Guardar Acta
                                    </button>
                                </div>

                            </div>

                        </div>

                    </div>
                </form>

                <script>
                    $(function() {

                        let index = 0;

                        function agregarFila() {

                            let html = `
                                <tr>

                                    <td>
                                        <input type="text"
                                            class="form-control form-control-sm"
                                            name="items[${index}][periodo]">
                                    </td>

                                    <td>
                                        <input type="date"
                                            class="form-control form-control-sm"
                                            name="items[${index}][fecha_vencimiento]">
                                    </td>

                                    <td>
                                        <input type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            name="items[${index}][total_remuneracion]">
                                    </td>

                                    <td>
                                        <input type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            name="items[${index}][aportes_contribuciones]">
                                    </td>

                                    <td>
                                        <input type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            name="items[${index}][res_22_91]">
                                    </td>

                                    <td>
                                        <input type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            name="items[${index}][res_459_98]">
                                    </td>

                                    <td>
                                        <input type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            name="items[${index}][res_306_98]">
                                    </td>

                                    <td>
                                        <input type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            name="items[${index}][res_1253_98]">
                                    </td>

                                    <td>
                                        <input type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            name="items[${index}][res_110_2002]">
                                    </td>

                                    <td>
                                        <input type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            name="items[${index}][res_36_2003]">
                                    </td>

                                    <td>
                                        <input type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            name="items[${index}][res_314_04]">
                                    </td>

                                    <td>
                                        <input type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            name="items[${index}][res_578_04]">
                                    </td>

                                    <td>
                                        <input type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            name="items[${index}][res_492_06]">
                                    </td>

                                    <td>
                                        <input type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            name="items[${index}][res_84110]">
                                    </td>

                                    <td>
                                        <input type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            name="items[${index}][subtotal]">
                                    </td>

                                    <td>
                                        <input type="text"
                                            class="form-control form-control-sm"
                                            name="items[${index}][detalle]">
                                    </td>

                                    <td>
                                        <input type="text"
                                            class="form-control form-control-sm"
                                            name="items[${index}][fi]"
                                            value="A/B/M">
                                    </td>

                                    <td class="text-center">
                                        <button type="button"
                                            class="btn btn-danger btn-sm eliminar-item">
                                            X
                                        </button>
                                    </td>

                                </tr>
                                `;

                            $('#items-body').append(html);

                            index++;
                        }

                        // Primer item vacío
                        agregarFila();

                        $('#btn-continuar').on('click', function() {

                            $('.empresa-field').prop('readonly', true);

                            $(this).hide();

                            $('#actas-section').slideDown();
                        });

                        $('#btn-agregar-item').on('click', function() {
                            agregarFila();
                        });

                        $(document).on('click', '.eliminar-item', function() {

                            if ($('#items-body tr').length === 1) {
                                alert('Debe existir al menos un item.');
                                return;
                            }

                            $(this).closest('tr').remove();
                        });

                    });
                </script>
            @endif
        </div>
    </div>
</x-app-layout>
