<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PageController;
use App\Http\Controllers\BackController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $titulo = 'HOME';
    return view('front.principal.principal', compact('titulo'));
})->name('page.principal');

Route::get('nosotros', [PageController::class, 'vistaNosotros'])->name('page.vistaNosotros');

Route::get('servicios', [PageController::class, 'vistaServicios'])->name('page.vistaServicios');

Route::get('servicios/recepcion-y-envio-de-encomiendas', [PageController::class, 'vistaServiciosRecepcion'])->name('page.vistaServiciosRecepcion');

Route::get('servicios/recoleccion-de-encomiendas', [PageController::class, 'vistaServiciosRecoleccion'])->name('page.vistaServiciosRecoleccion');

Route::get('servicios/entregas-en-agencias', [PageController::class, 'vistaServiciosAgencias'])->name('page.vistaServiciosAgencias');

Route::get('servicios/entregas-en-puerta', [PageController::class, 'vistaServiciosPuerta'])->name('page.vistaServiciosPuerta');

Route::get('servicios/atencion-al-cliente', [PageController::class, 'vistaServiciosAtencion'])->name('page.vistaServiciosAtencion');

Route::get('servicios/innovacion-y-tecnologia', [PageController::class, 'vistaServiciosInnovacion'])->name('page.vistaServiciosInnovacion');

Route::get('rutas-y-frecuencias', [PageController::class, 'vistaRutas'])->name('page.vistaRutas');

Route::get('buscarAgencias', [PageController::class, 'buscarAgencias'])->name('page.buscarAgencias');

Route::get('contacto', [PageController::class, 'vistaContacto'])->name('page.vistaContacto');

Route::get('agendamiento', [PageController::class, 'vistaAgendamiento'])->name('page.vistaAgendamiento');

Route::get('buscarCiudadAgendamiento', [PageController::class, 'buscarCiudadAgendamiento'])->name('page.buscarCiudadAgendamiento');

Route::post('agregarAgendamiento', [PageController::class, 'agregarAgendamiento'])->name('page.agregarAgendamiento');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {

        // $ciudad = DB::table('ciudades')
        // ->orderBy('nombre', 'ASC')
        // ->get();

        // $agencia = DB::table('agencias')
        // ->orderBy('nombre', 'ASC')
        // ->get();

        if(auth()->user()->perfil == 'SUPERADMIN') {
            $zona = 'TODA LA ZONA';

            $agendamiento = DB::table('agendamiento')
            //->where('situacion', '=', 'pendiente')
            ->where('fecha', '=', date('Y-m-d'))
            ->orderBy('fecha', 'ASC')
            ->orderBy('ciudad', 'ASC')
            ->paginate(10);

            $print = DB::table('agendamiento')
            //->where('situacion', '=', 'pendiente')
            ->where('fecha', '=', date('Y-m-d'))
            ->orderBy('fecha', 'ASC')
            ->orderBy('ciudad', 'ASC')
            ->get();

            $ciudad = DB::table('zona_ciudad')
            ->select('ciudad')
            ->groupBy('ciudad')
            ->orderby('ciudad', 'ASC')->get();

        } else {
            $zona = auth()->user()->zona;
            $cobertura = DB::table('cobertura')
            ->where('titulo', '=', auth()->user()->zona)
            ->get();

            $query = DB::table('agendamiento');
            $query->where('fecha', '=', date('Y-m-d'));
            foreach($cobertura as $co) {
                $query->orWhere('ciudad', '=', $co->ciudad);
                //$query->where('situacion', '=', 'pendiente');
            }
            $query->orderBy('fecha', 'ASC');
            $query->orderBy('ciudad', 'ASC');
            $agendamiento = $query->paginate(10);

            $query2 = DB::table('agendamiento');
            $query2->where('fecha', '=', date('Y-m-d'));
            foreach($cobertura as $co) {
                $query2->orWhere('ciudad', '=', $co->ciudad);
                //$query2->where('situacion', '=', 'pendiente');
            }
            $query2->orderBy('fecha', 'ASC');
            $query2->orderBy('ciudad', 'ASC');
            $print = $query2->get();

            $ciudad = DB::table('zona_ciudad')
            ->select('ciudad')
            ->groupBy('ciudad')
            ->orderby('ciudad', 'ASC')->get();
        }

        $chofer = DB::table('choferes')
        ->orderBy('nombre', 'ASC')
        ->get();

        $user = DB::table('users')
        ->select('zona')
        ->get();

        $fecha = date('Y-m-d');
        

        return view('back.agendamiento.vistaAgendamientos', compact('agendamiento', 'chofer', 'user', 'print', 'zona', 'fecha', 'ciudad'));
    })->name('dashboard');
});

