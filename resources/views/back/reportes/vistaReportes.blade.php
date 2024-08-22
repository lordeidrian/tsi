<x-app-layout>

    <style>
        table th {
            font-size: 12px;
        }
        .pagination {
            justify-content: end;
        }
        #tabla_impresion {
            display: none;
        }

        @media screen and (max-width: 991px) {
            .tabla_reportes {
                overflow-x: scroll;
            }
            .tabla {
                width: 2000px;
                font-size: 12px;
            }
            .tabla tr th {
                font-size: 10px;
            }
            .tabla tr td {
                padding: 5px;
            }
        }
    </style>

    <div class="col-12 mt-3">
        <div class="max-w-12xl mx-auto sm:px-6 lg:px-5">
            <div class="dark:bg-gray-400 overflow-hidden">
                <div class="col-12">
                    <div class="col 12">
                        <div class="row">
                                <div class="col-lg-12 mb-3 mt-3 p-3 pt-0 pb-0">
                                    <h4>REPORTES</h4>
                                </div>

                            <div class="col-12 mb-3 p-4 pt-3 pb-3 bg-white">
                                <div class="row">
                                    

                                    <div class="col-lg-2 mb-lg-0 mb-2">
                                        @if(auth()->user()->perfil == 'SUPERADMIN')
                                            <div class="form-floating">
                                                <select class="form-control" onchange="buscar()" id="buscadorZona" style="border-radius: 0;">
                                                        <option value="ver todo">VER TODO</option>
                                                        <option value="Asunción">Asunción</option>
                                                        <option value="Ciudad del Este">Ciudad del este</option>
                                                </select>
                                                <label for="buscador">ZONA</label>
                                            </div>
                                        @else   
                                            <div class="form-floating">
                                                <input type="text" id="buscadorZona" value="{{ auth()->user()->zona }}" readonly class="form-control border">
                                                <label for="buscador">ZONA</label>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-lg-2 col-6 mb-lg-0 mb-2">
                                        <div class="form-floating">
                                            <input type="date" class="form-control border" id="desde" placeholder="BUSCAR">
                                            <label for="buscador">DESDE</label>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-6 mb-lg-0 mb-2">
                                        <div class="form-floating">
                                            <input type="date" class="form-control border" id="hasta" onchange="buscar()" placeholder="BUSCAR">
                                            <label for="buscador">HASTA</label>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 mb-lg-0 mb-2">
                                        <div class="form-floating">
                                            <select name="asignado" id="asignado" onchange="buscar()" class="form-control">
                                                <option value="ver todo">VER TODO</option>
                                                @foreach($chofer as $ch)
                                                    <option value="{{ $ch->nombre }}">{{ $ch->nombre }}</option>
                                                @endforeach
                                            </select>
                                            <label for="buscador">PERSONAL ASIGNADO</label>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 mb-lg-0 mb-2">
                                        <div class="form-floating">
                                            <input type="text" class="form-control border" id="buscador" onkeyup="buscar()" placeholder="BUSCAR">
                                            <label for="buscador">BUSCAR</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 mt-lg-0 mt-3">
                                        <button class="btn btn-success h-100 w-100" onclick="printDiv()" style="font-size: 12px; float: right; border-radius: 0;"><i class="fa-solid fa-print"></i> IMPRIMIR</button>
                                    </div>
                                </div>
                                
                            </div>

                            <div class="col-12">
                                <div class="col-12 p-3 bg-white">
                                    <div class="col-12 tabla_reportes">
                                        
                                        @include('back.reportes.tablaReportes')

                                    </div> 
                                </div> 
                            </div>

                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </div>

    <script src="{{ asset('js/jquery.js') }}"></script>
    <script>
        function printDiv() {
            var divToPrint = document.getElementById("tabla_impresion");
                    newWin = window.open("", "newWin");

                    var htmlToPrint = '' +
                        '<style type="text/css">' +
                        'table {border: 1px solid #c5c5c5}'+
                        'table th, table td {' +
                        'border-top:1px solid #c5c5c5;' +
                        'padding:0.5em;' +
                        'margin: 0;'+
                        '}' +
                        '</style>';
                    htmlToPrint += divToPrint.outerHTML;

                    newWin.document.write(divToPrint.outerHTML);
                    setTimeout(function () {
                        newWin.print();
                        newWin.close();
                    }, 1000);
        }

        function buscar() {
            var buscador = $('#buscador').val();
            var select = $('#buscadorZona').val();
            var desde = $('#desde').val();
            var hasta = $('#hasta').val();
            var asignado = $('#asignado').val();
            $.ajax({
                type: "GET",
                url:"{{ route('back.buscarAgendamientosReportes') }}",
                data:{buscador: buscador, select: select, desde: desde, hasta: hasta, asignado: asignado},
                
                success:function(data)
                {
                    $('.tabla_reportes').empty().html(data);
                }
            })
        }

        $(document).ready(function(){

            $(document).on('click', '.paginate .page-link', function(event){
                event.preventDefault();
                var page = $(this).attr('href').split('page=')[1];
                var buscador = $('#buscador').val();
                var select = $('#buscadorZona').val();
                var desde = $('#desde').val();
                var hasta = $('#hasta').val();
                var asignado = $('#asignado').val();

                fetch_data_misPacientes(page, buscador, select, desde, hasta, asignado);

            });


            function fetch_data_misPacientes(page, buscador, select, desde, hasta, asignado)
            {
                $.ajax({
                    url:"buscarAgendamientosReportes?page="+page,
                    data:{buscador:buscador, select: select, desde: desde, hasta: hasta, asignado: asignado},
                    
                    success:function(data)
                    {
                    $('.tabla_reportes').empty().html(data);
                    }
                });
            }
        });
    </script>

</x-app-layout>