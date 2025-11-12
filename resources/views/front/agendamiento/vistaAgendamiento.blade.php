@extends('front.layouts.page')
@section('content')

<script
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAXnFdGGC5KILWqhH0wMQJGfX8URmwR1AI&loading=async&callback=initMap" defer>
</script>

{{-- <script>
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
</script> --}}
<script>
let user_loc = navigator.geolocation;

async function initMap() {
  const [{Map, InfoWindow}, {AdvancedMarkerElement}] = await Promise.all([
    google.maps.importLibrary("maps"),
    google.maps.importLibrary("marker")
  ]);

  const defaultCenter = { lat: -25.2945, lng: -57.6450 }; // Asunción (fallback)

  // 1) Intentar geolocalización una vez
  let startCenter = defaultCenter;
  if (navigator.geolocation) {
    try {
      const pos = await new Promise((res, rej) =>
        user_loc.getCurrentPosition(
          p => res({ lat: p.coords.latitude, lng: p.coords.longitude }),
          rej,
          { enableHighAccuracy:false, timeout:5000, maximumAge:0 }
        )
      );
      startCenter = pos;
    } catch(e) { /* ignorar, usamos default */ }
  }

  // 2) Crea una instancia independiente para cada mapa
  function crearMapa(cfg) {
    const infoWindow = new InfoWindow();
    const map = new Map(document.getElementById(cfg.mapId), {
      center: startCenter,
      zoom: 16,
      mapId: "custom-map-id",
    });

    // marcador inicial
    let marker = new AdvancedMarkerElement({
      map,
      position: startCenter,
      gmpDraggable: true,
      title: "Descripción de la ubicación",
      gmpClickable: true,
    });

    setLatLngInputs(marker.position, cfg.latId, cfg.lngId);

    marker.addListener("dragend", () => {
      setLatLngInputs(marker.position, cfg.latId, cfg.lngId);
      const p = toLiteral(marker.position);
      infoWindow.close();
      infoWindow.setContent(`Pin: ${p.lat}, ${p.lng}`);
      infoWindow.open(map, marker);
    });

    const geocoder = new google.maps.Geocoder();

    // Botón buscar dirección (de este mapa)
    document.getElementById(cfg.btnId).addEventListener("click", () => {
      const address = `${document.getElementById(cfg.addressId).value}, ${document.getElementById(cfg.cityId).value}`;
      if (!address.trim()) return;

      geocoder.geocode({ address }, (results, status) => {
        if (status === "OK" && results[0]) {
          const loc = results[0].geometry.location;
          map.setCenter(loc);

          // reemplazar marcador
          marker.map = null;
          marker = new AdvancedMarkerElement({
            map,
            position: loc,
            gmpDraggable: true,
          });

          setLatLngInputs(marker.position, cfg.latId, cfg.lngId);

          marker.addListener("dragend", () => {
            setLatLngInputs(marker.position, cfg.latId, cfg.lngId);
            const p = toLiteral(marker.position);
            infoWindow.close();
            infoWindow.setContent(`Pin: ${p.lat}, ${p.lng}`);
            infoWindow.open(map, marker);
          });
        } else {
          alert("Geocode falló: " + status);
        }
      });
    });

    return { map, marker };
  }

  // Helpers
  function toLiteral(pos) {
    // AdvancedMarkerElement.position puede ser LatLng o literal
    if (pos instanceof google.maps.LatLng) {
      return { lat: pos.lat(), lng: pos.lng() };
    }
    return { lat: pos.lat, lng: pos.lng };
  }
  function setLatLngInputs(pos, latId, lngId) {
    const {lat, lng} = toLiteral(pos);
    document.getElementById(latId).value = lat;
    document.getElementById(lngId).value = lng;
  }

  // 3) Instanciar MAPA 1 y MAPA 2 (no se pisan)
  const mapa1 = crearMapa({
    mapId: "map",
    latId: "lat",
    lngId: "lng",
    addressId: "direccion",
    cityId: "ciudad",
    btnId: "btn_direccion",
  });

  const mapa2 = crearMapa({
    mapId: "map2",
    latId: "lat2",
    lngId: "lng2",
    addressId: "direccion2",
    cityId: "ciudad2",
    btnId: "btn_direccion2",
  });
}
</script>


