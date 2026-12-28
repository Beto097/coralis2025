@extends('plantilla.plantillaDT')

@section('titulo')
    Pacientes
@endsection

@section('css')    
    @include('scripts.validaciones')
    @include('scripts.menorEdad')
    <style>
        /* Ajuste de tabla de pacientes: ordenada, compacta y sin scroll horizontal en escritorio */
        #datable_1.table {
            width: 100% !important;
            margin-bottom: 10px;
        }

        #datable_1.table > thead > tr > th {
            padding: 10px 18px 10px 10px;
            vertical-align: middle;
            white-space: nowrap;
        }

        #datable_1.table > thead > tr > th:last-child {
            padding: 10px 8px;
        }

        #datable_1.table > tbody > tr > td,
        #datable_1.table > tfoot > tr > th {
            padding: 9px 10px;
            vertical-align: middle;
        }

        #datable_1.table .col-nowrap {
            white-space: nowrap;
        }

        #datable_1.table .col-nombre {
            word-break: break-word;
            white-space: normal;
        }

        #datable_1.table .col-acciones {
            white-space: nowrap;
            text-align: center;
        }

        /* Botones de acción compactos en una sola línea (sobreescribe .btn.btn-sm de style.css) */
        #datable_1.table .btn.btn-sm.btnIcono {
            padding: 5px 8px;
            margin: 0 2px;
            min-width: 30px;
            height: 28px;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            vertical-align: middle;
        }

        #datable_1.table .btn.btn-sm.btnIcono i {
            font-size: 13px;
            line-height: 1;
        }

        #datable_1.table .label {
            display: inline-block;
            min-width: 68px;
            padding: 4px 8px;
            font-size: 11px;
            text-align: center;
        }

        .pacientes-search-row {
            margin-bottom: 15px;
        }
    </style>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            // Inicializar la tabla primero
            var table = $('#datable_1').DataTable();
            
            // Configurar búsqueda después de que la tabla esté lista
            $('#datable_1').on('init.dt', function () {
                // Búsqueda dinámica en tiempo real
                $('#customSearch').off('keyup').on('keyup', function() {
                    table.search(this.value).draw();
                });
                
                // Búsqueda al hacer clic en el botón
                $('#customSearchBtn').off('click').on('click', function() {
                    var searchValue = $('#customSearch').val();
                    table.search(searchValue).draw();
                });
                
                // Búsqueda al presionar Enter
                $('#customSearch').off('keypress').on('keypress', function(e) {
                    if (e.which == 13) {
                        e.preventDefault();
                        table.search(this.value).draw();
                    }
                });
            });
            
            // También configurar los eventos inmediatamente como respaldo
            setTimeout(function() {
                $('#customSearch').off('keyup').on('keyup', function() {
                    table.search(this.value).draw();
                });
                
                $('#customSearchBtn').off('click').on('click', function() {
                    var searchValue = $('#customSearch').val();
                    table.search(searchValue).draw();
                });
                
                $('#customSearch').off('keypress').on('keypress', function(e) {
                    if (e.which == 13) {
                        e.preventDefault();
                        table.search(this.value).draw();
                    }
                });
            }, 1000);
        });
    </script>
@endsection

