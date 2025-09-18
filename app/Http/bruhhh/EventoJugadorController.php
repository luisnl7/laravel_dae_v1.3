<?php

namespace App\Http\Controllers;

use App\Models\EventoJugador;
use App\Models\Partido;
use Illuminate\Http\Request;
use PDF;

class EventoJugadorController extends Controller
{
    public function index(Partido $partido)
    {
        $eventos = $partido->eventos;
        return view('eventos.index', compact('eventos', 'partido'));
    }

    public function create(Partido $partido)
    {
        return view('eventos.create', compact('partido'));
    }

    public function store(Request $request, Partido $partido)
    {
        $partido->eventos()->create($request->all());
        return redirect()->route('partidos.eventos.index', $partido)
                         ->with('success', 'Evento registrado correctamente.');
    }

    public function edit(Partido $partido, EventoJugador $evento)
    {
        return view('eventos.edit', compact('evento', 'partido'));
    }

    public function update(Request $request, Partido $partido, EventoJugador $evento)
    {
        $evento->update($request->all());
        return redirect()->route('partidos.eventos.index', $partido)
                         ->with('success', 'Evento actualizado.');
    }

    public function destroy(Partido $partido, EventoJugador $evento)
    {
        $evento->delete();
        return redirect()->route('partidos.eventos.index', $partido)
                         ->with('success', 'Evento eliminado.');
    }

    public function exportpdf(Partido $partido)
    {
        $eventos = $partido->eventos;
        $pdf = PDF::loadView('eventos.exportpdf', compact('eventos', 'partido'));
        return $pdf->download("eventos_partido_{$partido->id}.pdf");
    }
}
