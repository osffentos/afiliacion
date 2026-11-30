<x-app-layout>
    <?php
        $user = Illuminate\Support\Facades\Auth::user();
    ?>
    <x-slot name="header">
        <h3>{{(new \DateTime($viewData['liquidacion']['fecha']))->format('d/m/Y')}} - Ver Liquidacion</h3>
    </x-slot>

    <div class="container mt-4">

        <div class="float-right mb-4">
    @if ($user->role == 60)
        @if (!$viewData['liquidacion']['anulada'] && !$viewData['liquidacion']['pagado'] && $viewData['liquidacion']['checked_contaduria'])
            <a class="btn btn-primary" href="{{route('tesoreria.comprobante-pago.crear',['liquidacion_id'=>$viewData['liquidacion']['id']])}}">
                Generar Orden de Pago
            </a>
        @else
            <button disabled class="btn btn-primary">
                Generar Orden de Pago
            </button>
        @endif
        @if (!$viewData['liquidacion']['anulada'] && !$viewData['liquidacion']['pagado'] && $viewData['liquidacion']['checked_contaduria'] == false)
            <a class="btn btn-danger" href="{{route('tesoreria.liquidacion.reintegro.anular',['liquidacion_id'=>$viewData['liquidacion']['id']])}}">
                Anular
            </a>
        @else
            <button disabled class="btn btn-danger">
                Anular
            </button>
        @endif
    @endif
            @if ($user->role == 50 && $viewData['liquidacion']['checked_contaduria'] == false) 
            <a class="btn btn-success ml-4" href="{{route('contaduria.liquidacion.checked',['liquidacion_id'=>$viewData['liquidacion']['id']])}}">Contabilizado</a>
            @endif            

            @if ($viewData['liquidacion']['pagado'])
            <a class="btn btn-success" href="{{route('orden-pago.reintegros.pdf',['orden_pago_id'=>$viewData['liquidacion']['orden_pago_id']])}}" target="_blank">
                Ver Detalle
            </a>
            @else
            <a class="btn btn-success" href="{{route('liquidacion.reintegro.reintegro-pdf',['liquidacion_id'=>$viewData['liquidacion']['id']])}}" target="_blank">
                Ver Detalle
            </a>
            @endif
        </div>

        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Fecha</th>
                    <th>Afiliado</th>
                    <th>Tipo</th>
                    <th>Monto Otorgado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $key => $item)
                <tr>
                    <td>{{$item['reintegro_id']}}
                    <td>
                        <a href="{{route('afiliado.formularios.reintegro.show',['afiliado_id'=>$item['afiliado_id'],'reintegro_id'=>$item['reintegro_id']])}}" target="_blank">
                            {{(new \DateTime($item['fecha_aprobacion']))->format('d/m/Y')}}
                        </a>
                    </td>
                    <td>{{$item['apellido_nombre']}}</td>
                    <td>Reintegro</td>
                    <td>{{$item['monto_otorgado']}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mb-3">
            {{ $viewData['items']->links() }}
        </div>
    </div>
</x-app-layout>