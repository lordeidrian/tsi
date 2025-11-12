<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Ciudades;
use App\Models\Agencias;
use App\Models\User;
use App\Models\Choferes;
use App\Models\Agendamiento;
use App\Models\Cobertura;
use App\Models\ZonaCiudad;
use App\Models\ZonaLocalidad;

class BackController extends Controller
{
    public function vistaAgencias(Request $request) {
        $ciudad = DB::table('ciudades')
        ->orderBy('nombre', 'ASC')
        ->get();

        $agencia = DB::table('agencias')
        ->orderBy('nombre', 'ASC')
        ->get();

        return view('back.agencias.vistaAgencias', compact('ciudad', 'agencia'));
    }

    public function agregarAgencias(Request $request) 
    {
        if(($request->direccion == null) || ($request->direccion == 'null')) {
            $direccion = 'nn';
        } else {
            $direccion = $request->direccion;
        }

        if(($request->barrio == null) || ($request->barrio == 'null')) {
            $barrio = 'nn';
        } else {
            $barrio = $request->barrio;
        }

        $agencia = new Agencias(); 
        $agencia->ciudad_id = $request->ciudad;
        $agencia->nombre = $request->nombre;
        $agencia->direccion = $direccion;
        $agencia->barrio = $barrio;
        $agencia->forma = $request->forma;
        $agencia->dia_de_entrega = $request->dia;
        $agencia->lunes_viernes = $request->lunesViernes;
        $agencia->sabado = $request->sabado;
        $agencia->telefono = $request->telefono;
        $agencia->mapa = $request->mapa;
        $agencia->save();
    }

    public function enviarEditarAgencia(Request $request) 
    {
        $agencia = DB::table('agencias')
        ->where('id', '=', $request->id)
        ->first(); 

        return compact('agencia');
    }

    public function editarAgencias(Request $request) 
    {
        if(($request->direccion == null) || ($request->direccion == 'null')) {
            $direccion = 'nn';
        } else {
            $direccion = $request->direccion;
        }

        if(($request->barrio == null) || ($request->barrio == 'null')) {
            $barrio = 'nn';
        } else {
            $barrio = $request->barrio;
        }

        $agencia = Agencias::whereid($request->id)->firstOrFail(); 
        $agencia->ciudad_id = $request->ciudad;
        $agencia->nombre = $request->nombre;
        $agencia->direccion = $direccion;
        $agencia->barrio = $barrio;
        $agencia->forma = $request->forma;
        $agencia->dia_de_entrega = $request->dia;
        $agencia->lunes_viernes = $request->lunesViernes;
        $agencia->sabado = $request->sabado;
        $agencia->telefono = $request->telefono;
        $agencia->mapa = $request->mapa;
        $agencia->save();
    }

    public function eliminarAgencia(Request $request) 
    {
        $agencia = Agencias::whereid($request->id)->firstOrFail(); 
        $agencia->delete();
    }

    public function vistaAgendamientos(Request $request) 
    {
        $agendamiento = DB::table('agendamiento')
        ->orderBy('fecha', 'ASC')
        ->orderBy('ciudad', 'ASC')
        ->paginate(10);

        $chofer = DB::table('choferes')
        ->orderBy('nombre', 'ASC')
        ->get();

        $ciudad = DB::table('zona_ciudad')
        ->select('ciudad')
        ->groupBy('ciudad')
        ->orderby('ciudad', 'ASC')->get();

        $select = '';

        return view('back.agendamiento.vistaAgendamientos', compact('agendamiento', 'chofer', 'select', 'ciudad')); 
    }

