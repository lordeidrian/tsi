@extends('front.layouts.page')
@section('content')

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

            $('#lat').val(data.coords.latitude);

            $('#lng').val(data.coords.longitude);
            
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

                infoWindow.close();
                infoWindow.setContent(`Pin dropped at: ${position.lat}, ${position.lng}`);

                $('#lat').val(`${position.lat}`);

                $('#lng').val(`${position.lng}`);
                
            });

            const geocoder = new google.maps.Geocoder();

            document.getElementById("btn_direccion").addEventListener("click", () => {

                marker.map = null;

                geocodeAddress(geocoder, map);
                
            });

        } 


        function geocodeAddress(geocoder, resultsMap) {

            const address = document.getElementById("direccion").value + ', ' + document.getElementById("ciudad").value;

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

                    document.getElementById("lat").value = results[0].geometry.location.lat();

                    document.getElementById("lng").value = results[0].geometry.location.lng();

                    markerInput.addListener("dragend", (event) => {
                        const position = markerInput.position;

                        infoWindow.close();
                        infoWindow.setContent(`Pin dropped at: ${position.lat}, ${position.lng}`);

                        $('#lat').val(`${position.lat}`);

                        $('#lng').val(`${position.lng}`);
                        
                    });
                    
                } else {
                    alert("Geocode was not successful for the following reason: " + status);
                }

            });
            
        }

        
    }
</script>

<style>
    .banner_nosotros {
        height: 150px;
    }
    @media screen and (max-width: 991px) {
        .banner_nosotros {
            height: 90px;
        }
        .titulo_nosotros {
            text-align: center;
        }
    }
</style>

