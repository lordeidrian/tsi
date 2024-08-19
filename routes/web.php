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
            $agendamiento = DB::table('agendamiento')
            ->orderBy('fecha', 'ASC')
            ->paginate(10);
        } else {
            $agendamiento = DB::table('agendamiento')
            ->where('ciudad', 'LIKE', '%'.auth()->user()->zona.'%')
            ->orderBy('fecha', 'ASC')
            ->paginate(10);
        }

        $chofer = DB::table('choferes')
        ->orderBy('nombre', 'ASC')
        ->get();

        return view('back.agendamiento.vistaAgendamientos', compact('agendamiento', 'chofer'));
    })->name('dashboard');
});

Route::group(['middleware' => ['auth']], function () {

    Route::get('agencias', [BackController::class, 'vistaAgencias'])->name('back.agencias');

    Route::post('agregarAgencias', [BackController::class, 'agregarAgencias'])->name('back.agregarAgencias');

    Route::get('enviarEditarAgencia', [BackController::class, 'enviarEditarAgencia'])->name('back.enviarEditarAgencia');

    Route::post('editarAgencias', [BackController::class, 'editarAgencias'])->name('back.editarAgencias');

    Route::post('eliminarAgencia', [BackController::class, 'eliminarAgencia'])->name('back.eliminarAgencia');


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

    Route::get('usuario', [BackController::class, 'vistaUsuario'])->name('back.usuario');

    Route::post('agregarUsuario', [BackController::class, 'agregarUsuario'])->name('back.agregarUsuario');

    Route::post('editarUsuario', [BackController::class, 'editarUsuario'])->name('back.editarUsuario');

    Route::get('buscarUsuario', [BackController::class, 'buscarUsuario'])->name('back.buscarUsuario');

    Route::post('eliminarUsuario', [BackController::class, 'eliminarUsuario'])->name('back.eliminarUsuario');
});
