<x-app-layout>
    <style>
        table th {
            font-size: 12px;
        }
        .pagination {
            justify-content: end;
        }
    </style>
    <div class="col-12 mt-3">
        <div class="max-w-12xl mx-auto sm:px-6 lg:px-5">
            <div class="dark:bg-gray-400 overflow-hidden">
                <div class="col-12">
                    <div class="col 12">
                        <div class="row">

                            <div class="col-12 mb-3">
                                <div class="row">
                                    <div class="col-lg-7 pt-4">
                                        <h4>USUARIOS</h4>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="buscador" onkeyup="buscar()" placeholder="BUSCAR">
                                            <label for="buscador">BUSCAR</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-1">
                                        <button class="btn btn-dark h-100 w-100" data-bs-toggle="modal" data-bs-target="#modalagregar" style="font-size: 12px; border-radius: 0;">+ AGREGAR</button>
                                    </div>
                                </div>
                                
                            </div>

                            <div class="col-12">
                                <div class="col-12 p-3 bg-white">
                                    <div class="col-12 tabla_usuario">
                                        @include('back.usuario.tablaUsuario')
                                    </div> 
                                </div> 
                            </div>

                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </div>

    <!-- Modal Eliminar-->
    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="mb-0">ELIMINAR USUARIO</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="eliminarUsuario">
                    <div class="modal-body pt-5 pb-5">
                        <div class="col-12 text-center">
                            <div class="col-12 text-center mb-4">
                                <i class="fa-solid fa-exclamation text-danger" style="font-size: 80px;"></i>
                            </div>
                            <div class="col-12 text-center">
                                <input type="hidden" id="id_eliminar_usuario" name="id" class="form-control">
                                <p>¿Estás seguro que deseas eliminar este usuario?</p>
                                <p class="text-danger">Esta acción no se puede revertir</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="justify-content: center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                        <button type="submit" class="btn btn-danger">ELIMINAR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Editar-->
    <div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="mb-0">MODIFICAR USUARIO</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="editarUsuario">
                    <div class="modal-body">
                        <div class="col-12">
                            <input type="hidden" id="id_editar" name="id" class="form-control">
                            <div class="form-floating mb-2">
                                <input type="text" name="nombre" id="nombre_editar" required class="form-control border">
                                <label for="floatingInput">NOMBRE</label>
                            </div>
                            <div class="form-floating mb-2">
                                <input type="email" name="email" id="email_editar" required class="form-control border">
                                <label for="floatingInput">CORREO ELECTRÓNICO</label>
                            </div>
                            <div class="form-floating mb-2">
                                <input type="password" name="password" id="password_editar" class="form-control border">
                                <label for="floatingPassword">CONTRASEÑA</label>
                            </div>
                            <div class="form-floating mb-2">
                                <input type="password" name="confirmacion" id="confirmacion_editar" class="form-control border">
                                <label for="floatingPassword">CONFIRMAR CONTRASEÑA</label>
                            </div>
                            <p class="m-0 text-danger" id="notificacion_editar"></p>
                            <div class="form-floating mb-2">
                                <input type="text" name="zona" id="zona_editar" required class="form-control border">
                                <label for="floatingPassword">ZONA</label>
                            </div>
                            <div class="form-floating">
                                <select name="perfil" id="perfil_editar" required class="form-control">
                                    <option value="" selected disabled>SELECCIONE ..</option>
                                    <option value="SUPERADMIN">Super Admin</option>
                                    <option value="VENTAS">Ventas</option>
                                </select>
                                <label for="floatingPassword">PERFIL</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                        <button type="submit" class="btn btn-dark">MODIFICAR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Agregar-->
    <div class="modal fade" id="modalagregar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="mb-0">AGREGAR USUARIO</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="agregarUsuario">
                    <div class="modal-body">
                        <div class="col-12">
                            <div class="form-floating mb-2">
                                <input type="text" name="nombre" required class="form-control border">
                                <label for="floatingInput">NOMBRE</label>
                            </div>
                            <div class="form-floating mb-2">
                                <input type="email" name="email" required class="form-control border">
                                <label for="floatingInput">CORREO ELECTRÓNICO</label>
                            </div>
                            <div class="form-floating mb-2">
                                <input type="password" name="password" required id="password" class="form-control border">
                                <label for="floatingPassword">CONTRASEÑA</label>
                            </div>
                            <div class="form-floating mb-2">
                                <input type="password" name="confirmacion" id="confirmacion" required class="form-control border">
                                <label for="floatingPassword">CONFIRMAR CONTRASEÑA</label>
                            </div>
                            <p class="m-0 text-danger" id="notificacion"></p>
                            <div class="form-floating mb-2">
                                <input type="text" name="zona" required class="form-control border">
                                <label for="floatingPassword">ZONA</label>
                            </div>
                            <div class="form-floating">
                                <select name="perfil" id="" required class="form-control">
                                    <option value="" selected disabled>SELECCIONE ..</option>
                                    <option value="SUPERADMIN">Super Admin</option>
                                    <option value="VENTAS">Ventas</option>
                                </select>
                                <label for="floatingPassword">PERFIL</label>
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

    <script src="{{ asset('js/jquery.js') }}"></script>
    <script>
        $('#eliminarUsuario').submit(function(e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.eliminarUsuario') }}",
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

        function enviarParaEliminar(id) {
            $('#id_eliminar_usuario').val(id);
        }

        $(document).ready(function(){

            $(document).on('click', '.paginate .page-link', function(event){
                event.preventDefault();
                var page = $(this).attr('href').split('page=')[1];
                var buscador = $('#buscador').val();

                fetch_data_misPacientes(page, nombre);
            });


            function fetch_data_misPacientes(page, buscador)
            {
                $.ajax({
                    url:"buscarUsuario?page="+page,
                    data:{buscador:buscador},
                    success:function(data)
                    {
                    $('.tabla_usuario').empty().html(data);
                    }
                });
            }
        });

        function buscar() {
            var buscador = $('#buscador').val();
            $.ajax({
                type: "GET", 
                data: {buscador: buscador}, 
                url: "{{ route('back.buscarUsuario') }}",
                success: function(data) {
                    $('.tabla_usuario').empty().html(data);
                }
            });
        }

        function enviarParaEditar(id, nombre, email, zona, perfil) {
            $('#id_editar').val(id);
            $('#nombre_editar').val(nombre);
            $('#email_editar').val(email);
            $('#zona_editar').val(zona);
            $('#perfil_editar').val(perfil);
        }

        $('#editarUsuario').submit(function(e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.editarUsuario') }}",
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

        $('#agregarUsuario').submit(function(e) {
            e.preventDefault();

            if($('#password').val() == $('#confirmacion').val()) {
                var formData = new FormData($(this)[0]);
                formData.append('_token', '{{ csrf_token() }}');

                $.ajax({
                    url:"{{ route('back.agregarUsuario') }}",
                    data: formData,
                    type: 'POST',
                    processData: false,
                    contentType: false,
                    success:function(data)
                    {
                        location.reload();
                    }
                }); 
            } else {
                $('#notificacion').text('La contraseña y la confirmación no coinciden');
            }
        })
    </script>

</x-app-layout>