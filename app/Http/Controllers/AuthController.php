<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function mostrarLogin()
    {
        if (session()->has('usuario_id')) {
            return redirect('/');
        }

        return view('login');
    }

    public function iniciarSesion(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $usuario = DB::table('usuarios')
            ->where('email', $request->input('email'))
            ->first();

        if (! $usuario) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Correo o contraseña incorrectos.');
        }

        if (isset($usuario->activo) && (int) $usuario->activo !== 1) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Este usuario se encuentra inactivo.');
        }

        $hash = (string) ($usuario->password_hash ?? '');
        $claveIngresada = (string) $request->input('password');

        $passwordValida = false;
        if ($hash !== '') {
            $passwordValida = Hash::check($claveIngresada, $hash) || password_verify($claveIngresada, $hash);

            if (! $passwordValida && hash_equals($hash, $claveIngresada)) {
                $passwordValida = true;
            }
        }

        if (! $passwordValida) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Correo o contraseña incorrectos.');
        }

        session([
            'usuario_id' => $usuario->id,
            'usuario_nombre' => $usuario->nombre_completo ?? $usuario->email,
            'usuario_rol' => $usuario->rol ?? 'usuario',
            'usuario_email' => $usuario->email,
        ]);

        $request->session()->regenerate();

        return redirect('/');
    }

    public function cerrarSesion(Request $request)
    {
        $request->session()->forget([
            'usuario_id',
            'usuario_nombre',
            'usuario_rol',
            'usuario_email',
        ]);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}