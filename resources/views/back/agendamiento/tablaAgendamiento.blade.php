<table class="table table-hover">
    <thead class="table-dark">
        <tr>
            <th style="width: 110px;">SITUACIÓN</th>
            <th style="width: 110px;">FECHA CREADA</th>
            <th style="width: 120px;">FECHA RETIRO</th>
            <th>NOMBRE / EMPRESA</th>
            <th>REMITENTE</th>
            <th style="width: 110px;">TELÉFONO</th>
            <th>DATOS</th>
            <th>VOL.</th>
            <th>DETALLE</th>
            <th style="width: 200px;">ENVIAR A ENCARGADO</th>
            <th style="width: 100px;">ACCIÓN</th>
        </tr>
    </thead>
    <tbody>
        @foreach($agendamiento as $ag)
            @php
                $fechaCreada = $ag->created_at;
                $creada = date("d/m/Y H:i:s", strtotime($fechaCreada));
        
                $originalDate = $ag->fecha;
                $newDate = date("d/m/Y", strtotime($originalDate));
            @endphp
            <tr>
                <td>
                    @if($ag->situacion == 'pendiente') 
                        <span class="badge text-bg-danger p-3">PENDIENTE</span>
                    @else   
                        <span class="badge text-bg-success p-3">ENVIADO</span>
                    @endif
                </td>
                <td>{{ $creada }}</td>
                <td>{{ $newDate }}</td>
                <td>{{ $ag->nombre }}</td>
                <td>{{ $ag->remitente }}</td>
                <td>{{ $ag->telefono }}</td>
                <td>
                    <p class="m-0"><b>Ciudad:</b> {{ $ag->ciudad }}</p>
                    <p class="m-0"><b>Barrio:</b> {{ $ag->barrio }}</p>
                    <p class="m-0"><b>Dirección:</b> {{ $ag->direccion }}</p>
                </td>
                <td>{{ $ag->volumen }}</td>
                <td>{{ $ag->descripcion }}</td>
                <td>
                    {{-- <p class="m-0"><b>Latitud:</b> {{ $ag->lat }}</p>
                    <p class="m-0"><b>Longitud:</b> {{ $ag->lng }}</p> --}}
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