<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\UsersDirecciones;

class AuthController extends Controller
{
    public function showRegistro()
    {
        return view('page.registro');
    }

    public function registro(Request $request)
    {
        // Normalizar email (minúsculas y trim)
        $request->merge([
            'email' => Str::lower(trim($request->input('email'))),
        ]);

        // VALIDACIÓN COMPLETA
        $validated = $request->validate([
            // Usuario
            'empresa'   => ['required','string','max:255'],
            'name'      => ['required','string','max:255'],
            'documento' => ['required','string','max:50'],
            'telefono'  => [
                'required','string','max:20',
                // PY: 09XXXXXXXX (7–8 dígitos luego del 9), permite con o sin 0 inicial
                'regex:/^0?9\d{7,8}$/',
            ],
            'email'     => ['required','string','email','max:255', Rule::unique('users','email')],
            'password'  => ['required','string','min:8','confirmed'],
            'password_confirmation' => ['required'],

            // Dirección
            'ciudad'    => ['required','string','max:120'],
            'barrio'    => ['required','string','max:120'],
            'direccion' => ['required','string','max:255'],
            // Coords: si usás mapa, pedilas como numéricas (o dejalas nullable si no siempre hay)
            'lat'       => ['nullable','numeric','between:-90,90'],
            'lng'       => ['nullable','numeric','between:-180,180'],
            'ciudad' => [
                'required',
                'string',
                Rule::exists('zona_ciudad', 'ciudad'), // valida que exista en la columna "ciudad" de la tabla "zona_ciudad"
            ],
            'barrio' => [
                'required',
                'string',
                Rule::exists('zona_localidad', 'localidad'), // valida que exista en la columna "localidad" de "zona_localidad"
            ],
        ], [
            // Mensajes claros
            'empresa.required'                  => 'El nombre de la empresa es obligatorio.',
            'name.required'                     => 'El nombre es obligatorio.',
            'documento.required'                => 'El documento es obligatorio.',
            'telefono.required'                 => 'El número de teléfono es obligatorio.',
            'telefono.regex'                    => 'Ingresá un teléfono válido de Paraguay (ej: 0981123456).',
            'email.required'                    => 'El correo electrónico es obligatorio.',
            'email.email'                       => 'Ingresá un correo electrónico válido.',
            'email.unique'                      => 'Este correo ya está registrado.',
            'password.required'                 => 'La contraseña es obligatoria.',
            'password.min'                      => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed'                => 'La confirmación no coincide con la contraseña.',
            'password_confirmation.required'    => 'Confirmá tu contraseña.',
            'ciudad.required'                   => 'La ciudad es obligatoria.',
            'barrio.required'                   => 'El barrio es obligatorio.',
            'direccion.required'                => 'La dirección es obligatoria.',
            'lat.numeric'                       => 'La latitud debe ser numérica.',
            'lng.numeric'                       => 'La longitud debe ser numérica.',
            'ciudad.required'                   => 'La ciudad es obligatoria.',
            'ciudad.exists'                     => 'La ciudad seleccionada no es válida.',
            'barrio.required'                   => 'El barrio es obligatorio.',
            'barrio.exists'                     => 'El barrio seleccionado no es válido.',  
        ]);

        // (Opcional) Si querés validar contra tablas:
        // 'ciudad' => [Rule::exists('zona_ciudad','ciudad')],
        // 'barrio' => [Rule::exists('zona_localidad','localidad')],

        // CREAR USUARIO
        $user = User::create([
            'name'            => $validated['name'],
            'email'           => $validated['email'],
            'password'        => Hash::make($validated['password']),
            'perfil'          => 'CLIENTE',
            'nombre_empresa'  => $validated['empresa'],
            'documento'       => $validated['documento'],
            'telefono'        => $validated['telefono'],
        ]);

        // CREAR DIRECCIÓN
        UsersDirecciones::create([
            'id_users'      => $user->id,
            'ciudad'        => $validated['ciudad'],
            'barrio'        => $validated['barrio'],
            'direccion'     => $validated['direccion'],
            'referencia'    => $request->input('referencia') ?? null,
            'lat'           => $validated['lat'] ?? null,
            'lng'           => $validated['lng'] ?? null,
            'principal'     => 1,
        ]);

        Auth::login($user);

        return redirect()->intended('/')->with('status', 'Registro exitoso. ¡Bienvenida!');
    }

    public function actualizarDatosUser(Request $request) 
    {
        $user = User::whereid($request->id)->firstOrFail(); 
        $user->update([
            'nombre_empresa' => $request->empresa_nombre,
            'name'           => $request->nombre,
            'documento'      => $request->documento,
            'telefono'       => $request->telefono,
        ]);
        return response()->json(['success' => 'Datos actualizados correctamente']);
    }

    public function agregarDireccion(Request $request) 
    {
        //dd($request->all());
        $user = User::whereid($request->id)->firstOrFail(); 
        UsersDirecciones::create([
            'id_users'      => $user->id,
            'ciudad'        => $request->ciudad,
            'barrio'        => $request->barrio,
            'direccion'     => $request->direccion,
            'referencia'    => $request->referencia ?? null,
            'lat'           => $request->lat ?? null,
            'lng'           => $request->lng ?? null,
            'principal'     => 0,
        ]);
        $direccion = UsersDirecciones::whereid_users($user->id)->get(); 

        $ciudad = DB::table('zona_ciudad')
        ->select('ciudad')
        ->groupBy('ciudad')
        ->orderby('ciudad', 'ASC')->get();
        // return response()->json(['success' => 'Dirección agregada correctamente']);
        return view('front.panel.tablaDirecciones', compact('direccion', 'ciudad'));

    }

    public function actualizarDireccionPrincipal(Request $request)
    {
        $request->validate([
            'id' => ['required','integer','exists:users_direcciones,id'],
        ]);

        $userId = auth()->id();

        // Verificar que la dirección pertenezca al usuario
        $dir = UsersDirecciones::where('id', $request->id)
            ->where('id_users', $userId)
            ->firstOrFail();

        DB::transaction(function () use ($userId, $dir) {
            // 1) Poner todas en 0
            UsersDirecciones::where('id_users', $userId)->update(['principal' => 0]);

            // 2) Marcar la seleccionada en 1
            $dir->update(['principal' => 1]);
        });

        // Recargar datos para redibujar la tabla
        $direccion = UsersDirecciones::where('id_users', $userId)
        ->orderBy('principal', 'desc')
        ->get();

        $ciudad = DB::table('zona_ciudad')->select('ciudad')->distinct()->orderBy('ciudad')->get();

        return view('front.panel.tablaDirecciones', [
            'direccion' => $direccion, // si tu vista espera 'direccion'
            'ciudad'    => $ciudad,
        ]);
    }
}


