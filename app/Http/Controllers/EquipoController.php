<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Torneo;
use Illuminate\Http\Request;
use PDF;

class EquipoController extends Controller
{
    public function index(Torneo $torneo)
    {
        $equipos = $torneo->equipos;
        return view('equipos.index', compact('equipos', 'torneo'));
    }

    public function create(Torneo $torneo)
    {
        return view('equipos.create', compact('torneo'));
    }

    public function store(Request $request, Torneo $torneo)
    {
        $equipo = $torneo->equipos()->create($request->all());

        return redirect()->route('torneos.equipos.index', $torneo->id)
                        ->with('success', 'Equipo creado correctamente.');
    }

    public function edit(Torneo $torneo, Equipo $equipo)
    {
        return view('equipos.edit', compact('equipo', 'torneo'));
    }

    public function update(Request $request, Torneo $torneo, Equipo $equipo)
    {
        $data = $request->validate([
            'nombre_equipo' => 'required|string|max:255',
            'fundacion_equipo' => 'nullable|string',
            'uniforme_equipo' => 'nullable|string',
            'logo_equipo' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('logo_equipo')) {
            $data['logo_equipo'] = $request->file('logo_equipo')->store('logos_equipos', 'public');
        }

        $equipo->update($data);

        return redirect()->route('torneos.equipos.index', $torneo)->with('success', 'Equipo actualizado.');
    }

    public function destroy(Torneo $torneo, Equipo $equipo)
    {
        $equipo->delete();
        return redirect()->route('torneos.equipos.index', $torneo)->with('success', 'Equipo eliminado.');
    }

    public function exportpdf(Torneo $torneo)
    {
        $equipos = $torneo->equipos;
        $pdf = PDF::loadView('equipos.exportpdf', compact('equipos', 'torneo'));
        return $pdf->download("equipos_torneo_{$torneo->id}.pdf");
    }
}
