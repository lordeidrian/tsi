@extends('front.layouts.page')
@section('content')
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
                <h4 class="text-white">SOBRE NOSOTROS</h4>
                <p class="m-0"><span><a href="{{ url('/') }}">INICIO</a></span> | <span class="text-white">NOSOTROS</span></p>
            </div>
        </div>
    </div>
</div>

<div class="col-12 seccion">

    <div class="container">
        
        <div class="col-12">
            <div class="row">
                <div class="col-lg-6 mb-lg-0 mb-4">
                    <div class="col-12 mb-4">
                        <h4 class="mb-3">TRANSPORTADORA SAN IGNACIO</h4>
                        <h5>QUIENES SOMOS</h5>
                    </div>
                    <div class="col-12">
                        <p class="m-0">
                            Transportadora San Ignacio es una empresa de transporte de encomiendas y cargas  con una destacada trayectoria en el mercado Nacional. Fundada en "2007".<br>
                            Lo que comenzó como una empresa familiar ha evolucionado para convertirse en un actor importante en la industria de la logística. Durante estos primeros 
                            años, nos enfocamos en establecer una base sólida y en forjar relaciones confiables con nuestros clientes. Nuestro lema, "Transportando el progreso del 
                            país," dejó de ser simplemente una declaración para convertirse en nuestro compromiso diario.<br>
                            Nuestra misión es brindar soluciones integrales de transporte y logística que superen las expectativas de nuestros clientes. Contamos con diversificados 
                            vehículos, así como una red de agencias estratégicamente ubicadas para garantizar la distribución eficiente de mercaderías. 
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-6">
                                <img src="{{ asset('img/bg/bg11.jpeg') }}" class="w-100" alt="">
                            </div>
                            <div class="col-6">
                                <img src="{{ asset('img/bg/bg12.jpeg') }}" class="w-100" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="col-12 pt-4 pb-4 bg-light">

    <div class="container">
        <div class="col-12">
            <div class="row">
                
                <div class="col-lg-3">
                    <div class="col-12 mb-lg-0 mb-4" style="background-image: url('{{ asset('img/bg/tsi-1.png') }}'); background-position: center; background-size: cover; height: 300px;">
                        {{-- <img src="{{ asset('img/bg/tsi-1.png') }}" class="w-100" alt=""> --}}
                    </div>
                </div>

                <div class="col-lg-9 mb-lg-0 mb-4">
                    
                    <div class="col-12 h-100" style="display: flex; align-items: center;">
                        <div class="col-12">
                            <div class="col-12 mb-4">
                                <h4 class="mb-3">INICIOS DE LA EMPRESA (2007-2010)</h4>
                            </div>
                            <p class="m-0">
                                Transportadora San Ignacio comenzó su trayecto en el mercado nacional de servicios de encomiendas y 
                                cargas a mediados de 2006, cuando fue fundada como una empresa unipersonal por el Sr. Jorge Félix 
                                González Vera, quien actualmente ejerce como Director General de la Compañía. Posteriormente, 
                                se sumaron a este desafío sus hermanos, Gustavo Daniel González Vera y Fernando Luis González, 
                                formalizando así la empresa como una sociedad el 14 de mayo del 2008, con la incorporación de 
                                la hermana menor, la Sra. Diana María González.
                            </p>
                        </div>
                        
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<div class="col-12 pt-4 pb-4">

    <div class="container">
        <div class="col-12">
            <div class="row">
                
                <div class="col-lg-3">
                    <div class="col-12 mb-lg-0 mb-4" style="background-image: url('{{ asset('img/bg/tsi-2.png') }}'); background-position: center; background-size: cover; height: 300px;">
                        {{-- <img src="{{ asset('img/bg/tsi-2.png') }}" class="w-100" alt=""> --}}
                    </div>
                </div>

                <div class="col-lg-9 mb-lg-0 mb-4">
                    
                    <div class="col-12 h-100" style="display: flex; align-items: center;">
                        <div class="col-12">
                            <div class="col-12 mb-4">
                                <h4 class="mb-3">EXPANCIÓN GEOGRÁFICA (2011-2020)</h4>
                            </div>
                            <p class="m-0">
                                Durante el periodo 2011 a 2020, dimos pasos audaces hacia la expansión geográfica. 
                                Abrimos más  de 11 sucursales y establecimos más de 30 agencias en regiones y zonas 
                                estratégicas del Paraguay incluyendo Itapúa, Alto Paraná, Paraguarí, Cordillera, 
                                Misiones y el Gran Asunción. Esta expansión nos permitió estar más cerca de nuestros 
                                clientes y ofrecer un servicio más eficiente. Nuestra red de sucursales y agencias 
                                se convirtió en la columna vertebral de nuestra organización, brindando a nuestros 
                                clientes la comodidad de horarios de atención amplios para retirar o depositar sus encomiendas.
                            </p>
                        </div>
                        
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<div class="col-12 pt-4 pb-4 bg-light">

    <div class="container">
        <div class="col-12">
            <div class="row">
                
                <div class="col-lg-3">
                    <div class="col-12 mb-lg-0 mb-4" style="background-image: url('{{ asset('img/bg/tsi-3.png') }}'); background-position: center; background-size: cover; height: 300px;">
                        {{-- <img src="{{ asset('img/bg/tsi-3.png') }}" class="w-100" alt=""> --}}
                    </div>
                </div>

                <div class="col-lg-9 mb-lg-0 mb-4">
                    
                    <div class="col-12 h-100" style="display: flex; align-items: center;">
                        <div class="col-12">
                            <div class="col-12 mb-4">
                                <h4 class="mb-3">AFRONTANDO DESAFÍOS DURANTE LA PANDEMIA Y CRECIMIENTO SOSTENIDO (2021-ACTUALIDAD)</h4>
                            </div>
                            <p class="m-0">
                                Durante los últimos años, la industria de la logística enfrentó desafíos sin precedentes, 
                                incluyendo la pandemia. Este período fue un verdadero punto de inflexión para nuestra empresa. 
                                En los primeros meses, la magnitud de la demanda nos tomó por sorpresa y nos desequilibró temporalmente. 
                                El mundo se vio sumido en la incertidumbre, y la necesidad de servicios de transporte 
                                confiables aumentó de manera exponencial. <br>

                                En medio de estos desafíos, reforzamos aún más nuestra atención al cliente. Establecimos canales 
                                de comunicación más eficientes y procesos mejorados de seguimiento y resolución de problemas.<br>

                                En resumen, este período de desafíos también fue un período de crecimiento significativo para nuestra 
                                empresa. A pesar de los obstáculos iniciales, nos reorganizamos, invertimos en infraestructura y 
                                recursos humanos, y fortalecimos nuestras operaciones. Estos esfuerzos no solo nos permitieron sobrellevar 
                                la demanda sin precedentes durante la pandemia, sino que también sentaron las bases para un crecimiento 
                                sostenido en el futuro. 
                            </p>
                        </div>
                        
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<div class="col-12 pt-4 pb-4">

    <div class="container">
        <div class="col-12">
            <div class="row">
                
                <div class="col-lg-3">
                    <div class="col-12 mb-lg-0 mb-4">
                        <img src="{{ asset('img/bg/bg14.jpg') }}" class="w-100" alt="">
                    </div>
                </div>

                <div class="col-lg-9 mb-lg-0 mb-4">
                    
                    <div class="col-12 h-100" style="display: flex; align-items: center;">
                        <div class="col-12">
                            <div class="col-12 mb-4">
                                <h4 class="mb-3">ENFOQUE EN LA MEJORA CONTÍNUA Y MODERNIZACIÓN (ACTUALIDAD)</h4>
                            </div>
                            <p class="m-0">
                                En la actualidad, estamos intensificado nuestros esfuerzos en la mejora continua, la modernización y 
                                la innovación. Estamos comprometidos con proporcionar a nuestros clientes la mejor experiencia posible, 
                                y una de las iniciativas clave que estamos implementando es la incorporación de sistemas de seguimiento 
                                de envíos en tiempo real.
                            </p>
                        </div>
                        
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<div class="col-12" style="padding: 120px 0; background-image: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.9)), url('{{ asset('img/bg/bg8.jpeg') }}'); background-position: center; background-size: cover;">

