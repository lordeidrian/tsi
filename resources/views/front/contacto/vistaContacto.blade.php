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
                <h4 class="text-white">CONTACTO</h4>
                <p class="m-0"><span><a href="{{ url('/') }}">INICIO</a></span> | <span class="text-white">CONTACTO</span></p>
            </div>
        </div>
    </div>
</div>

<div class="col-12 pt-lg-5 pt-3 pb-5">
    <div class="container">
        <div class="col-12">
            <div class="row">
                <div class="col-lg-12 mb-5">
                    <div class="col-12">
                        <h4>MATRIZ</h4>
                    </div>
                    <div class="col-12 mb-3">
                        <table class="w-100">
                            <tr>
                                <td style="width: 50px;"><i class="fa-solid fa-location-dot"></i></td>
                                <td>Aparipy 1545 casi Tavapy</td>
                            </tr>
                            <tr>
                                <td style="width: 50px;"><i class="fa-solid fa-phone"></i></td>
                                <td>021 557 030</td>
                            </tr>
                            <tr>
                                <td style="width: 50px;"><i class="fa-solid fa-mobile-screen-button"></i> <i class="fa-brands fa-whatsapp"></i></td>
                                <td> 0976 933 610</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-12">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7212.880612968029!2d-57.599189!3d-25.323002!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x945da857e812216b%3A0x9caa64275c44c10f!2sTransportadora%20San%20Ignacio!5e0!3m2!1ses-419!2sus!4v1712955896247!5m2!1ses-419!2sus" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>

                <!--<div class="col-lg-12">-->
                <!--    <div class="col-12 mb-4">-->
                <!--        <h4>AGENCIAS</h4>-->
                <!--    </div>-->
                <!--    <div class="col-12">-->
                <!--        <div class="row">-->
                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>Suc. San Lorenzo</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i> Calle 24 de julio</p>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-phone"></i> Tel. (0974) 576 247</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0976) 301 794</p>-->
                <!--            </div>-->
    
                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>Ciudad del Este</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i> Monseñor Rodríguez Km 5,5 – B°. San Isidro</p>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-phone"></i> Tel. (061) 570 616</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0982) 493 001</p>-->
                <!--            </div>-->
    
                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>Encarnación</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i> Ucrania Esq. Rio Paraguay</p>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-phone"></i> Tel. (071) 207 052</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel.(0982) 496 003</p>-->
                <!--            </div>-->
                            
                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>Salto del Guairá</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i> 30 de julio c/Bruño Otte</p>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-phone"></i> Tel. (0982) 496 005</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0982) 496 005</p>-->
                <!--            </div>-->
    
                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>María Auxiliadora</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i> Zona Urbana</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0983) 307 144</p>-->
                <!--            </div>-->
    
                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>Caaguazú</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i> Silvio Pettirossi c/J.M. Frutos</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0976) 301 781</p>-->
                <!--            </div>-->

                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>Coronel Oviedo</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i> Tajy c/ Ruta Mcal. Estigarribia</p>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-phone"></i> Tel. (0521) 203 132</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0982) 493 002</p>-->
                <!--            </div>-->

                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>Villarrica</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i> Olimpo c/ Estero Bellaco Bº Ybaroty</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0976) 301 790</p>-->
                <!--            </div>-->

                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>Caazapá</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i> Olimpo c/ Estero Bellaco Bº Ybaroty</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0982) 980 791</p>-->
                <!--            </div>-->

                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>San Juan Nepomuceno</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i> Cerró León e/Estrella y San Juan</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0981) 933 357</p>-->
                <!--            </div>-->

                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>San José De Los Arroyos</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i>Ruta 2 km 104 Estación de Servicio Puma</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0974) 576 248 </p>-->
                <!--            </div>-->

                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>Caacupé</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i>Asunción c/Gral Roa Bº Centro</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0975) 107 740</p>-->
                <!--            </div>-->

                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>San Ignacio</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i>Estudiante y Mboehara c/ Ruta 1</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0972) 692 699</p>-->
                <!--            </div>-->

                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>San Juan Misiones</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i>Prof. Rigoberto González c/Mons. Bogarin Argaña</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0972) 412 456</p>-->
                <!--            </div>-->

                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>Carapeguá</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i>Ruta 1 - Km. 82</p>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-phone"></i> Tel. (0532) 212 209</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0972) 153 857</p>-->
                <!--            </div>-->

                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>Santa Rosa Misiones</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i>12 de Octubre e/José Rosario Acosta Bº Cristo Rey</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0992) 830 719</p>-->
                <!--            </div>-->

                <!--            <div class="col-lg-4 mb-4">-->
                <!--                <h5>Quiindy</h5>-->
                <!--                <p class="mb-0"><i class="fa-solid fa-location-dot"></i>Mcal. Estigarribia 583 c/Juan E Fretes</p>-->
                <!--                <p class="m-0"><i class="fa-solid fa-mobile-screen-button"></i> Cel. (0981) 618 149</p>-->
                <!--            </div>-->

                <!--        </div>-->
                        
                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>
    </div> 
</div>

@endsection