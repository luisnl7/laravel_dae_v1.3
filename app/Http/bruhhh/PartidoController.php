<?php

namespace App\Http\Controllers;

use App\Models\Partido;
use App\Models\Jornada;
use Illuminate\Http\Request;
use PDF;

class PartidoController extends Controller
{
    public function index(Jornada $jornada)
    {
        $partidos = $jornada->partidos;
        return view('partidos.index', compact('partidos', 'jornada'));
    }

    public function create(Jornada $jornada)
    {
        return view('partidos.create', compact('jornada'));
    }

    public function store(Request $request, Jornada $jornada)
    {
        $jornada->partidos()->create($request->all());
        return redirect()->route('jornadas.partidos.index', $jornada)
                         ->with('success', 'Partido creado correctamente.');
    }

    public function edit(Jornada $jornada, Partido $partido)
    {
        return view('partidos.edit', compact('partido', 'jornada'));
    }

    public function update(Request $request, Jornada $jornada, Partido $partido)
    {
        $partido->update($request->all());
        return redirect()->route('jornadas.partidos.index', $jornada)
                         ->with('success', 'Partido actualizado.');
    }

    public function destroy(Jornada $jornada, Partido $partido)
    {
        $partido->delete();
        return redirect()->route('jornadas.partidos.index', $jornada)
                         ->with('success', 'Partido eliminado.');
    }

    public function exportpdf(Jornada $jornada)
    {
        $partidos = $jornada->partidos;
        $pdf = PDF::loadView('partidos.exportpdf', compact('partidos', 'jornada'));
        return $pdf->download("partidos_jornada_{$jornada->id}.pdf");
    }
}