<div class="col-12">
    <div id="carouselExample" class="carousel slide">
        <div class="carousel-inner">
            <div class="carousel-item active banner_nosotros" style="background-image: url('{{ asset('img/bg/bg-3.jpeg') }}'); background-size: cover; background-position: center; display: flex; align-items: end;">
                {{-- <div class="col-12">
                    <div class="container">
                        <div class="col-lg-4 banner_texto">
                            <div class="row">
                                <div class="col-12 pb-5">
                                    <h3 class="text-dark">NOSOTROS</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
</div>

<div class="col-12 bg-dark pt-lg-5 pb-lg-5 pt-3 pb-3 titulo_nosotros">
    <div class="container">
        <div class="col-12">
            <div class="col-12">
                <h4 class="text-white">AGENDAMIENTOS PARA RETIRO DE ENCOMIENDAS</h4>
                <p class="m-0"><span><a href="{{ url('/') }}">INICIO</a></span> | <span class="text-white">AGENDAMIENTOS PARA RETIRO DE ENCOMIENDAS</span></p>
            </div>
        </div>
    </div>
</div>

<div class="col-12 pt-5 pb-5">
    <div class="container">
        <form action="" id="formAgendamiento">
            <div class="col-12">
                <div class="row">
                    <div class="col-12">
                        <div class="col-12">
                            <h5>El servicio solo está disponible solo en Asunción y alrededores.</h5>
                            <p class="mb-0">
                                Horarios de agendamiento lunes a viernes, de 7:00 a 12:00 horas. Verifique los destinos disponibles antes de agendar.
                            </p>
                            <p class="mb-0">Déjanos tus datos y nos comunicaremos contigo en la brevedad posible.</p>
                            <p><span class="text-danger">*</span> Campos obligatorios</p>
                        </div>
                    </div>
    
                    <div class="col-lg-12">
                        <div class="form-floating mb-3">
                            <input type="date" class="form-control" value="{{ date('Y-m-d') }}" required name="fecha" id="fecha">
                            <label for="fecha">FECHA <span class="text-danger">*</span></label>
                        </div>
                    </div>
    
                    <div class="col-lg-12">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="nombre" id="nombre" required>
                            <label for="fecha">NOMBRE Y APELLIDO O EMPRESA <span class="text-danger">*</span></label>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="telefono" id="telefono" required>
                            <label for="fecha">TELÉFONO <span class="text-danger">*</span></label>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            {{-- <select name="ciudad" id="ciudad" class="form-control" required>
                                <option value="" selected disabled>Seleccione ..</option>
                                <option value="asuncion">Asunción</option>
                                <option value="fernando de la mora">Fernando de la Mora</option>
                                <option value="luque">Luque</option>
                                <option value="san lorenzo">San Lorenzo</option>
                                <option value="villa elisa">Villa Elisa</option>
                                <option value="lambare">Lambaré</option>
                                <option value="mariano roque alonso">Mariano Roque Alonso</option>
                                <option value="san antonio">San Antonio</option>
                                <option value="nemby">Ñemby</option>
                            </select> --}}
                            <select name="ciudad" id="ciudad" onchange="buscarBarrio()" class="form-control" required>
                                <option value="" disabled selected>Seleccione ..</option>
                                @foreach($ciudad as $c) 
                                    <option value="{{ $c->ciudad }}">{{ $c->ciudad }}</option>
                                @endforeach
                            </select>
                            {{-- <input type="text" class="form-control" name="ciudad" id="ciudad" required> --}}
                            <label for="fecha">CIUDAD <span class="text-danger">*</span></label>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            {{-- <input type="text" class="form-control" name="barrio" id="barrio" required> --}}
                            <select name="barrio" id="barrio" class="form-control" required>

                            </select>
                            <label for="fecha">BARRIO <span class="text-danger">*</span></label>
                        </div>
                    </div>
    
                    <div class="col-lg-11 col-9">
                        <div class="form-floating">
                            <input type="text" class="form-control" name="direccion" id="direccion" required>
                            <label for="fecha">DIRECCIÓN <span class="text-danger">*</span></label>
                        </div>
                    </div>
    
                    <div class="col-lg-1 col-3">
                        <button type="button" class="btn btn_principal w-100" style="height: 55px;" id="btn_direccion"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </div>
    
                    <div class="col-lg-6">
                        <div class="form-floating mb-3 mt-3">
                            <input type="text" readonly class="form-control" name="lat" id="lat" required>
                            <label for="fecha">LATITUD</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3 mt-lg-3 mt-0">
                            <input type="text" readonly class="form-control" name="lng" id="lng" required>
                            <label for="fecha">LONGITUD</label>
                        </div>
                    </div>
    
                    <div class="col-12">
                        <div id="map"></div>
                        <style>#map { width: 100%; height: 420px; }</style>
                    </div>

                    <div class="col-lg-12">
                        <div class="form-floating mt-3">
                            <input type="text" class="form-control" name="referencia" id="referencia" required>
                            <label for="fecha">REFERENCIA <span class="text-danger">*</span></label>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-floating mt-3">
                            <input type="text" class="form-control" name="remitente" id="remitente" required>
                            <label for="fecha">REMITENTE (NOMBRE DEL SOLICITANTE) <span class="text-danger">*</span></label>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-floating mt-3">
                            <input type="number" class="form-control" name="volumen" id="volumen" required>
                            <label for="fecha">VOLUMEN <span class="text-danger">*</span></label>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="form-floating mt-3">
                            <textarea name="descripcion" id="descripcion" required cols="30" rows="10" class="form-control" style="height: 200px;"></textarea>
                            <label for="fecha">DETALLE DE ENVIO <span class="text-danger">*</span></label>
                        </div>
                    </div>

                    
    
                    <div class="col-lg-12 text-center mt-4">
                        <button type="submit" class="btn btn_principal p-4 pt-3 pb-3">AGENDAR</button>
                    </div>
    
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalNotificacion" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Notificación</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="col-12 pt-4 pb-3">
                    <i class="fa-regular fa-thumbs-up" style="font-size: 50px; color: #F4811F;"></i>
                </div>
                <h4>AGENDAMIENTO EXITOSA!</h4>
                <p>Nos comunicaremos contigo en la brevedad posible</p>
            </div>
            <div class="modal-footer" style="justify-content: center;">
                <button type="button" class="btn btn_principal" onclick="enviar()">Continuar</button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/jquery.js') }}"></script>

<script>
    function buscarBarrio() {
        var ciudad = $('#ciudad').val();

        $.ajax({
            type: "GET", 
            data: {ciudad: ciudad}, 
            url: "{{ route('page.buscarCiudadAgendamiento') }}", 
            success: function(data) {
                var barrio = '';
                barrio += '<option value="" selected disabled>Seleccione ..</option>';
                for(var i = 0; i < data.localidad.length; i++) {
                    barrio += '<option value="'+data.localidad[i].localidad+'">'+data.localidad[i].localidad+'</option>';
                }

                $('#barrio').empty().append(barrio);
            }
        })
    }

    function enviar() {
        $('#formAgendamiento').trigger('reset');
        $('#modalNotificacion').modal('hide');

        setTimeout(() => {
            $('#fecha').focus();
        }, 500);
    }
    $('#formAgendamiento').submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        formData.append('_token', '{{ csrf_token() }}');

        $.ajax({
            url:"{{ route('page.agregarAgendamiento') }}",
            data: formData,
            type: 'POST',
            processData: false,
            contentType: false,
            success:function(data)
            {
                //location.reload();
                $('#modalNotificacion').modal('show');
            }
        }); 
    })
</script>

@endsection