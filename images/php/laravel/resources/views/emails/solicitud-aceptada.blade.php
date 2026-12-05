<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud aceptada · Gobernación de Norte de Santander</title>
</head>
<body>
    <p>Estimado <i>{{ $nombres }}</i>,</p>
    <p>
        Le informamos que la solicitud realizada el dia <strong>{{ $fecha }}</strong> con número de 
        radicado <strong>{{$radicado}}</strong> para <strong>{{$tramite}}</strong> ha sido aceptada.
        A continuación, se añaden las siguientes observaciones:
    </p>
    <ul>
        @foreach ($comentarios as $comentario)
        <li>{{ $comentario->comentario }}</li>        
        @endforeach
    </ul>
    <p>
        Si tiene alguna consulta adicional o requiere asistencia, 
        no dude en comunicarse con nosotros a través de 
        <a href="mailto:transito.tramites@nortedesantander.gov.co">transito.tramites@nortedesantander.gov.co</a>
    </p>
    <p>
        Atentamente,<br>
        Secretaría de Tránsito, sede operativa El Zulia<br>
    </p>
</body>
</html>