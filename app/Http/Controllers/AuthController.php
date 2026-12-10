<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $credenciales = $request->validate([
        'email' => [
            'required',
            'email',
        ],

        'password' => [
            'required',
            'string',
        ],
    ]);

    $usuario = \App\Models\User::where(
        'email',
        $credenciales['email']
    )->first();

    if (!$usuario) {
        return back()
            ->withErrors([
                'email' => 'Las credenciales no son correctas.',
            ])
            ->onlyInput('email');
    }

    if ($usuario->estaBloqueado()) {
        return back()
            ->withErrors([
                'email' => 'La cuenta se encuentra bloqueada.',
            ])
            ->onlyInput('email');
    }

    if (!$usuario->estaActivo()) {
        return back()
            ->withErrors([
                'email' => 'La cuenta no se encuentra activa.',
            ])
            ->onlyInput('email');
    }

    if (!Auth::attempt(
    $credenciales,
    $request->boolean('remember')
)) {
    $nuevosIntentos = $usuario->intentos_fallidos + 1;

    $actualizacion = [
        'intentos_fallidos' => $nuevosIntentos,
    ];

    if ($nuevosIntentos >= 5) {
        $actualizacion['estado'] = false;
        $actualizacion['estado_cuenta'] = 'Bloqueado';
        $actualizacion['bloqueado_hasta'] = now()->addMinutes(30);
    }

    $usuario->update($actualizacion);

    return back()
        ->withErrors([
            'email' => 'Las credenciales no son correctas.',
        ])
        ->onlyInput('email');
}

    $request->session()->regenerate();

    $usuario->update([
        'ultimo_acceso' => now(),
        'ultima_ip' => $request->ip(),
        'intentos_fallidos' => 0,
        'bloqueado_hasta' => null,
    ]);

    \App\Services\AuditoriaService::registrar(
        'INICIAR SESIÓN',
        'Autenticación',
        'El usuario inició sesión en el sistema.'
    );

    return redirect()
        ->intended(route('dashboard'));
}

    public function logout(Request $request)
    {
        \App\Services\AuditoriaService::registrar('CERRAR SESIÓN','Autenticación','El usuario cerró sesión.');
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
