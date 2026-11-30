<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
        <title>Factura Hospital</title>
</head>
    <body>
        <p>{{$viewData['mensaje']}}</p>
        <a href="{{route('public.factura-show',['token'=>$viewData['token']])}}">Ver Factura</a>
    </body>
</html>