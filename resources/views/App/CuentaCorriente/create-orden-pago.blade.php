<x-app-layout>
    <style>
    </style>
    <x-slot name="header">
        <h2>
            Cuenta Corriente - Ingresar Documento
        </h2>
    </x-slot>

    <div class="shadow p-4 my-4 bg-white border">

        <div class="row">
            <div class="col-12 col-md-4">
                <label>Tipo de Documento</label>
                <select class="form-control" name="type_document" disabled>
                    <option value="factura-cuenta-corriente">Orden de Pago</option>
                </select>
            </div>
        </div>

        <form method="POST" action="{{ route('cuenta-corriente.update-store-orden-pago') }}">
            @csrf

            @if ($viewData['item'])
                <input hidden name="id" value="{{ $viewData['item']['id'] }}" />
            @endif

            <div class="row mt-2">
                <div class="col-12 col-md-4">
                    <label>CUIT</label>
                    <div id="inputGroupInstitucion" class="input-group">
                        <input id="institucionAnswer" class="form-control" list="institucionAnswers"
                            onchange="onChangeInstitucion(this);" placeholder="Buscar Instituacion...">
                        <datalist id="institucionAnswers">
                            @foreach ($viewData['instituciones'] as $item)
                                <option
                                    data-value="{ id: '{{ $item['id'] }}', cuit: '{{ $item['cuit'] }}', razon_social: '{{ $item['razon_social'] }}' }"
                                    value="{{ $item['cuit'] }} - {{ $item['razon_social'] }}"></option>
                            @endforeach
                        </datalist>
                        <div class="input-group-append">
                            <a href="{{ route('hospital.create-institucion') }}"
                                title="Cargar nueva Razon Social / Institucion" id="btnNewInstitucion"
                                class="btn btn-success">+</a>
                        </div>
                        <input hidden required id="inputInstitucion" name="cuit" class="form-control"
                            type="text" />
                    </div>
                </div>
                <div class="col-12 col-md-4 formSection1" style="display: none;">
                    <div class="d-flex">
                        <div class="w-25">
                            <label>Pto. Venta</label>
                            <input class="form-control" name="factura_punto_venta"
                                value="{{ $viewData['item'] ? $viewData['item']['factura_punto_venta'] : '' }}" />
                        </div>
                        <div class="w-75">
                            <label>Factura Nro.</label>
                            <div class="input-group mb-3">
                                <input class="form-control" name="factura_numero"
                                value="{{ $viewData['item'] ? $viewData['item']['factura_numero'] : '' }}" />
                                <div class="input-group-append">
                                    <button class="btn btn-success" type="button">
                                        <img src="{{asset('storage/images/icon-search.png')}}" style="width: 20px; filter: invert(100%); font-size: 10px;" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4 formSection1" style="display: none;">
                    <label>Orden de Pago Fecha</label>
                    <input type="date" class="form-control" name="fecha"
                        value="{{ $viewData['item'] ? $viewData['item']['fecha'] : '' }}" />
                </div>
            </div>
            <div class="row mt-2 justify-content-end">
                <div class="col-12 col-md-4 formSection1" style="display: none;">
                    <label>Importe</label>
                    <input class="form-control" name="importe"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                        value="{{ $viewData['item'] ? $viewData['item']['importe'] : '' }}" />
                </div>
            </div>
            <div class="row mt-2 formSection1" style="display: none;">
                <div class="col-12">
                    <button class="btn btn-success float-right mt-2" type="submit">Guardar</button>
                    <div style="clear: both;"></div>
                </div>
            </div>
        </form>
    </div>
    <script type="text/javascript">
        function onChangeInstitucion() {
            let shownVal = document.getElementById("institucionAnswer").value;
            let value2send = document.querySelector("#institucionAnswers option[value='" + shownVal + "']");

            if (value2send) {
                $('#institucionAnswer').attr('readonly', true);
                eval('var data=' + value2send.dataset.value);
                $('#inputInstitucion').val(data.id);

                $('#formButtonSubmit').show();
                $('.formSection1').show();
            }
        }
    </script>
</x-app-layout>