    public function buscarAgendamientos(Request $request) 
    {
        if(($request->nombre == null) || ($request->nombre == 'null')) {
            if(auth()->user()->perfil == 'SUPERADMIN') {
                $agendamiento = DB::table('agendamiento')
                ->orderBy('fecha', 'ASC')
                ->orderBy('ciudad', 'ASC')
                ->paginate(10);
            }else {
                $agendamiento = DB::table('agendamiento')
                ->where('ciudad', 'LIKE', '%'.auth()->user()->zona.'%')
                ->orderBy('fecha', 'ASC')
                ->orderBy('ciudad', 'ASC')
                ->paginate(10);
            }
            
        } else {
            if(auth()->user()->perfil == 'SUPERADMIN') {
                $agendamiento = DB::table('agendamiento')
                ->where('nombre', 'LIKE', '%'.$request->nombre.'%')
                ->orWhere('telefono', 'LIKE', '%'.$request->nombre.'%')
                ->orderBy('fecha', 'ASC')
                ->orderBy('ciudad', 'ASC')
                ->paginate(10);
            } else {
                $agendamiento = DB::table('agendamiento')
                ->where('ciudad', 'LIKE', '%'.auth()->user()->zona.'%')
                ->where('nombre', 'LIKE', '%'.$request->nombre.'%')
                ->orWhere('telefono', 'LIKE', '%'.$request->nombre.'%')
                ->orderBy('fecha', 'ASC')
                ->orderBy('ciudad', 'ASC')
                ->paginate(10);
            }
            
        }
        
        return view('back.agendamiento.tablaAgendamiento', compact('agendamiento'));
    }

    public function buscarPorZona(Request $request) 
    {
        $zona = $request->select;
        $fecha = $request->desde;
        $cobertura = DB::table('cobertura')
        ->where('titulo', '=', $request->select)
        ->get();

        if(($request->buscador == null) || ($request->buscador == 'null')) {
            if($request->select == 'ver todo') {
                
                $agendamiento = DB::table('agendamiento')
                ->where('agendamiento.fecha', '=', $request->desde)
                ->orderBy('fecha', 'ASC')
                ->orderBy('ciudad', 'ASC')
                ->paginate(10);

                $print = DB::table('agendamiento')
                ->where('agendamiento.fecha', '=', $request->desde)
                ->orderBy('fecha', 'ASC')
                ->orderBy('ciudad', 'ASC')
                ->get();

            } else {

                $query = DB::table('agendamiento');
                foreach($cobertura as $co) {
                    $query->orWhere('ciudad', 'LIKE', '%'.$co->ciudad.'%');
                    
                    if(($request->desde == null)) {

                    } else {
                        $query->where('fecha', '=', $request->desde);
                    }
                }
                $query->orderBy('fecha', 'ASC');
                $query->orderBy('ciudad', 'ASC');
                $agendamiento = $query->paginate(10);

                $query2 = DB::table('agendamiento');
                foreach($cobertura as $co) {
                    $query2->orWhere('ciudad', 'LIKE', '%'.$co->ciudad.'%');
                    
                    if(($request->desde == null)) {

                    } else {
                        $query2->where('fecha', '=', $request->desde);
                    }
                }
                $query2->orderBy('fecha', 'ASC');
                $query2->orderBy('ciudad', 'ASC');
                $print = $query2->get();

            }
        } else {
            if($request->select == 'ver todo') {
                $agendamiento = DB::table('agendamiento')
                ->where('nombre', 'LIKE', '%'.$request->buscador.'%')
                ->where('agendamiento.fecha', '=', $request->desde)
                ->orderBy('fecha', 'ASC')
                ->orderBy('ciudad', 'ASC')
                ->paginate(10);

                $print = DB::table('agendamiento')
                ->where('nombre', 'LIKE', '%'.$request->buscador.'%')
                ->where('agendamiento.fecha', '=', $request->desde)
                ->orderBy('fecha', 'ASC')
                ->orderBy('ciudad', 'ASC')
                ->get();
            } else {
                $query = DB::table('agendamiento');
                foreach($cobertura as $co) {
                    $query->orWhere('ciudad', 'LIKE', '%'.$co->ciudad.'%');
                    $query->where('nombre', 'LIKE', '%'.$request->buscador.'%');
                    
                    if(($request->desde == null)) {

                    } else {
                        $query->where('fecha', '=', $request->desde);
                    }
                }
                $query->orderBy('fecha', 'ASC');
                $query->orderBy('ciudad', 'ASC');
                $agendamiento = $query->paginate(10);

                $query2 = DB::table('agendamiento');
                foreach($cobertura as $co) {
                    $query2->orWhere('ciudad', 'LIKE', '%'.$co->ciudad.'%');
                    $query2->where('nombre', 'LIKE', '%'.$request->buscador.'%');
                    
                    if(($request->desde == null)) {

                    } else {
                        $query2->where('fecha', '=', $request->desde);
                    }
                }
                $query2->orderBy('fecha', 'ASC');
                $query2->orderBy('ciudad', 'ASC');
                $print = $query2->get();

            }
        }

        return view('back.agendamiento.tablaAgendamiento', compact('agendamiento', 'print', 'zona', 'fecha'));
    }

