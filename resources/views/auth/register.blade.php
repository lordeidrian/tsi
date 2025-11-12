<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>TSI::REGISTRO</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

        <link href="{{asset('bootstrap/css/bootstrap.min.css')}}" rel="stylesheet" />
        <link rel="stylesheet" type="text/css" href="{{ asset('/fontawesome/css/all.min.css') }}">
        <link rel="stylesheet" href="{{ asset('swiper/swiper-bundle.min.css') }}" />

    </head>
    <body>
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
            body { 
                font-family: "Montserrat", sans-serif;
            }
            .btn {
                padding: 10px 20px;
                border-radius: 50px;
                font-size: 13px;
            }
            .btn_principal {
                background: #F4811F;
                color: #fff;
            }
            .btn_principal:hover {
                background: #c75e02;
                color: #fff;
            }
            p, li {
                color: #808080;
            }
            .menu ul {
                justify-content: center;
                display: flex;
                margin: 0;
            }
            .menu ul li {
                list-style: none;
                float: left;
                padding: 20px 10px;
            }
            .menu_responsive ul {
                justify-content: center;
                display: flex;
                margin: 0;
            }
            .menu_responsive ul li {
                list-style: none;
                float: left;
                padding: 20px 10px;
            }
            .menu_res_a {
                color: #202020;
            }
            .menu_res_responsive {
                display: none;
                padding: 10px 0;
            }
            .active {
                color: #F4811F !important; 
                font-weight: bold !important;
            }
            .navbar ul li {
                padding: 10px 5px 10px 0;
            }
            .navbar ul li:first-child {
                padding: 10px 5px 10px 10px;
            }
            .navbar ul li a{
                color: #000;
                font-weight: 600;
                font-size: 12px;
            }
            .navbar ul li a:hover{
                color: #be5d09;
            }
            .navbar-nav .nav-link.active, .navbar-nav .nav-link.show {
                color: #F4811F;
                font-weight: bold;
            }
            .titulo_banner {
                color: #F4811F;
                font-size: 60px;
                font-weight: bold;
            }
            .seccion {
                padding: 80px 0 50px 0;
            }
            a {
                color: #F4811F;
                text-decoration: none;
            }
            a:hover {
                color: #c75e02;
            }
            .menu_bar {
                position: absolute; 
                top: 0; 
                left: 0; 
                z-index: 1000001;
            }
            .menu_responsive {
                position: fixed; 
                top: 0; 
                left: 0; 
                background: #212529;
                z-index: 10000001;
                display: none;
            }
            .logo_img {
                width: 140px;
            }
            .footer a {
                color: #808080;
            }
            .footer a:hover {
                color: #c75e02;
            }
            .apple-glossy {
                background: rgba(255, 255, 255, 0.5);
                backdrop-filter: blur(3px);
                -webkit-backdrop-filter: blur(3px);
            }
            .menu_res_desk ul li a {
                font-size: 13px;
                color: #fff;
            }
            .menu_res_desk ul li a:hover {
                font-size: 13px;
                color: #c75e02;
            }
            @media screen and (max-width: 1199px) {
                .logo_img {
                    width:100px;
                }
            }
            @media screen and (max-width: 991px) {
                .menu_responsive {
                    display: none !important;
                }
                .menu_bar {
                    position: fixed;
                    background: #fff;
                    padding: 0 10px;
                    width: 100%;
                }
                .logo_img {
                    width: 60px;
                }
                .titulo_banner {
                    color: #F4811F;
                    font-size: 40px;
                    font-weight: bold;
                }
                .navbar ul li:first-child {
                    padding: 10px 5px 10px 0px;
                }
            }
        </style>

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
            {{-- HEADER --}}
            <div class="col-12 pt-lg-3 pb-lg-3 pt-0 pb-0 sticky-top menu_bar">

                <div class="container">
                    <nav class="navbar navbar-expand-lg">
                        <div class="container-fluid p-0">
                            <a class="navbar-brand" href="{{ url('/') }}">
                                <img src="{{ asset('img/logo/logo-tsi.svg') }}" class="logo_img" alt="">
                            </a>
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                </ul>

                                <ul class="navbar-nav mb-2 mb-lg-0 apple-glossy" style="border-radius: 50px; padding-left: 7px; padding-right: 7px;">
                                    <li class="nav-item" id="menu_inicial">
                                        <a class="nav-link {{request()->routeIs('page.principal') ? 'active': ''}}" aria-current="page" href="{{ url('/') }}">INICIO</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{request()->routeIs('page.vistaNosotros') ? 'active': ''}}" href="{{ url('nosotros') }}">NOSOTROS</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{request()->routeIs('page.vistaServicios') ? 'active': ''}} 
                                                            {{request()->routeIs('page.vistaServiciosRecepcion') ? 'active': ''}}" href="{{ url('servicios') }}">SERVICIOS</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{request()->routeIs('page.vistaRutas') ? 'active': ''}}" href="{{ url('rutas-y-frecuencias') }}">RUTAS Y FRECUENCIAS</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{request()->routeIs('page.vistaContacto') ? 'active': ''}}" href="{{ url('contacto') }}">CONTACTO</a>
                                    </li>
                                    {{-- <li class="nav-item">
                                        <a href="https://www.facebook.com/tsi.transportadora" target="_blank" class="nav-link"><i class="fa-brands fa-facebook-f"></i></a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="https://www.instagram.com/tsi.transportadora/" target="_blank" class="nav-link"><i class="fa-brands fa-instagram"></i></a>
                                    </li> --}}
                                    @guest
                                        <li class="nav-item">
                                            <a href="{{ route('login') }}" class="btn btn_principal h-100 text-white" style="padding: 6px 10px 6px 20px; border-radius: 50px 0px 0 50px;">Login</a>
                                            {{-- <a href="{{ url('agendamiento') }}" class="btn btn-dark h-100 text-white" style="padding: 6px 20px 6px 10px; border-radius: 0px 50px 50px 0; margin-left: -4px;">Registrar</a> --}}
                                            <a href="{{ route('register') }}" class="btn btn-dark h-100 text-white" style="padding: 6px 20px 6px 10px; border-radius: 0px 50px 50px 0; margin-left: -5px;">Registrar</a>
                                        </li>
                                    @endguest
                                    @auth 
                                        <li class="nav-item">
                                            <div class="dropdown">
                                                <button class="btn btn-dark dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 13px; padding: 6px 20px;">
                                                    {{ auth()->user()->name }}
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li style="padding: 10px 5px 10px 0;">
                                                        <a class="dropdown-item" href="#">
                                                            Mi panel
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <form method="POST" action="{{ route('logout') }}">
                                                            @csrf
                                                            <a href="{{ route('logout') }}" class="dropdown-item"
                                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                                                {{ __('Log Out') }}
                                                            </a>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    @endauth
                                </ul>
                                {{-- <form class="d-flex" role="search">
                                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                                    <button class="btn btn-outline-success" type="submit">Search</button>
                                </form> --}}
                            </div>
                        </div>
                    </nav>
                </div>
            </div>

            <div class="col-12 menu_responsive">
                <div class="container">
                    <div class="col-12 menu_res_desk">
                        <ul>
                            <li><a href="{{ url('/') }}" class="menu_res_a {{request()->routeIs('page.principal') ? 'active': ''}}">INICIO</a></li>
                            <li><a href="{{ url('nosotros') }}" class="menu_res_a {{request()->routeIs('page.vistaNosotros') ? 'active': ''}}">NOSOTROS</a></li>
                            <li><a href="{{ url('servicios') }}" class="menu_res_a {{request()->routeIs('page.vistaServicios') ? 'active': ''}} 
                                                                                    {{request()->routeIs('page.vistaServiciosRecepcion') ? 'active': ''}}">SERVICIOS</a></li>
                            <li><a href="{{ url('rutas-y-frecuencias') }}" class="menu_res_a {{request()->routeIs('page.vistaRutas') ? 'active': ''}}">RUTAS Y FRECUENCIAS</a></li>
                            <li><a href="{{ url('contacto') }}" class="menu_res_a {{request()->routeIs('page.vistaContacto') ? 'active': ''}}">CONTACTO</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            {{-- CONTENIDO --}}
            <div class="col-12">
                <div id="carouselExample" class="carousel slide">
                    <div class="carousel-inner">
                        <div class="carousel-item active banner_nosotros" style="background-image: url('{{ asset('img/bg/bg-3.jpeg') }}'); background-size: cover; background-position: center; display: flex; align-items: end;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 bg-dark pt-lg-5 pb-lg-5 pt-3 pb-3 titulo_nosotros">
                <div class="container">
                    <div class="col-12">
                        <div class="col-12 text-center">
                            <h4 class="text-white">REGISTRO</h4>
                            <small class="m-0">
                                <span><a href="{{ url('/') }}">INICIO</a></span> 
                                <span style="padding-right: 15px; padding-left: 15px; color: #808080;">/</span> 
                                <span class="text-white">REGISTRO</span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 pt-5 pb-5" style="background-image: linear-gradient(rgba(255, 255, 255, 0.7), rgba(255, 255, 255, 0.7)), url('{{ asset('img/bg/bg-3.jpeg') }}'); 
                        background-size: contain; 
                        background-position: center; 
                        background-attachment: fixed;">
                <div class="container">
                    <div class="col-lg-12 m-auto p-lg-5 p-3 bg-white border rounded shadow-sm">
                        <form method="POST" action="{{ route('page.registro') }}" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-lg-6">
                                    {{-- Alert general de errores --}}
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <strong>Atención:</strong> Revisá los campos marcados.
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    {{-- Mensaje de éxito --}}
                                    @if (session('status'))
                                        <div class="alert alert-success">{{ session('status') }}</div>
                                    @endif
                                    {{-- Nombre Empresa --}}
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input id="empresa"
                                                    class="form-control @error('empresa') is-invalid @enderror"
                                                    type="text" name="empresa"
                                                    value="{{ old('empresa') }}" required autocomplete="organization" autofocus>
                                            <label for="empresa">Nombre de la Empresa <span class="text-danger">*</span></label>
                                            @error('empresa')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    {{-- Nombre --}}
                                    <div class="col-12 mt-3">
                                        <div class="form-floating">
                                            <input id="name"
                                                class="form-control @error('name') is-invalid @enderror"
                                                type="text" name="name"
                                                value="{{ old('name') }}" required autocomplete="name" autofocus>
                                            <label for="name">Nombre <span class="text-danger">*</span></label>
                                            @error('name')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    {{-- DOCUMENTO Y TELEFONO --}}
                                    <div class="col-12 mt-3">
                                        <div class="row g-3">
                                            {{-- documento --}}
                                            <div class="col-lg-6">
                                                <div class="form-floating">
                                                    <input id="documento"
                                                        class="form-control @error('documento') is-invalid @enderror"
                                                        type="text" name="documento"
                                                        value="{{ old('documento') }}" required autocomplete="name" autofocus>
                                                    <label for="documento">Documento <span class="text-danger">*</span></label>
                                                    @error('documento')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            {{-- Telefono --}}
                                            <div class="col-lg-6">
                                                <div class="form-floating">
                                                    <input id="telefono"
                                                        class="form-control @error('telefono') is-invalid @enderror"
                                                        type="text" name="telefono"
                                                        value="{{ old('telefono') }}" required autocomplete="username">
                                                    <label for="telefono">Número de teléfono <span class="text-danger">*</span></label>
                                                    @error('telefono')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Correo --}}
                                    <div class="col-12 mt-3">
                                        <div class="form-floating">
                                            <input id="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                type="email" name="email"
                                                value="{{ old('email') }}" required autocomplete="username">
                                            <label for="email">Correo electrónico <span class="text-danger">*</span></label>
                                            @error('email')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    {{-- CIUDAD Y BARRIO --}}
                                    <div class="col-12 mt-3">
                                        <div class="row g-3">
                                            @php
                                                $ciudad = DB::table('zona_ciudad')
                                                ->select('ciudad')
                                                ->groupBy('ciudad')
                                                ->orderby('ciudad', 'ASC')->get();
                                            @endphp
                                            <div class="col-lg-6">
                                                <div class="form-floating">
                                                    <select name="ciudad"
                                                            id="ciudad"
                                                            onchange="buscarBarrio()"
                                                            class="form-control @error('ciudad') is-invalid @enderror"
                                                            required>
                                                        <option value="" disabled selected>Seleccione ..</option>
                                                        @foreach($ciudad as $c)
                                                            <option value="{{ $c->ciudad }}" {{ old('ciudad') == $c->ciudad ? 'selected' : '' }}>
                                                                {{ $c->ciudad }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <label for="ciudad">Ciudad <span class="text-danger">*</span></label>

                                                    @error('ciudad')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-floating">
                                                    <select name="barrio"
                                                            id="barrio"
                                                            class="form-control @error('barrio') is-invalid @enderror"
                                                            required>
                                                    </select>
                                                    <label for="barrio">Barrio <span class="text-danger">*</span></label>

                                                    @error('barrio')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-lg-10 col-9">
                                                <div class="form-floating">
                                                    <input type="text"
                                                        class="form-control @error('direccion') is-invalid @enderror"
                                                        name="direccion"
                                                        id="direccion"
                                                        value="{{ old('direccion') }}"
                                                        required>
                                                    <label for="direccion">DIRECCIÓN <span class="text-danger">*</span></label>

                                                    @error('direccion')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-3">
                                                <button type="button" class="btn btn-secondary w-100" style="height: 55px; border-radius: 5px;" id="btn_direccion"><i class="fa-solid fa-magnifying-glass"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="col-12 mb-3">
                                        <div class="row g-3">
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
                                    </div>
                                    <div class="col-12 mt-lg-0 mt-3">
                                        <div class="col-12">
                                            <div id="map"></div>
                                            <style>#map { width: 100%; height: 350px; }</style>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mt-0">
                                    <div class="row g-3">
                                        {{-- REFERENCIA --}}
                                        <div class="col-lg-6">
                                            <div class="col-12 mt-3">
                                                <div class="form-floating">
                                                    <textarea type="text" class="form-control" name="referencia" id="referencia" style="height: 133px;"></textarea>
                                                    <label for="fecha">REFERENCIA</label>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Contraseña --}}
                                        <div class="col-lg-6">
                                            <div class="col-12 mt-3">
                                                <div class="form-floating position-relative">
                                                    <input id="password"
                                                        class="form-control @error('password') is-invalid @enderror"
                                                        type="password" name="password" required autocomplete="new-password">
                                                    <label for="password">Contraseña <span class="text-danger">*</span></label>
                                                    <!-- botón -->
                                                    <button type="button"
                                                            class="btn btn-sm btn-link text-dark position-absolute top-50 end-0 translate-middle-y me-2 pe-auto"
                                                            style="z-index:3"
                                                            onclick="togglePassword('password', this)"
                                                            aria-label="Mostrar/Ocultar contraseña">
                                                    <i class="fa-solid fa-lock-open" style="color: #a1a1a1;"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-12 mt-3">
                                                <div class="form-floating position-relative">
                                                    <input id="password_confirmation"
                                                        class="form-control @if($errors->has('password')) is-invalid @endif"
                                                        type="password" name="password_confirmation" required autocomplete="new-password">
                                                    <label for="password_confirmation">Confirmar contraseña <span class="text-danger">*</span></label>
                                                    <!-- botón -->
                                                    <button type="button"
                                                            class="btn btn-sm btn-link text-dark position-absolute top-50 end-0 translate-middle-y me-2 pe-auto"
                                                            style="z-index:3"
                                                            onclick="togglePassword('password_confirmation', this)"
                                                            aria-label="Mostrar/Ocultar contraseña">
                                                    <i class="fa-solid fa-lock-open" style="color: #a1a1a1;"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="col-12 mt-3 text-end">
                                        <a class="text-muted text-decoration-none" href="{{ route('login') }}" style="margin-right: 10px;">
                                            ¿Ya estás registrado?
                                        </a>
                                        <button type="submit" class="btn btn_principal px-4">Registrar</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            {{-- END CONTENIDO --}}
        </div>

        {{-- FOOTER --}}
        <div class="col-12 footer bg-dark seccion">
            <div class="container">
                <div class="col-12 pb-5">
                    <div class="row">
                        <div class="col-lg-3 mb-lg-0 mb-4">
                            <div class="col-12 mb-3">
                                <img src="{{ asset('img/logo/logo-tsi-border.svg') }}" style="width: 180px;" alt="">
                            </div>
                            <div class="col-12 mb-3">
                                <p>
                                    transportando el Progreso del Pais.
                                </p>
                                <p>
                                    Desde hace más de 17 años, TSI es un socio fiable en el ámbito de la logística y el transporte.
                                </p>
                            </div>
                            <div class="col-12">
                                <a href="https://www.facebook.com/tsi.transportadora" target="_blank" class="btn btn-light"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="https://www.instagram.com/tsi.transportadora/" target="_blank" class="btn btn-light"><i class="fa-brands fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-3 mb-lg-0 mb-4">
                            <div class="col-12">
                                <p class="text-white">
                                    INFORMACIONES
                                </p>
                            </div>
                            <div class="col-12">
                                <table class="w-100" style="color: #808080;">
                                    <tr>
                                        <td class="p-0 pt-2 pb-2" style="width: 25px;"><i class="fa-solid fa-phone"></i></td>
                                        <td class="p-0 pt-2 pb-2">(021) 557 030</td>
                                    </tr>
                                    <tr>
                                        <td class="p-0 pt-2 pb-2" style="width: 25px;"><i class="fa-solid fa-mobile-screen-button"></i></td>
                                        <td class="p-0 pt-2 pb-2"><a href="https://wa.me/+595976933610?text=Hola" target="_blank">+595 976 933 610</a></td>
                                    </tr>
                                    <tr>
                                        <td class="p-0 pt-2 pb-2" style="width: 25px;"><i class="fa-regular fa-envelope"></i></td>
                                        <td class="p-0 pt-2 pb-2"><a href="mailto:info@tsi.com.py" target="_blank">info@tsi.com.py</a></td>
                                    </tr>
                                    <tr>
                                        <td class="p-0 pt-2 pb-2" style="width: 25px;"><i class="fa-solid fa-location-dot"></i></td>
                                        <td class="p-0 pt-2 pb-2"><a href="https://maps.app.goo.gl/TaDraqiiHoJ6yCQY8" target="_blank">Aparipy 1545 casi Tavapy - ASUNCIÓN, PARAGUAY</a></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-lg-3 mb-lg-0 mb-4">
                            <div class="col-12">
                                <p class="text-white">
                                    HORARIOS LABORALES
                                </p>
                            </div>
                            <div class="col-12">
                                <!--<p>-->
                                <!--    Trabajamos los 7 días de la semana, todos los días, incluidos los feriados importantes. Contáctanos para cualquier información.-->
                                <!--</p>-->
                                <table class="w-100" style="color: #808080;">
                                    <tr>
                                        <td class="p-0 pt-1 pb-1">Lunes Viernes:</td>
                                        <td class="p-0 pt-1 pb-1">7:00 - 19:00</td>
                                    </tr>
                                    <tr>
                                        <td class="p-0 pt-1 pb-1">Sábado:</td>
                                        <td class="p-0 pt-1 pb-1">7:00 - 15:00</td>
                                    </tr>
                                    <!--<tr>-->
                                    <!--    <td class="p-0 pt-1 pb-1">Domingos y festivos:</td>-->
                                    <!--    <td class="p-0 pt-1 pb-1">7:00 - 12:00</td>-->
                                    <!--</tr>-->
                                </table>
                            </div>
                        </div>

                        <div class="col-lg-3 mb-lg-0 mb-4">
                            <div class="col-12 mb-4">
                                <p class="text-white">MAPA</p>
                            </div>
                            <div class="col-12">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7212.880612968029!2d-57.599189!3d-25.323002!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x945da857e812216b%3A0x9caa64275c44c10f!2sTransportadora%20San%20Ignacio!5e0!3m2!1ses-419!2sus!4v1712597475112!5m2!1ses-419!2sus" width="100%" height="180" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-12 border-top pt-5">
                    <p class="mb-0">TSI - Transportadora San Ignacio | © <?php echo date('Y')?>, Todos los derechos reservados</p>
                    <p class="mb-0">Desarrollado por: <a href="https://soluciones-inteligentes.net" target="_blank">Soluciones Inteligentes</a></p>
                </div>

            </div>
        </div>

        <style>
            .scrolltop {
                position: fixed; 
                bottom: 100px; 
                right: 30px;
                background: #F4811F;
                color: #fff;
                border-radius: 50px;
                width: 60px; 
                height: 60px;
                font-size: 20px;
                z-index: 1000001;
            }
            .scrolltop:hover {
                background: #b95600;
                color: #fff;
            }
            .whatsapp {
                position: fixed; 
                bottom: 30px; 
                right: 30px;
                border-radius: 50px;
                width: 60px; 
                height: 60px;
                font-size: 20px;
                z-index: 1000001;
            }
            .ws {
                z-index: 1000001;
                position: fixed; 
                bottom: 60px; 
                right: 100px;
                width: 400px;
                background: #fff;
                border-radius: 20px 20px 0px 20px;
                overflow: hidden;
                display: none;
            }
            .close_ws {
                position: absolute; 
                right: 20px; 
                top: 20px; 
                color: #fff;
            }
            @media screen and (max-width: 991px) {
                .scrolltop {
                    position: fixed;
                    bottom: 65px;
                    right: 10px;
                    background: #F4811F;
                    color: #fff;
                    border-radius: 50px;
                    width: 45px;
                    height: 45px;
                    font-size: 20px;
                    z-index: 1000001;
                    padding: 0;
                }
                .whatsapp {
                    position: fixed; 
                    bottom: 10px; 
                    right: 10px;
                    border-radius: 50px;
                    width: 45px; 
                    height: 45px;
                    padding: 0;
                    font-size: 20px;
                    z-index: 1000001;
                }
                .ws {
                    z-index: 1000001;
                    position: fixed; 
                    bottom: 0px; 
                    right: 0px;
                    width: 100%;
                    background: #fff;
                    border-radius: 0;
                    overflow: hidden;
                    display: none;
                }
                .close_ws {
                    position: absolute; 
                    right: 20px; 
                    top: 47px; 
                    color: #fff;
                    font-size: 22px;
                }
            }

        </style>

        <button class="scrolltop btn">
            <i class="fa-solid fa-chevron-up"></i>
        </button>

        <button class="whatsapp btn btn-success" onclick="whatsapp()">
            <i class="fa-brands fa-whatsapp"></i>
        </button>

        <div class="ws">
            <a href="https://wa.me/+595976933610?text=Hola" target="_blank">
                <div class="col-12 bg-success text-white p-lg-4 pt-lg-3 pb-lg-3 p-4 pt-5 pb-5">
                    <i class="fa-brands fa-whatsapp"></i> Iniciar conversación desde Whatsapp 
                </div>
            </a>

            <i class="fa-solid fa-xmark close_ws" onclick="whatsapp()"></i>

        </div>

        <script src="{{ asset('js/jquery.js') }}"></script>

        <script>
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

            function togglePassword(inputId, btn) {
                const input = document.getElementById(inputId);
                const isHidden = input.type === 'password';
                // cambiar tipo
                input.type = isHidden ? 'text' : 'password';
                // reemplazar el HTML del botón (evita problemas de classList/fa)
                btn.innerHTML = isHidden
                    ? '<i class="fa-solid fa-lock" style="color: #a1a1a1;"></i>'  // visible -> candado abierto
                    : '<i class="fa-solid fa-lock-open" style="color: #a1a1a1;"></i>';      // oculto  -> candado cerrado
                // accesibilidad
                btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            }

            document.addEventListener('DOMContentLoaded', function () {
                const ciudadSelect = document.getElementById('ciudad');
                const barrioSelect = document.getElementById('barrio');
                const oldCiudad = "{{ old('ciudad') }}";
                const oldBarrio = "{{ old('barrio') }}";

                // Si el formulario fue devuelto con errores, y hay una ciudad seleccionada,
                // volvemos a cargar los barrios automáticamente.
                if (oldCiudad) {
                    $.ajax({
                        type: "GET",
                        url: "{{ route('page.buscarCiudadAgendamientoRegistro') }}",
                        data: { ciudad: oldCiudad },
                        success: function (data) {
                            // Comienza con la opción "Seleccione .."
                            let opciones = '<option value="" disabled selected>Seleccione ..</option>';

                            if (data.localidad && data.localidad.length > 0) {
                                data.localidad.forEach(l => {
                                    const selected = oldBarrio === l.localidad ? 'selected' : '';
                                    opciones += `<option value="${l.localidad}" ${selected}>${l.localidad}</option>`;
                                });
                            }

                            // Asignamos todo el HTML de una sola vez
                            barrioSelect.innerHTML = opciones;
                        },
                        error: function (xhr) {
                            console.error('Error al cargar barrios:', xhr.status, xhr.responseText);
                            barrioSelect.innerHTML = '<option value="" disabled selected>Error al cargar barrios</option>';
                        }
                    });
                }
            });

        </script>

        <script>
            setTimeout(() => {
                $('.preloader').fadeOut();
            }, 2000);
            $(document).ready(function() {

                $('.scrolltop').hide();

                $(window).scroll(function() {
                    if ($(this).scrollTop() > 100) {
                        $('.scrolltop').fadeIn('1000');
                    } else {
                        $('.scrolltop').fadeOut('1000');
                    }
                });

                $('.scrolltop').click(function() {
                    $('body, html').animate({
                        scrollTop: 0
                    }, 500);
                });

            });


            $(document).ready(function() {

                $('.scrolltop').hide();

                $(window).scroll(function() {
                    if ($(this).scrollTop() > 300) {
                        $('.menu_responsive').fadeIn('1000');
                    } else {
                        $('.menu_responsive').fadeOut('1000');
                    }
                });

                $('.scrolltop').click(function() {
                    $('body, html').animate({
                        scrollTop: 0
                    }, 500);
                });

            });


            function whatsapp() {
                $('.ws').slideToggle();
            }
        </script>

    </body>
</html>
