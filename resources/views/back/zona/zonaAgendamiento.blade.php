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
                                    <h4>ZONA PARA AGENDAMIENTOS</h4>
                                </div>
                            </div> 

                            <div class="col-lg-3">
                                <div class="col-12 bg-white p-3">
                                    <div class="col-12">
                                        <p>
                                            <b>CIUDAD</b>
                                            <buttob class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#modalZonaCiudad" style="float: right;">
                                                + AGREGAR
                                            </buttob>
                                        </p>
                                    </div>
                                    <div class="col-12">
                                        <table class="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>CIUDAD</th>
                                                    <th>NOMBRE</th>
                                                    <th style="width: 100px;">ACCIONES</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($ciudad as $c)  
                                                    <tr>
                                                        <td>{{ $c->ciudad }}</td>
                                                        <td>{{ $c->nombre }}</td>
                                                        <td>
                                                            <button onclick="enviarParaEditarZC('{{ $c->id }}', '{{ $c->nombre }}', '{{ $c->ciudad }}')" class="btn btn-light btn-sm text-success" data-bs-toggle="modal" data-bs-target="#modalZonaEditar"><i class="fa-solid fa-pen"></i></button>
                                                            <button onclick="enviarParaEliminarZC('{{ $c->id }}')" class="btn btn-light btn-sm text-danger" data-bs-toggle="modal" data-bs-target="#modalZonaEliminar"><i class="fa-solid fa-trash"></i></button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-9">
                                <div class="col-12 bg-white p-3">
                                    <div class="col-12">
                                        <p>
                                            <b>ZONA</b>
                                            <buttob class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#modalZona" style="float: right;">
                                                + AGREGAR
                                            </buttob>
                                        </p>
                                    </div>
                                    <div class="col-12">
                                        <table class="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>CIUDAD</th>
                                                    <th>ZONA</th>
                                                    <th>BARRIO/LOCALIDAD</th>
                                                    <th style="width: 100px;">ACCIONES</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($localidad as $lo)
                                                    <tr>
                                                        <td>{{ $lo->ciudad }}</td>
                                                        <td>{{ $lo->nombre }}</td>
                                                        <td>{{ $lo->localidad }}</td>
                                                        <td>
                                                            <button onclick="enviarParaEditarLocalidad('{{ $lo->id }}')" data-bs-toggle="modal" data-bs-target="#modalZonaLocalidadEditar" class="btn btn-light text-success btn-sm">
                                                                <i class="fa-solid fa-pen"></i>
                                                            </button>
                                                            <button onclick="enviarParaEliminarLocalidad('{{ $lo->id }}')" data-bs-toggle="modal" data-bs-target="#modalZoEliminar" class="btn btn-light text-danger btn-sm">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div> 
                    </div> 
                </div>
            </div> 
        </div> 
    </div>

    <!-- Modal zona -->
    <div class="modal fade" id="modalZona" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="m-0" id="exampleModalLabel">Agregar Zona</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="agregarZona">
                    <div class="modal-body">
                        <div class="col-12">
                            <div class="row g-2">
                                <div class="col-12">
                                    <div class="form-floating">
                                        <select name="id_ciudad" id="" class="form-control">
                                            @foreach($ciudad as $c)
                                                <option value="{{ $c->id }}">{{ $c->ciudad }} | {{ $c->nombre }}</option>
                                            @endforeach
                                        </select>
                                        <label for="">CIUDAD</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" name="localidad" class="form-control">
                                        <label for="">BARRIO / LOCALIDAD</label>
                                    </div>
                                </div>

                            </div>
                            
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                        <button type="submit" class="btn btn-dark">AGREGAR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal zona Editar-->
    <div class="modal fade" id="modalZonaLocalidadEditar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="m-0" id="exampleModalLabel">Editar Zona</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="editarLocalidad">
                    <div class="modal-body">
                        <div class="col-12">
                            <input type="hidden" name="id" id="idLocalidadEditar" class="form-control">
                            <div class="row g-2">
                                <div class="col-12">
                                    <div class="form-floating">
                                        <select name="id_ciudad" id="id_ciudad_editar" class="form-control">
                                            @foreach($ciudad as $c)
                                                <option value="{{ $c->id }}">{{ $c->ciudad }} | {{ $c->nombre }}</option>
                                            @endforeach
                                        </select>
                                        <label for="">CIUDAD</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" name="localidad" id="localidad_editar" class="form-control">
                                        <label for="">BARRIO / LOCALIDAD</label>
                                    </div>
                                </div>

                            </div>
                            
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                        <button type="submit" class="btn btn-dark">AGREGAR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal zona eliminar --}}
    <div class="modal fade" id="modalZoEliminar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="m-0" id="exampleModalLabel">Eliminar Localidad</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="eliminarLocalidad">
                    <div class="modal-body">
                        <div class="col-12">
                            <input type="hidden" name="id" id="idLocalidadEliminar" class="form-control">
                            <p class="m-0">Estas seguro que quieres eliminar esta localidad?</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                        <button type="submit" class="btn btn-dark text-danger">ELIMINAR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Modal zona ciudad-->
    <div class="modal fade" id="modalZonaCiudad" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="m-0" id="exampleModalLabel">Agregar Zona Ciudad</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="agregarZonaCiudad">
                    <div class="modal-body">
                        <div class="col-12 mb-2">
                            <div class="form-floating">
                                <input type="text" name="nombre" class="form-control">
                                <label for="">NOMBRE DE LA ZONA</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" name="ciudad" class="form-control">
                                <label for="">CIUDAD</label>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                        <button type="submit" class="btn btn-dark">AGREGAR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal zona ciudad editar --}}
    <div class="modal fade" id="modalZonaEditar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="m-0" id="exampleModalLabel">Editar Zona Ciudad</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="editarZonaCiudad">
                    <div class="modal-body">
                        <div class="col-12 mb-2">
                            <input type="hidden" name="id" id="idZC" class="form-control">
                            <div class="form-floating">
                                <input type="text" name="nombre" id="nombreZC" class="form-control">
                                <label for="">NOMBRE DE LA ZONA</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" name="ciudad" id="ciudadZC" class="form-control">
                                <label for="">CIUDAD</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                        <button type="submit" class="btn btn-dark">EDITAR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal zona ciudad eliminar --}}
    <div class="modal fade" id="modalZonaEliminar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="m-0" id="exampleModalLabel">Eliminar Zona Ciudad</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="eliminarZonaCiudad">
                    <div class="modal-body">
                        <div class="col-12">
                            <input type="hidden" name="id" id="idZCEiliminar" class="form-control">
                            <p class="m-0">Estas seguro que quieres eliminar esta ciudad?</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                        <button type="submit" class="btn btn-dark text-danger">ELIMINAR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/jquery.js') }}"></script>

    <script>
        $('#editarLocalidad').submit(function(e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.editarLocalidad') }}",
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

        function enviarParaEditarLocalidad(id) {
            $.ajax({
                type: "GET", 
                data: {id: id}, 
                url: "{{ route('back.enviarParaEditarLocalidad') }}", 
                success: function(data) {
                    $('#idLocalidadEditar').val(data.localidad.id);
                    $('#id_ciudad_editar').val(data.localidad.id_zona_ciudad);
                    $('#localidad_editar').val(data.localidad.localidad);
                }
            })
        }

        $('#eliminarLocalidad').submit(function(e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.eliminarLocalidad') }}",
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

        function enviarParaEliminarLocalidad(id) {
            $('#idLocalidadEliminar').val(id);
        }

        $('#agregarZona').submit(function(e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.agregarZona') }}",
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

        $('#eliminarZonaCiudad').submit(function(e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.eliminarZonaCiudad') }}",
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

        function enviarParaEliminarZC(id) {
            $('#idZCEiliminar').val(id);
        }

        $('#editarZonaCiudad').submit(function(e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.editarZonaCiudad') }}",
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

        function enviarParaEditarZC(id, nombre, ciudad) {
            $('#idZC').val(id);
            $('#nombreZC').val(nombre);
            $('#ciudadZC').val(ciudad);
        }

        $('#agregarZonaCiudad').submit(function(e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.agregarZonaCiudad') }}",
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


        $(function () {
            $(".dataTable").DataTable({
                'pageLength': 20,
                language: {
                    "decimal": "",
                    "emptyTable": "No hay información",
                    "info": "",
                    "infoEmpty": "Mostrando 0 to 0 of 0 Entradas",
                    "infoFiltered": "(Filtrado de MAX total Productos)",
                    "infoPostFix": "",
                    "thousands": ",",
                    "lengthMenu": "",
                    "loadingRecords": "Cargando...",
                    "processing": "Procesando...",
                    "search": "Buscar:",
                    "zeroRecords": "Sin resultados encontrados",
                    "paginate": {
                        "first": "Primero",
                        "last": "Ultimo",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                }
            });
        });
    </script>

</x-app-layout>