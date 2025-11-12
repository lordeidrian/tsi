<style>
    .table>thead {
        vertical-align: middle;
    }
</style>
<table class="table table-hover tabla">
    <thead class="table-dark">
        <tr>
            <th style="width: 30px;">
                <div class="form-check" style="display: flex; align-items:center; justify-content: center;">
                    <input class="form-check-input" type="checkbox" value="" id="check_todos">
                </div>
            </th>
            <th style="width: 110px;">SITUACIÓN</th>
            <th style="width: 110px;">FECHA CREADA</th>
            <th style="width: 120px;">FECHA RETIRO</th>
            <th class="w-auto">NOMBRE / EMPRESA</th>
            <th class="w-auto">DESTINATARIO</th>
            <th style="width: 110px;">TELÉFONO</th>
            <th class="w-auto">DATOS</th>
            <th class="w-auto">VOL.</th>
            <th class="w-auto">DETALLE</th>
            <th style="width: 200px;">ENVIAR A ENCARGADO</th>
            <th style="width: 120px;">ACCIÓN</th>
        </tr>
    </thead>
    <tbody>
        @foreach($agendamiento as $index=>$ag)
            @php
                $fechaCreada = $ag->created_at;
                $creada = date("d/m/Y H:i:s", strtotime($fechaCreada));
        
                $originalDate = $ag->fecha;
                $newDate = date("d/m/Y", strtotime($originalDate));
            @endphp
            <tr data-id="{{ $ag->id }}" 
                data-empresa="{{ $ag->nombre }}" 
                data-destinatario="{{ $ag->remitente }}"
                data-telefono="{{ $ag->telefono }}"
                data-ciudad="{{ $ag->ciudad }}"
                data-barrio="{{ $ag->barrio }}"
                data-direccion="{{ $ag->direccion }}"
                data-referencia="{{ $ag->referencia }}"
                data-lat="{{ $ag->lat }}" 
                data-lng="{{ $ag->lng }}">
                <td class="text-center">
                    <div class="form-check h-100" style="display: flex; align-items:center; justify-content: center;">
                        <input class="form-check-input" type="checkbox" value="" id="check_asignar_{{ $index }}" style="border: 1px solid #000;">
                    </div>
                </td>
                <td>
                    @if($ag->situacion == 'pendiente') 
                        <span class="badge text-bg-danger p-3">PENDIENTE</span>
                    @else   
                        <span class="badge text-bg-success p-3">ENVIADO</span>
                    @endif
                </td>
                <td>{{ $creada }}</td>
                <td>{{ $newDate }}</td>
                <td>
                    <p class="mb-0">ID: {{ $ag->id }}</p>
                    <p class="mb-0">{{ $ag->nombre }}</p>
                </td>
                <td>{{ $ag->remitente }}</td>
                <td>{{ $ag->telefono }}</td>
                <td>
                    <p class="m-0"><b>Ciudad:</b> {{ $ag->ciudad }}</p> 
                    <p class="m-0"><b>Barrio:</b> {{ $ag->barrio }}</p>
                    <p class="m-0"><b>Dirección:</b> {{ $ag->direccion }}</p>
                    <p class="m-0"><b>Refetencia:</b> {{ $ag->referencia }}</p>
                </td>
                <td>{{ $ag->volumen }}</td>
                <td>{{ $ag->descripcion }}</td>
                <td>
                    <button type="button" onclick="enviar_cliente('{{ $ag->id }}')" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalAsignarChofer" style="font-size: 11px;">
                        Lat: {{ $ag->lat }}<br>Lng: {{ $ag->lng }}
                    </button>
                </td>
                <td>
                    <button class="btn btn-dark" onclick="buscar_agendamiento('{{ $ag->id }}')" data-bs-toggle="modal" data-bs-target="#modalEditarAgendamiento">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button class="btn btn-danger" onclick="enviar_eliminar_agendamiento('{{ $ag->id }}')" data-bs-toggle="modal" data-bs-target="#modalEliminarAgendamiento">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </td>
                
            </tr>
        @endforeach
    </tbody>
</table>

<div class="col-12 paginate" style="text-align: right;">
    {{ $agendamiento->links() }}
</div>