<style>
    .banner_nosotros {
        height: 150px;
    }
    @media screen and (max-width: 991px) {
        .banner_nosotros {
            height: 65px;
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

            </div>
        </div>
    </div>
</div>

<div class="col-12 pt-5 text-center titulo_nosotros">
    <div class="container">
        <div class="col-12">
            <div class="col-12">
                <h5 class="">AGENDAMIENTOS PARA RETIRO DE ENCOMIENDAS</h5>
                <p class="m-0" style="font-size: 13px;"><span><a href="{{ url('/') }}">INICIO</a></span> | <span class="">AGENDAMIENTOS PARA RETIRO DE ENCOMIENDAS</span></p>
            </div>
        </div>
    </div>
</div>

<div class="col-12 pt-3 pb-5">
    <div class="container">
        {{-- <div class="col-12 mb-5">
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
        </div> --}}
        <form id="formAgendamiento" action="">
            <!-- Paso 1 -->
            <div class="step p-lg-5 p-3 pt-5 pb-5 border bg-white rounded" id="step1">
                <h5>Paso 1: Datos personales</h5>
                <div class="mb-3 mt-3">
                    <div class="form-floating">
                        <input type="date" class="form-control" value="{{ date('Y-m-d') }}" required name="fecha" id="fecha" required>
                        <label class="form-label">Fecha</label>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-floating">
                        <input type="text" class="form-control" value="{{ auth()->user()->nombre_empresa }}" name="nombre" id="nombre" required>
                        <label class="form-label">Nombre de la Empresa</label>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-floating">
                        <input type="text" class="form-control" value="{{ auth()->user()->name }}" name="remitente" id="remitente" required>
                        <label class="form-label">Nombre del encargado</label>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-floating">
                        <input type="text" class="form-control" value="{{ auth()->user()->telefono }}" name="telefono" id="telefono" required>
                        <label class="form-label">Teléfono</label>
                    </div>
                </div>
                <div class="col-12 text-end">
                    <button type="button" class="btn btn_principal next-step">Siguiente <i class="fa-solid fa-arrow-right-long" style="margin-left: 5px;"></i></button>  
                </div>
            </div>

            <!-- Paso 2 -->
            <div class="step d-none p-lg-5 p-3 pt-5 pb-5 border bg-white rounded" id="step2">
                @php
                    $user_ciudad = DB::table('users_direcciones')
                        ->where('id_users', auth()->id())
                        ->where('principal', 1)
                        ->first();

                    $ciudadSeleccionada = $user_ciudad->ciudad ?? null;

                    $localidad = DB::table('zona_localidad')
                        ->join('zona_ciudad', 'zona_ciudad.id', '=', 'zona_localidad.id_zona_ciudad')
                        ->select(
                            'zona_localidad.id',
                            'zona_localidad.id_zona_ciudad',
                            'zona_localidad.localidad as barrio',   
                            'zona_ciudad.nombre',
                            'zona_ciudad.ciudad'
                        )
                        ->when($ciudadSeleccionada, fn($q) => $q->where('zona_ciudad.ciudad', $ciudadSeleccionada))
                        ->orderBy('zona_localidad.localidad')
                        ->get();

                    $barrioSeleccionado = $user_ciudad->barrio ?? null;
                @endphp
                <h5>Paso 2: Dirección</h4>
                <div class="row g-3">
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <select name="ciudad" id="ciudad" onchange="buscarBarrio()" class="form-control" required>
                                @foreach($ciudad as $c)
                                    <option value="{{ $c->ciudad }}" {{ $c->ciudad === $ciudadSeleccionada ? 'selected' : '' }}>
                                    {{ $c->ciudad }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="ciudad">CIUDAD <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <select name="barrio" id="barrio" class="form-control" required>
                                @foreach($localidad as $b)
                                    <option value="{{ $b->barrio }}" {{ $b->barrio === $barrioSeleccionado ? 'selected' : '' }}>
                                    {{ $b->barrio }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="barrio">BARRIO <span class="text-danger">*</span></label>
                        </div>
                    </div>

                    <div class="col-lg-11 col-9">
                        <div class="form-floating">
                            @php
                                $dir = DB::table('users_direcciones')
                                ->where('id_users', auth()->user()->id)
                                ->get();
                            @endphp
                            <select name="direccion" id="direccion" onchange="actualizarCoordenadas()" class="form-control" required>
                                @foreach($dir as $d)
                                @if($d->principal == 1)
                                    <option value="{{ $d->direccion }}" selected>{{ $d->direccion }}</option>
                                @else  
                                    <option value="{{ $d->direccion }}">{{ $d->direccion }}</option>
                                @endif
                                @endforeach
                            </select>
                            <label for="fecha">DIRECCIÓN <span class="text-danger">*</span></label>
                        </div>
                    </div>
    
                    <div class="col-lg-1 col-3">
                        <button type="button" class="btn btn-secondary w-100" style="height: 55px; border-radius: 7px;" id="btn_direccion"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </div>

                    <div class="col-lg-12">
                        <div class="form-floating">
                            <input type="text" class="form-control" name="referencia" id="referencia">
                            <label for="fecha">REFERENCIA</label>
                        </div>
                    </div>
    
                    <div class="col-12">
                        <div id="map"></div>
                        <style>#map { width: 100%; height: 250px; }</style>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="text" readonly class="form-control" name="lat" id="lat" required>
                            <label for="fecha">LATITUD</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating">
                            <input type="text" readonly class="form-control" name="lng" id="lng" required>
                            <label for="fecha">LONGITUD</label>
                        </div>
                    </div>
                </div>
                <div class="col-12 text-end mt-3" style="display: flex; justify-content: space-between;">   
                    <button type="button" class="btn btn-secondary prev-step"><i class="fa-solid fa-arrow-left-long" style="margin-right: 5px;"></i> Anterior</button>
                    <button type="button" class="btn btn_principal next-step">Siguiente <i class="fa-solid fa-arrow-right-long" style="margin-left: 5px;"></i></button>
                </div>
            </div>

            <!-- Paso 3 -->
            <div class="step d-none p-lg-5 p-3 pt-5 pb-5 border bg-white rounded" id="step3">
                <h5>Paso 3: Detalle de carga</h5>
                <div class="col-12 mt-3">
                    <div class="col-lg-12">
                        <div class="form-floating">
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

                    <div class="col-12 text-end mt-3" style="display: flex; justify-content: space-between;">   
                        <button type="button" class="btn btn-secondary prev-step"><i class="fa-solid fa-arrow-left-long" style="margin-right: 5px;"></i> Anterior</button>
                        <button type="button" class="btn btn_principal next-step">Siguiente <i class="fa-solid fa-arrow-right-long" style="margin-left: 5px;"></i></button>
                    </div>
                </div>
            </div>

            <!-- Paso 4 -->
            <div class="step d-none p-lg-5 p-3 pt-5 pb-5 border bg-white rounded" id="step4">
                <h5>Paso 4: Datos del destino</h5>
                <div class="col-12 mt-3">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" name="nombre_destinatario" id="nombre_destinatario" class="form-control">
                                <label for="">NOMBRE DEL DESTINATARIO <span class="text-danger">*</span></label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-floating">
                                <input type="text" name="documento_detinatario" id="documento_detinatario" class="form-control">
                                <label for="">DOCUMENTO <span class="text-danger">*</span></label>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-floating">
                                <input type="text" name="telefono_detinatario" class="form-control">
                                <label for="">TELÉFONO <span class="text-danger">*</span></label>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-floating">
                                <input type="text" id="ciudad2" name="ciudad2" class="form-control">
                                <label for="">CIUDAD <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-floating">
                                <input type="text" name="barrio2" id="barrio2" class="form-control">
                                <label for="">BARRIO <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-lg-11 col-9">
                            <div class="form-floating">
                                <input type="text" id="direccion2" name="direccion2" class="form-control">
                                <label for="">DIRECCIÓN <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-lg-1 col-3">
                            <button type="button" id="btn_direccion2" class="btn btn-secondary w-100" style="height: 55px; border-radius: 7px;"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>

                        <div class="col-12 mt-3">
                            <div id="map2"></div>
                            <style>#map2 { width: 100%; height: 250px; }</style>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-floating mt-3">
                                <input type="text" readonly class="form-control" name="lat2" id="lat2" required>
                                <label for="fecha">LATITUD</label>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-floating mt-lg-3">
                                <input type="text" readonly class="form-control" name="lng2" id="lng2" required>
                                <label for="fecha">LONGITUD</label>
                            </div>
                        </div>

                        <div class="col-lg-12 mt-4" style="display: flex; justify-content: space-between;">
                            <button type="button" class="btn btn-secondary prev-step"><i class="fa-solid fa-arrow-left-long" style="margin-right: 5px;"></i> Anterior</button>
                            <button type="submit" class="btn btn_principal">Agendar</button>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalNotificacion" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                <h4 class="mb-3">AGENDAMIENTO EXITOSA!</h4>
                <p>Nos comunicaremos contigo en la brevedad posible</p>
                <p>Te enviamos un correo con los detalles de tu agendamiento</p>
            </div>
            <div class="modal-footer" style="justify-content: center;">
                <button type="button" class="btn btn_principal" onclick="reiniciar()">Continuar</button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/jquery.js') }}"></script>

<script>
    let currentStep = 1;
    const totalSteps = document.querySelectorAll('.step').length;

    function showStep(n) {
    document.querySelectorAll('.step').forEach((step, i) => {
        step.classList.toggle('d-none', i + 1 !== n);
    });
    }

    function validarPasoActual() {
    // selecciona los inputs visibles del paso actual
    const step = document.querySelector(`.step:nth-of-type(${currentStep})`);
    const inputs = step.querySelectorAll('input, select, textarea');

    let valido = true;
    inputs.forEach(input => {
        if (!input.checkValidity()) {
        input.classList.add('is-invalid');
        valido = false;
        } else {
        input.classList.remove('is-invalid');
        }
    });
    return valido;
    }

    document.querySelectorAll('.next-step').forEach(btn => {
    btn.addEventListener('click', () => {
        // validar antes de avanzar
        if (!validarPasoActual()) return;

        if (currentStep < totalSteps) {
        currentStep++;
        showStep(currentStep);
        }
    });
    });

    document.querySelectorAll('.prev-step').forEach(btn => {
        btn.addEventListener('click', () => {
            if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
            }
        });
    });

    function actualizarCoordenadas() {
        document.getElementById('btn_direccion').click();
    }

    window.addEventListener('load', function() {
        document.getElementById('btn_direccion').click();
    });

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

    function reiniciar() {
        location.reload();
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
                $('#modalNotificacion').modal('show');
            }
        }); 
    })
</script>

@endsection