<x-app-layout>
    <?php
        $user = Illuminate\Support\Facades\Auth::user();
    ?>
    <x-slot name="header">
        <h3>Lista Liquidaciones</h3>
    </x-slot>

    <div class="container mt-4">

        <form id="form_search" class="shadow p-3 mb-5 bg-white rounded" method="GET" action="{{route('liquidacion.reintegro.list')}}">

            <h4>Fecha Ingreso</h4>
            <div>                
                <div class="float-left">
                    <label><b>Inicio</b></label>
                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio"/>
                </div>
                <div class="float-left ml-2">
                    <label><b>Fin</b></label>
                    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin"/>
                </div>
                <div style="clear: both;"></div>
            </div>
            <div class="d-flex align-items-end justify-content-end mt-2">
                <button class="btn btn-success" type="submit">Buscar</button>
            </div>
        </form>
        <script type="text/javascript">
            $(document).ready(function() {
                $("#form_search").submit(function() {
                    if($("#cuil").val()=="") {
                            $("#cuil").remove();
                    }
                    if($("#nombre").val()=="") {
                            $("#nombre").remove();
                    }
                    if($("#numero_expediente").val()=="") {
                            $("#numero_expediente").remove();
                    }
                    if($("#fecha_inicio").val()=="") {
                            $("#fecha_inicio").remove();
                    }
                    if($("#fecha_fin").val()=="") {
                            $("#fecha_fin").remove();
                    }
                });
             });
        </script>

        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Fecha</th>
                    <th>Monto Rendicion</th>
                    <th>Monto Debitar</th>
                    <th>Contabilizado</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $key => $item)
                <tr>
                    <td>{{$item['id']}}</td>
                    <td>
                        {{(new \DateTime($item['fecha']))->format('d/m/Y')}}
                    </td>
                    <td>${{$item['monto_acreditar']}}</td>
                    <td>${{$item['monto_debitar']}}</td>
                    <td>
                        <?php $onclick = "onclick=checkedContaduria(this,".$item['id'].")"; ?>
                        <input type="checkbox" {{$item['checked_contaduria'] ? 'checked=TRUE' : ''}} {{ $user->role == 50 ? $onclick : 'disabled="true"'}} />
                    </td>
                    <td class="text-center">
                        @if ($item['anulada'])
                            <button disabled class="btn btn-danger">ANULADA</button>
                        @endif
                        @if ($item['pagado'])
                            <button disabled class="btn btn-success">PAGADA</button>
                        @endif
                        @if (!$item['pagado'] && !$item['anulada'])
                            <button disabled class="btn btn-danger">NO PAGADA</button>
                        @endif
                    </td>
                    <td class="text-center">
                        @if ($item['tipo'] == 'reintegro_afiliado')
                        <a class="btn btn-success" href="{{route('liquidacion.reintegro.show',['liquidacion_id'=>$item['id']])}}">Ver</a>
                        @else
                        <a class="btn btn-success" href="{{route('liquidacion.factura-hospital.show',['liquidacion_id'=>$item['id']])}}">Ver</a>
                        @endif
                    </td>
                    
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="">
            {{ $viewData['items']->links() }}
        </div>
    </div>
    @if ($user->role == 50)
    <script type="text/javascript">

        const checked_contaduria = "{{route('contaduria.liquidacion.checked',['liquidacion_id'=>'p_liquidacion_id'])}}";
        function checkedContaduria(checkbox,liquidacion_id) {
            if ($(checkbox).is(":checked")) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: checked_contaduria.replace('p_liquidacion_id',liquidacion_id),
                    type: 'GET',
                    success: function (response) {
                        location.reload();
                    },
                    error: function (response) {
                        alert('Ah ocurrido un error inesperado!')
                    },
                    cache: false,
                    processData: false,
                    contentType: false
                });
            } else {
                alert('El item ya esta contabilizado.')
                $(checkbox).prop('checked', true);
            }
            
        }
    </script>
    @endif
</x-app-layout>