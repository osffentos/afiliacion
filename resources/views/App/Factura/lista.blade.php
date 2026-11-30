<x-app-layout>
    <?php $user = Illuminate\Support\Facades\Auth::user() ?>
    <x-slot name="header">
        <h3>Lista de Facturas</h3>
    </x-slot>

    <div class="container">

        <form method="POST" action="{{route('factura.post-lista')}}" class="mt-4">
            @csrf

            <div style="width: max-content;">
                <h5><u>Fecha de ingreso:</u></h5>
                <div style="width: 200px;" class="float-left">
                    <label>Desde: </label>
                    <input type="date" class="form-control" name="start" value="{{$viewData['start']}}"/>
                </div>
                
                <div style="width: 200px;" class="float-left ml-2">
                    <label>Hasta: </label>
                    <input type="date" class="form-control" name="end" value="{{$viewData['end']}}"/>
                </div>
                <div style="clear: both;"></div>

                <button type="submit" class="btn btn-primary float-right mt-2">Filtrar</button>
                <div style="clear: both;"></div>
            </div>
        </form>

        <table class="table mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Fecha Ingreso</th>
                    <th>Tipo</th>
                    <th>Entidad</th>
                    <th>Total A Acreditar</th>
                    <th>Total A Debitar</th>
                    <th>Estado</th>
                    <th>Contabilizado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($viewData['items'] as $item)
                    <tr>
                        <td>
                            @if ($item['factura']['file_path'])
                            <a href="{{route('open-file.index',['path' => str_replace('documentos/','',$item['factura']['file_path'])])}}" target="_blank" >
                                {{ (new \DateTime($item['fecha_ingreso']))->format('Y-m-d') }}
                            </a>
                            @else
                            {{ (new \DateTime($item['fecha_ingreso']))->format('Y-m-d') }}
                            @endif
                        </td>
                        <td>{{--$item['tipo']--}}Factura Hospital</td>
                        <td>{{$item['nombre']}}</td>
                        <td>
                            <a target="_blank" href="{{route('factura.pdf-items',['tipo'=>'acreditar','factura_id'=>$item['id']])}}">
                                {{$item['monto_total_acreditar']}}
                            </a>
                        </td>
                        <td>
                            <a target="_blank" href="{{route('factura.pdf-items',['tipo'=>'debitar','factura_id'=>$item['id']])}}">
                                {{$item['monto_total_debitar']}}
                            </a>
                        </td>
                        <td>
                            <span class="btn 
                                {{$item['status'] == 'pendiente' ? 'btn-danger' : ''}}
                                {{$item['status'] == 'aprobado' || $item['status'] == 'contabilizado' ? 'btn-success' : ''}}
                                {{$item['status'] == 'rechazado' ? 'btn-secondary' : ''}}
                                ">
                            {{$item['status']}}
                            </span>
                        </td>
                        <td>
                            <input onclick="{{ !$item['checked_contaduria'] && $user->role == 50 ? 'checkedContaduria(this,'.$item['id'].');' : 'return false;'}}" type="checkbox" {{$item['checked_contaduria'] ? 'checked=TRUE' : ''}} />
                            @csrf
                        </td>
                        <td>
                            <a class="btn btn-success" target="_blank" href="{{route('factura.show-hospital',['factura_id'=>$item['id']])}}">
                                Detalle
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

   <script type="text/javascript">
   const routeChecked = "{{route('contaduria.factura.checked',['id'=>'p_id'])}}";
        function checkedContaduria(checkbox,id) {
            if ($(checkbox).is(":checked")) {
                $.ajax({
                    url: routeChecked.replace('p_id',id),
                    type: 'GET',
                    success: function (response) {
                        console.log(response);
                        //location.reload()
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
</x-app-layout>