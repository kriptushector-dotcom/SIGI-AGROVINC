<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $usuarios = User::all();
        return view('usuarios.index', compact('usuarios'));
    }

    public function editPassword($id)
    {
        $usuario = User::findOrFail($id);
        return view('usuarios.password', compact('usuario'));
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ], [
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $usuario = User::findOrFail($id);
        $usuario->password = Hash::make($request->password);
        $usuario->save();

        return redirect('/usuarios')->with('success', 'Contraseña actualizada correctamente.');
    }
}