<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Empresas') }}
        </h2>
    </x-slot>
        
    <div class="mt-4">
        <div>
            <div class="float-left m-2">
                <form method="get" action="{{route('empresa.index')}}" >
                    <div class="input-group mb-3">
                        <input name="cuit" type="number" maxlength="11" class="form-control" placeholder="CUIT">
                        <div class="input-group-append">
                            <button class="btn btn-success" type="submit">Buscar</button>
                        </div>
                    </div>
                </form>
            </div>
            <a class="btn btn-success float-left m-2" href="{{ route('empresa.create') }}">Agregar Empresa</a>
            <div class="float-right m-2">
                <a class="btn btn-primary" target="_blank" href="{{route('empresa.index',['submit' => 'exportar-excel'])}}">Empresas Cargadas Excel</a>
            </div>
            <div class="float-right m-2">
                <a class="btn btn-primary" target="_blank" href="{{route('empresa.index',['submit' => 'exportar-pdf'])}}">Empresas Cargadas PDF</a>
            </div>
            <div style="crea: both;"></div>
        </div>
        @if (isset($viewData['items']) && $viewData['items']->count() > 0)
        <div class="table-responsive spacious-container" data-fl-scrolls>
            <table id="table_certificado_estudios" class="table">
                <thead class="thead-dark">
                    <tr style="max-width:100%; white-space:nowrap;">
                        <th></th>
                        <th>Cuit</th>
                        <th>Razon Social</th>
                        <th>Filial</th>
                        <th>Provincia</th>
                        <th>Campo</th>
                        <th>Fecha Aprob.</th>
                        <th>Fecha Alta</th>
                        <th>Fecha Baja</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewData['items'] as $item)
                    <tr>
                        <td class="text-center" style="width: 215px;">
                            <a class="btn btn-danger mx-1 float-left" href="{{ route('empresa.baja-plan', ['cuit' => $item['cuit']]) }}" onclick="return confirm('Confirmar dar de baja la empresa {{$item['denominacion']}}')">Baja Plan</a>
                            <a class="btn btn-success mx-1 float-left" href="{{ route('empresa.edit', ['cuit' => $item['cuit']]) }}">Detalle</a>
                        </td>
                        <td>{{$item['cuit']}}</td>
                        <td>{{$item['denominacion']}}</td>
                        <td>{{$item['filial_codigo'].' - '.$item['filial_descripcion']}}</td>
                        <td>{{$item['provincia_codigo'].' - '.$item['provincia_descripcion']}}</td>
                        <td>{{$item['codigo_empresa_campo']}}</td>
                        <td style="white-space: nowrap;">{{$item['fecha_aprobacion']}}</td>
                        <td style="white-space: nowrap;">{{$item['fecha_alta']}}</td>
                        <td style="white-space: nowrap;">{{$item['fecha_baja']}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $viewData['items']->withQueryString()->links() }}
        </div>
        @endif

        @if (isset($viewData['item']) && $viewData['item'])
        <div class="table-responsive spacious-container" data-fl-scrolls>
            <table id="table_certificado_estudios" class="table">
                <thead class="thead-dark">
                    <tr style="max-width:100%; white-space:nowrap;">
                        <th></th>
                        <th>Cuit</th>
                        <th>Razon Social</th>
                        <th>Calle</th>
                        <th>Numero</th>
                        <th>Piso</th>
                        <th>Departamento</th>
                        <th>Localidad</th>
                        <th>Codigo Postal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">
                            <a class="btn btn-danger mx-1" href="{{ route('empresa.baja-plan', ['cuit' => $viewData['item']['cuit']]) }}">Baja Plan</a>
                            <a class="btn btn-success mx-1" href="{{ route('empresa.edit', ['cuit' => $viewData['item']['cuit']]) }}">Detalle</a>
                        </td>
                        <td>{{$viewData['item']['cuit']}}</td>
                        <td>{{$viewData['item']['denominacion']}}</td>
                        <td>{{$viewData['item']['calle']}}</td>
                        <td>{{$viewData['item']['numero_puerta']}}</td>
                        <td>{{$viewData['item']['piso']}}</td>
                        <td>{{$viewData['item']['departamento']}}</td>
                        <td>{{$viewData['item']['localidad']}}</td>
                        <td>{{$viewData['item']['codigo_postal']}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif
    </div>
</x-app-layout>