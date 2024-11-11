<x-app-layout>
    <style>
        table th {
            font-size: 12px;
        }
        .pagination {
            justify-content: end;
        }
        #tabla_impresion {
            display: none;
        }

        @media screen and (max-width: 991px) {
            .tabla_agendamiento {
                overflow-x: scroll;
            }
            .tabla {
                width: 2000px;
                font-size: 12px;
            }
            .tabla tr th {
                font-size: 10px;
            }
            .tabla tr td {
                padding: 5px;
            }
        }
    </style>

    <div class="col-12 mt-3">
        <div class="max-w-12xl mx-auto sm:px-6 lg:px-5">
            <div class="dark:bg-gray-400 overflow-hidden">
                <div class="col-12">
                    <div class="col 12">
                        <div class="row">

                            <div class="col-12 mb-3 p-3 pt-0 pb-0">
                                <div class="col-lg-12 mb-3 text-center">
                                    <h4>AGENDAMIENTOS PARA RETIRO DE ENCOMIENDAS</h4>
                                </div>
                                <div class="row">
                                    
                                    <div class="col-lg-3">
                                        @if(auth()->user()->perfil == 'SUPERADMIN')
                                            <div class="form-floating">
                                                {{-- <select class="form-control" onchange="buscar()" id="buscadorZona" style="border-radius: 0;"> --}}
                                                <select class="form-control" onchange="buscarZona()" id="buscadorZona" style="border-radius: 0;">
                                                    <option value="" selected disabled>Seleccione ..</option>
                                                        {{-- <option value="ver todo">VER TODO</option>
                                                        <option value="Asunción">Asunción</option>
                                                        <option value="Ciudad del Este">Ciudad del este</option> --}}
                                                        @foreach($ciudad as $c)
                                                            <option value="{{ $c->ciudad }}">{{ $c->ciudad }}</option>
                                                        @endforeach
                                                    {{-- @foreach($user as $u)
                                                        <option value="{{ $u->zona }}">{{ mb_strtoupper($u->zona) }}</option>
                                                    @endforeach --}}
                                                </select>
                                                <label for="buscador">CIUDAD</label>
                                            </div>
                                        @else   
                                            <div class="form-floating">
                                                <input type="text" id="buscadorZona" value="{{ auth()->user()->zona }}" readonly class="form-control border">
                                                <label for="buscador">ZONA</label>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-floating">
                                            <select name="" id="localidad" onchange="buscarAgendamientoPorZona()" class="form-control">

                                            </select>
                                            <label for="">ZONA</label>
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-floating">
                                            <input type="date" class="form-control border" value="{{ date('Y-m-d') }}" onchange="buscarAgendamientoPorZona()" id="desde" placeholder="BUSCAR">
                                            <label for="buscador">FECHA</label>
                                        </div>
                                    </div>

                                    {{-- <div class="col-lg-2 col-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control border" id="hasta" onchange="buscar()" placeholder="BUSCAR">
                                            <label for="buscador">HASTA</label>
                                        </div>
                                    </div> --}}

                                    {{-- <div class="col-lg-3">
                                        <div class="form-floating">
                                            <input type="text" class="form-control border" id="buscador" onkeyup="buscar()">
                                            <label for="buscador">BUSCAR</label>
                                        </div>
                                    </div> --}}
                                    <div class="col-lg-3 mt-lg-0 mt-3">
                                        <button class="btn btn-dark h-100" onclick="agregarAgendamientoModal()" data-bs-toggle="modal" data-bs-target="#modalAgregarAgendamiento" style="float: right; font-size: 12px; border-radius: 0; margin-right: 5px;">+ AGREGAR</button>
                                        <button class="btn btn-secondary h-100" data-bs-toggle="modal" data-bs-target="#modalChoferes" style="font-size: 12px; float: right; border-radius: 0; margin-right: 5px;">+ CHOFER</button>
                                        <button class="btn btn-success h-100" data-bs-toggle="modal" data-bs-target="#modalImprimir" style="font-size: 12px; float: right; border-radius: 0; margin-right: 5px;"><i class="fa-solid fa-print"></i> IMPRIMIR</button>
                                    </div>
                                </div>
                                
                            </div>

                            <div class="col-12">
                                <div class="col-12 p-3 bg-white">
                                    <div class="col-12 tabla_agendamiento">
                                        @include('back.agendamiento.tablaAgendamiento')
                                    </div> 
                                </div> 
                            </div>

                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </div>

    <!-- Modal Imprimir-->
    <div class="modal fade" id="modalImprimir" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="mb-0">IMPRIMIR AGENDAMIENTO</p>
                    <button type="button" class="btn-close" onclick="reload()"></button>
                </div>
                <form action="" id="imprimirAgendamiento">
                    <div class="modal-body pt-5 pb-5">
                        <div class="col-12 text-center">
                            <div class="col-12 text-primary mb-4">
                                <i class="fa-solid fa-print" style="font-size: 80px;"></i>
                            </div>
                            <div class="col-12 text-center">
                                <p>Asignar personal</p>
                            </div>
                            <div class="form-floating">
                                <select name="personal" required id="personal" onchange="asignarPersonal()" class="form-control">
                                    <option value="" disable selected>Seleccione personal ..</option>
                                    @foreach($chofer as $ch)
                                        <option value="{{ $ch->nombre }}">{{ $ch->nombre }}</option>
                                    @endforeach
                                </select>
                                <label for="">ASIGNAR PERSNAL</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="justify-content: center;">
                        <button type="submit" class="btn btn-warning p-4">IMPRIMIR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Modal AGREGAR AGENDAMIENTO -->
    <div class="modal fade" id="modalAgregarAgendamiento" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content modal_agregar_agendamiento">
                
            </div>
        </div>
    </div>

    <!-- Modal Eliminar Agendamiento-->
    <div class="modal fade" id="modalEliminarAgendamiento" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="mb-0">ELIMINAR AGENDAMIENTO</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="eliminarAgendamiento">
                    <div class="modal-body pt-5 pb-5">
                        <div class="col-12 text-center">
                            <div class="col-12 text-center mb-4">
                                <i class="fa-solid fa-exclamation text-danger" style="font-size: 80px;"></i>
                            </div>
                            <div class="col-12 text-center">
                                <input type="hidden" id="id_eliminar_agendamiento" name="id" class="form-control">
                                <p>¿Estás seguro que deseas eliminar este agendamiento?</p>
                                <p class="text-danger">Esta acción no se puede revertir</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="justify-content: center;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                        <button type="submit" class="btn btn-danger">ELIMINAR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal EDITAR AGENDAMIENTO -->
    <div class="modal fade" id="modalEditarAgendamiento" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content modal_editar_agendamiento">
                
            </div>
        </div>
    </div>

    <!-- Modal Asignar chofer-->
    <div class="modal fade" id="modalAsignarChofer" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <p class="mb-0">ASIGNAR CHOFER</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="col-12">
                    <div class="col-12">
                        <div class="row g-2">

                            <input type="hidden" name="id" id="id_asignado" class="form-control">

                            <div class="col-6">
                                <div class="form-floating">
                                    <input type="text" name="lat" id="lat_asignado" readonly class="form-control border">
                                    <label for="">LATITUD</label>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="form-floating">
                                    <input type="text" name="lng" id="lng_asignado" readonly class="form-control border">
                                    <label for="">LONGITUD</label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" name="nombre" id="nombre_asignado" readonly class="form-control border">
                                    <label for="">NOMBRE / EMPRESA</label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" name="remitente" id="remitente_asignado" readonly class="form-control border">
                                    <label for="">REMITENTE</label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" name="telefono" id="telefono_asignado" readonly class="form-control border">
                                    <label for="">TELÉFONO</label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" name="ciudad" id="ciudad_asignado" readonly class="form-control border">
                                    <label for="">CIUDAD</label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" name="barrio" id="barrio_asignado" readonly class="form-control border">
                                    <label for="">BARRIO</label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" name="direccion" id="direccion_asignado" readonly class="form-control border">
                                    <label for="">DIRECCIÓN</label>
                                </div>
                            </div>
                            
                        </div>
                    </div>

                    <div class="col-12 mt-3 border-top pt-3">
                        <div class="form-floating">
                            <select name="chofer" onchange="mostarTelefonoChofer()" id="chofer_asignado" class="form-control" style="border-radius: 0;">
                                
                            </select>
                            <label for="">PERSONAL ASIGNADO</label>
                        </div>
                    </div>
                    <input type="hidden" id="telefono_chofer" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                <a href="" target="_blank" id="linkEnvioWhatsapp" onclick="enviarMensaje()" class="btn btn-dark">ENVIAR AL ENCARGADO</a>
            </div>
        </div>
        </div>
    </div>

    <!-- Modal Choferes-->
    <div class="modal fade" id="modalChoferes" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="mb-0" id="exampleModalLabel">ADMINISTRAR CHOFERES</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-12">

                        <form action="" id="agrgarChofer">
                            <div class="col-12">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" name="nombre">
                                            <label for="floatingInputGrid">NOMBRE Y APELLIDO</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" name="telefono">
                                            <label for="floatingInputGrid">TELÉFONO</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-floating">
                                            <input type="number" class="form-control" name="nro">
                                            <label for="floatingInputGrid">NRO. UND.</label>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <button type="submit" class="btn btn-dark w-100 h-100" style="border-radius: 0;">+</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <div class="col-12 mt-3">
                            <table class="table border mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>NOMBRE</th>
                                        <th style="width: 100px;">TELÉFONO</th>
                                        <th class="text-center" style="width: 100px;">NRO. UND.</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($chofer as $c)
                                        <tr>
                                            <td class="column_name" contenteditable="true" data-datos="nombre" data-id="{{ $c->id }}">{{ $c->nombre }}</td>
                                            <td class="column_name" contenteditable="true" data-datos="telefono" data-id="{{ $c->id }}">{{ $c->telefono }}</td>
                                            <td class="column_name text-center" contenteditable="true" data-datos="nro" data-id="{{ $c->id }}">{{ $c->nro }}</td>
                                            <td>
                                                <button onclick="eliminarChofer('{{ $c->id }}')" class="btn btn-light text-danger btn-sm">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
                    {{-- <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                        <button type="button" class="btn btn-dark">AGRREGAR</button>
                    </div> --}}
            </div>
        </div>
    </div>



    <script src="{{ asset('js/jquery.js') }}"></script>
    <script>
        function buscarAgendamientoPorZona() {
            var localidad = $('#localidad').val(); 
            var desde = $('#desde').val();

            $.ajax({
                type: "GET", 
                data: {localidad: localidad, desde: desde}, 
                url: "{{ route('back.buscarAgendamientoPorZona') }}", 
                success: function(data) {
                    $('.tabla_agendamiento').empty().html(data);
                }
            })

        }

        function buscarZona() {
            var ciudad = $('#buscadorZona').val();
            $.ajax({
                type: "GET", 
                data: {ciudad: ciudad}, 
                url: "{{ route('back.buscarZonaSelect') }}",
                success: function(data) {
                    var zona = '';
                    zona += '<option selected disabled>Seleccione ..</option>';
                    for(var i = 0; i < data.ciudad.length; i++) {
                        zona += '<option value="'+data.ciudad[i].id+'">'+data.ciudad[i].nombre+'</option>';
                    }
                    $('#localidad').empty().append(zona);
                } 
            })
        }

        function reload() {
            location.reload();
        }

        function asignarPersonal() {
            var personal = $('#personal').val();
            $('#nombre_personal').text(personal);
        }

        $('#imprimirAgendamiento').submit(function(e) {
            e.preventDefault();

            var personal = $('#personal').val();

            var formData = new FormData(); 
            var array = [];

            $('.tabla_resultado_asignacion').each(function(index, data) {
                var id = $(data).data('id');
                array.push({
                    id: id, 
                });
            });
            formData.append('personal', personal);
            formData.append('_token', "{{ csrf_token() }}");
            formData.append('array', JSON.stringify(array));

            $.ajax({
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                url: "{{ route('back.asignarPersonal') }}",
                success: function(data) {
                    var divToPrint = document.getElementById("tabla_impresion");
                    newWin = window.open("", "newWin");

                    var htmlToPrint = '' +
                        '<style type="text/css">' +
                        'table {border: 1px solid #c5c5c5}'+
                        'table th, table td {' +
                        'border-top:1px solid #c5c5c5;' +
                        'padding:0.5em;' +
                        'margin: 0;'+
                        '}' +
                        '</style>';
                    htmlToPrint += divToPrint.outerHTML;

                    newWin.document.write(divToPrint.outerHTML);
                    setTimeout(function () {
                        newWin.print();
                        newWin.close();
                    }, 1000);
                }
            })
        })


        function agregarAgendamientoModal() {
            $.ajax({
                type: "GET", 
                url: "{{ route('back.agregarAgendamientoModal') }}",
                success: function(data) {
                    $('.modal_agregar_agendamiento').empty().html(data);
                }
            })
        }

        function enviar_eliminar_agendamiento(id) {
            $('#id_eliminar_agendamiento').val(id);
        }

        $('#eliminarAgendamiento').submit(function(e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.eliminar_agendamiento') }}",
                data: formData,
                type: 'POST',
                processData: false,
                contentType: false,
                success:function(data)
                {
                    location.reload();
                }
            }); 

        })

        function cerrarModal() {
            location.reload();
        }

        function buscar_agendamiento(id) {
            $('.modal_editar_agendamiento').empty();
            $.ajax({
                type: "GET", 
                data: {id: id}, 
                url: "{{ route('back.buscar_agendamiento') }}",
                success: function(data) {
                    $('.modal_editar_agendamiento').empty().html(data);
                }
            })
        }

        function mostarTelefonoChofer() {
            var telefono = $('#chofer_asignado').val();

            $('#telefono_chofer').val(telefono);
        }

        function enviar_cliente(id) {

            $.ajax({
                type: "GET", 
                data: {id: id}, 
                url: "{{ route('back.enviarAsignacion') }}",
                success: function(data) {
                    
                    $('#id_asignado').val(data.agendamiento.id);
                    $('#lat_asignado').val(data.agendamiento.lat);
                    $('#lng_asignado').val(data.agendamiento.lng);
                    $('#nombre_asignado').val(data.agendamiento.nombre);
                    $('#remitente_asignado').val(data.agendamiento.remitente);
                    $('#telefono_asignado').val(data.agendamiento.telefono);
                    $('#ciudad_asignado').val(data.agendamiento.ciudad);
                    $('#barrio_asignado').val(data.agendamiento.barrio);
                    $('#direccion_asignado').val(data.agendamiento.direccion);

                    $('#latitud_asignado').text(data.agendamiento.lat);
                    $('#longitud_asignado').text(data.agendamiento.lng);

                    var resultado = '';

                    resultado += '<option selected disabled>Seleccione ..</option>';
                    for(var i = 0; i < data.chofer.length; i++) {
                        resultado += '<option value="'+data.chofer[i].telefono+'">'+data.chofer[i].nombre+'</option>';
                    }

                    $('#chofer_asignado').append(resultado);

                } 
            })

        }

        $(document).ready(function(){

            $(document).on('click', '.paginate .page-link', function(event){
                event.preventDefault();
                var page = $(this).attr('href').split('page=')[1];
                var nombre = $('#buscador').val();

                fetch_data_misPacientes(page, nombre);

            });


            function fetch_data_misPacientes(page, nombre)
            {
                $.ajax({
                    url:"buscarAgendamientos?page="+page,
                    data:{nombre:nombre},
                    
                    success:function(data)
                    {
                    $('.tabla_agendamiento').empty().html(data);
                    }
                });
            }
        });

        function buscar() {
            var buscador = $('#buscador').val();
            var select = $('#buscadorZona').val();
            var desde = $('#desde').val();
            // var hasta = $('#hasta').val();
            $.ajax({
                type: "GET",
                url:"{{ route('back.buscarPorZona') }}",
                data:{buscador: buscador, select: select, desde: desde},
                
                success:function(data)
                {
                    $('.tabla_agendamiento').empty().html(data);
                }
            })
        }

        $('#agrgarChofer').submit(function(e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.agrgarChofer') }}",
                data: formData,
                type: 'POST',
                processData: false,
                contentType: false,
                success:function(data)
                {
                    location.reload();
                }
            }); 

        })


        $(document).on('keyup', '.column_name', function(){
            var texto = $(this).data("column_name");

            var valor = $(this).text();
            var tipo = $(this).data("datos");
            var id = $(this).data('id');
            
            $.ajax({
                type: "POST", 
                data: {id: id, valor: valor, tipo: tipo, _token: "{{ csrf_token() }}"},
                url: "{{ route('back.modificarChoferes') }}",
                success: function(data) {

                }
            })
            
        });

        function eliminarChofer(id) {
            $.ajax({
                type: "POST", 
                data: {id: id, _token: "{{ csrf_token() }}"},
                url: "{{ route('back.eliminarChoferes') }}",
                success: function(data) {
                    location.reload();
                }
            })
        }

        function enviarMensaje() {

            var id = $('#id_asignado').val();
            var ws = $('#chofer_asignado').val();
            var nombre = $('#nombre_asignado').val();
            var remitente = $('#remitente_asignado').val();
            var lat = $('#lat_asignado').val();
            var lng = $('#lng_asignado').val();
            var ciudad = $('#ciudad_asignado').val();
            var barrio = $('#barrio_asignado').val();
            var direccion = $('#direccion_asignado').val();

            var telefono = $('#telefono_asignado').val();
            var status = "en_curso";
            //Quita el primer caracter de la cadena.. 
            //const newStr = ws.slice(1);

            var cadena = $('#telefono_asignado').val();
            var letra = cadena.charAt(0);
            
            if((letra == '0') || (letra == 0)) {
                var str = cadena;
                var newStr = str.slice(1);
                var tel = '+595'+newStr;
                console.log(tel);
            } else {
                var tel = telefono;
            }

            var enlace = 'http://maps.google.com/maps?q=' + lat + ',' + lng;

            console.log(enlace);

            var api = 'https://api.whatsapp.com/send?phone=' + ws + '&text=Empresa:' + nombre + '%0ARemitente:' + remitente + '%0ATelefono: +' +
                telefono + '%0ACiudad:' + ciudad + '%0ABarrio:' + barrio + '%0ADireccion:' + direccion + '%0ALocalización:%0A' + enlace;

            $('#linkEnvioWhatsapp').attr('href', api);

            $.ajax({
                type: "POST",
                data: {id: id, status: status, _token: "{{ csrf_token() }}" },
                url: "{{ route('back.modificarSituacionAgendamiento') }}",
                success: function(data) {

                    location.reload();

                }
            })

        }

    </script>

</x-app-layout>