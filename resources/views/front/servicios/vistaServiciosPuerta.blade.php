@extends('front.layouts.page')
@section('content')

<style>
    .banner_rutas {
        height: 150px;
    }
    @media screen and (max-width: 991px) {
        .banner_rutas {
            height: 65px;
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
                <p class="m-0"><span><a href="{{ url('/') }}">INICIO</a></span> | <a href="{{ url('servicios') }}"><span>SERVICIOS</span></a> | <span class="text-white">ENTREGAS EN PUERTA</span></p>
            </div>
        </div>
    </div>
</div>

<div class="col-12 pt-lg-5 pt-3 pb-5">
    <div class="container">
        <div class="col-12">
            <div class="row">
                <div class="col-lg-6 mb-lg-0 mb-5">
                    <div class="col-12">
                        <img src="{{ asset('img/bg/puerta.jpeg') }}" class="w-100" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="col-12 mb-3">
                        <h4>ENTREGAS EN PUERTA</h4>
                    </div>
                    <div class="col-12 mb-4">
                        <p>
                            La modernidad exige soluciones que se adapten a un estilo de vida dinámico. Por eso, ofrecemos un servicio de entrega en puerta que lleva la conveniencia directamente al hogar o 
                            lugar de trabajo del destinatario. Nuestros conductores expertos se encargan de entregar las encomiendas y cargas de manera segura y eficiente, garantizando la satisfacción del cliente en cada entrega.<br>
                            En Transportadora San Ignacio., nos enorgullece ofrecer una amplia gama de servicios diseñados para satisfacer las necesidades de envío y recepción de nuestros clientes. Con un enfoque en la calidad, 
                            la confiabilidad y la atención al cliente, nos esforzamos por superar las expectativas en cada paso del camino.
                        </p>
                    </div>
                    <div class="col-12 mb-4">
                        <a class="btn btn-success" href="https://wa.me/+595982496006?text=Hola,%20desde%20la%20página%20de%20RECEPCIÓN%20Y%20ENVÍO%20de%20ENCOMIENDAS" target="_blank"><i class="fa-brands fa-whatsapp"></i> Contactar con un asesor</a>
                    </div>
                    <div class="col-12 mb-3">
                        <a href="{{ url('rutas-y-frecuencias') }}"><i class="fa-solid fa-chevron-right" style="font-size: 11px; margin-right: 10px;"></i> Ver rutas y frecuencias</a>
                    </div>
                    <div class="col-12 mb-3">
                        <a href=""><i class="fa-solid fa-chevron-right" style="font-size: 11px; margin-right: 10px;"></i> Restrinciones de transporte</a>
                    </div>
                    <div class="col-12">
                        <a href=""><i class="fa-solid fa-chevron-right" style="font-size: 11px; margin-right: 10px;"></i> Especial atención para el envío</a>
                    </div>
                </div>
            </div> 
        </div>
    </div>
</div>

@endsection