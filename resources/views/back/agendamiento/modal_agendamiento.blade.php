<script
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAXnFdGGC5KILWqhH0wMQJGfX8URmwR1AI&loading=async&callback=initMap" defer>
</script>

<script>

    var lat = {{ $agendamiento->lat }};
    var lng = {{ $agendamiento->lng }};

    let map;

    var marker = [];
    
    var user_loc = navigator.geolocation; 

    async function initMap() {

        const {Map, InfoWindow} = await google.maps.importLibrary("maps");
        const {AdvancedMarkerElement} = await google.maps.importLibrary("marker");
        const infoWindow = new InfoWindow();

        if (navigator.geolocation) {
            user_loc.getCurrentPosition(success); 

        } else { 
            x.innerHTML = "Geolocation is not supported by this browser.";
        }

        function success(data) { 

            $('#lat_editar_agendamiento').val(lat);

            $('#lng_editar_agendamiento').val(lng);
            
            // create map
            map = new Map(document.getElementById("map"), {
                center: {lat: lat, lng: lng},
                zoom: 16,
                mapId: "custom-map-id",
            });

            // create marker
            marker = new AdvancedMarkerElement({
                map: map,
                position: {lat: lat, lng: lng},
                title: "Descripción de la ubicación",
                gmpClickable: true,
                gmpDraggable: true,
            });

            marker.addListener("dragend", (event) => {
                const position = marker.position;

                console.log('aqui');

                infoWindow.close();
                infoWindow.setContent(`Pin dropped at: ${position.lat}, ${position.lng}`);

                $('#lat_editar_agendamiento').val(`${position.lat}`);

                $('#lng_editar_agendamiento').val(`${position.lng}`);
                
            });

            const geocoder = new google.maps.Geocoder();

            document.getElementById("btn_direccion_agendamiento").addEventListener("click", () => {

                marker.map = null;

                geocodeAddress(geocoder, map);
                
            });

        } 


        function geocodeAddress(geocoder, resultsMap) {

            const address = document.getElementById("editar_direccion_agendamiento").value + ', ' + document.getElementById("editar_ciudad_agendamiento").value;

            geocoder.geocode({
                address: address
            }, (results, status) => {
                if (status === "OK") { 
                    resultsMap.setCenter(results[0].geometry.location);
                    //elimina el marker anterior
                    //marker.success(null);

                    markerInput = new AdvancedMarkerElement({
                        map: resultsMap,
                        position: results[0].geometry.location,
                        gmpDraggable: true,
                    });

                    var resultado = results[0].geometry.location;

                    document.getElementById("lat_editar_agendamiento").value = results[0].geometry.location.lat();

                    document.getElementById("lng_editar_agendamiento").value = results[0].geometry.location.lng();

                    markerInput.addListener("dragend", (event) => {
                        const position = markerInput.position;

                        infoWindow.close();
                        infoWindow.setContent(`Pin dropped at: ${position.lat}, ${position.lng}`);

                        $('#lat_editar_agendamiento').val(`${position.lat}`);

                        $('#lng_editar_agendamiento').val(`${position.lng}`);
                        
                    });
                    
                } else {
                    alert("Geocode was not successful for the following reason: " + status);
                }

            });
            
        }

        
    }
</script>


<div class="modal-header">
    <p class="mb-0">EDITAT AGENDAMIENTO</p>
    <button type="button" class="btn-close" onclick="cerrarModal()" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<form action="" id="editar_agendamiento">
    <div class="modal-body">
        <div class="col-12">
            <div class="row g-2">
                <input type="hidden" value="{{ $agendamiento->id }}" name="id" class="form-control">
                <div class="col-md-12">
                    <div class="form-floating">
                        <input type="date" class="form-control border" value="{{ $agendamiento->fecha }}" name="fecha" id="editar_fecha_agendamiento">
                        <label for="">FECHA</label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-floating">
                        <input type="text" class="form-control border" value="{{ $agendamiento->nombre }}" name="nombre" id="editar_nombre_agendamiento">
                        <label for="">NOMBRE / EMPRESA</label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-floating">
                        <input type="text" class="form-control border" value="{{ $agendamiento->remitente }}" name="remitente" id="editar_remitente_agendamiento">
                        <label for="">REMITENTE</label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-floating">
                        <input type="text" class="form-control border" value="{{ $agendamiento->telefono }}" name="telefono" id="editar_telefono_agendamiento">
                        <label for="">TELÉFONO</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control border" name="ciudad" value="{{ $agendamiento->ciudad }}" id="editar_ciudad_agendamiento">
                        <label for="">CIUDAD</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control border" name="barrio" value="{{ $agendamiento->barrio }}" id="editar_barrio_agendamiento">
                        <label for="">BARRIO</label>
                    </div>
                </div>
                <div class="col-md-10">
                    <div class="form-floating">
                        <input type="text" class="form-control border" name="direccion" value="{{ $agendamiento->direccion }}" id="editar_direccion_agendamiento">
                        <label for="">DIRECCIÓN</label>
                    </div>
                </div>
    
                <div class="col-md-2">
                    <button type="button" class="btn btn-dark w-100 h-100" id="btn_direccion_agendamiento"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
    
                <div class="col-lg-6">
                    <div class="form-floating mb-3">
                        <input type="text" readonly class="form-control border" value="{{ $agendamiento->lat }}" name="lat" id="lat_editar_agendamiento" required>
                        <label for="fecha">LATITUD</label>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-floating mb-3">
                        <input type="text" readonly class="form-control border" value="{{ $agendamiento->lng }}" name="lng" id="lng_editar_agendamiento" required>
                        <label for="fecha">LONGITUD</label>
                    </div>
                </div>
    
                <div class="col-12">
                    <div id="map"></div>
                    <style>#map { width: 100%; height: 250px; }</style>
                </div>
    
                <div class="col-lg-12">
                    <div class="form-floating mt-3">
                        <input type="text" class="form-control border" value="{{ $agendamiento->referencia }}" name="referencia" id="referencia_editar_agendamiento" required>
                        <label for="fecha">REFERENCIA</label>
                    </div>
                </div>
    
                <div class="col-lg-6">
                    <div class="form-floating">
                        <input type="text" class="form-control border" name="volumen" value="{{ $agendamiento->volumen }}" id="volumen_editar_agendamiento" required>
                        <label for="fecha">VOLUMEN</label>
                    </div>
                </div>
    
                <div class="col-lg-12">
                    <div class="form-floating">
                        <textarea name="descripcion" id="descripcion_editar_agendamiento" cols="30" rows="10" class="form-control" style="height: 200px;">{{ $agendamiento->descripcion }}</textarea>
                        <label for="fecha">DETALLE DE ENVIO</label>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="form-floating">
                        <select name="situacion" class="form-control" id="situacion_editar_agendamiento">
                            @if($agendamiento->situacion == 'pendiente')
                                <option value="pendiente" selected>Pendiente</option>
                                <option value="enviado">Enviado</option>
                            @else   
                                <option value="pendiente">Pendiente</option>
                                <option value="enviado" selected>Enviado</option>
                            @endif
                        </select>
                        <label for="fecha">SITUACIÓN</label>
                    </div>
                </div>
    
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="cerrarModal()">CERRAR</button>
        <button type="submit" class="btn btn-dark">MODIFICAR</button>
    </div>
</form>



<script src="{{ asset('js/jquery.js') }}"></script>

<script>
    $('#editar_agendamiento').submit(function(e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.editar_agendamiento') }}",
                data: formData,
                type: 'POST',
                processData: false,
                contentType: false,
                success:function(data)
                {
                    //location.reload();
                }
            }); 

        })
</script>