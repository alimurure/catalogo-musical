<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    /**
     * Muestra el formulario de edición de perfil del usuario en sesión.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('user.perfil', compact('user'));
    }

    /**
     * Procesa la actualización de los datos básicos y/o contraseña.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validamos los datos entrantes de forma estricta
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed', // 'confirmed' busca un campo password_confirmation
        ]);

        // Actualizamos los datos básicos
        $user->name = $request->name;
        $user->email = $request->email;

        // Si el usuario escribió una nueva contraseña, la encriptamos antes de guardarla
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Tu perfil ha sido actualizado correctamente.');
    }
}