<div class="col-12" id="tabla_impresion">
    <style>
        @media print {
            * { color: black; background: white; }
            table { font-size: 80%; }
        }
    </style>
    <table class="table table-hover tabla table-bordered" style="width: 100%;">
        <thead>
            <tr>
                <th style="padding: 5px; border: 1px solid #a1a1a1; font-size: 10px; text-align: center;">
                    <img src="{{ asset('img/logo/logo-tsi.png') }}" style="width: 70px;" alt="">
                </th>
                <th colspan="4" style="padding: 5px; font-size: 13px; text-align: center; border: 1px solid #a1a1a1;">HOJA DE RUTA</th>
                {{-- <th style="padding: 5px; font-size: 15px; text-align: left; border: 1px solid #a1a1a1;"><p>PERSONAL ASIGNADO:</p> <p id="nombre_personal" style="font-size: 20px;"></p></th>
                <th style="padding: 5px; font-size: 15px; text-align: left; border: 1px solid #a1a1a1;"><p>ZONA:</p> <p>{{ $zona }}</p></th>
                <th style="padding: 5px; font-size: 15px; text-align: left; border: 1px solid #a1a1a1;"><p>FECHA:</p> <p>21/08/2024</p></th> --}}
                <th colspan="5" style="padding: 5px; font-size: 15px; text-align: left; border: 1px solid #a1a1a1;">
                    <p style="margin: 0; font-size: 15px;" id="nombre_personal"></p>
                    <p style="margin: 0; font-size: 12px;">ZONA: {{ $zona }}</p>
                    <p style="margin: 0; font-size: 12px;">
                        FECHA: 
                        @php
                            $fechaCreada = $fecha;
                            $creada = date("d/m/Y", strtotime($fechaCreada));
                        @endphp
                        {{ $creada }}
                    </p>
                </th>
            </tr>
            <tr>
                <th colspan="2" style="padding: 5px; font-size: 11px; text-align: left; border: 1px solid #a1a1a1;">FLETERO:</th>
                <th colspan="3" style="padding: 5px; font-size: 11px; text-align: left; border: 1px solid #a1a1a1;">LEVANTADOR:</th>
                <th colspan="2" style="padding: 5px; font-size: 11px; text-align: left; border: 1px solid #a1a1a1;">HORA DE SALIDA TSI:</th>
            </tr>
            <tr>
                <th colspan="2" style="padding: 5px; font-size: 11px; text-align: left; border: 1px solid #a1a1a1;">CONDUCTOR:</th>
                <th colspan="3" style="padding: 5px; font-size: 11px; text-align: left; border: 1px solid #a1a1a1;">MOVIL:</th>
                <th colspan="2" style="padding: 5px; font-size: 11px; text-align: left; border: 1px solid #a1a1a1;">HORA DE LLEGADA TSI:</th>
            </tr>
            <tr>
                <th style="padding: 5px; font-size: 10px; text-align: left; border: 1px solid #a1a1a1;">Nombre y Apellido</th>
                <th style="padding: 5px; font-size: 10px; text-align: left; border: 1px solid #a1a1a1;">Dirección</th>
                <th style="padding: 5px; font-size: 10px; text-align: left; border: 1px solid #a1a1a1;">Cant.</th>
                <th style="padding: 5px; font-size: 10px; text-align: left; border: 1px solid #a1a1a1;">Teléfono</th>
                <th style="padding: 5px; font-size: 10px; text-align: left; border: 1px solid #a1a1a1;">Hora salida</th>
                <th style="padding: 5px; font-size: 10px; text-align: left; border: 1px solid #a1a1a1;">Hora llegada</th>
                <th style="padding: 5px; font-size: 10px; text-align: left; border: 1px solid #a1a1a1;">Generado por.</th>
            </tr>
        </thead>
        <tbody>
            @foreach($print as $ag)
                <tr class="tabla_resultado_asignacion" data-id="{{ $ag->id }}">
                    <td style="font-size: 10px; padding: 5px; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1;">{{ $ag->nombre }}</td>
                    <td style="font-size: 10px; padding: 5px; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1;">{{ $ag->direccion }}</td>
                    <td style="font-size: 10px; padding: 5px; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1;">{{ $ag->volumen }}</td>
                    <td style="font-size: 10px; padding: 5px; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1;">{{ $ag->telefono }}</td>
                    <td style="font-size: 10px; padding: 5px; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1;"></td>
                    <td style="font-size: 10px; padding: 5px; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1;"></td>
                    <td style="font-size: 10px; padding: 5px; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1;">{{ $ag->remitente }}</td>
                </tr>
            @endforeach
                <tr>
                    <td style="margin: 0; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="margin: 0; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="margin: 0; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="margin: 0; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="margin: 0; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="margin: 0; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="margin: 0; border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; border-left: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                    <td style="border-bottom: 1px solid #a1a1a1; border-right: 1px solid #a1a1a1; padding: 8px;"></td>
                </tr>
        </tbody>
    </table>
</div>