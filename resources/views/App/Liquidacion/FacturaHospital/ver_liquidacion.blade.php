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
            <a class="btn btn-danger" href="{{route('tesoreria.liquidacion.factura-hospital.anular',['liquidacion_id'=>$viewData['liquidacion']['id']])}}">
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

            <a class="btn btn-success" href="{{route('liquidacion.factura-hospital.pdf',['liquidacion_id'=>$viewData['liquidacion']['id']])}}" target="_blank">
                Ver PDF
            </a>
        </div>

        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha Ingreso</th>
                    <th>Hospital</th>
                    <th>Monto Total Rendicion</th>
                    <th>Monto Total Debitar</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $key => $item)
                <tr>
                    <td>{{(new \DateTime($item['fecha_ingreso']))->format('d/m/Y')}}</td>
                    <td>{{$item['nombre']}}</td>
                    <td>{{$item['monto_total_acreditar']}}</td>
                    <td>{{$item['monto_total_debitar']}}</td>
                    <td>
                        <a class="btn btn-success" href="{{route('factura.show-hospital',['factura_id'=>$item['id']])}}" target="_blank">
                            Ver Detalle
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mb-3">
            {{ $viewData['items']->links() }}
        </div>
    </div>
</x-app-layout>