    public function agrgarChofer(Request $request) 
    {
        $chofer = new Choferes();
        $chofer->nombre = $request->nombre;
        $chofer->telefono = $request->telefono;
        $chofer->nro = $request->nro;
        $chofer->save();
    }

    public function asignarChoferesDesdeBtn(Request $request) 
    {
        $choferes = DB::table('choferes')
        ->where('id', '=', $request->chofer)
        ->first();

        return compact('choferes');
    }

    public function marcarEnviadosChoferWs(\Illuminate\Http\Request $request)
    {
        // 1) Entradas
        $ciudad = $request->input('ciudad'); // (si no usás, podés eliminarlo)
        $zonaId = $request->input('zona');
        $fecha  = $request->input('fecha');  // <-- usá 'fecha' (estás enviando eso desde JS)

        $items = $request->input('seleccionados', []);
        if (empty($items) || !is_array($items)) {
            return response()->json(['ok' => false, 'msg' => 'Sin seleccionados'], 422);
        }

        $choferId = $request->input('chofer');
        $chofer   = DB::table('choferes')->where('id', $choferId)->first();

        // 2) Update masivo
        foreach ($items as $r) {
            $id = $r['id'] ?? null;
            if (!$id) continue;

            \App\Models\Agendamiento::whereKey($id)->update([
                'personal_asignado' => $chofer->nombre ?? null,
                'situacion'         => 'enviado',
                'updated_at'        => now(),
            ]);
        }

        // 3) Filtros para reconstruir la tabla
        $zonaSeleccionada = DB::table('zona_ciudad')->where('id', $zonaId)->first();
        $zonaNombre = $zonaSeleccionada->nombre ?? '';

        $localidad = DB::table('zona_localidad')
            ->where('id_zona_ciudad', '=', $zonaId)
            ->pluck('localidad'); // nos quedamos solo con los nombres

        // 4) Query principal (tabla paginada)
        $agendamiento = DB::table('agendamiento')
            ->when($localidad->isNotEmpty(), function ($q) use ($localidad) {
                $q->where(function ($sub) use ($localidad) {
                    foreach ($localidad as $loc) {
                        $sub->orWhere('barrio', '=', $loc);
                    }
                });
            })
            ->when($fecha, function ($q) use ($fecha) {
                $q->where('fecha', '=', $fecha);
            })
            ->orderBy('fecha', 'ASC')
            ->orderBy('ciudad', 'ASC')
            ->paginate(10);

        // 5) Query para "print" (sin paginación)
        $print = DB::table('agendamiento')
            ->when($localidad->isNotEmpty(), function ($q) use ($localidad) {
                $q->where(function ($sub) use ($localidad) {
                    foreach ($localidad as $loc) {
                        $sub->orWhere('barrio', '=', $loc);
                    }
                });
            })
            ->when($fecha, function ($q) use ($fecha) {
                $q->where('fecha', '=', $fecha);
            })
            ->orderBy('fecha', 'ASC')
            ->orderBy('ciudad', 'ASC')
            ->get();

        // 6) Devolver el parcial renderizado dentro de JSON
        $html = view('back.agendamiento.tablaAgendamiento', [
            'agendamiento' => $agendamiento,
            'print'        => $print,
            'zona'         => $zonaNombre,
            'fecha'        => $fecha,
            // 'ciudad'     => $ciudad, // si el parcial lo necesita, pasalo
        ])->render();

        return response()->json([
            'ok'   => true,
            'html' => $html,
        ]);
    }


