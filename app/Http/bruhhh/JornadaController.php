<?php

namespace App\Http\Controllers;

use App\Models\Jornada;
use App\Models\Torneo;
use Illuminate\Http\Request;
use PDF;

class JornadaController extends Controller
{
    public function index(Torneo $torneo)
    {
        $jornadas = $torneo->jornadas;
        return view('jornadas.index', compact('jornadas', 'torneo'));
    }

    public function create(Torneo $torneo)
    {
        return view('jornadas.create', compact('torneo'));
    }

    public function store(Request $request, Torneo $torneo)
    {
        $torneo->jornadas()->create($request->all());
        return redirect()->route('torneos.jornadas.index', $torneo)
                         ->with('success', 'Jornada creada correctamente.');
    }

    public function edit(Torneo $torneo, Jornada $jornada)
    {
        return view('jornadas.edit', compact('jornada', 'torneo'));
    }

    public function update(Request $request, Torneo $torneo, Jornada $jornada)
    {
        $jornada->update($request->all());
        return redirect()->route('torneos.jornadas.index', $torneo)
                         ->with('success', 'Jornada actualizada.');
    }

    public function destroy(Torneo $torneo, Jornada $jornada)
    {
        $jornada->delete();
        return redirect()->route('torneos.jornadas.index', $torneo)
                         ->with('success', 'Jornada eliminada.');
    }

    public function exportpdf(Torneo $torneo)
    {
        $jornadas = $torneo->jornadas;
        $pdf = PDF::loadView('jornadas.exportpdf', compact('jornadas', 'torneo'));
        return $pdf->download("jornadas_torneo_{$torneo->id}.pdf");
    }
}