Route::group(['middleware' => ['auth']], function () {

    Route::get('agencias', [BackController::class, 'vistaAgencias'])->name('back.agencias');

    Route::post('agregarAgencias', [BackController::class, 'agregarAgencias'])->name('back.agregarAgencias');

    Route::get('enviarEditarAgencia', [BackController::class, 'enviarEditarAgencia'])->name('back.enviarEditarAgencia');

    Route::post('editarAgencias', [BackController::class, 'editarAgencias'])->name('back.editarAgencias');

    Route::post('eliminarAgencia', [BackController::class, 'eliminarAgencia'])->name('back.eliminarAgencia');
 

    // AGENDAMIENTO
    Route::get('agendamientos', [BackController::class, 'vistaAgendamientos'])->name('back.agendamientos');

    Route::get('buscarAgendamientos', [BackController::class, 'buscarAgendamientos'])->name('back.buscarAgendamientos');

    Route::post('agrgarChofer', [BackController::class, 'agrgarChofer'])->name('back.agrgarChofer');

    Route::post('modificarChoferes', [BackController::class, 'modificarChoferes'])->name('back.modificarChoferes');

    Route::post('eliminarChoferes', [BackController::class, 'eliminarChoferes'])->name('back.eliminarChoferes');

    Route::get('enviarAsignacion', [BackController::class, 'enviarAsignacion'])->name('back.enviarAsignacion');

    Route::post('modificarSituacionAgendamiento', [BackController::class, 'modificarSituacionAgendamiento'])->name('back.modificarSituacionAgendamiento');

    Route::get('buscar_agendamiento', [BackController::class, 'buscar_agendamiento'])->name('back.buscar_agendamiento');

    Route::post('editar_agendamiento', [BackController::class, 'editar_agendamiento'])->name('back.editar_agendamiento');

    Route::post('eliminar_agendamiento', [BackController::class, 'eliminar_agendamiento'])->name('back.eliminar_agendamiento');

    Route::get('agregarAgendamientoModal', [BackController::class, 'agregarAgendamientoModal'])->name('back.agregarAgendamientoModal');

    Route::post('agregar_agendamiento_modal', [BackController::class, 'agregar_agendamiento_modal'])->name('back.agregar_agendamiento_modal');

    Route::get('buscarPorZona', [BackController::class, 'buscarPorZona'])->name('back.buscarPorZona');

    Route::post('asignarPersonal', [BackController::class, 'asignarPersonal'])->name('back.asignarPersonal');

    Route::get('buscarZonaSelect', [BackController::class, 'buscarZonaSelect'])->name('back.buscarZonaSelect');

    Route::get('buscarAgendamientoPorZona', [BackController::class, 'buscarAgendamientoPorZona'])->name('back.buscarAgendamientoPorZona');



    // ZONA PARA AGENDAMIENTO
    Route::get('zonaAgendamiento', [BackController::class, 'zonaAgendamiento'])->name('back.zonaAgendamiento');

    Route::post('agregarZonaCiudad', [BackController::class, 'agregarZonaCiudad'])->name('back.agregarZonaCiudad');

    Route::post('editarZonaCiudad', [BackController::class, 'editarZonaCiudad'])->name('back.editarZonaCiudad');

    Route::post('eliminarZonaCiudad', [BackController::class, 'eliminarZonaCiudad'])->name('back.eliminarZonaCiudad');
    
    Route::post('agregarZona', [BackController::class, 'agregarZona'])->name('back.agregarZona');

    Route::post('eliminarLocalidad', [BackController::class, 'eliminarLocalidad'])->name('back.eliminarLocalidad');

    Route::get('enviarParaEditarLocalidad', [BackController::class, 'enviarParaEditarLocalidad'])->name('back.enviarParaEditarLocalidad');

    Route::post('editarLocalidad', [BackController::class, 'editarLocalidad'])->name('back.editarLocalidad');
    

    Route::get('usuario', [BackController::class, 'vistaUsuario'])->name('back.usuario');

    Route::post('agregarUsuario', [BackController::class, 'agregarUsuario'])->name('back.agregarUsuario');

    Route::post('editarUsuario', [BackController::class, 'editarUsuario'])->name('back.editarUsuario');

    Route::get('buscarUsuario', [BackController::class, 'buscarUsuario'])->name('back.buscarUsuario');

    Route::post('eliminarUsuario', [BackController::class, 'eliminarUsuario'])->name('back.eliminarUsuario');

    Route::get('reportes', [BackController::class, 'vistaReportes'])->name('back.reportes');

    Route::get('buscarAgendamientosReportes', [BackController::class, 'buscarAgendamientosReportes'])->name('back.buscarAgendamientosReportes');
});
