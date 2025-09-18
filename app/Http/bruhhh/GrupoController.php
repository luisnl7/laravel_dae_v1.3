<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use App\Models\Torneo;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class GrupoController extends Controller
{
    public function index(Torneo $torneo)
    {
        $grupos = $torneo->grupos;
        return view('grupos.index', compact('grupos', 'torneo'));
    }

    public function create(Torneo $torneo)
    {
        return view('grupos.create', compact('torneo'));
    }

    public function store(Request $request, Torneo $torneo)
    {
        $torneo->grupos()->create($request->all());
        return redirect()->route('torneos.grupos.index', $torneo)
                         ->with('success', 'Grupo creado correctamente.');
    }

    public function edit(Torneo $torneo, Grupo $grupo)
    {
        return view('grupos.edit', compact('grupo', 'torneo'));
    }

    public function update(Request $request, Torneo $torneo, Grupo $grupo)
    {
        $grupo->update($request->all());
        return redirect()->route('torneos.grupos.index', $torneo)
                         ->with('success', 'Grupo actualizado.');
    }

    public function destroy(Torneo $torneo, Grupo $grupo)
    {
        $grupo->delete();
        return redirect()->route('torneos.grupos.index', $torneo)
                         ->with('success', 'Grupo eliminado.');
    }

    public function exportPdf(Torneo $torneo)
    {
        $grupos = $torneo->grupos()->get();
        $pdf = Pdf::loadView('grupos.exportpdf', compact('torneo','grupos'));
        return $pdf->download("grupos_torneo_{$torneo->id}.pdf");
    }
}
