<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsuariosExport;
use PDF;

class AdminUsuariosController extends Controller
{
    public function index(Request $request)
    {
        $query = Usuario::where('rol', 'Administrador');

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('fecharegistro', [$request->from, $request->to]);
        }

        if ($request->filled('orden')) {
            $query->orderBy('nombre', $request->orden);
        }

        $usuarios = $query->paginate(11);

        return view('adminusuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = Rol::all();
        return view('adminusuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'apellido_paterno' => 'required|string',
            'apellido_materno' => 'required|string',
            'telefono' => 'required|string',
            'matricula' => 'required|unique:usuario',
            'email' => 'required|email|unique:usuario',
            'usuario' => 'required|unique:usuario',
            'password' => 'required|min:6',
            'rol_id' => 'required|exists:rol,id',
            'foto_perfil' => 'nullable|image|max:2048'
        ]);

        // Obtener el rol seleccionado
        $rol = Rol::findOrFail($request->rol_id);

        $data = $request->all();
        $data['password'] = Hash::make($request->password);
        $data['rol'] = $rol->nombre_rol; // Usar el nombre del rol seleccionado

        if ($request->hasFile('foto_perfil')) {
            $data['foto_perfil'] = $request->file('foto_perfil')->store('perfiles', 'public');
        }

        $usuario = Usuario::create($data);
        $usuario->roles()->attach($request->rol_id);

        return redirect()->route('adminusuarios.index')->with('success', 'Usuario administrador creado correctamente.');
    }

    public function edit($id)
    {
        $usuario = Usuario::findOrFail($id);
        $roles = Rol::all();
        return view('adminusuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string',
            'apellido_paterno' => 'required|string',
            'apellido_materno' => 'required|string',
            'telefono' => 'required|string',
            'matricula' => 'required|unique:usuario,matricula,' . $id,
            'email' => 'required|email|unique:usuario,email,' . $id,
            'usuario' => 'required|unique:usuario,usuario,' . $id,
            'password' => 'nullable|min:6',
            'rol_id' => 'required|exists:rol,id',
            'foto_perfil' => 'nullable|image|max:2048'
        ]);

        // Obtener el rol seleccionado
        $rol = Rol::findOrFail($request->rol_id);

        $usuario->fill($request->except(['password', 'foto_perfil']));
        $usuario->rol = $rol->nombre_rol; // Actualizar el campo rol

        if ($request->filled('password')) {
            $usuario->password = Hash::make($request->password);
        }

        if ($request->hasFile('foto_perfil')) {
            if ($usuario->foto_perfil) {
                Storage::disk('public')->delete($usuario->foto_perfil);
            }
            $usuario->foto_perfil = $request->file('foto_perfil')->store('perfiles', 'public');
        }

        $usuario->save();
        
        // Sincronizar roles (elimina los anteriores y agrega el nuevo)
        $usuario->roles()->sync([$request->rol_id]);

        return redirect()->route('adminusuarios.index')->with('success', 'Usuario administrador actualizado correctamente.');
    }

    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);
        
        // Eliminar relación de roles primero
        $usuario->roles()->detach();
        
        if ($usuario->foto_perfil) {
            Storage::disk('public')->delete($usuario->foto_perfil);
        }
        
        $usuario->delete();

        return redirect()->route('adminusuarios.index')->with('success', 'Usuario administrador eliminado correctamente.');
    }

    public function export($format)
    {
        $export = new UsuariosExport('Administrador');

        if ($format === 'pdf') {
            $usuarios = Usuario::where('rol', 'Administrador')->get();
            $pdf = PDF::loadView('adminusuarios.export-pdf', compact('usuarios'));
            return $pdf->download('administradores.pdf');
        }

        return Excel::download($export, 'administradores.' . $format);
    }
}