@section('contenido')
    				
    <div class="row">
        <br>
        <div class="col-sm-10">
            <p>Este listado muestra todos los pacientes que estan registrados en el sistema.</p>
        </div>
        <div class="col-sm-2">
            <button class="btn btn-primary btn-lable-wrap left-label" id="addNewPaciente" data-toggle="modal" data-target="#addNewPacienteModal"> <span class="btn-label"><i class="fa fa-folder-o"></i> </span><span class="btn-text">Agregar Paciente</span></button>
            @include('modals.PacienteModals')
        </div>
        <br>
        <br>
        <br>
 
        <div class="col-sm-4 col-sm-offset-8">
          @include('plantilla.errores')
        </div>
        <div class="col-sm-12">
            <div class="panel panel-default card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Pacientes</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="row pacientes-search-row">
                                <div class="col-sm-5 col-md-4">
                                    <input type="text" id="customSearch" class="form-control" placeholder="Buscar paciente...">
                                </div>
                                <div class="col-sm-3 col-md-2">
                                    <button id="customSearchBtn" class="btn btn-primary">Buscar</button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-hover display" cellspacing="0" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Cédula</th>
                                            <th>Nombre</th>
                                            <th>Sexo</th>
                                            <th>Edad</th>
                                            <th>Teléfono</th>
                                            <!--<th>Email</th>-->
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        @foreach ($resultado as $fila)
                                            <tr style="font-size: 90%;">
                                            <td>{{$fila->id}}</td>
                                            <td>{{$fila->identificacion_paciente}}</td>
                                            <td>{{$fila->nombre_paciente}} {{$fila->apellido_paciente}}</td>
                                            <td>@if($fila->sexo_paciente=="m")<span class="label label-primary">Masculino</span>@else<span class="label label-info">Femenino</span>@endif</td>
                                            <td>
                                                {{$fila->edad()}}
                                            </td>
                                            <td>{{$fila->telefono_paciente}}</td>
                                            <!--<td><p style="font-size: 90%;">{{$fila->email_paciente}}</p></td>-->
                                            <td>
                                                @if (Auth::user()->accesoRuta('/consulta/create'))  
                                                  

                                                        <button type="button" title="Crear Consulta" class="@if ($fila->consultaActiva()) btn btn-warning btn-sm btnIcono disabled @else btn btn-primary btn-sm btnIcono @endif" id="crearConsulta"                
                                                            data-toggle="modal" data-target="#crearConsultaDoctorModal{{$fila->id}}" onclick="this.classList.add('disabled'); this.style.pointerEvents='none';">
                                                            <i id="iconoBoton" class="@if ($fila->consultaActiva()) fa fa-clock-o @else fa fa-file @endif"></i>
                                                        </button>
                                                        @if (!$fila->consultaActiva())
                                                            @include('modals.CrearConsultaDoctorModals')
                                                        @endif    
                                                  
                                                @endif 
                                             
                                                @if (Auth::user()->accesoRuta('/paciente/historia/clinica'))

                                                    <a class="btn btn-info btn-sm btnIcono" title="ver Historial" href="{{route('paciente.verHistorial', ['id'=> $fila->id] )}}" class=""><i id="iconoBoton" class="fa fa-files-o"></i></a>

                                                @endif  
                                                @if (Auth::user()->accesoRuta('/paciente/update')) 
                                                    {{-- <a class="btn btn-success btn-sm " title="Modificar paciente" href="{{route('paciente.update', ['id'=> $fila->id] )}}" class=""><i id="iconoBoton" class="fas fa-user-edit"></i></a> --}}
                                                    <button type="button" title="Editar paciente" class="btn btn-success btn-sm btnIcono " id="editPaciente"                
                                                        data-toggle="modal" data-target="#editarPacienteModal{{$fila->id}}">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                    @include('modals.editarPacienteModals')
                                                @endif
                                                
                                                @if (Auth::user()->accesoRuta('/paciente/delete')) 
                                                    @if($fila->estado_paciente == 1)

                                                        <a class="btn btn-danger btn-sm btnIcono" title="Eliminar paciente" href="{{route('paciente.delete', ['id'=> $fila->id] )}}" onclick="
                                                        return confirm('Desea eliminar este paciente del sistema?')"><i class="fa fa-trash-o"></i></a>
                                                    
                                                    @else
                                                        
                                                        <a class="btn btn-warning btn-sm btnIcono" title="Desbloquear paciente" href="{{route('paciente.desbloquear', ['id'=> $fila->id] )}}" onclick="
                                                        return confirm('Desea desbloquear este paciente del sistema?')"><i class="fa fa-unlock-alt"></i></a>
                                                    
                                                    @endif 
                                                @endif
                                                
                                                
                                            </td>
                                            </tr>
                                        @endforeach
                                       
                                    </tbody>
                                
                                    <tfoot>
                                        <tr>                                                                                   
                                            <th>ID</th>
                                            <th>Cédula</th>
                                            <th>Nombre</th>
                                            <th>Sexo</th>
                                            <th>Edad</th>
                                            <th>Teléfono</th>
                                            <!--<th>Email</th>-->
                                            <th>Acciones</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>	
        </div>
    </div>
@endsection

@section('ordenarTabla')

    ,"order": [[0,'desc']]
    ,"autoWidth": false
    ,"columns": [
      { "width": "6%", "className": "text-center col-nowrap" },
      { "width": "13%", "className": "col-nowrap" },
      { "width": "34%", "className": "col-nombre" },
      { "width": "10%", "className": "text-center col-nowrap" },
      { "width": "9%", "className": "text-center col-nowrap" },
      { "width": "12%", "className": "text-center col-nowrap" },
      { "width": "16%", "orderable": false, "searchable": false, "className": "text-center col-acciones" }
    ],
    "pageLength": 15,
    lengthMenu: [15, 30, 50, 100]

@endsection