<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use App\Models\Equipo;
use App\Models\Grupo;
use App\Models\Jornada;
use App\Models\Partido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TorneoController extends Controller
{
    public function index()
    {
        $torneos = Torneo::all();
        return view('torneos.index', compact('torneos'));
    }

    public function create()
    {
        return view('torneos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_torneo' => 'required|string|max:255',
            'deporte_torneo' => 'required|string',
            'categoria_torneo' => 'required|string',
            'descripcion_torneo' => 'nullable|string',
            'status_torneo' => 'required|string',
            'fecha_inicio' => 'required|date',
            'logo_torneo' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        if ($request->hasFile('logo_torneo')) {
            $data['logo_torneo'] = $request->file('logo_torneo')->store('torneos', 'public');
        }

        Torneo::create($data);

        return redirect()->route('torneos.index')->with('success', 'Torneo creado correctamente.');
    }

    public function edit(Torneo $torneo)
    {
        return view('torneos.edit', compact('torneo'));
    }


    
    public function show(Torneo $torneo)
    {
        $equipos = $torneo->equipos;
        $grupos = $torneo->grupos;
        $jornadas = $torneo->jornadas;
        
        return view('torneos.show', compact('torneo', 'equipos', 'grupos', 'jornadas'));
    }




    public function update(Request $request, Torneo $torneo)
    {
        $data = $request->validate([
            'nombre_torneo' => 'required|string|max:255',
            'deporte_torneo' => 'required|string',
            'categoria_torneo' => 'required|string',
            'descripcion_torneo' => 'nullable|string',
            'status_torneo' => 'required|string',
            'fecha_inicio' => 'required|date',
            'logo_torneo' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        if ($request->hasFile('logo_torneo')) {
            $data['logo_torneo'] = $request->file('logo_torneo')->store('torneos', 'public');
        }

        $torneo->update($data);

        return redirect()->route('torneos.index')->with('success', 'Torneo actualizado correctamente.');
    }

    public function destroy(Torneo $torneo)
    {
        $torneo->delete();
        return redirect()->route('torneos.index')->with('success', 'Torneo eliminado correctamente.');
    }

    public function exportPdf()
    {
        $torneos = Torneo::all();
        $pdf = Pdf::loadView('torneos.exportpdf', compact('torneos'));
        return $pdf->download('torneos.pdf');
    }

}
