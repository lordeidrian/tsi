<script
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAXnFdGGC5KILWqhH0wMQJGfX8URmwR1AI&loading=async&callback=initMap" defer>
</script>

<script>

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

            $('#lat_agregar_agendamiento').val(data.coords.latitude);

            $('#lng_agregar_agendamiento').val(data.coords.longitude);
            
            // create map
            map = new Map(document.getElementById("map"), {
                center: {lat: data.coords.latitude, lng: data.coords.longitude},
                zoom: 16,
                mapId: "custom-map-id",
            });

            // create marker
            marker = new AdvancedMarkerElement({
                map: map,
                position: {lat: data.coords.latitude, lng: data.coords.longitude},
                title: "Descripción de la ubicación",
                gmpClickable: true,
                gmpDraggable: true,
            });

            marker.addListener("dragend", (event) => {
                const position = marker.position;

                console.log('aqui');

                infoWindow.close();
                infoWindow.setContent(`Pin dropped at: ${position.lat}, ${position.lng}`);

                $('#lat_agregar_agendamiento').val(`${position.lat}`);

                $('#lng_agregar_agendamiento').val(`${position.lng}`);
                
            });

            const geocoder = new google.maps.Geocoder();

            document.getElementById("btn_direccion_agendamiento").addEventListener("click", () => {

                marker.map = null;

                geocodeAddress(geocoder, map);
                
            });

        } 


        function geocodeAddress(geocoder, resultsMap) {

            const address = document.getElementById("agregar_direccion_agendamiento").value + ', ' + document.getElementById("agregar_ciudad_agendamiento").value;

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

                    document.getElementById("lat_agregar_agendamiento").value = results[0].geometry.location.lat();

                    document.getElementById("lng_agregar_agendamiento").value = results[0].geometry.location.lng();

                    markerInput.addListener("dragend", (event) => {
                        const position = markerInput.position;

                        infoWindow.close();
                        infoWindow.setContent(`Pin dropped at: ${position.lat}, ${position.lng}`);

                        $('#lat_agregar_agendamiento').val(`${position.lat}`);

                        $('#lng_agregar_agendamiento').val(`${position.lng}`);
                        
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
<form action="" id="agregar_agendamiento">
    <div class="modal-body">
        <div class="col-12">
            <div class="row g-2">
                <div class="col-md-12">
                    <div class="form-floating">
                        <input type="date" class="form-control border" value="{{ date('Y-m-d') }}" name="fecha" id="">
                        <label for="">FECHA</label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-floating">
                        <input type="text" class="form-control border" name="nombre" id="">
                        <label for="">NOMBRE / EMPRESA</label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-floating">
                        <input type="text" class="form-control border" name="remitente" id="">
                        <label for="">REMITENTE</label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-floating">
                        <input type="text" class="form-control border" name="telefono" id="">
                        <label for="">TELÉFONO</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control border" name="ciudad" id="agregar_ciudad_agendamiento">
                        <label for="">CIUDAD</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control border" name="barrio" id="">
                        <label for="">BARRIO</label>
                    </div>
                </div>
                <div class="col-md-10">
                    <div class="form-floating">
                        <input type="text" class="form-control border" name="direccion" id="agregar_direccion_agendamiento">
                        <label for="">DIRECCIÓN</label>
                    </div>
                </div>
    
                <div class="col-md-2">
                    <button type="button" class="btn btn-dark w-100 h-100" id="btn_direccion_agendamiento"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
    
                <div class="col-lg-6">
                    <div class="form-floating mb-3">
                        <input type="text" readonly class="form-control border" name="lat" id="lat_agregar_agendamiento" required>
                        <label for="fecha">LATITUD</label>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-floating mb-3">
                        <input type="text" readonly class="form-control border" name="lng" id="lng_agregar_agendamiento" required>
                        <label for="fecha">LONGITUD</label>
                    </div>
                </div>
    
                <div class="col-12">
                    <div id="map"></div>
                    <style>#map { width: 100%; height: 250px; }</style>
                </div>
    
                <div class="col-lg-12">
                    <div class="form-floating mt-3">
                        <input type="text" class="form-control border" name="referencia" id="" required>
                        <label for="fecha">REFERENCIA</label>
                    </div>
                </div>
    
                <div class="col-lg-6">
                    <div class="form-floating">
                        <input type="text" class="form-control border" name="volumen" id="" required>
                        <label for="fecha">VOLUMEN</label>
                    </div>
                </div>
    
                <div class="col-lg-12">
                    <div class="form-floating">
                        <textarea name="descripcion" id="" cols="30" rows="10" class="form-control" style="height: 200px;"></textarea>
                        <label for="fecha">DETALLE DE ENVIO</label>
                    </div>
                </div>
    
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="cerrarModal()">CERRAR</button>
        <button type="submit" class="btn btn-dark">AGREGAR</button>
    </div>
</form>



<script src="{{ asset('js/jquery.js') }}"></script>

<script>
    $('#agregar_agendamiento').submit(function(e) {
            e.preventDefault();

            var formData = new FormData($(this)[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url:"{{ route('back.agregar_agendamiento_modal') }}",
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