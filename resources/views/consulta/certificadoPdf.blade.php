<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
   <style>
    @page {
        size: 17in 22in;
        margin: 1mm;
    }

    #nRegistro{
        font-family: Arial, Helvetica, sans-serif;
        font-weight: bold;
        font-size:35px;
        color: red;
    }

    #fila{
        font-family: Arial, Helvetica, sans-serif;        
        font-size:25px;
        color: black;
    }

    body {
      margin: 0;
      padding: 0;
      background-image: url('{{ \App\Models\ConfiguracionSucursal::rutaPublica('papeleria_certificado', $consulta->sucursal_id ?? null) }}');
      background-size:98%; /* O "contain", depende de lo que quieras */
      background-repeat: no-repeat;
      background-position: top center;
    }

    .pagina {
        width: 100%;
        height: 100%;
        box-sizing: border-box;
        font-family: sans-serif;
        position: relative;
    }
  </style>
  <!-- CSS only -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
</head>
<body>
    
        <div class="pagina">
            <div>    
                <p id="nRegistro" style="padding-top: 215px; padding-left: 1280px;">N° {{$numero}}</p>
            </div>
            <div>
                <p id="fila" style="position:absolute; margin-top: 300px; padding-left: 260px;">{{$consulta->paciente->nombre_paciente}} {{$consulta->paciente->apellido_paciente}}</p> <p id="fila" style="position:absolute; margin-top: 300px; padding-left: 1080px;">{{$consulta->paciente->identificacion_paciente}} </p>
            </div>
            
            <div style="position:absolute; text-align: left; width: 10%; margin-top: 115px; margin-left: 130px;">
                @if($firma)
                    <img src="img/firmas/{{$consulta->doctor->nombre_usuario}}.PNG" width="150"/>
                @endif
            </div>
            <div style="position:absolute; margin-top: 115px; margin-left: 330px;" >
                @if($sello)
                    <img src="img/sellos/{{$consulta->doctor->nombre_usuario}}.PNG" width="150"/>
                @endif
            </div>
            <div>
                <p style="position:absolute ; margin-top: 670px; padding-left: 1130px;" id="fila">{{\Carbon\Carbon::parse($fecha)->format('d-m-Y')}} </p>
            </div>
                    
           

        </div>
   
</body>
</html>


