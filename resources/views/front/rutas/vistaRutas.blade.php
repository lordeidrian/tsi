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
                <h4 class="text-white">RUTAS Y FRECUENCIAS</h4>
                <p class="m-0"><span><a href="{{ url('/') }}">INICIO</a></span> | <span class="text-white">RUTAS Y FRECUENCIAS</span></p>
            </div>
        </div>
    </div>
</div>

<div class="col-12 pt-lg-5 pt-3 pb-5">
    <div class="container">
        <div class="col-12 text-center mb-3">
            <h5 class="mb-0">SELECCIONA TU LUGAR</h5>
        </div>
        <div class="col-12 p-3 bg-light border" style="border-radius: 15px;">

            <div class="row g-3">
                <div class="col-md">
                    <div class="form-floating">
                        <select class="form-select" id="forma">
                            <option selected disabled>Seleccione ..</option>
                            <option value="agencia">AGENCIA</option>
                            <option value="puerta">PUERTA</option>
                            <option value="ambos">AMBOS</option>
                        </select>
                        <label for="forma">TIPO DE ENTREGA</label>
                    </div>
                </div>
                <div class="col-md">
                    <div class="form-floating">
                        <select class="form-select" id="ciudad">
                            <option selected disabled>Seleccione ..</option>
                            <option value="PILAR">PILAR</option>
                            <option value="YPACARAI">YPACARAÍ</option>
                            <option value="ASUNCION">CASA MATRIZ ASUNCIÓN</option>
                            <option value="RUTA SANTA ROSA DEL AGUARAY">RUTA SANTA ROSA DEL AGUARAY</option>
                            <option value="RUTA PY 03">RUTA PY 03</option>
                            <option value="SANTA ROSA DEL AGUARAY">AGENCIA SANTA ROSA DEL AGUARAY</option>
                            <option value="SAN ESTANISLAO - SANTANÍ">SAN ESTANISLAO - SANTANÍ</option>
                            <option value="CARAGUATAY">CARAGUATAY</option>
                            <option value="EUSEBIO AYALA">EUSEBIO AYALA</option>
                            <option value="ITAGUA">ITAGUA</option>
                            <option value="RUTA PY 02">RUTA PY 02</option>
                            <option value="RUTA VILLARRICA-SAN JUAN NEPOMUCENO">RUTA VILLARRICA-SAN JUAN NEPOMUCENO</option>
                            <option value="VILLARRICA">VILLARRICA</option>
                            <option value="TEBICUARY">TEBICUARY</option>
                            <option value="CAACUPÉ">CAACUPÉ</option>
                            <option value="SANTA ROSA MISIONES">SANTA ROSA MISIONES</option>
                            <option value="SAN IGNACIO MISIONES">SAN IGNACIO MISIONES</option>
                            <option value="SAN JUAN BAUTISTA">SAN JUAN BAUTISTA</option>
                            <option value="SAN JUAN NEPOMUCENO">SAN JUAN NEPOMUCENO</option>
                            <option value="CARAPEGUÁ">CARAPEGUÁ</option>
                            <option value="QUIINDY">QUIINDY</option>
                            <option value="EX RUTA 10">EX RUTA 10</option>
                            <option value="SÚPER CARRETERA">SÚPER CARRETERA</option>
                            <option value="CIUDAD DEL ESTE">CIUDAD DEL ESTE</option>
                            <option value="CAAZAPÁ">CAAZAPÁ</option>
                            <option value="MARÍA AUXILIADORA">MARÍA AUXILIADORA</option>
                            <option value="CORONEL OVIEDO">CORONEL OVIEDO</option>
                            <option value="CAAGUAZÚ">CAAGUAZÚ</option>
                            <option value="DR. JUAN EULOGIO ESTIGARRIBIA EX CAMPO 9">DR. JUAN EULOGIO ESTIGARRIBIA EX CAMPO 9</option>
                            <option value="PARAGUARÍ">PARAGUARÍ</option>
                            <option value="SAPUCAI">SAPUCAI</option>
                            <option value="PARAGUARÍ">PARAGUARÍ</option>
                            <option value="SAN ROQUE GONZÁLEZ">SAN ROQUE GONZÁLEZ</option>
                            <option value="ASUNCIÓN-RUTA 1">ASUNCIÓN-RUTA 1</option>
                            <option value="ENCARNACIÓN">ENCARNACIÓN</option>
                        </select>
                        <label for="ciudad">CIUDAD</label>
                    </div>
                </div>
                <div class="col-md">
                    <div class="form-floating">
                        <input type="text" id="lugar" class="form-control">
                        <label for="lugar">LUGAR</label>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<div class="col-12 pb-5">
    <div class="container">

        <div class="col-12 mb-5 resultado">
            @foreach($agencia as $a)
                <div class="col-12 p-3 bg-light mb-3 border" style="border-radius: 15px; overflow: hidden;">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="alert alert-warning mb-0" role="alert">
                                <h5>{{ $a->nombre }}</h5>
                                <p class="mb-0">{{ $a->direccion }}</p>
                                <p class="m-0">Barrio: <span>{{ $a->barrio }}</span></p>
                                <p class="mt-3 mb-0">
                                    <b>FORMA DE ENTREGA:</b>
                                </p>
                                <span class="badge bg-warning text-dark p-3">
                                    @if($a->forma == 'ambos') 
                                        AGENCIA Y PUERTA
                                    @elseif($a->forma == 'puerta')
                                        PUERTA
                                    @elseif($a->forma == 'agencia')
                                        AGENCIA
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-4 pt-3 mb-lg-0 mb-4">
                            <table class="w-100">
                                <tr>
                                    <td>DÍAS DE ENTREGA:</td>
                                    <td>{{ $a->dia_de_entrega }}</td>
                                </tr>
                                <tr>
                                    <td>LUNES A VIERNES:</td>
                                    <td>{{ $a->lunes_viernes }}</td>
                                </tr>
                                <tr>
                                    <td>SÁBADO:</td>
                                    <td>{{ $a->sabado }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-lg-4 pt-3">
                            <a href="https://wa.me/{{ $a->telefono }}?text={{ $a->nombre }}" target="_blank" class="btn btn-success">
                                <i class="fa-solid fa-mobile-screen-button"></i> <i class="fa-brands fa-whatsapp"></i> {{ $a->telefono }}
                            </a>
                            @if($a->mapa !== null)
                                <a href="{{ $a->mapa }}" target="_blank" class="btn btn-primary">
                                    <i class="fa-solid fa-location-dot"></i> Mapa
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div> 

    </div> 
</div>


<script src="{{ asset('js/jquery.js') }}"></script>

<script>
    $('#forma').on('change', function() {
        buscar();
    });

    $('#ciudad').on('change', function() {
        buscar();
    });

    $('#lugar').on('keyup', function() {
        buscar();
    });

    function buscar() {
        var forma = $('#forma').val();
        var ciudad = $('#ciudad').val();
        var lugar = $('#lugar').val();

        $.ajax({
            type: "GET", 
            data: { forma: forma, ciudad: ciudad, lugar: lugar },
            url: "{{ route('page.buscarAgencias') }}", 
            success: function(data) {
                $('.resultado').empty().html(data);
            }
        })
    }
</script>

@endsection