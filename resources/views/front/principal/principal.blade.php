@extends('front.layouts.page')
@section('content')

<style>
    @media screen and (max-width: 991px) {
        .banner_texto {
            background: rgba(255,255,255,0.7);
            padding: 30px 15px;
            border-radius: 15px;
            margin-top: 70px;
        }
    }
</style>

<div class="col-12">
    <div id="carouselExample" class="carousel slide">
        <div class="carousel-inner">
            <div class="carousel-item active banner_principal" style="background-image: url('{{ asset('img/bg/bg5.jpeg') }}'); background-size: cover; background-position: center; height: 700px; display: flex; align-items: center;">
                <div class="col-12">
                    <div class="container">
                        <div class="col-lg-4 banner_texto">
                            <div class="row">
                                <div class="col-12">
                                    <h1 class="text-daek">TRANSPORTADORA</h1>
                                    <h1 class="titulo_banner">SAN IGNACIO</h1>
                                    <p class="text-dark">
                                        Contamos con servicios de envíos y entrega en toda la región este, 
                                        noreste y sur este hasta CDE y ENC y con atención personalizada para 
                                        responder a clientes en más de 56 destinos en la región oriental y 
                                        re embarques a todo el territorio nacional.
                                    </p>
                                    <a href="{{ url('nosotros') }}" class="btn btn_principal">
                                        CONÓZCANOS
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="carousel-item">
                <img src="{{ asset('img/bg/bg1.jpeg') }}" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('img/bg/bg1.jpeg') }}" class="d-block w-100" alt="...">
            </div> --}}
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<div class="col-12 pt-5 pb-5 bg-dark">
    <div class="container">
        <div class="col-12 text-center">
            <h5 style="color: #F4811F;">REALICE SU AGENDAMIENTO</h5>
            <p class="text-white">Ahora puedes agendar una cita directamente desde nuestra web sin necesidad de moverte.<br>Solo sigue unos simples pasos en nuestro formulario, y nosotros nos encargaremos del resto.</p>
            <a href="{{ url('agendamiento') }}" class="btn btn_principal">Agendar</a>
        </div>
    </div>
</div>


<div class="col-12 seccion" style="background-image: url('{{ asset('img/bg/bg-3.jpeg') }}'); background-position: center; background-size: contain;">

    <div class="container">
        <div class="col-12">
            <div class="row">
                <div class="col-lg-4">
                    <div class="col-12" style="background-image: url('{{ asset('img/bg/cargas.jpeg') }}'); background-position: center; background-size: cover; height: 300px;">

                    </div>
                    <div class="col-12 p-2 pt-4 pb-0 border-bottom mb-0">
                        <h5 class="mb-0">SU CARGA NUESTRA PREOCUPACIÓN</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            Ofrecemos una amplia gama de servicios de transporte, desde carga de proyectos hasta transporte internacional y distribución y entrega minorista nacional.
                        </p>
                        {{-- <a href="">LEER MAS ..</a> --}}
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="col-12" style="background-image: url('{{ asset('img/bg/entrega.jpeg') }}'); background-position: center; background-size: cover; height: 300px;">

                    </div>
                    <div class="col-12 p-2 pt-4 pb-0 border-bottom mb-0">
                        <h5 class="mb-0">ENTREGA 100% SEGURA</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            Nuestras capacidades nos dan la libertad de ejecutar proyectos de varios tamaños. Desde pequeños proyectos personales hasta megaconstrucción a gran escala.
                        </p>
                        {{-- <a href="">LEER MAS ..</a> --}}
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="col-12" style="background-image: url('{{ asset('img/flota/flota4.jpg') }}'); background-position: center; background-size: cover; height: 300px;">

                    </div>
                    <div class="col-12 p-2 pt-4 pb-0 border-bottom mb-0">
                        <h5 class="mb-0">FLOTA DE VEHÍCULOS MODERNA</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            Nuestros vehículos equipados modernamente operan en países de todo el mundo bajo nuestra propia bandera o la librea de nuestros clientes. Nuestra flota cuenta con más de 30 vehículos.
                        </p>
                        {{-- <a href="">LEER MAS ..</a> --}}
                    </div>
                </div>
                
            </div>
        </div>
    </div>

