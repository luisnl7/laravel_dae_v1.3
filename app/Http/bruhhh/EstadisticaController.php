<?php

namespace App\Http\Controllers;

use App\Models\Estadistica;
use App\Models\Torneo;
use Illuminate\Http\Request;
use PDF;

class EstadisticaController extends Controller
{
    public function index(Torneo $torneo)
    {
        $estadisticas = $torneo->estadisticas;
        return view('estadisticas.index', compact('estadisticas', 'torneo'));
    }

    public function create(Torneo $torneo)
    {
        return view('estadisticas.create', compact('torneo'));
    }

    public function store(Request $request, Torneo $torneo)
    {
        $torneo->estadisticas()->create($request->all());
        return redirect()->route('torneos.estadisticas.index', $torneo)
                         ->with('success', 'Estadística creada correctamente.');
    }

    public function edit(Torneo $torneo, Estadistica $estadistica)
    {
        return view('estadisticas.edit', compact('estadistica', 'torneo'));
    }

    public function update(Request $request, Torneo $torneo, Estadistica $estadistica)
    {
        $estadistica->update($request->all());
        return redirect()->route('torneos.estadisticas.index', $torneo)
                         ->with('success', 'Estadística actualizada.');
    }

    public function destroy(Torneo $torneo, Estadistica $estadistica)
    {
        $estadistica->delete();
        return redirect()->route('torneos.estadisticas.index', $torneo)
                         ->with('success', 'Estadística eliminada.');
    }

    public function exportpdf(Torneo $torneo)
    {
        $estadisticas = $torneo->estadisticas;
        $pdf = PDF::loadView('estadisticas.exportpdf', compact('estadisticas', 'torneo'));
        return $pdf->download("estadisticas_torneo_{$torneo->id}.pdf");
    }
}