    public function modificarChoferes(Request $request) 
    {
        //dd($request->toarray());
        $chofer = Choferes::whereid($request->id)->firstOrFail();
        if($request->tipo == 'telefono') {
            $chofer->telefono = $request->valor;
        } elseif($request->tipo == 'nombre') {
            $chofer->nombre = $request->valor;
        } elseif($request->tipo == 'nro') {
            $chofer->nro = $request->valor;
        }
        $chofer->save();

    }

    public function eliminarChoferes(Request $request) 
    {
        $chofer = Choferes::whereid($request->id)->firstOrFail();
        $chofer->delete();
    }

    public function enviarAsignacion(Request $request) 
    {
        $agendamiento = DB::table('agendamiento')
        ->where('id', '=', $request->id)
        ->first(); 

        $chofer = DB::table('choferes')
        ->orderBy('nombre', 'ASC')
        ->get();

        return compact('agendamiento', 'chofer');
    }

    public function modificarSituacionAgendamiento(Request $request) 
    {
        $chofer = Agendamiento::whereid($request->id)->firstOrFail();
        $chofer->situacion = 'enviado';
        $chofer->Save();
    }

    public function buscar_agendamiento(Request $request) 
    {
        $agendamiento = DB::table('agendamiento')
        ->where('id', '=', $request->id)
        ->first(); 

        return view('back.agendamiento.modal_agendamiento', compact('agendamiento'));
    }

    public function editar_agendamiento(Request $request) 
    {
        //dd($request->toarray());
        $agendamiento = Agendamiento::whereid($request->id)->firstOrFail();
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
        $agendamiento->situacion = $request->situacion;
        $agendamiento->save();
    }

    public function eliminar_agendamiento(Request $request) 
    {
        $agendamiento = Agendamiento::whereid($request->id)->firstOrFail();
        $agendamiento->delete();
    }

    public function agregarAgendamientoModal(Request $request) 
    {
        return view('back.agendamiento.modal_agregar_agendamiento');
    }

    public function agregar_agendamiento_modal(Request $request) 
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

    public function asignarPersonal(Request $request) 
    {
        $respuesta = json_decode($request->array);
        //dd($respuesta);
        foreach($respuesta as $r) {
            $agendamiento = Agendamiento::whereid($r->id)->firstOrFail();
            $agendamiento->personal_asignado = $request->personal;
            $agendamiento->situacion = 'enviado';
            $agendamiento->save();

        }
    }

    public function vistaUsuario(Request $request) 
    {
        $user = DB::table('users')
        ->orderBy('name', 'ASC')
        ->paginate(10);

        return view('back.usuario.vistaUsuario', compact('user'));
    }

    public function agregarUsuario(Request $request) 
    {
        $usuario = new User();
        $usuario->name = $request->nombre;
        $usuario->email = $request->email;
        $usuario->password = bcrypt($request->password);
        $usuario->zona = $request->zona;
        $usuario->perfil = $request->perfil;
        $usuario->save();
    }

    public function editarUsuario(Request $request) 
    {
        if(($request->password == 'null') || ($request->password == null)) {
            $usuario = User::whereid($request->id)->firstOrFail();
            $usuario->name = $request->nombre;
            $usuario->email = $request->email;
            $usuario->zona = $request->zona;
            $usuario->perfil = $request->perfil;
            $usuario->save();
        } else {
            $usuario = User::whereid($request->id)->firstOrFail();
            $usuario->name = $request->nombre;
            $usuario->email = $request->email;
            $usuario->password = bcrypt($request->password);
            $usuario->zona = $request->zona;
            $usuario->perfil = $request->perfil;
            $usuario->save();
        }
    }

    public function buscarUsuario(Request $request) 
    {
        if(($request->buscador == null) || ($request->buscador == 'null')) {
            $user = DB::table('users')
            ->orderBy('name', 'ASC')
            ->paginate(10);
        } else {
            $user = DB::table('users')
            ->where('name', 'LIKE', '%'.$request->buscador.'%')
            ->orWhere('email', 'LIKE', '%'.$request->buscador.'%')
            ->orderBy('name', 'ASC')
            ->paginate(10);
        }
        
        return view('back.usuario.tablaUsuario', compact('user'));
    }

    public function eliminarUsuario(Request $request) 
    {
        $usuario = User::whereid($request->id)->firstOrFail();
        $usuario->delete();
    }

