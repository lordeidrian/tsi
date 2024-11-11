<x-app-layout>
    <div class="col-12 mt-2">
        <div class="max-w-12xl mx-auto sm:px-6 lg:px-5">
            <div class="dark:bg-gray-400 overflow-hidden sm:rounded-lg">
                <div class="col-12 pt-3 pb-3">

                    <div class="col 12">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <h5>AGENCIAS <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#modalAgregar" style="float: right;">+ AGREGAR</button></h5>
                            </div>
                            <div class="col-12">
                                <div class="col-12 p-3 bg-white">
                                    <div class="col-12">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Ciudad</th>
                                                    <th>Nombre</th>
                                                    <th style="width: 110px;">Acción</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($agencia as $c)
                                                <tr>
                                                    <td>{{ $c->ciudad_id }}</td>
                                                    <td>{{ $c->nombre }}</td>
                                                    <td>
                                                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalEditar" onclick="enviarEditarAgencia('{{ $c->id }}')">
                                                            <i class="fa-solid fa-pen"></i>
                                                        </button>
                                                        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar" onclick="enviarEliminarAgencia('{{ $c->id }}', '{{ $c->nombre }}')">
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


    <!-- Modal Agregar -->
    <div class="modal fade" id="modalAgregar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">AGREGAR AGENCIAS</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="agregarAgencia">
                    <div class="modal-body">

                        <div class="form-floating mb-3">
                            <select name="ciudad" id="" class="form-control" required>
                                <option value="" selected disabled>Seleccione ..</option>
                                <option value="aregua">Areguá</option>
                                <option value="asuncion">Asunción</option>
                                <option value="ayolas">Ayolas</option>
                                <option value="caacupe">Caacupé</option>
                                <option value="caaguazu">Caaguazú</option>
                                <option value="caapucu">Caapucú</option>
                                <option value="caazapa">Caazapá</option>
                                <option value="caraguatay">Caraguatay</option>
                                <option value="carapegua">Carapeguá</option>
                                <option value="cde">CDE</option>
                                <option value="colonia yguazu">Colonia Yguazú</option>
                                <option value="concepcion">Concepción</option>
                                <option value="coronel bogado">Coronel Bogado</option>
                                <option value="coronel oviedo">Coronel Oviedo</option>
                                <option value="dr j e estigarribia ex campo 9">Dr. J.E. Estigarribia Ex Campo 9</option>
                                <option value="encarnacion">Encarnación</option>
                                <option value="eusebio ayala">Eusebio Ayala</option>
                                <option value="guarambare">Guarambaré</option>
                                <option value="hernandarias">Hernandarias</option>
                                <option value="hohenau">Hohenau</option>
                                <option value="ita">Itá</option>
                                <option value="itacurubi de la cordillera">Itacurubí De La Cordillera</option>
                                <option value="itagua">Itaugua</option>
                                <option value="katuate">Katuete</option>
                                <option value="liberacion">Liberación</option>
                                <option value="mallorquin">Mallorquín</option>
                                <option value="tomas romero pereira">Tomas Romero Pereira</option>
                                <option value="minga guazu">Minga Guazú</option>
                                <option value="natalio">Natalio</option>
                                <option value="nueva esperanza">Nueva Esperanza</option>
                                <option value="nueva italia">Nueva Italia</option>
                                <option value="oleary">O'leary</option>
                                <option value="paraguari">Paraguarí</option>
                                <option value="pilar">Pilar</option>
                                <option value="piribebuy">Piribebuy</option>
                                <option value="presudente franco">Presidente Franco</option>
                                <option value="quiindy">Quiindy</option>
                                <option value="roque gonzalez">Roque González</option>
                                <option value="saltos del guaira">Saltos Del Guaira</option>
                                <option value="san alberto">San Alberto</option>
                                <option value="san cosme y damian">San Cosme Y Damián</option>
                                <option value="san estanislao">San Estanislao</option>
                                <option value="san ignacio misiones">San Ignacio Misiones</option>
                                <option value="san jose de los arroyos">San José De Los Arroyos</option>
                                <option value="san juan bautista">San Juan Bautista</option>
                                <option value="san juan nepomuceno">San Juan Nepomuceno</option>
                                <option value="san miguel misiones">San Miguel Misiones</option>
                                <option value="san pedro del parana">San Pedro Del Paraná</option>
                                <option value="santa rita">Santa Rita</option>
                                <option value="santa rosa del aguaray">Santa Rosa Del Aguaray</option>
                                <option value="santa rosa misiones">Santa Rosa Misiones</option>
                                <option value="sapucai">Sapucai</option>
                                <option value="tebicuary">Tebicuary</option>
                                <option value="villa florida">Villa Florida</option>
                                <option value="villarrica">Villarrica</option>
                                <option value="villeta">Villeta</option>
                                <option value="yaguaron">Yaguarón</option>
                                <option value="ypacarai">Ypacaraí</option>
                                <option value="yutu">Yuty</option>
                            </select>
                            <label for="floatingInput">CIUDAD</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <select name="forma" id="" class="form-control" required>
                                <option value="" selected disabled>Seleccione ..</option>
                                <option value="ambos">AMBOS</option>
                                <option value="agencia">AGENCIA</option>
                                <option value="puerta">PUERTA</option>
                            </select>
                            <label for="floatingPassword">FORMA</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <input type="text" name="nombre" required class="form-control border">
                            <label for="floatingInput">NOMBRE</label>
                        </div>
                        
                        <div class="form-floating mb-3">
                            <input type="text" name="direccion" class="form-control border">
                            <label for="floatingPassword">DIRECCIÓN</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" name="barrio" class="form-control border">
                            <label for="floatingPassword">BARRIO</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <input type="text" name="dia" required class="form-control border">
                            <label for="floatingPassword">DÍA DE ENTREGA</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <input type="text" name="lunesViernes" required class="form-control border">
                            <label for="floatingPassword">LUNES A VIERNES</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <input type="text" name="sabado" required class="form-control border">
                            <label for="floatingPassword">SÁBADO</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <input type="text" name="telefono" required class="form-control border">
                            <label for="floatingPassword">TELÉFONO</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <input type="text" name="mapa" class="form-control border">
                            <label for="floatingPassword">MAPA</label>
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

    <!-- Modal Modificar -->
    <div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">EDITAR AGENCIAS</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="editarAgencia">
                    <div class="modal-body">
                        <input type="hidden" id="idEditar" name="id" class="form-control">
                        <div class="form-floating mb-3">
                            <select name="ciudad" id="ciudadEditar" class="form-control" required>
                                <option value="" selected disabled>Seleccione ..</option>
                                {{-- <option value="PILAR">PILAR</option>
                                <option value="YPACARAI">YPACARAÍ</option>
                                <option value="ASUNCION">CASA MATRIZ ASUNCIÓN</option>
                                <option value="RUTA SANTA ROSA DEL AGUARAY">RUTA SANTA ROSA DEL AGUARAY</option>
                                <option value="RUTA PY 03">RUTA PY 03</option>
                                <option value="SANTA ROSA DEL AGUARAY">AGENCIA SANTA ROSA DEL AGUARAY</option>
                                <option value="SAN ESTANISLAO - SANTANÍ">SAN ESTANISLAO - SANTANÍ</option>
                                <option value="CARAGUATAY">CARAGUATAY</option>
                                <option value="EUSEBIO AYALA">EUSEBIO AYALA</option>
                                <option value="ITAGUA">ITAGUA</option>
                                <option value="RUTA PY 02">RUTA PY 02</option>
                                <option value="RUTA VILLARRICA-SAN JUAN NEPOMUCENO">RUTA VILLARRICA-SAN JUAN NEPOMUCENO</option>
                                <option value="VILLARRICA">VILLARRICA</option>
                                <option value="TEBICUARY">TEBICUARY</option>
                                <option value="CAACUPÉ">CAACUPÉ</option>
                                <option value="SANTA ROSA MISIONES">SANTA ROSA MISIONES</option>
                                <option value="SAN IGNACIO MISIONES">SAN IGNACIO MISIONES</option>
                                <option value="SAN JUAN BAUTISTA">SAN JUAN BAUTISTA</option>
                                <option value="SAN JUAN NEPOMUCENO">SAN JUAN NEPOMUCENO</option>
                                <option value="CARAPEGUÁ">CARAPEGUÁ</option>
                                <option value="QUIINDY">QUIINDY</option>
                                <option value="EX RUTA 10">EX RUTA 10</option>
                                <option value="SÚPER CARRETERA">SÚPER CARRETERA</option>
                                <option value="CIUDAD DEL ESTE">CIUDAD DEL ESTE</option>
                                <option value="CAAZAPÁ">CAAZAPÁ</option>
                                <option value="MARÍA AUXILIADORA">MARÍA AUXILIADORA</option>
                                <option value="CORONEL OVIEDO">CORONEL OVIEDO</option>
                                <option value="CAAGUAZÚ">CAAGUAZÚ</option>
                                <option value="DR. JUAN EULOGIO ESTIGARRIBIA EX CAMPO 9">DR. JUAN EULOGIO ESTIGARRIBIA EX CAMPO 9</option>
                                <option value="PARAGUARÍ">PARAGUARÍ</option>
                                <option value="SAPUCAI">SAPUCAI</option>
                                <option value="PARAGUARÍ">PARAGUARÍ</option>
                                <option value="SAN ROQUE GONZÁLEZ">SAN ROQUE GONZÁLEZ</option>
                                <option value="ASUNCIÓN-RUTA 1">ASUNCIÓN-RUTA 1</option>
                                <option value="ENCARNACIÓN">ENCARNACIÓN</option> --}}
                                
                                <option value="aregua">Areguá</option>
                                <option value="asuncion">Asunción</option>
                                <option value="ayolas">Ayolas</option>
                                <option value="caacupe">Caacupé</option>
                                <option value="caaguazu">Caaguazú</option>
                                <option value="caapucu">Caapucú</option>
                                <option value="caazapa">Caazapá</option>
                                <option value="caraguatay">Caraguatay</option>
                                <option value="carapegua">Carapeguá</option>
                                <option value="cde">CDE</option>
                                <option value="colonia yguazu">Colonia Yguazú</option>
                                <option value="concepcion">Concepción</option>
                                <option value="coronel bogado">Coronel Bogado</option>
                                <option value="coronel oviedo">Coronel Oviedo</option>
                                <option value="dr j e estigarribia ex campo 9">Dr. J.E. Estigarribia Ex Campo 9</option>
                                <option value="encarnacion">Encarnación</option>
                                <option value="eusebio ayala">Eusebio Ayala</option>
                                <option value="guarambare">Guarambaré</option>
                                <option value="hernandarias">Hernandarias</option>
                                <option value="hohenau">Hohenau</option>
                                <option value="ita">Itá</option>
                                <option value="itacurubi de la cordillera">Itacurubí De La Cordillera</option>
                                <option value="itagua">Itaugua</option>
                                <option value="katuate">Katuete</option>
                                <option value="liberacion">Liberación</option>
                                <option value="mallorquin">Mallorquín</option>
                                <option value="tomas romero pereira">Tomas Romero Pereira</option>
                                <option value="minga guazu">Minga Guazú</option>
                                <option value="natalio">Natalio</option>
                                <option value="nueva esperanza">Nueva Esperanza</option>
                                <option value="nueva italia">Nueva Italia</option>
                                <option value="oleary">O’leary</option>
                                <option value="paraguari">Paraguarí</option>
                                <option value="pilar">Pilar</option>
                                <option value="piribebuy">Piribebuy</option>
                                <option value="presudente franco">Presidente Franco</option>
                                <option value="quiindy">Quiindy</option>
                                <option value="roque gonzalez">Roque González</option>
                                <option value="saltos del guaira">Saltos Del Guaira</option>
                                <option value="san alberto">San Alberto</option>
                                <option value="san cosme y damian">San Cosme Y Damián</option>
                                <option value="san estanislao">San Estanislao</option>
                                <option value="san ignacio misiones">San Ignacio Misiones</option>
                                <option value="san jose de los arroyos">San José De Los Arroyos</option>
                                <option value="san juan bautista">San Juan Bautista</option>
                                <option value="san juan nepomuceno">San Juan Nepomuceno</option>
                                <option value="san miguel misiones">San Miguel Misiones</option>
                                <option value="san pedro del parana">San Pedro Del Paraná</option>
                                <option value="santa rita">Santa Rita</option>
                                <option value="santa rosa del aguaray">Santa Rosa Del Aguaray</option>
                                <option value="santa rosa misiones">Santa Rosa Misiones</option>
                                <option value="sapucai">Sapucai</option>
                                <option value="tebicuary">Tebicuary</option>
                                <option value="villa florida">Villa Florida</option>
                                <option value="villarrica">Villarrica</option>
                                <option value="villeta">Villeta</option>
                                <option value="yaguaron">Yaguarón</option>
                                <option value="ypacarai">Ypacaraí</option>
                                <option value="yutu">Yuty</option>
                            </select>
                            <label for="floatingInput">CIUDAD</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <select name="forma" id="formaEditar" class="form-control" required>
                                <option value="" selected disabled>Seleccione ..</option>
                                <option value="ambos">AMBOS</option>
                                <option value="agencia">AGENCIA</option>
                                <option value="puerta">PUERTA</option>
                            </select>
                            <label for="floatingPassword">FORMA</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <input type="text" name="nombre" id="nombreEditar" required class="form-control border">
                            <label for="floatingInput">NOMBRE</label>
                        </div>
                        
                        <div class="form-floating mb-3">
                            <input type="text" name="direccion" id="direccionEditar" class="form-control border">
                            <label for="floatingPassword">DIRECCIÓN</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" name="barrio" id="barrioEditar" class="form-control border">
                            <label for="floatingPassword">BARRIO</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <input type="text" name="dia" id="diaEditar" required class="form-control border">
                            <label for="floatingPassword">DÍA DE ENTREGA</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <input type="text" name="lunesViernes" id="lunesViernesEditar" required class="form-control border">
                            <label for="floatingPassword">LUNES A VIERNES</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <input type="text" name="sabado" id="sabadoEditar" required class="form-control border">
                            <label for="floatingPassword">SÁBADO</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <input type="text" name="telefono" id="telefonoEditar" required class="form-control border">
                            <label for="floatingPassword">TELÉFONO</label>
                        </div>
    
                        <div class="form-floating mb-3">
                            <input type="text" name="mapa" id="mapaEditar" class="form-control border">
                            <label for="floatingPassword">MAPA</label>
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

    <!-- Modal -->
    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">ELIMINAR</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" id="eliminarAgencia">
                    <div class="modal-body">
                        <div class="col-12">
                            <input type="hidden" id="idEliminar" name="id" class="form-control">
                            <div class="col-12 mb-4">
                                <p class="text-danger">Estas seguro que quieres eliminar esta agencia/sucursal?</p>
                                <p class="text-danger">Esta acción no se puede revertir</p>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" name="nombre" id="nombreEliminar" required disabled class="form-control border">
                                <label for="floatingInput">NOMBRE</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                        <button type="submit" class="btn btn-danger">ELIMINAR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/jquery.js') }}"></script>
    <script>

        $('#eliminarAgencia').submit(function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.eliminarAgencia') }}",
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

        function enviarEliminarAgencia(id, nombre) {
            $('#nombreEliminar').val(nombre);
            $('#idEliminar').val(id);
        }

        $('#agregarAgencia').submit(function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.agregarAgencias') }}",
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

        function enviarEditarAgencia(id) {
            $.ajax({
                type: "GET", 
                data: {id: id}, 
                url:"{{ route('back.enviarEditarAgencia') }}", 
                success: function(data) {
                    $('#idEditar').val(data.agencia.id);
                    $('#ciudadEditar').val(data.agencia.ciudad_id);
                    $('#formaEditar').val(data.agencia.forma);
                    $('#nombreEditar').val(data.agencia.nombre);
                    $('#direccionEditar').val(data.agencia.direccion);
                    $('#barrioEditar').val(data.agencia.barrio);
                    $('#diaEditar').val(data.agencia.dia_de_entrega);
                    $('#lunesViernesEditar').val(data.agencia.lunes_viernes);
                    $('#sabadoEditar').val(data.agencia.sabado);
                    $('#telefonoEditar').val(data.agencia.telefono);
                    $('#mapaEditar').val(data.agencia.mapa);
                }
            })
        }

        $('#editarAgencia').submit(function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.editarAgencias') }}",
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
    </script>


</x-app-layout>