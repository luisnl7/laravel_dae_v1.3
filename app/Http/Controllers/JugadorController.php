<?php

namespace App\Http\Controllers;

use App\Models\Jugador;
use App\Models\Equipo;
use Illuminate\Http\Request;
use PDF;

class JugadorController extends Controller
{
    public function index(Equipo $equipo)
    {
        $jugadores = $equipo->jugadores;
        return view('jugadores.index', compact('jugadores', 'equipo'));
    }

    public function create(Equipo $equipo)
    {
        return view('jugadores.create', compact('equipo'));
    }

    public function store(Request $request, Equipo $equipo)
    {
        $equipo->jugadores()->create($request->all());

        return redirect()->route('equipos.jugadores.index', $equipo)
                        ->with('success', 'Jugador creado correctamente.');
    }

    public function edit(Equipo $equipo, Jugador $jugador)
    {
        return view('jugadores.edit', compact('jugador', 'equipo'));
    }

    public function update(Request $request, Equipo $equipo, Jugador $jugador)
    {
        $data = $request->validate([
            'nombre_jugador' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'nullable|string|max:255',
            'ciudad_jugador' => 'nullable|string',
            'posicion_jugador' => 'nullable|string',
            'telefono' => 'nullable|string',
            'email' => 'nullable|email|unique:jugadores,email,' . $jugador->id,
            'matricula' => 'nullable|string|unique:jugadores,matricula,' . $jugador->id,
            'fecha_nacimiento' => 'nullable|date',
            'peso_jugador' => 'nullable|numeric',
            'altura_jugador' => 'nullable|numeric',
            'lateralidad_jugador' => 'required',
            'dorsal_jugador' => 'nullable|integer',
            'genero' => 'required',
            'carrera' => 'required',
            'turno' => 'required',
            'foto_perfil' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('foto_perfil')) {
            $data['foto_perfil'] = $request->file('foto_perfil')->store('jugadores', 'public');
        }

        $jugador->update($data);

        return redirect()->route('equipos.jugadores.index', $equipo)
                        ->with('success', 'Jugador actualizado.');
    }

    public function destroy(Equipo $equipo, Jugador $jugador)
    {
        $jugador->delete();

        return redirect()->route('equipos.jugadores.index', $equipo)
                        ->with('success', 'Jugador eliminado.');
    }

    public function exportpdf(Equipo $equipo)
    {
        $jugadores = $equipo->jugadores;
        $pdf = PDF::loadView('jugadores.exportpdf', compact('jugadores', 'equipo'));
        return $pdf->download("jugadores_equipo_{$equipo->id}.pdf");
    }
}