    public function vistaReportes(Request $request) 
    {
        if(auth()->user()->perfil == 'SUPERADMIN') {
            $zona = 'TODA LA ZONA';

            $agendamiento = DB::table('agendamiento')
            ->where('situacion', '=', 'enviado')
            ->orderBy('fecha', 'ASC')
            ->orderBy('ciudad', 'ASC')
            ->paginate(5);

            $print = DB::table('agendamiento')
            ->where('situacion', '=', 'enviado')
            ->orderBy('fecha', 'ASC')
            ->orderBy('ciudad', 'ASC')
            ->get();

        } else {
            $zona = auth()->user()->zona;
            $cobertura = DB::table('cobertura')
            ->where('titulo', '=', auth()->user()->zona)
            ->get();

            $query = DB::table('agendamiento');
            foreach($cobertura as $co) {
                $query->orWhere('ciudad', '=', $co->ciudad);
                $query->where('situacion', '=', 'enviado');
            }
            $query->orderBy('fecha', 'ASC');
            $query->orderBy('ciudad', 'ASC');
            $agendamiento = $query->paginate(5);

            $query2 = DB::table('agendamiento');
            foreach($cobertura as $co) {
                $query2->orWhere('ciudad', '=', $co->ciudad);
                $query2->where('situacion', '=', 'enviado');
            }
            $query2->orderBy('fecha', 'ASC');
            $query2->orderBy('ciudad', 'ASC');
            $print = $query2->get();
        }

        $chofer = DB::table('choferes')
        ->orderBy('nombre', 'ASC')
        ->get();

        $user = DB::table('users')
        ->select('zona')
        ->get();

        $desde = $request->desde;
        $hasta = $request->hasta;


        return view('back.reportes.vistaReportes', compact('agendamiento', 'chofer', 'user', 'print', 'zona', 'desde', 'hasta'));
    }

