<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use App\Models\Torneo;
use App\Models\Equipo;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class GrupoController extends Controller
{
    public function index(Torneo $torneo)
    {
        $grupos = $torneo->grupos()->with('equipos')->get();
        return view('grupos.index', compact('grupos', 'torneo'));
    }

    public function create(Torneo $torneo)
    {
        $equipos = $torneo->equipos()->whereDoesntHave('grupos')->get();
        return view('grupos.create', compact('torneo', 'equipos'));
    }

    public function store(Request $request, Torneo $torneo)
    {
        $data = $request->validate([
            'nombre_grupo' => 'required|string|in:Grupo A,Grupo B,Grupo C,Grupo D',
            'equipos' => 'nullable|array',
            'equipos.*' => 'exists:equipos,id'
        ]);

        $grupo = $torneo->grupos()->create([
            'nombre_grupo' => $data['nombre_grupo']
        ]);

        if (!empty($data['equipos'])) {
            $grupo->equipos()->attach($data['equipos']);
        }

        return redirect()->route('torneos.grupos.index', $torneo)
                        ->with('success', 'Grupo creado correctamente.');
    }

    public function show(Torneo $torneo, Grupo $grupo)
    {
        $grupo->load('equipos.jugadores');
        return view('grupos.show', compact('grupo', 'torneo'));
    }

    public function edit(Torneo $torneo, Grupo $grupo)
    {
        $equiposDisponibles = $torneo->equipos()->whereDoesntHave('grupos', function($query) use ($grupo) {
            $query->where('grupos.id', '!=', $grupo->id);
        })->get();
        
        return view('grupos.edit', compact('grupo', 'torneo', 'equiposDisponibles'));
    }

    public function update(Request $request, Torneo $torneo, Grupo $grupo)
    {
        $data = $request->validate([
            'nombre_grupo' => 'required|string|in:Grupo A,Grupo B,Grupo C,Grupo D',
            'equipos' => 'nullable|array',
            'equipos.*' => 'exists:equipos,id'
        ]);

        $grupo->update(['nombre_grupo' => $data['nombre_grupo']]);

        if (isset($data['equipos'])) {
            $grupo->equipos()->sync($data['equipos']);
        }

        return redirect()->route('torneos.grupos.index', $torneo)
                        ->with('success', 'Grupo actualizado correctamente.');
    }

    public function destroy(Torneo $torneo, Grupo $grupo)
    {
        $grupo->equipos()->detach();
        $grupo->delete();

        return redirect()->route('torneos.grupos.index', $torneo)
                        ->with('success', 'Grupo eliminado correctamente.');
    }




    //public function exportpdf(Torneo $torneo)
    //{
    //    $grupos = $torneo->grupos()->with('equipos')->get();
    //    $pdf = Pdf::loadView('grupos.exportpdf', compact('grupos', 'torneo'));
    //    return $pdf->download("grupos_torneo_{$torneo->id}.pdf");
    //}

    public function exportpdf(Torneo $torneo)
    {
        $grupos = $torneo->grupos;
        
        $pdf = PDF::loadView('grupos.exportpdf', compact('torneo', 'grupos'));
        return $pdf->download('reporte-grupos-' . $torneo->nombre_torneo . '.pdf');
    }

    public function exportGrupoPdf(Torneo $torneo, Grupo $grupo)
    {
        $pdf = PDF::loadView('grupos.exportgrupo', compact('torneo', 'grupo'));
        return $pdf->download('reporte-grupo-' . $grupo->nombre_grupo . '.pdf');
    }





    // Método adicional para agregar equipos al grupo
    public function agregarEquipo(Request $request, Torneo $torneo, Grupo $grupo)
    {
        $request->validate([
            'equipo_id' => 'required|exists:equipos,id'
        ]);

        $grupo->equipos()->attach($request->equipo_id);

        return redirect()->back()->with('success', 'Equipo agregado al grupo.');
    }

    // Método adicional para remover equipos del grupo
    public function removerEquipo(Torneo $torneo, Grupo $grupo, Equipo $equipo)
    {
        $grupo->equipos()->detach($equipo->id);

        return redirect()->back()->with('success', 'Equipo removido del grupo.');
    }
}