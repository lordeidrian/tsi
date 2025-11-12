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
    .modal {
        z-index: 9999999;
    }
    .banner_nosotros {
        height: 150px;
    }
    .panel .btn {
        border-radius: 5px;
    }
    .panel .btn .activo {
        background: #f4811f;
    }
    .panel .btn.active {
        background: rgb(244, 129, 31);
        color: #fff !important;
        font-weight: 400 !important;
    }
    .panel p {
        font-weight: 300;
        color: #202020;
    }
    #pills-tabContent span, #pills-tabContent small, #pills-tabContent p, #pills-tabContent h1, #pills-tabContent h2, #pills-tabContent h3, #pills-tabContent h4, #pills-tabContent h5  {
        font-weight: 400;
        color: #202020;
    }
    .timeline {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        margin: 0 0 0 15px;
        width: 80%;
    }
    .timeline::before {
        content: '';
        position: absolute;
        top: 4px;
        left: 30px;
        width: 94%;
        height: 1px;
        background: #e5e5e5;
        z-index: 1;
    }
    .date {
        color: #808080;
        font-size: 12px;
    }
    .table tr td {
        background: transparent;
    }
    @media screen and (max-width: 991px) {
        .timeline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            margin: 0;
            width: 100%;
        }
        .timeline::before {
            width: 93%;
        }
    }
    @media screen and (max-width: 767px) {
        .timeline::before {
            width: 89%;
        }
    }
    @media screen and (max-width: 576px) {
        .timeline::before {
            width: 89%;
        }
    }
    @media screen and (max-width: 390px) {
        .timeline::before {
            width: 85%;
        }
    }
    .milestone {
        position: relative;
        z-index: 2;
        text-align: center;
    }
    .circle {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin: 0 auto 8px;
        background-color: #e5e5e5;
    }
    .active_circle {
        background-color: rgba(244, 129, 31, .5) !important;
    }
    .active_circle_text {
        color: rgba(244, 129, 31) !important;
        font-size: 12px;
    }
    .agendamiento_detalle span {
        font-size: 10px;
    }
    .agendamiento_detalle .table {
        font-size: 12px;
        font-weight: 300;
    }
    .agendamiento_detalle .table tr td {
        padding: 2px 0;
    }
    label {
        color: #202020;
        font-weight: 300; 
        font-size: 12px;
    }
    @media screen and (max-width: 991px) {
        .banner_nosotros {
            height: 65px;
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

<div class="col-12 bg-dark pt-3 pb-3 titulo_nosotros">
    <div class="container">
        <div class="col-12">
            <div class="row g-3">
                <div class="col-lg-4 col-6">
                    <div class="col-12">
                        <h5 class="text-white">Mi panel</h5>
                        <small class="m-0">
                            <span><a href="{{ url('/') }}">inicio</a></span> 
                            <span style="padding-right: 15px; padding-left: 15px; color: #808080;">/</span> 
                            <span class="text-white">Mi panel</span>
                        </small>
                    </div>
                </div>
                <div class="col-lg-8 col-6 text-end">
                    <h5 class="text-white">{{ Auth::user()->name }}</h3>
                    <p class="mb-0">{{ Auth::user()->email }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-12 pt-lg-5 pt-3 pb-5 panel">
    <div class="container">
        <div class="col-12">
            
            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="btn active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">
                        Mis agendamientos
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="btn" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">
                        Concretados
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="btn" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">
                        Perfil
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="btn" id="pills-direcciones-tab" data-bs-toggle="pill" data-bs-target="#pills-direcciones" type="button" role="tab" aria-controls="pills-direcciones" aria-selected="false">
                        Mis direcciones
                    </button>
                </li>
            </ul>
            <div class="tab-content" id="pills-tabContent">
                {{-- AGENDAMIENTOS --}}
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                    <div class="col-12">
                        <div class="col-12 text-end mb-3">
                            <a href="{{ url('agendamiento') }}" class="btn btn-dark btn-sm">+ Nuevo agendamiento</a>
                        </div>
                        <div class="row g-3">
                            @php
                                if (!function_exists('fechaEnLetras')) {
                                    function fechaEnLetras($fecha) {
                                        $meses = [
                                            '01' => 'enero', '02' => 'febrero', '03' => 'marzo',
                                            '04' => 'abril', '05' => 'mayo', '06' => 'junio',
                                            '07' => 'julio', '08' => 'agosto', '09' => 'septiembre',
                                            '10' => 'octubre', '11' => 'noviembre', '12' => 'diciembre'
                                        ];
                                        $dia = date('d', strtotime($fecha));
                                        $mes = $meses[date('m', strtotime($fecha))];
                                        $anio = date('Y', strtotime($fecha));
                                        return "$dia de $mes de $anio";
                                    }
                                }
                            @endphp
                            @foreach($agendamiento as $a)
                                <div class="col-12">
                                    <div class="col-12 border rounded">
                                        <div class="col-12 p-3 pt-2 pb-2 border-bottom" style="overflow: hidden; background: #f0f7ff; display: flex; justify-content: space-between;">
                                            <span>
                                                <small>
                                                    Nº: <span id="id-{{ $a->id }}">{{ $a->id }}</span>
                                                    <button type="button" class="btn btn-sm btn-light copiar-id" 
                                                            data-id="{{ $a->id }}"
                                                            style="margin-left:10px; font-size:10px; padding:1px 5px;">
                                                        Copiar
                                                    </button>
                                                </small>
                                            </span>
                                            <span>
                                                <small>
                                                    {{ fechaEnLetras($a->fecha) }}
                                                </small>
                                            </span>
                                        </div>
                                        <div class="col-12 p-3 pt-2 pb-2 agendamiento_detalle bg-light">
                                            <div class="col-12">
                                                <div class="row g-3">
                                                    <div class="col-lg-10">
                                                        {{-- Timeline --}}
                                                        <div class="col-12 pt-3 pb-3">
                                                            <p class="mb-0">{{ $a->ciudad }}</p>
                                                        </div>
                                                        <div class="col-12 mt-0 mb-3">
                                                            @php
                                                                $etapas = ['pendiente', 'en camino', 'sucursal', 'destino'];
                                                            @endphp
                                                            <div class="col-12">
                                                                <p class="mb-4" style="font-size: 14px;">
                                                                    <i class="fa-solid fa-caret-right" style="margin-right: 5px;"></i> Situación de tu agendamiento: 
                                                                    <span class="active_circle_text" style="font-size: 15px;">
                                                                        {{ $a->situacion }}
                                                                    </span>
                                                                </p>
                                                            </div>
                                                            <div class="timeline">
                                                                @foreach($etapas as $etapa)
                                                                    <div class="milestone">
                                                                        <div class="circle {{ $a->situacion == $etapa ? 'active_circle' : '' }}"></div>
                                                                        <div class="date {{ $a->situacion == $etapa ? 'active_circle_text' : '' }}">
                                                                            {{ strtoupper($etapa) }}
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                        <div class="col-12 mt-5">
                                                            <table class="table table-borderless">
                                                                <tr>
                                                                    <td style="width: 150px;">Fecha:</td>
                                                                    <td>{{ fechaEnLetras($a->fecha) }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Dirección:</td>
                                                                    <td>{{ $a->direccion }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Referencia:</td>
                                                                    <td>{{ $a->referencia }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Volumen:</td>
                                                                    <td>{{ $a->volumen }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Detalle de envío:</td>
                                                                    <td>{{ $a->descripcion }}</td>
                                                                </tr>
                                                            </table>
                                                            <div class="col-12 mt-2 pt-2 border-top"></div>
                                                            <table class="table table-borderless">
                                                                <tr>
                                                                    <td style="width: 150px;">Nombre destinatario:</td>
                                                                    <td>{{ $a->nombre_destinatario }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Ciudad destino:</td>
                                                                    <td>{{ $a->ciudad_detinatario }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Barrio destino:</td>
                                                                    <td>{{ $a->barrio_detinatario }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Dirección destino:</td>
                                                                    <td>{{ $a->direccion_detinatario }}</td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 pt-3">
                                                        <a href="https://wa.me/+595976933610?text=Hola, tengo unas dudas de mi agendamiento nº {{ $a->id }}" class="btn btn_principal w-100 mb-2">Atte. Cliente</a>
                                                        @if($a->situacion == 'pendiente')
                                                            <button class="btn btn-secondary w-100">Cancelar</button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
                {{-- CONCRETADOS --}}
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                    <div class="col-12">
                        <div class="row g-3">
                            @php
                                if (!function_exists('fechaEnLetras')) {
                                    function fechaEnLetras($fecha) {
                                        $meses = [
                                            '01' => 'enero', '02' => 'febrero', '03' => 'marzo',
                                            '04' => 'abril', '05' => 'mayo', '06' => 'junio',
                                            '07' => 'julio', '08' => 'agosto', '09' => 'septiembre',
                                            '10' => 'octubre', '11' => 'noviembre', '12' => 'diciembre'
                                        ];
                                        $dia = date('d', strtotime($fecha));
                                        $mes = $meses[date('m', strtotime($fecha))];
                                        $anio = date('Y', strtotime($fecha));
                                        return "$dia de $mes de $anio";
                                    }
                                }
                            @endphp
                            @foreach($concretados as $a)
                                <div class="col-12">
                                    <div class="col-12 border rounded">
                                        <div class="col-12 p-3 pt-2 pb-2 border-bottom" style="background: #f0f7ff; display: flex; justify-content: space-between;">
                                            <span>
                                                <small>
                                                    Nº: <span id="id-{{ $a->id }}">{{ $a->id }}</span>
                                                    <button type="button" class="btn btn-sm btn-light copiar-id" 
                                                            data-id="{{ $a->id }}"
                                                            style="margin-left:10px; font-size:10px; padding:1px 5px;">
                                                        Copiar
                                                    </button>
                                                </small>
                                            </span>
                                            <span>
                                                <small>
                                                    {{ fechaEnLetras($a->fecha) }}
                                                </small>
                                            </span>
                                        </div>
                                        <div class="col-12 p-3 pt-2 pb-2 agendamiento_detalle">
                                            <div class="col-12">
                                                <div class="row g-3">
                                                    <div class="col-lg-10">
                                                        {{-- Timeline --}}
                                                        <div class="col-12 pt-3 pb-3">
                                                            <p class="mb-0">{{ $a->ciudad }}</p>
                                                        </div>
                                                        <div class="col-12 mt-0 mb-3">
                                                            @php
                                                                $etapas = ['pendiente', 'en camino', 'sucursal', 'destino'];
                                                            @endphp
                                                            <div class="col-12">
                                                                <p class="mb-4" style="font-size: 14px;">
                                                                    <i class="fa-solid fa-caret-right" style="margin-right: 5px;"></i> Situación de tu agendamiento: 
                                                                    <span class="active_circle_text" style="font-size: 15px;">
                                                                        {{ $a->situacion }}
                                                                    </span>
                                                                </p>
                                                            </div>
                                                            <div class="timeline">
                                                                @foreach($etapas as $etapa)
                                                                    <div class="milestone">
                                                                        <div class="circle {{ $a->situacion == $etapa ? 'active_circle' : '' }}"></div>
                                                                        <div class="date {{ $a->situacion == $etapa ? 'active_circle_text' : '' }}">
                                                                            {{ strtoupper($etapa) }}
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                        <div class="col-12 mt-5">
                                                            <table class="table table-borderless">
                                                                <tr>
                                                                    <td style="width: 150px;">Fecha:</td>
                                                                    <td>{{ fechaEnLetras($a->fecha) }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Dirección:</td>
                                                                    <td>{{ $a->direccion }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Referencia:</td>
                                                                    <td>{{ $a->referencia }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Volumen:</td>
                                                                    <td>{{ $a->volumen }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Detalle de envío:</td>
                                                                    <td>{{ $a->descripcion }}</td>
                                                                </tr>
                                                            </table>
                                                            <div class="col-12 mt-2 pt-2 border-top"></div>
                                                            <table class="table table-borderless">
                                                                <tr>
                                                                    <td style="width: 150px;">Nombre destinatario:</td>
                                                                    <td>{{ $a->nombre_destinatario }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Ciudad destino:</td>
                                                                    <td>{{ $a->ciudad_detinatario }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Barrio destino:</td>
                                                                    <td>{{ $a->barrio_detinatario }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 150px;">Dirección destino:</td>
                                                                    <td>{{ $a->direccion_detinatario }}</td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
                {{-- PERFIL --}}
                <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab" tabindex="0">
                    <div class="col-12">
                        <div class="row g-3">
                            <div class="col-lg-6">
                                <form action="" id="actualizarDatosUser">
                                    <div class="col-12">
                                        <div class="row g-3">
                                            <input type="hidden" name="id" value="{{ auth()->user()->id }}" class="form-control">
                                            <div class="col-12">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" name="empresa_nombre" value="{{ auth()->user()->nombre_empresa }}" id="empresa_nombre">
                                                    <label for="">Nombre de la empresa</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" name="nombre" value="{{ auth()->user()->name }}" id="nombre">
                                                    <label for="">Nombre</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" name="documento" value="{{ auth()->user()->documento }}" id="documento">
                                                    <label for="">Documento</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" name="telefono" value="{{ auth()->user()->telefono }}" id="telefono">
                                                    <label for="">Número de teléfono</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" name="email" value="{{ auth()->user()->email }}" id="email">
                                                    <label for="">Correo electrónico</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn_principal">Guardar</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- DIRECCIONES --}}
                <div class="tab-pane fade" id="pills-direcciones" role="tabpanel" aria-labelledby="pills-direcciones-tab" tabindex="0">
                    <div class="col-12">
                        <div class="col-12 text-end mb-3">
                            <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalAgregarDireccion">
                                <i class="fas fa-plus"></i> Agregar dirección
                            </button>
                        </div>
                        <div id="tablaDirecciones">
                            @include('front.panel.tablaDirecciones')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL AGREGAR DIRECCIÓN --}}
<div class="modal fade" id="modalAgregarDireccion" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <p class="mb-0">AGREGAR DIRECCIÓN</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="agregarDireccion">
                <div class="modal-body">
                    <div class="col-12">
                        <div class="col-12">
                            <div class="row g-3">
                                <input type="hidden" name="id" value="{{ auth()->user()->id }}" class="form-control">
                                <div class="col-lg-6">
                                    <div class="form-floating">
                                        <select name="ciudad" id="ciudad" onchange="buscarBarrio()" class="form-control">
                                            @foreach($ciudad as $ciu)
                                                <option value="{{ $ciu->ciudad }}">{{ $ciu->ciudad }}</option>
                                            @endforeach
                                        </select>
                                        <label for="">Ciudad</label>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-floating">
                                        <select name="barrio" id="barrio" class="form-control">

                                        </select>
                                        <label for="">Barrio</label>
                                    </div>
                                </div>
                                <div class="col-lg-10 col-9">
                                    <div class="form-floating">
                                        <input type="text" name="direccion" id="direccion" class="form-control">
                                        <label for="">Dirección</label>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-3">
                                    <button type="button" class="btn btn-secondary w-100" style="height: 55px; border-radius: 5px;" id="btn_direccion"><i class="fa-solid fa-magnifying-glass"></i></button>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-floating">
                                        <input type="text" name="lat" id="lat" class="form-control">
                                        <label for="">Latitud</label>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-floating">
                                        <input type="text" name="lng" id="lng" class="form-control">
                                        <label for="">Longitud</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="col-12">
                                        <div id="map"></div>
                                        <style>#map { width: 100%; height: 350px; }</style>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea type="text" class="form-control" name="referencia" id="referencia" style="height: 133px;"></textarea>
                                            <label for="fecha">REFERENCIA</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                    <button type="submit" class="btn btn_principal">AGREGAR</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .notificacion {
        width: 250px; 
        position: fixed; 
        bottom: 0px; 
        right: 120px; 
        z-index: 99999;
        background: #f5f5f5;
        border-radius: 10px 10px 0 0;
        display: none;
    }
</style>
<div class="notificacion border">
    <div class="col-12 p-3 border-bottom text-success" style="font-size: 12px; display: flex; justify-content: space-between;">
        <span>
            <i class="fa-solid fa-circle-info text-dark" style="margin-right: 7px;"></i> Notificación
        </span>
        <span>
            <i class="fa-solid fa-xmark" onclick="AbrirCerrarNotificacion()" style="cursor: pointer;"></i>
        </span>
    </div>
    <div class="col-12 p-3" style="font-size: 12px;">
        Actualizado correctamente!
    </div>
</div>

<script src="{{ asset('js/jquery.js') }}"></script>
<script>
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('copiar-id')) {
            const id = e.target.getAttribute('data-id');
            navigator.clipboard.writeText(id)
                .then(() => {
                    e.target.textContent = 'Copiado!';
                    e.target.style.background = '#d4edda'; // verde claro
                    setTimeout(() => {
                        e.target.textContent = 'Copiar';
                        e.target.style.background = '#fff';
                    }, 1500);
                })
                .catch(err => {
                    alert('No se pudo copiar: ' + err);
                });
        }
    });
    
    function actualizarDireccionPrincipal(id) {
        const fd = new FormData();
        fd.append('id', id);

        $.ajax({
            url: "{{ route('page.actualizarDireccionPrincipal') }}",
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (response) {
                $('#tablaDirecciones').empty().html(response);
                AbrirCerrarNotificacion();  
                setTimeout(() => {
                    AbrirCerrarNotificacion();
                }, 3000);
            }
        });
    }

    $('#agregarDireccion').submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        formData.append('_token', '{{ csrf_token() }}');
        $.ajax({
            url: "{{ route('page.agregarDireccion') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#tablaDirecciones').empty().html(response);
                AbrirCerrarNotificacion();
                setTimeout(() => {
                    AbrirCerrarNotificacion();
                }, 3000);
            }
        });
    });

    function buscarBarrio() {
        var ciudad = $('#ciudad').val();

        $.ajax({
            type: "GET", 
            data: {ciudad: ciudad}, 
            url: "{{ route('page.buscarCiudadAgendamientoRegistro') }}", 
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

    $('#actualizarDatosUser').submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        formData.append('_token', '{{ csrf_token() }}');
        $.ajax({
            url: "{{ route('page.actualizarDatosUser') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                AbrirCerrarNotificacion();
                setTimeout(() => {
                    AbrirCerrarNotificacion();
                }, 3000);
            }
        });
    });

    function AbrirCerrarNotificacion() {
        $('.notificacion').slideToggle();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const enlaces = document.querySelectorAll('.sideLeft p');

        enlaces.forEach(enlace => {
            enlace.addEventListener('click', function () {
                // Remueve la clase activo de todos
                enlaces.forEach(e => e.classList.remove('activo'));
                // Agrega la clase activo al clickeado
                this.classList.add('activo');
            });
        });
    });
</script>

@endsection