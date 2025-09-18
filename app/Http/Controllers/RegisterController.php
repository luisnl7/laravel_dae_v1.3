<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $roles = Rol::all();
        return view('auth.register', compact('roles'));
    }

    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'telefono' => 'required|string|max:15',
            'matricula' => 'required|string|max:20|unique:usuario',
            'email' => 'required|string|email|max:255|unique:usuario',
            'usuario' => 'required|string|max:50|unique:usuario',
            'password' => 'required|string|min:8|confirmed',
            'rol_id' => 'required|exists:rol,id',
            'cuatrimestre' => 'nullable|string|max:20',
            'turno' => 'nullable|string|max:20',
            'grupo' => 'nullable|string|max:10',
            'genero' => 'nullable|string|max:20',
            'nacionalidad' => 'nullable|string|max:50',
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        // Obtener el nombre del rol seleccionado
        $rol = Rol::findOrFail($validatedData['rol_id']);
        $rolNombre = $rol->nombre_rol;

        // Procesar la imagen si se subió
        if ($request->hasFile('foto_perfil')) {
            $path = $request->file('foto_perfil')->store('public/fotos_perfil');
            $validatedData['foto_perfil'] = str_replace('public/', '', $path);
        }

        $validatedData['password'] = Hash::make($validatedData['password']);
        $validatedData['rol'] = $rolNombre; // Establecer el campo rol según la selección

        $usuario = Usuario::create($validatedData);

        // Asignar el rol mediante la relación
        $usuario->roles()->attach($validatedData['rol_id']);

        Auth::login($usuario);
        return redirect()->route('home')->with('success', 'Registro exitoso. Bienvenido!');
    }
}