    public function buscarAgendamientosReportes(Request $request) 
    {
        $zona = $request->select;
        $desde = $request->desde;
        $hasta = $request->hasta;
        $cobertura = DB::table('cobertura')
        ->where('titulo', '=', $request->select)
        ->get();

        if(($request->buscador == null) || ($request->buscador == 'null')) {
            if($request->select == 'ver todo') {
                
                $query = DB::table('agendamiento');
                if(($request->desde == null) || ($request->hasta == null)) {

                } else {
                    $query->whereBetween('agendamiento.fecha', [$request->desde, $request->hasta]);
                }
                if($request->asignado == 'ver todo') {

                } else {
                    $query->orWhere('personal_asignado', '=', $request->asignado);
                }
                
                $query->where('situacion', '=', 'enviado');
                $query->orderBy('fecha', 'ASC');
                $query->orderBy('ciudad', 'ASC');
                $agendamiento = $query->paginate(5);


                $query2 = DB::table('agendamiento');
                if(($request->desde == null) || ($request->hasta == null)) {

                } else {
                    $query2->whereBetween('agendamiento.fecha', [$request->desde, $request->hasta]);
                }
                if($request->asignado == 'ver todo') {

                } else {
                    $query->orWhere('personal_asignado', '=', $request->asignado);
                }
                $query2->where('situacion', '=', 'enviado');
                $query2->orderBy('fecha', 'ASC');
                $query2->orderBy('ciudad', 'ASC');
                $print = $query2->get();

            } else {

                $query = DB::table('agendamiento');
                foreach($cobertura as $co) {
                    $query->orWhere('ciudad', '=', $co->ciudad);
                    $query->where('situacion', '=', 'enviado');
                    if($request->asignado == 'ver todo') {

                    } else {
                        $query->where('personal_asignado', '=', $request->asignado);
                    }
                    
                    if(($request->desde == null) || ($request->hasta == null)) {

                    } else {
                        $query->whereBetween('agendamiento.fecha', [$request->desde, $request->hasta]);
                        //$query->where('fecha', '=', $request->desde);
                    }
                    
                }
                $query->orderBy('fecha', 'ASC');
                $query->orderBy('ciudad', 'ASC');
                $agendamiento = $query->paginate(5);

                $query2 = DB::table('agendamiento');
                foreach($cobertura as $co) {
                    $query2->orWhere('ciudad', '=', $co->ciudad);
                    $query2->where('situacion', '=', 'enviado');
                    if($request->asignado == 'ver todo') {

                    } else {
                        $query2->where('personal_asignado', '=', $request->asignado);
                    }
                    if(($request->desde == null) || ($request->hasta == null)) {

                    } else {
                        $query2->whereBetween('agendamiento.fecha', [$request->desde, $request->hasta]);
                        //$query2->where('fecha', '=', $request->desde);
                    }
                    
                }
                $query2->orderBy('fecha', 'ASC');
                $query2->orderBy('ciudad', 'ASC');
                $print = $query2->get();

            }
        } else {
            if($request->select == 'ver todo') {

                $query = DB::table('agendamiento');
                $query->where('nombre', 'LIKE', '%'.$request->buscador.'%');
                if(($request->desde == null) || ($request->hasta == null)) {

                } else {
                    $query->whereBetween('agendamiento.fecha', [$request->desde, $request->hasta]);
                }
                if($request->asignado == 'ver todo') {

                } else {
                    $query->where('personal_asignado', '=', $request->asignado);
                }
                
                $query->where('situacion', '=', 'enviado');
                $query->orderBy('fecha', 'ASC');
                $query->orderBy('ciudad', 'ASC');
                $agendamiento = $query->paginate(5);

                $query2 = DB::table('agendamiento');
                $query2->where('nombre', 'LIKE', '%'.$request->buscador.'%');
                if($request->asignado == 'ver todo') {

                } else {
                    $query2->where('personal_asignado', '=', $request->asignado);
                }
                if(($request->desde == null) || ($request->hasta == null)) {

                } else {
                    $query2->whereBetween('agendamiento.fecha', [$request->desde, $request->hasta]);
                }
                
                $query2->where('situacion', '=', 'enviado');
                $query2->orderBy('fecha', 'ASC');
                $query2->orderBy('ciudad', 'ASC');
                $print = $query2->get();
            } else {
                $query = DB::table('agendamiento');
                foreach($cobertura as $co) {
                    $query->orWhere('ciudad', 'LIKE', '%'.$co->ciudad.'%');
                    $query->where('nombre', 'LIKE', '%'.$request->buscador.'%');
                    $query->where('situacion', '=', 'enviado');
                    if($request->asignado == 'ver todo') {

                    } else {
                        $query->where('personal_asignado', '=', $request->asignado);
                    }
                    if(($request->desde == null)) {

                    } else {
                        $query->whereBetween('agendamiento.fecha', [$request->desde, $request->hasta]);
                        //$query->where('fecha', '=', $request->desde);
                    }
                    
                }
                $query->orderBy('fecha', 'ASC');
                $query->orderBy('ciudad', 'ASC');
                $agendamiento = $query->paginate(5);

                $query2 = DB::table('agendamiento');
                foreach($cobertura as $co) {
                    $query2->orWhere('ciudad', 'LIKE', '%'.$co->ciudad.'%');
                    $query2->where('nombre', 'LIKE', '%'.$request->buscador.'%');
                    $query2->where('situacion', '=', 'enviado');
                    
                    if(($request->desde == null)) {

                    } else {
                        $query2->whereBetween('agendamiento.fecha', [$request->desde, $request->hasta]);
                        //$query2->where('fecha', '=', $request->desde);
                    }
                    if($request->asignado == 'ver todo') {

                    } else {
                        $query2->where('personal_asignado', '=', $request->asignado);
                    }
                    
                }
                $query2->orderBy('fecha', 'ASC');
                $query2->orderBy('ciudad', 'ASC');
                $print = $query2->get();

            }
        }

        return view('back.reportes.tablaReportes', compact('agendamiento', 'print', 'zona', 'desde', 'hasta'));
    }

