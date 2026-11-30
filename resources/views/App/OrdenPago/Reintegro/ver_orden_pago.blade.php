<x-app-layout>
    <?php
        $user = Illuminate\Support\Facades\Auth::user();
    ?>
    <x-slot name="header">
        <h3>Orden de Pago</h3>
    </x-slot>

    <div class="container mt-4">

        <div class="shadow p-3 mb-5 mt-4 bg-white rounded">
            <div class="row no-gutters">
                <div class="col-12">
                    <label class="float-left mr-4"><b>Nro. Orden de Pago: #{{$viewData['item']['id']}}</b></label>
                    <a class="btn btn-success float-right" href="{{route('orden-pago.reintegros.pdf',['orden_pago_id'=>$viewData['item']['id']])}}" target="_blank">Ver Detalle</a>
                </div>
            </div>
            
            <div>
                <div class="float-left mr-4">
                    <label>Fecha</label>
                    <input readonly type="date" class="form-control" style="width:200px;" value="{{$viewData['item']['fecha']}}"/>
                </div>
                <div>
                    <label>Banco</label>
                    <input readonly type="text" class="form-control" style="width:300px;" value="{{$viewData['item']['banco']}}"/>
                </div>
            </div>
            <br/>
            <div class="row no-gutters">
                @foreach ($viewData['comprobantes'] as $item)
                <div class="col-12 col-md-6 d-inline">
                    <div class="mx-4 shadow p-3 mb-5 mt-2 bg-white rounded border">
                        <label><b>Comprobante Numero: #{{$item['id']}}</b></label>
                        <br/>
                        <label><b><u>Fecha</u></b></label>
                        <input class="form-control" type="date" value="{{(new \DateTime($item['fecha']))->format('Y-m-d')}}" readonly/>
                        <label class="mt-2"><b><u>CBU</u></b></label>
                        <input class="form-control" type="text" value="{{$item['cbu']}}" readonly/>
                        <label class="mt-2"><b><u>Banco</u></b></label>
                        <input class="form-control" type="text" value="{{$item['banco']}}" readonly/>
                        <label class="mt-2"><b><u>Monto</u></b></label>
                        <input class="form-control" type="text" value="{{$item['monto']}}" readonly/>
                        <label class="mt-2"><b><u>Archivo - Comprogante de Pago</u></b></label>
                        <br/>
                        <a href="{{route('open-file.index',['path' => str_replace('documentos/','',$item['file_path'])])}}" target="_blank" >{{$item['file_name']}}</a>
                        <br/>
                        <label class="mt-2"><b><u>Pagado a:</u></b></label>
                        <input class="form-control" type="text" value="{{$item['apellido_nombre']}}" readonly/>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-2 text-center" style="height: 55px;">
            @if ($viewData['item']['checked_contaduria'])
                <button clasS="btn btn-success" disabled>Contabilizado</button>
            @else
                @if ($user->role == 50)
                <a class="btn btn-success" href="{{route('contaduria.orden-pago.checked',['orden_pago_id'=>$viewData['item']['id']])}}">Contabilizado</a>
                @else
                <button clasS="btn btn-danger" disabled>No Contabilizado</button>
                @endif
            </div>
            @endif
            
        </form>
    </div>
</x-app-layout>