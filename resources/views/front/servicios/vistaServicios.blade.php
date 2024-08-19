@extends('front.layouts.page')
@section('content')

<style>
    .banner_rutas {
        height: 150px;
    }
    @media screen and (max-width: 991px) {
        .banner_rutas {
            height: 90px;
        }
        .banner_rutas {
            text-align: center;
        }
    }
</style>

<div class="col-12">
    <div id="carouselExample" class="carousel slide">
        <div class="carousel-inner">
            <div class="carousel-item active banner_rutas" style="background-image: url('{{ asset('img/bg/bg-3.jpeg') }}'); background-size: cover; background-position: center; display: flex; align-items: end;">

            </div>
        </div>
    </div>
</div>

<div class="col-12 bg-dark pt-lg-5 pb-lg-5 pt-3 pb-3 titulo_nosotros">
    <div class="container">
        <div class="col-12">
            <div class="col-12">
                <h4 class="text-white">SERVICIOS</h4>
                <p class="m-0"><span><a href="{{ url('/') }}">INICIO</a></span> | <span class="text-white">SERVICIOS</span></p>
            </div>
        </div>
    </div>
</div>

<div class="col-12 pt-lg-5 pt-3 pb-5">
    <div class="container">
        <div class="col-12">
            <div class="row">
                <div class="col-lg-4 mb-5">
                    <a href="{{ url('servicios/recepcion-y-envio-de-encomiendas') }}">
                        <div class="col-12" style="background-image: url('{{ asset('img/bg/recepcion.avif') }}'); background-position: center; background-size: cover; height: 250px;">

                        </div>
                    </a>
                    
                    <div class="col-12 p-2 pt-4 pb-0 mb-0">
                        <h5 class="mb-2">RECEPCIÓN Y ENVIO DE ENCOMIENDAS</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            Encomiendas y cargas de clientes particulares y de Empresas en sus agencias y sucursales ubicadas en todo el país. Esto incluye la recepción de paquetes, documentos y mercaderías.
                        </p>
                        <a href="{{ url('servicios/recepcion-y-envio-de-encomiendas') }}">LEER MAS ..</a>
                    </div>
                </div>

                <div class="col-lg-4 mb-5">
                    <a href="{{ url('servicios/recoleccion-de-encomiendas') }}">
                        <div class="col-12" style="background-image: url('{{ asset('img/bg/recoleccion.jpeg') }}'); background-position: center; background-size: cover; height: 250px;">

                        </div>
                    </a>
                    <div class="col-12 p-2 pt-4 pb-0 mb-0">
                        <h5 class="mb-2">RECOLECCIÓN DE ENCOMIENTAS</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            La empresa ofrece un servicio de recolección de encomiendas directamente desde las instalaciones de empresas y o domicilio, brindando comodidad a sus clientes corporativos y particulares.
                        </p>
                        <a href="{{ url('servicios/recoleccion-de-encomiendas') }}">LEER MAS ..</a>
                    </div>
                </div>

                <div class="col-lg-4 mb-5">
                    <a href="{{ url('servicios/entregas-en-agencias') }}">
                        <div class="col-12" style="background-image: url('{{ asset('img/bg/agencia.png') }}'); background-position: center; background-size: cover; height: 250px;">

                        </div>
                    </a>
                
                    <div class="col-12 p-2 pt-4 pb-0 mb-0">
                        <h5 class="mb-2">ENTREGAS EN AGENCIAS</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            Los clientes pueden optar por retirar sus encomiendas en las agencias y sucursales de Compañía San Ignacio S.A. Estas ubicaciones ofrecen horarios de atención convenientes.
                        </p>
                        <a href="{{ url('servicios/entregas-en-agencias') }}">LEER MAS ..</a>
                    </div>
                </div>

                <div class="col-lg-4 mb-5">
                    <a href="{{ url('servicios/entregas-en-puerta') }}">
                        <div class="col-12" style="background-image: url('{{ asset('img/bg/puerta.jpeg') }}'); background-position: center; background-size: cover; height: 250px;">

                        </div>
                    </a>
                    <div class="col-12 p-2 pt-4 pb-0 mb-0">
                        <h5 class="mb-2">ENTREGA EN PUERTA</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            La empresa realiza entregas de encomiendas y cargas directamente en la puerta de los destinatarios. Esto brinda flexibilidad y comodidad a los clientes que no pueden recoger sus envíos en una agencia.
                        </p>
                        <a href="{{ url('servicios/entregas-en-puerta') }}">LEER MAS ..</a>
                    </div>
                </div>

                <div class="col-lg-4 mb-5">
                    <a href="{{ url('servicios/atencion-al-cliente') }}">
                        <div class="col-12" style="background-image: url('{{ asset('img/bg/atencion.png') }}'); background-position: center; background-size: cover; height: 250px;">

                        </div>
                    </a>
                    <div class="col-12 p-2 pt-4 pb-0 mb-0">
                        <h5 class="mb-2">ATENCIÓN AL CLIENTE</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            La empresa tiene un fuerte compromiso con la atención al cliente y brinda canales de comunicación efectivos para resolver consultas y problemas de manera oportuna.
                        </p>
                        <a href="{{ url('servicios/atencion-al-cliente') }}">LEER MAS ..</a>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-5">
                    <a href="{{ url('servicios/innovacion-y-tecnologia') }}">
                        <div class="col-12" style="background-image: url('{{ asset('img/bg/tecno.png') }}'); background-position: center; background-size: cover; height: 250px;">

                        </div>
                    </a>
                    <div class="col-12 p-2 pt-4 pb-0 mb-0">
                        <h5 class="mb-2">INNOVACIÓN Y TECNOLOGÍA</h5>
                    </div>
                    <div class="col-12 p-2 pt-0">
                        <p class="">
                            Compañía San Ignacio S.A. está invirtiendo  en tecnología de vanguardia, incluyendo sistemas de seguimiento de  gestión de pedidos, para mejorar la eficiencia y la calidad de sus servicios.
                        </p>
                        <a href="{{ url('servicios/innovacion-y-tecnologia') }}">LEER MAS ..</a>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</div>

@endsection