    public function zonaAgendamiento(Request $request) 
    {
        $ciudad = DB::table('zona_ciudad')
        ->orderBy('ciudad', 'ASC')
        ->orderBy('nombre', 'ASC')
        ->get();

        $localidad = DB::table('zona_localidad')
        ->join('zona_ciudad', 'zona_ciudad.id', 'zona_localidad.id_zona_ciudad')
        ->select('zona_localidad.id', 
                'zona_localidad.id_zona_ciudad', 
                'zona_localidad.localidad', 
                'zona_ciudad.nombre', 
                'zona_ciudad.ciudad')
        ->orderBy('zona_ciudad.ciudad', 'ASC')
        ->orderBy('zona_ciudad.nombre', 'ASC')
        ->orderBy('zona_localidad.localidad', 'ASC')
        ->get();

        return view('back.zona.zonaAgendamiento', compact('ciudad', 'localidad'));
    }

    public function agregarZonaCiudad(Request $request) 
    {
        $ciudad = new ZonaCiudad();
        $ciudad->nombre = $request->nombre; 
        $ciudad->ciudad = $request->ciudad;
        $ciudad->save();
    }

    public function editarZonaCiudad(Request $request) 
    {
        $ciudad = ZonaCiudad::whereid($request->id)->firstOrFail();
        $ciudad->nombre = $request->nombre; 
        $ciudad->ciudad = $request->ciudad;
        $ciudad->save();
    }

    public function eliminarZonaCiudad(Request $request) 
    {
        $ciudad = ZonaCiudad::whereid($request->id)->firstOrFail();
        $ciudad->delete();
    }

    public function agregarZona(Request $request) 
    {
        $localidad = new ZonaLocalidad();
        $localidad->id_zona_ciudad = $request->id_ciudad;
        $localidad->localidad = $request->localidad; 
        $localidad->save();
    }

    public function enviarParaEditarLocalidad(Request $request) 
    {
        $localidad = DB::table('zona_localidad')
        ->join('zona_ciudad', 'zona_ciudad.id', 'zona_localidad.id_zona_ciudad')
        ->select('zona_localidad.id', 
                'zona_localidad.id_zona_ciudad', 
                'zona_localidad.localidad', 
                'zona_ciudad.nombre', 
                'zona_ciudad.ciudad')
        ->where('zona_localidad.id', '=', $request->id)
        ->first();

        return compact('localidad');
    }

    public function editarLocalidad(Request $request) 
    {
        $localidad = ZonaLocalidad::whereid($request->id)->firstOrFail();
        $localidad->id_zona_ciudad = $request->id_ciudad;
        $localidad->localidad = $request->localidad; 
        $localidad->save();
    }

    public function eliminarLocalidad(Request $request) 
    {
        $localidad = ZonaLocalidad::whereid($request->id)->firstOrFail(); 
        $localidad->delete();
    }

    public function buscarZonaSelect(Request $request) 
    {
        $ciudad = DB::table('zona_ciudad')
        ->where('ciudad', '=', $request->ciudad)
        ->orderBy('nombre', 'ASC')
        ->get();

        return compact('ciudad');
    }

    public function buscarAgendamientoPorZona(Request $request) 
    {
        $ZonaSeleccionada = DB::Table('zona_ciudad')
        ->where('id', '=', $request->localidad)
        ->first();

        $zona = $ZonaSeleccionada->nombre;

        $fecha = $request->desde;

        $localidad = DB::table('zona_localidad')
        ->where('id_zona_ciudad', '=', $request->localidad)
        ->get(); 

        $query = DB::table('agendamiento');
        foreach($localidad as $l) {
            $query->orwhere('barrio', '=', $l->localidad);
            $query->where('fecha', '=', $fecha);
        }
        //$query->where('situacion', '=', 'enviado');
        $query->orderBy('fecha', 'ASC');
        $query->orderBy('ciudad', 'ASC');
        $agendamiento = $query->paginate(10);

        

        // TABLA DE IMPRESION

        $query2 = DB::table('agendamiento');
        foreach($localidad as $l) {
            $query2->orwhere('barrio', '=', $l->localidad);
            $query->where('fecha', '=', $fecha);
        }
        //$query2->where('situacion', '=', 'enviado');
        $query2->orderBy('fecha', 'ASC');
        $query2->orderBy('ciudad', 'ASC');
        $print = $query2->get();

        return view('back.agendamiento.tablaAgendamiento', compact('agendamiento', 'print', 'zona', 'fecha'));
    }

}
