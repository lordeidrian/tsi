<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Ciudades;
use App\Models\Agencias;
use App\Models\Agendamiento;

class PageController extends Controller
{
    public function vistaNosotros(Request $request) 
    {
        $titulo = 'NOSOTROS';
        return view('front.nosotros.nosotros', compact('titulo'));
    }

    public function vistaServicios(Request $request) 
    {
        $titulo = 'SERVICIOS';
        return view('front.servicios.vistaServicios', compact('titulo'));
    }

    public function vistaServiciosRecepcion(Request $request) 
    {
        $titulo = 'RECEPCIÓN Y ENVIO DE ENCOMIENDAS';
        return view('front.servicios.vistaServiciosRecepcion', compact('titulo'));
    }

    public function vistaServiciosRecoleccion(Request $request) 
    {
        $titulo = 'RECOLECCIÓN DE ENCOMIENDAS';
        return view('front.servicios.vistaServiciosRecoleccion', compact('titulo'));
    }

    public function vistaServiciosAgencias(Request $request) 
    {
        $titulo = 'ENTREGAS EN AGENCIAS';
        return view('front.servicios.vistaServiciosAgencias', compact('titulo'));
    }

    public function vistaServiciosPuerta(Request $request) 
    {
        $titulo = 'ENTREGAS EN PUERTA';
        return view('front.servicios.vistaServiciosPuerta', compact('titulo'));
    }

    public function vistaServiciosAtencion(Request $request) 
    {
        $titulo = 'ATENCIÓN AL CLIENTE';
        return view('front.servicios.vistaServiciosAtencion', compact('titulo'));
    }

    public function vistaServiciosInnovacion(Request $request) 
    {
        $titulo = 'INNOVACIÓN Y TECNOLOGÍA';
        return view('front.servicios.vistaServiciosInnovacion', compact('titulo'));
    }

    public function vistaRutas(Request $request) 
    {
        $agencia = DB::table('agencias')
        ->orderBy('nombre', 'ASC')
        ->get(); 

        $titulo = 'RUTAS Y FRECUENCIAS';
        return view('front.rutas.vistaRutas', compact('titulo', 'agencia'));
    }

    public function buscarAgencias(Request $request) 
    {
        if(($request->forma == null) || ($request->forma == 'null')) {

            if(($request->ciudad == null) || ($request->ciudad == 'null')) {

                if(($request->lugar == null) || ($request->lugar == 'null')) {

                    $agencia = DB::table('agencias')
                    ->orderBy('nombre', 'ASC')
                    ->get(); 

                } else {

                    $agencia = DB::table('agencias')
                    ->where('nombre', 'LIKE', '%'.$request->lugar.'%')
                    ->orderBy('nombre', 'ASC')
                    ->get();

                }
            
            } else {

                if(($request->lugar == null) || ($request->lugar == 'null')) {

                    $agencia = DB::table('agencias')
                    ->where('ciudad_id', '=', $request->ciudad)
                    ->orderBy('nombre', 'ASC')
                    ->get(); 

                } else {

                    $agencia = DB::table('agencias')
                    ->where('nombre', 'LIKE', '%'.$request->lugar.'%')
                    ->where('ciudad_id', '=', $request->ciudad)
                    ->orderBy('nombre', 'ASC')
                    ->get();

                }
            
            }

        } else {

            if(($request->ciudad == null) || ($request->ciudad == 'null')) {
                if(($request->nombre == null) || ($request->nombre == 'null')) {
                    $agencia = DB::table('agencias')
                    ->where('forma', '=', $request->forma)
                    ->orderBy('nombre', 'ASC')
                    ->get(); 
                } else {
                    $agencia = DB::table('agencias')
                    ->where('forma', '=', $request->forma)
                    ->where('nombre', 'LIKE', '%'.$request->nombre.'%')
                    ->orderBy('nombre', 'ASC')
                    ->get(); 
                }
            } else {
                if(($request->ciudad == null) || ($request->ciudad == 'null')) {
                    $agencia = DB::table('agencias')
                    ->where('forma', '=', $request->forma)
                    ->where('ciudad_id', '=', $request->ciudad)
                    ->orderBy('nombre', 'ASC')
                    ->get(); 
                }else{
                    $agencia = DB::table('agencias')
                    ->where('forma', '=', $request->forma)
                    ->where('ciudad_id', '=', $request->ciudad)
                    ->where('nombre', 'LIKE', '%'.$request->nombre.'%')
                    ->orderBy('nombre', 'ASC')
                    ->get();
                }
            }

        }

        return view('front.rutas.resultadoRutas', compact('agencia'));
    }

    public function vistaContacto(Request $request) 
    {
        $titulo = 'CONTACTO';
        return view('front.contacto.vistaContacto', compact('titulo'));
    }

    public function vistaAgendamiento(Request $request) 
    {
        $titulo = 'AGENDAMIENTO DE CLIENTES';

        $ciudad = DB::table('zona_ciudad')
        ->select('ciudad')
        ->groupBy('ciudad')
        ->orderby('ciudad', 'ASC')->get();

        return view('front.agendamiento.vistaAgendamiento', compact('titulo', 'ciudad'));
    }

    public function buscarCiudadAgendamiento(Request $request) 
    {
        $localidad = DB::table('zona_localidad')
        ->join('zona_ciudad', 'zona_ciudad.id', 'zona_localidad.id_zona_ciudad')
        ->select('zona_localidad.id', 
                'zona_localidad.id_zona_ciudad', 
                'zona_localidad.localidad', 
                'zona_ciudad.nombre', 
                'zona_ciudad.ciudad')
        ->where('zona_ciudad.ciudad', '=', $request->ciudad)
        ->orderBy('zona_localidad.localidad')
        ->get();

        //dd($localidad);
        return compact('localidad');
    }

    public function agregarAgendamiento(Request $request) 
    {
        //dd($request->toarray());
        $agendamiento = new Agendamiento();
        $agendamiento->fecha = $request->fecha; 
        $agendamiento->nombre = $request->nombre;
        $agendamiento->telefono = $request->telefono; 
        $agendamiento->ciudad = $request->ciudad; 
        $agendamiento->barrio = $request->barrio;
        $agendamiento->direccion = $request->direccion;
        $agendamiento->referencia = $request->referencia;
        $agendamiento->lat = $request->lat;
        $agendamiento->lng = $request->lng;
        $agendamiento->volumen = $request->volumen;
        $agendamiento->descripcion = $request->descripcion;
        $agendamiento->remitente = $request->remitente;
        $agendamiento->save();
    }

    
}