</div>

<div class="col-12" style="margin-top: -120px; padding-bottom: 70px;">
    <div class="container">
        <div class="col-12">
            <div class="row">
                
                <div class="col-lg-4 mb-3">
                    <div class="col-12 mb-3">
                        <div class="col-12" style="background-image: url('{{ asset('img/bg/mision.png') }}'); background-position: center; background-size: cover; height: 300px;">

                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <h4>MISIÓN</h4>
                        <p>
                            Brindar un servicio de transporte de encomiendas y cargas con amplia cobertura a nivel nacional, cumpliendo los estandáres de compromiso, seguridad y calidad para la satisfacción de nuestros clientes.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="col-12 mb-3">
                        <div class="col-12" style="background-image: url('{{ asset('img/bg/vision.jpeg') }}'); background-position: center; background-size: cover; height: 300px;">

                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <h4>VISIÓN</h4>
                        <p>
                            Convertimos en líderes en el mercado nacional de transporte de encomiendas y cargas, reconocidos por nuestro compromiso, calidad, innovación, servicio y atención al cliente.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="col-12 mb-3">
                        <div class="col-12" style="background-image: url('{{ asset('img/bg/valores.jpeg') }}'); background-position: center; background-size: cover; height: 300px;">

                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <h4>VALORES</h4>
                        <div class="col-12">
                            <div class="row">
                                <div class="col-6" style="text-align: left;">
                                    <ul>
                                        <li>Compromiso</li>
                                        <li>Puntualidad</li>
                                        <li>Respeto</li>
                                        <li>Honestidad</li>
                                    </ul>
                                </div>
                                <div class="col-6" style="text-align: left;">
                                    <ul>
                                        <li>Espiritu de servicio</li>
                                        <li>Empatía</li>
                                        <li>Disciplina</li>
                                        <li>Eficiencia</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-3">
                    <div class="col-12 mb-3">
                        <div class="col-12" style="background-image: url('{{ asset('img/bg/metas.jpeg') }}'); background-position: center; background-size: cover; height: 300px;">

                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <h4>METAS</h4>
                        <div class="col-12" style="text-align: left;">
                            <ul>
                                <li>Entregar las mercaderías y encomiendas en tiempo y en forma.</li>
                                <li>Brindar una atención diferenciada al cliente.</li>
                                <li>Reducir errores y aumentar la rapidez de las soluciones.</li>
                                <li>Aumentar la productividad.</li>
                                <li>Fomentar un buen ambiente de trabajo</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-3">
                    <div class="col-12 mb-3">
                        <div class="col-12" style="background-image: url('{{ asset('img/bg/objetivos.jpeg') }}'); background-position: center; background-size: cover; height: 300px;">

                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <h4>OBJETIVOS </h4>
                        <div class="col-12" style="text-align: left;">
                            <ul>
                                <li>Brindar un servicio de transporte seguro y confiable, garantizando la integridad de las encomiendas y cargas.</li>
                                <li>Ofrecer tiempos de entrega precisos y cumplir con los plazos acordados con los clientes.</li>
                                <li>Mantener una flota de vehículos moderna y bien mantenida, asegurando que esté siempre en condiciones óptimas para el transporte.</li>
                                <li>Implementar tecnologías y procesos innovadores que mejoren la eficiencia y la calidad del servicio.</li>
                                <li>Fortalecer nuestra presencia a nivel nacional, expandiendo nuestra cobertura y mejorando nuestra red de distribución.</li>
                                <li>Fomentar el desarrollo profesional y personal de nuestros colaboradores, asegurando un ambiente de trabajo seguro, saludable y equitativo.</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>



@endsection