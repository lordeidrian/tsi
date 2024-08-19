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