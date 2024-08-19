<table class="table" id="table">
    <thead class="table-dark">
        <tr>
            <th>NOMBRE</th>
            <th>CORREO ELECTRÓNICO</th>
            <th style="width: 200px;">ZONA</th>
            <th style="width: 100px;">PERFIL</th>
            <th style="width: 100px;">ACCIONES</th>
        </tr>
    </thead>
    <tbody>
        @foreach($user as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->zona }}</td>
                <td>{{ $u->perfil }}</td>
                <td>
                    <button class="btn btn-dark" onclick="enviarParaEditar('{{ $u->id }}', '{{ $u->name }}', '{{ $u->email }}', '{{ $u->zona }}', '{{ $u->perfil }}')" data-bs-toggle="modal" data-bs-target="#modalEditar">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button class="btn btn-danger" onclick="enviarParaEliminar('{{ $u->id }}')" data-bs-toggle="modal" data-bs-target="#modalEliminar">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<div class="col-12 paginate">
    {{ $user->links() }}
</div>