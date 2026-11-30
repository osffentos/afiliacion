<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        

        <title>{{ config('app.name') }}</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        @livewireStyles

        <!-- JQuery -->
        <!--{{-- <script src="{{ asset('js/jquery.min.js') }}" defer></script> --}}-->
        <script
            src="https://code.jquery.com/jquery-3.5.1.min.js"
            integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0="
            crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.1/dist/jquery.validate.js"></script>
        

        <!-- Bootstrap -->
            <!-- CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
        <!-- Bootstrap Bundle (includes Popper) -->
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.min.js" integrity="sha384-w1Q4orYjBQndcko6MimVbzY0tgp4pWB4lZ7lr30WKz0vr/aWKhXdBNmNb5D92v7s" crossorigin="anonymous"></script>

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.7.3/dist/alpine.js" defer></script>
            

        <!-- <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script> -->
    </head>
    <body class="font-sans antialiased bg-gray-100">

        <div class="shadow p-3 bg-white rounded m-4">

            <div class="text-center">
                <h5><b><u>Detalle</u></b></h5>
            </div>

            <div style="clear: both;"></div>
            
            <div class="row no-gutters">

                <div class="col-12 col-md-4 px-4 mt-2">
                    <label>Fecha Ingreso</label>
                    <input required readonly value="{{ (new \DateTime($viewData['item']['fecha_ingreso']))->format('Y-m-d')}}" type="date" class="form-control"/>
                </div>
    
                <div class="col-12 col-md-4 px-4 mt-2">
                    <label>Fecha Factura</label>
                    <input required readonly value="{{ (new \DateTime($viewData['item']['fecha_factura']))->format('Y-m-d')}}" type="date" class="form-control"/>
                </div>
    
                <div class="col-12 col-md-4 px-4 mt-2">
                    <label>Fecha Vencimiento</label>
                    <input required readonly value="{{ (new \DateTime($viewData['item']['fecha_vencimiento']))->format('Y-m-d')}}" type="date" class="form-control"/>
                </div>
    
                <div class="col-12 col-md-4 px-4 mt-2">
                    <label>Numero Factura</label>
                    <input readonly type="number" value="{{$viewData['item']['numero']}}" class="form-control"/>
                </div>
    
                <div class="col-12 col-md-4 px-4 mt-2">
                    <label>Monto Total A Acreditar</label>
                    <input readonly value="{{$viewData['item']['monto_total_acreditar']}}" class="form-control"/>
                </div>
    
                <div class="col-12 col-md-4 px-4 mt-2">
                    <label>Monto Total A Debitar</label>
                    <input readonly value="{{$viewData['item']['monto_total_debitar']}}" class="form-control"/>
                </div>
    
                <div class="col-12 col-md-4 px-4 mt-2">
                    <label>Nombre Entidad</label>
                    <input readonly value="{{$viewData['item']['razon_social_nombre_comercial']}}" class="form-control"/>
                </div>
    
                <div class="col-12 col-md-4 px-4 mt-2">
                    <label>Categoria</label>
                    <input readonly type="text" value="{{$viewData['item']['entidad_categoria_descripcion']}}" class="form-control"/>
                </div>
    
                <div class="col-12 col-md-4 px-4 mt-2">
                    <label>Sub Categoria</label>
                    <input readonly type="text" value="{{$viewData['item']['entidad_sub_categoria_descripcion']}}" class="form-control"/>
                </div>

            </div>
            <hr/>

            <div class="mx-auto" style="width: max-content;">
                <div class="text-center">
                    <h5><b><u>Archivos</u></b></h5>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($viewData['item']['file_factura'] as $key => $file)
                        <tr>
                            <td>
                                <a href="{{route('open-file.index',['path' => str_replace('documentos/','',$file->file_path)])}}" target="_blank" >{{$file->file_name}}</a>
                            </td>
                            <td>
                                {{$file['tipo']}}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
            </div>

            <hr/>

            <div class="text-center">
                <h5><b><u>Items</u></b></h5>
            </div>

            <h5><b>Rendicion</b></h5>

            <table id="table_rendicion" class="table w-100">
                <thead class="thead-dark">
                    <tr>
                        <th>Fecha</th>
                        <th>DNI</th>
                        <th>Observacion</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
            @foreach ($viewData['item']['factura_hospital_item'] as $item)
                @if (!$item['debitar'])
                    <tr>
                        <td>{{( new \DateTime($item['fecha']))->format('d/m/Y')}}</td>
                        <td>{{$item['numero_documento']}}</td>
                        <td>{{$item['detalle']}}</td>
                        <td>{{$item['total']}}</td>
                    </tr>
                @endif
            @endforeach
                </tbody>
            </table>

            <h5><b>A Debitar </b></h5>

            <table id="table_a_debitar" class="table w-100">
                <thead class="bg-danger text-white">
                    <tr>
                        <th>Fecha</th>
                        <th>DNI</th>
                        <th>Observacion</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
            @foreach ($viewData['item']['factura_hospital_item'] as $item)
                @if ($item['debitar'])
                    <tr>
                        <td>{{( new \DateTime($item['fecha']))->format('d/m/Y')}}</td>
                        <td>{{$item['numero_documento']}}</td>
                        <td>{{$item['detalle']}}</td>
                        <td>{{$item['total']}}</td>
                    </tr>
                @endif
            @endforeach
                </tbody>
            </table>
        </div>
    </body>
</html>