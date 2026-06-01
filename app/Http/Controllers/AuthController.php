<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión.
     */
    public function showLogin()
    {
        // Si el usuario ya está autenticado, lo redirige a su panel correspondiente
        if (Auth::check()) {
            return Auth::user()->role === 'admin' 
                ? redirect()->route('admin.generos.index') 
                : redirect()->route('user.catalogo');
        }

        return view('auth.login');
    }

    /**
     * Procesa el intento de inicio de sesión manual.
     */
    public function login(Request $request)
    {
        // Validamos las credenciales enviadas desde el formulario
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Intentamos autenticar de forma manual con las credenciales (RF-Autenticación Manual)
        if (Auth::attempt($credentials)) {
            // Regeneramos la sesión para evitar ataques de fijación de sesión
            $request->session()->regenerate();
            
            // RF-26: Redirección inteligente basada en el rol del usuario
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.generos.index');
            }
            
            return redirect()->route('user.catalogo');
        }

        // RF-27 y RF-50: Mensaje de error genérico para seguridad (no da pistas técnicas)
        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    /**
     * Cierra la sesión del usuario de forma segura.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidamos y regeneramos el token de la sesión por seguridad
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}