</div>

<div class="col-12 seccion">
    <div class="container">
        <div class="col-12 mb-5">
            <h3>OPERAMOS EN EL MERCADO NACIONAL DESDE EL 2007</h3>
        </div>
        <div class="col-12">
            <div class="row">
                <div class="col-lg-6">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-lg-6 mb-4">
                                <table class="table mb-0">
                                    <tr>
                                        <td style="width: 50px; border-bottom: none;">
                                            <img src="{{ asset('img/iconos/icono1.png') }}" class="w-100" alt="">
                                        </td>
                                        <td style="border-bottom: none; padding-top: 10px;">
                                            <h4 class="m-0">Precios Competitivos</h4>
                                        </td>
                                    </tr>
                                </table>
                                <div class="col-12 p-2">
                                    <p>
                                        Precios competitivos para el mercado nacional. Los sistemas de pago con que contamos son de: Contado, Cobro a Destino y a Créditos con plazos de 15 y 30 días para clientes corporativos.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-4">
                                <table class="table mb-0">
                                    <tr>
                                        <td style="width: 50px; border-bottom: none;">
                                            <img src="{{ asset('img/iconos/icono2.png') }}" class="w-100" alt="">
                                        </td>
                                        <td style="border-bottom: none; padding-top: 10px;">
                                            <h4 class="m-0">Versatilidad</h4>
                                        </td>
                                    </tr>
                                </table>
                                <div class="col-12 p-2">
                                    <p>
                                        Contamos con servicios de envíos y entrega en toda la región este, noreste y sur este hasta CDE y ENC y con atención personalizada para responder a clientes en más de 56 destinos en la región oriental y re embarques a todo el territorio nacional.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-4">
                                <table class="table mb-0">
                                    <tr>
                                        <td style="width: 50px; border-bottom: none;">
                                            <img src="{{ asset('img/iconos/icono3.png') }}" class="w-100" alt="">
                                        </td>
                                        <td style="border-bottom: none; padding-top: 10px;">
                                            <h4 class="m-0">Grupo de trabajo</h4>
                                        </td>
                                    </tr>
                                </table>
                                <div class="col-12 p-2">
                                    <p>
                                        Personas de gran experiencia en el rubro de movimientos y montajes.
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-4">
                                <table class="table mb-0">
                                    <tr>
                                        <td style="width: 50px; border-bottom: none;">
                                            <img src="{{ asset('img/iconos/icono4.png') }}" class="w-100" alt="">
                                        </td>
                                        <td style="border-bottom: none; padding-top: 10px;">
                                            <h4 class="m-0">Móviles</h4>
                                        </td>
                                    </tr>
                                </table>
                                <div class="col-12 p-2">
                                    <p>
                                        Contamos con diversos móviles de mediano y gran porte y depósitos apropiados.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 mb-4">
                                <div class="col-12" style="background-image: url('{{ asset('img/flota/flota1.jpg') }}'); background-position: center; background-size: cover; height: 250px;">

                                </div>
                            </div>
                            <div class="col-6 mb-4">
                                <div class="col-12" style="background-image: url('{{ asset('img/flota/flota2.jpg') }}'); background-position: center; background-size: cover; height: 250px;">

                                </div>
                            </div>
                            <div class="col-6 mb-4">
                                <div class="col-12" style="background-image: url('{{ asset('img/flota/flota3.jpg') }}'); background-position: center; background-size: cover; height: 250px;">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

