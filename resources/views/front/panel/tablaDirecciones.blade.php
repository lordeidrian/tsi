@foreach($direccion as $dir)
    <div class="col-12 mb-3 p-3 border rounded">
        <div class="col-12">
            <div class="row g-3">
                <div class="col-lg-2 col-4">
                    <div class="col-12">
                        <iframe
                            width="100%"
                            height="160"
                            style="border:0"
                            loading="lazy"
                            allowfullscreen
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.google.com/maps?q={{ $dir->lat }},{{ $dir->lng }}&hl=es&z=15&output=embed">
                        </iframe>
                    </div>
                </div>
                <div class="col-lg-8 col-8">
                    <div class="col-12">
                        <p class="mb-0" style="font-size: 10px;">Dirección</p>
                        <p class="mb-2" style="font-size: 12px;">{{ $dir->direccion }}</p>

                        <p class="mb-0" style="font-size: 10px;">Ciudad</p>
                        <p class="mb-2" style="font-size: 12px;">{{ $dir->ciudad }}</p>

                        <p class="mb-0" style="font-size: 10px;">Barrio</p>
                        <p class="mb-2" style="font-size: 12px;">{{ $dir->barrio }}</p>

                        <p class="mb-0" style="font-size: 10px;">Referencia</p>
                        <p class="mb-2" style="font-size: 12px;">{{ $dir->referencia }}</p>
                        
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="col-12 text-end">
                        @if($dir->principal == 1)
                            <p class="mb-0" style="font-size: 12px; font-weight: 300;">Principal</p>
                        @else  
                            <button class="btn btn_principal" onclick="actualizarDireccionPrincipal({{ $dir->id }})">Hacer por defecto</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach