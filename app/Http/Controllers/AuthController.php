<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Rol;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        $roles = Rol::all();
        return view('auth.login', compact('roles'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'rol_id' => 'required|exists:rol,id',
        ]);

        // Obtener el nombre del rol seleccionado
        $selectedRol = Rol::findOrFail($request->rol_id)->nombre_rol;

        // Intentar autenticación sin incluir rol_id en las credenciales
        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
            
            // Verificar si el usuario tiene el rol seleccionado
            if (!$user->hasRole($selectedRol)) {
                Auth::logout();
                return back()->withErrors([
                    'rol_id' => 'El rol seleccionado no corresponde a este usuario.',
                ]);
            }

            $request->session()->regenerate();
            
            // Redirección según rol
            switch ($selectedRol) {
                case 'Administrador':
                    return redirect()->intended(route('admin.dashboard'));
                case 'Coordinador':
                    return redirect()->intended(route('coordinator.dashboard'));
                case 'Estudiante':
                    return redirect()->intended(route('student.dashboard'));
                default:
                    return redirect()->intended('/');
            }
        }

        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no son correctas.',
        ]);
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}