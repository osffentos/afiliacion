<x-app-layout>
    <?php 
        $user = Illuminate\Support\Facades\Auth::user();
        if ($user->name == 'afiaportes') $user->role = 10;
        $havePermission = $user->role == 20 && $viewData['afiliado']->filial_code == $user->filial ? true : false;
    ?>
    <x-slot name="header">
        @include('App.Partials.navbar-afiliado', [
            'action'=>'afiliado-show',
            'active'=>'datos-complementarios',
            'afiliado_id'=>$viewData['afiliado']->id,
            'userRole'=>$user->role,
            'filial_code'=>$viewData['afiliado']->filial_code,
            ])
    </x-slot>

    <div class="container">
        <div class="mt-4 mb-3">
            <h2 class="d-inline"><u>{{$viewData['afiliado']->apellido_nombre}}</u></h2>
        </div>

        <div class="p-2 border rounded bg-secondary">
            <div id="box-consultas" class="border p-2 bg-white" style="overflow-y: scroll; height: calc(100vh - 400px);">
            @foreach ($viewData['items'] as $item)
            <?php
                $myConsulta = false;
                $otherConsulta = false;
                if ($item['created_by'] == $user->id) {
                    $myConsulta = '[' . Datetime::createFromFormat('Y-m-d H:i:s',  $item['created_at'])->format('d-m-Y H:i') . '] <b>' . $item['name'] . '</b><br/>' . $item['descripcion'];
                } else {
                    $otherConsulta = '[' . Datetime::createFromFormat('Y-m-d H:i:s',  $item['created_at'])->format('d-m-Y H:i') . '] <b>' . $item['name'] . '</b><br/>' . $item['descripcion'];
                }
            ?>
            
                @if ($myConsulta)
                <div class="text-right"><?php echo $myConsulta ?></div>
                @endif
                @if ($otherConsulta)
                <div><?php echo $otherConsulta ?></div>
                @endif
                <br/>
            @endforeach
            <script type="text/javascript">
                //scroll to the bottom of "#box-consultas"
                let myDiv = document.getElementById("box-consultas");
                    myDiv.scrollTop = myDiv.scrollHeight;
            </script>
            </div>
            <form action={{route('afiliado.datos-complementarios.store',['afiliado_id'=>$viewData['afiliado']->id])}} method="POST">
                @csrf
                <div class="position-relative">
                    <textarea class="form-control" style="resize: none; width: calc(100% - 100px);" rows="3"  name="descripcion"></textarea>
                    <button type="submit" class="btn btn-success position-absolute" style="bottom: 23px; right: 10px;">Guardar</button>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>