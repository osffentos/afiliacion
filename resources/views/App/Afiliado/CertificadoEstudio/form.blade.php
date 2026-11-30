<x-app-layout>
    <?php 
        $user = Illuminate\Support\Facades\Auth::user();
        $user->role = $user->role == "admin" ? 10 : $user->role;
        if (!isset($viewData['item'])) $viewData['item'] = false;

        $fechaVencimiento;
        if  ( intval(date('m')) >= 4 && intval(date('m')) <= 7 ) {
            $fechaVencimiento = date('Y').'-'.'08-01';
        }
        if  ( intval(date('m')) >= 8 && intval(date('m')) <= 12 ) {
            $year = intval(date('Y'))+1;
            $fechaVencimiento = $year.'-'.'04-01';
        }
        if ( intval(date('m')) <= 3 ) {
            $fechaVencimiento = date('Y').'-'.'04-01';
        }
    ?>
    <x-slot name="header">
        @include('App.Partials.navbar-afiliado', [
            'action'=>'afiliado-show',
            'active'=>'formularios',
            'afiliado_id'=>$viewData['afiliado']['id'],
            'userRole'=>$user->role,
            'filial_code'=>$viewData['afiliado']['filial_code'],
            ])
    </x-slot>
    <div class="shadow p-3 mb-5 bg-white rounded mx-auto mt-3" style="width: max-content;">

        @if ($viewData['item']['status'] == 'pendiente')
        <span class="p-2 bg-primary text-white rounded">Pendiente</span>
        @endif
        <h1 class="text-center"><u>Certificado de Estudio</u></h1>
        <h3 class="text-center"><a target="_blank"href="{{route('afiliado.show',['afiliado_id'=>$viewData['afiliado']['id']])}}">{{$viewData['afiliado']['apellido_nombre']}}</a></h3>
        <form action="{{route('afiliado.certificado-estudio.storeUpdate',['afiliado_id'=>$viewData['afiliado']['id']])}}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($viewData['item'])
                <input hidden value="{{$viewData['item']['id']}}" name="item_id" />
            @endif
            <div class="row no-gutters">
                <div class="col-12 col-md-4">
                    <div class="mx-2">
                        <label>Fecha Carga</label>
                        <input 
                            name="fecha_carga" 
                            {{
                                $viewData['item'] 
                                ? 'readonly=true' : ''
                            }} 
                            type="date" 
                            class="form-control" 
                            style="width: max-content;" 
                            value="{{$viewData['item']['fecha_carga'] ? $viewData['item']['fecha_carga'] : ''}}" />
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="mx-2">
                        <label>Fecha Emision</label>
                        <input 
                            name="fecha_emision" 
                            {{
                                $viewData['item'] 
                                ? 'readonly=true' : ''
                            }} 
                            type="date" 
                            class="form-control" 
                            style="width: max-content;"  
                            value="{{$viewData['item']['fecha_emision'] ? $viewData['item']['fecha_emision'] : ''}}" />
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="mx-2">
                        <label>Fecha Vencimiento</label>
                        <input 
                            name="fecha_vencimiento" 
                            {{
                                $viewData['item'] 
                                ? 'readonly=true' : ''
                            }} 
                            type="date" 
                            class="form-control" 
                            style="width: max-content;" 
                            value="{{$viewData['item']['fecha_vencimiento'] ? $viewData['item']['fecha_vencimiento'] : ''}}" 
                            required />
                    </div>
                </div>
            </div>
            @if ($viewData['archivo'])
            <div class="mt-2">
                <label><b>Archivo</b></label><br/>
                <a href="{{route('open-file.index',['path' => str_replace('documentos/','',$viewData['archivo']->path)])}}" target="_blank" >{{$viewData['archivo']->name}}</a>
            </div>
            @endif
            
            <div class="mt-2 mx-2">
                <input type="file" name="archivo" class="form-control" required/>
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-success float-right">Enviar</button>
                @if ($viewData['archivo'])
                    <a
                        class="btn btn-danger float-right mr-2"
                        href="{{route('afiliado.certificado-estudio.delete',['afiliado_id' => $viewData['afiliado']['id'],'certificado_estudio_id' => $viewData['item']['id']])}}"
                        onclick="return confirm('¿Seguro que desea eliminer el Certificado de Estudio?')">
                        Eliminar
                    </a>
                @endif
                <div style="clear: both;"></div>
            </div>
        </form>
        @if (
            $viewData['item']['status'] == 'pendiente' 
            && (
                $user->role == 10
                || $user->role == "admin"
                )
            )
        <div class="mt-2">
            <a class="btn btn-success float-right ml-2" href="{{route('certificado-estudio.resolver',['certificado_estudio_id'=>$viewData['item']['id'],'status'=>'aprobado'])}}">Aprobar</a>
            <a class="btn btn-danger float-right" href="{{route('certificado-estudio.resolver',['certificado_estudio_id'=>$viewData['item']['id'],'status'=>'rechazado'])}}">Rechazar</a>
            <div style="clear: both;"></div>
        </div>
        @endif
    </div>
</x-app-layout>