<div class="col-12 seccion bg-light">

    <div class="container">
        <div class="col-12 mb-5">
            <h3>NUESTROS PRINCIPALES SERVICIOS</h3>
            <a href="{{ url('servicios') }}">Ver todos los servicios</a>
        </div>
        <div class="col-12">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="col-12" style="background-image: url('{{ asset('img/bg/recepcion.avif') }}'); background-position: center; background-size: cover; height: 250px;">

                    </div>
                    <div class="col-12 p-2 pt-4 pb-0 mb-0">
                        <h5 class="mb-2">RECEPCIÓN Y ENVIO DE ENCOMIENDAS</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            Encomiendas y cargas de clientes particulares y de Empresas en sus agencias y sucursales ubicadas en todo el país. Esto incluye la recepción de paquetes, documentos y mercaderías.
                        </p>
                        <a href="">LEER MAS ..</a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="col-12" style="background-image: url('{{ asset('img/bg/recoleccion.jpeg') }}'); background-position: center; background-size: cover; height: 250px;">

                    </div>
                    <div class="col-12 p-2 pt-4 pb-0 mb-0">
                        <h5 class="mb-2">RECOLECCIÓN DE ENCOMIENTAS</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            La empresa ofrece un servicio de recolección de encomiendas directamente desde las instalaciones de empresas y o domicilio, brindando comodidad a sus clientes corporativos y particulares.
                        </p>
                        <a href="">LEER MAS ..</a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="col-12" style="background-image: url('{{ asset('img/bg/agencia.png') }}'); background-position: center; background-size: cover; height: 250px;">

                    </div>
                    <div class="col-12 p-2 pt-4 pb-0 mb-0">
                        <h5 class="mb-2">ENTREGAS EN AGENCIAS</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            Los clientes pueden optar por retirar sus encomiendas en las agencias y sucursales de Compañía San Ignacio S.A. Estas ubicaciones ofrecen horarios de atención convenientes.
                        </p>
                        <a href="">LEER MAS ..</a>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="col-12" style="background-image: url('{{ asset('img/bg/puerta.jpeg') }}'); background-position: center; background-size: cover; height: 250px;">

                    </div>
                    <div class="col-12 p-2 pt-4 pb-0 mb-0">
                        <h5 class="mb-2">ENTREGA EN PUERTA</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            La empresa realiza entregas de encomiendas y cargas directamente en la puerta de los destinatarios. Esto brinda flexibilidad y comodidad a los clientes que no pueden recoger sus envíos en una agencia.
                        </p>
                        <a href="">LEER MAS ..</a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="col-12" style="background-image: url('{{ asset('img/bg/atencion.png') }}'); background-position: center; background-size: cover; height: 250px;">

                    </div>
                    <div class="col-12 p-2 pt-4 pb-0 mb-0">
                        <h5 class="mb-2">ATENCIÓN AL CLIENTE</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            La empresa tiene un fuerte compromiso con la atención al cliente y brinda canales de comunicación efectivos para resolver consultas y problemas de manera oportuna.
                        </p>
                        <a href="">LEER MAS ..</a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="col-12" style="background-image: url('{{ asset('img/bg/tecno.png') }}'); background-position: center; background-size: cover; height: 250px;">

                    </div>
                    <div class="col-12 p-2 pt-4 pb-0 mb-0">
                        <h5 class="mb-2">INNOVACIÓN Y TECNOLOGÍA</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            Compañía San Ignacio S.A. está invirtiendo  en tecnología de vanguardia, incluyendo sistemas de seguimiento de  gestión de pedidos, para mejorar la eficiencia y la calidad de sus servicios.
                        </p>
                        <a href="">LEER MAS ..</a>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

</div>

<div class="col-12" style="padding: 120px 0; background-image: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('{{ asset('img/bg/bg8.jpeg') }}'); background-position: center; background-size: cover;">
    <div class="col-12">
        <div class="container">
            <div class="col-12 mb-3">
                <h3>CONTAMOS CON AGENCIAS Y ENTREGA EN PUERTA EN TODO EL PAÍS</h3>
                <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).</p>
            </div>
            <div class="col-12">
                <a href="{{ url('rutas-y-frecuencias') }}" class="btn btn_principal">VER TODAS NUESTRAS AGENCIAS</a>
            </div>
        </div>
    </div>
</div>

@endsection