@extends('front.layouts.page')
@section('content')

@php
    $fmt = fn($v) => is_null($v) ? 'CONSULTAR' : number_format($v,0,',','.');
@endphp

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

        /* === ESTILO TABLA TARIFARIO === */
        .tabla-precios {
            width: 100%;
            border-collapse: collapse;
            background: #111a27;
            color: #fff;
            font-family: 'Montserrat', sans-serif;
            text-align: center;
            margin-bottom: 3rem;
        }

        .tabla-precios th {
            background: #F48121;
            color: #fff;
            padding: 10px;
            font-weight: 500;
            font-size: 0.9rem;
            text-transform: uppercase;
        }

        .table th {
            text-align: right;
        }
        .table th:first-child {
            text-align: left;
        }
        .table td {
            padding: 8px 10px;
            font-size: 0.9rem;
            text-align: right;
        }

        .table .item {
            text-align: left;
            font-weight: 500;
        }

        /* === GRID DE DESTINOS === */
        .grid-destinos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(30%, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }

        .destino-card {
            background: #131c2b;
            border: 1px solid #1f2d45;
            border-radius: 10px;
            overflow: hidden;
        }

        .destino-header {
            background: #0c1e61;
            color: #fff;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 10px 15px;
            text-transform: uppercase;
        }

        .destino-list {
            list-style: none;
            margin: 0;
            padding: 10px 20px;
            font-size: 0.9rem;
        }

        .destino-list li {
            border-bottom: 1px solid #1f2d45;
            padding: 4px 0;
        }

        .destino-list li:last-child {
            border-bottom: none;
        }

        /* === TITULOS === */
        .heading {
            font-weight: 500;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* === RESPONSIVE === */
        @media (max-width: 768px) {
            .tabla-precios th,
            .tabla-precios td {
                font-size: 0.8rem;
                padding: 6px;
            }
            .grid-destinos {
                grid-template-columns: 1fr;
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
                <h4 class="text-white">TARIFARIOS DE SERVICIOS</h4>
                <p class="m-0"><span><a href="{{ url('/') }}">Inicio</a></span> | Agencias | <span class="text-white">Tarifarios de servicios</span></p>
            </div>
        </div>
    </div>
</div>

<style>
    @media screen and (max-width: 991px) {
        #tabla-precios {
            font-size: 12px;
            width: 750px;
        }
        #tabla-precios td {
            font-size: 12px;
        }
    }
</style>

<div class="tarifario container my-4">

    {{-- Tabla dinámica --}}
    <div class="table-responsive" style="overflow-x: scroll; border-radius: 10px;">
        <table id="tabla-precios" class="mb-0 table table-borderless table-striped rounded border">
            <thead>
                <tr style="background: #212529;">
                    <th style="background: #212529; color: #fff; font-weight: 500;">Detalles de productos</th>
                    @foreach($grupos as $g)
                        <th style="background: #212529; color: #fff; font-weight: 500;">{{ $g->nombre }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($items as $it)
                <tr>
                    <td class="item">{{ $it->titulo }}</td>
                    @foreach($grupos as $g)
                    <td>{{ $fmt($precios[$it->id][$g->id] ?? null) }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <style>
        .destinos-grupo {
            background: #fff;
            border-radius: 10px;
            padding: 10px;
            float: left;
            width: 50%;
            margin-top: 0;
        }

        .grupo-header {
            background: #212529;
            border-radius: 6px 6px 0 0;
            padding: 8px 14px;
        }

        .lista-destinos li {
            padding: 6px 10px;
            color: #202020;
            font-size: 15px;
        }

        .lista-destinos li:nth-child(even) {
            background: #f3f3f3;          /* gris claro o el color que prefieras */
        }

        .lista-destinos li:nth-child(odd) {
            background: transparent;      /* o #ffffff si querés blanco puro */
        }

        .lista-destinos li {
            padding: 6px 10px;
            color: #1b1b1b;
            font-size: 0.95rem;
            transition: background 0.2s ease;
        }

        @media (max-width: 768px) {
            .destinos-grupo {
                padding: 10px 5px;
                width: 100%;
            }
            .lista-destinos li {
                font-size: 13px;
            }
            .grupo-header p {
                font-size: 12px;
            }
        }
    </style>

    {{-- Destinos --}}
    <div class="heading text-center text-dark mt-4 mb-3">DESTINOS SEGÚN SU GRUPO</div>
    <div class="col-12">
        <div class="col-12">
            <div class="row g-3">
                @foreach ($secciones as $sec)
                    <div class="destinos-grupo">
                        <div class="col-12 rounded" style="border: 1px solid #e5e5e5;">
                            <div class="grupo-header">
                                <p class="text-white mb-0" style="font-weight: 500;">{{ $sec['titulo'] }}</p>
                            </div>

                            <div class="col-12">
                                <div class="row">
                                    @foreach ($sec['items']->chunk(ceil($sec['items']->count() / 2)) as $columna)
                                        <div class="col-12 col-md-6">
                                            <ul class="lista-destinos list-unstyled mb-0">
                                                @foreach ($columna as $d)
                                                <li><strong>{{ $d->numero }}</strong> - {{ $d->nombre }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
    </div>
</div>



@endsection