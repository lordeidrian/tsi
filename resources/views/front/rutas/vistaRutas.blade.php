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
                <div class="col-md" style="display: none;">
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
                <div class="col-md" style="display: none;">
                    <div class="form-floating">
                        <select class="form-select" id="ciudad">
                            <option selected disabled>Seleccione ..</option>
                            <option value="aregua">Areguá</option>
                            <option value="asuncion">Asunción</option>
                            <option value="ayolas">Ayolas</option>
                            <option value="caacupe">Caacupé</option>
                            <option value="caaguazu">Caaguazú</option>
                            <option value="caapucu">Caapucú</option>
                            <option value="caazapa">Caazapá</option>
                            <option value="caraguatay">Caraguatay</option>
                            <option value="carapegua">Carapeguá</option>
                            <option value="cde">CDE</option>
                            <option value="colonia yguazu">Colonia Yguazú</option>
                            <option value="concepcion">Concepción</option>
                            <option value="coronel bogado">Coronel Bogado</option>
                            <option value="coronel oviedo">Coronel Oviedo</option>
                            <option value="dr j e estigarribia ex campo 9">Dr. J.E. Estigarribia Ex Campo 9</option>
                            <option value="encarnacion">Encarnación</option>
                            <option value="eusebio ayala">Eusebio Ayala</option>
                            <option value="guarambare">Guarambaré</option>
                            <option value="hernandarias">Hernandarias</option>
                            <option value="hohenau">Hohenau</option>
                            <option value="ita">Itá</option>
                            <option value="itacurubi de la cordillera">Itacurubí De La Cordillera</option>
                            <option value="itagua">Itaugua</option>
                            <option value="katuate">Katuete</option>
                            <option value="liberacion">Liberación</option>
                            <option value="mallorquin">Mallorquín</option>
                            <option value="tomas romero pereira">Tomas Romero Pereira</option>
                            <option value="minga guazu">Minga Guazú</option>
                            <option value="natalio">Natalio</option>
                            <option value="nueva esperanza">Nueva Esperanza</option>
                            <option value="nueva italia">Nueva Italia</option>
                            <option value="oleary">O’leary</option>
                            <option value="paraguari">Paraguarí</option>
                            <option value="pilar">Pilar</option>
                            <option value="piribebuy">Piribebuy</option>
                            <option value="presudente franco">Presidente Franco</option>
                            <option value="quiindy">Quiindy</option>
                            <option value="roque gonzalez">Roque González</option>
                            <option value="saltos del guaira">Saltos Del Guaira</option>
                            <option value="san alberto">San Alberto</option>
                            <option value="san cosme y damian">San Cosme Y Damián</option>
                            <option value="san estanislao">San Estanislao</option>
                            <option value="san ignacio misiones">San Ignacio Misiones</option>
                            <option value="san jose de los arroyos">San José De Los Arroyos</option>
                            <option value="san juan bautista">San Juan Bautista</option>
                            <option value="san juan nepomuceno">San Juan Nepomuceno</option>
                            <option value="san miguel misiones">San Miguel Misiones</option>
                            <option value="san pedro del parana">San Pedro Del Paraná</option>
                            <option value="santa rita">Santa Rita</option>
                            <option value="santa rosa del aguaray">Santa Rosa Del Aguaray</option>
                            <option value="santa rosa misiones">Santa Rosa Misiones</option>
                            <option value="sapucai">Sapucai</option>
                            <option value="tebicuary">Tebicuary</option>
                            <option value="villa florida">Villa Florida</option>
                            <option value="villarrica">Villarrica</option>
                            <option value="villeta">Villeta</option>
                            <option value="yaguaron">Yaguarón</option>
                            <option value="ypacarai">Ypacaraí</option>
                            <option value="yutu">Yuty</option>
                        </select>
                        <label for="ciudad">CIUDAD</label>
                    </div>
                </div>
                <div class="col-md-12">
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