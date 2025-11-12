<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user && $user->perfil === 'SUPERADMIN') {
            return redirect()->intended('/dashboard');
        }

        // CLIENTE o cualquier otro perfil
        return redirect()->intended('/');
    }
}
