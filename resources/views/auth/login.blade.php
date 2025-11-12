<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>TSI::LOGIN</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

        <link href="{{asset('bootstrap/css/bootstrap.min.css')}}" rel="stylesheet" />
        <link rel="stylesheet" type="text/css" href="{{ asset('/fontawesome/css/all.min.css') }}">
        <link rel="stylesheet" href="{{ asset('swiper/swiper-bundle.min.css') }}" />

    </head>
    <body>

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
                        <h4 class="text-white">INICIAR SESIÓN</h4>
                        <p class="m-0"><span><a href="{{ url('/') }}">INICIO</a></span> | <span class="text-white">INICIAR SESIÓN</span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 pt-5 pb-5">
            <div class="container">
                <div class="col-lg-6 m-auto p-5 border rounded">
                    @if (session('status'))
                        <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="col-12">
                            <div class="col-12">
                                <div class="form-floating">
                                    <input id="email" class="form-control" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                                    <label for="email">Correo electrónico</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                            <div class="form-floating">
                                <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" />
                                <label for="">Contraseña</label>
                            </div>
                        </div>

                        <div class="col-12 p-3 mt-2">
                            <label for="remember_me" class="flex items-center">
                                <x-checkbox id="remember_me" name="remember" />
                                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Recúerdame') }}</span>
                            </label>
                        </div>

                        <div class="col-12 text-center mt-3">
                            <button type="submit" class="btn btn_principal">
                                {{ __('Iniciar sesión') }}
                            </button>
                            <br><br>
                            @if (Route::has('password.request'))
                                <p class="mb-0">
                                    ¿Olvidaste tu contraseña? <a href="{{ route('password.request') }}">{{ __('Click aquí') }}</a>
                                </p>
                            @endif
                            <p class="mb-0">
                                ¿No tienes una cuenta? <a href="{{ route('register') }}"> Registrame</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
    {{-- EN CONTENIDO --}}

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




