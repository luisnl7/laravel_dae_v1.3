<?php

namespace App\Http\Controllers;

use App\Models\Jornada;
use App\Models\Torneo;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class JornadaController extends Controller
{
    public function index(Torneo $torneo)
    {
        $jornadas = $torneo->jornadas()->with('partidos')->orderBy('numero_jornada')->get();
        return view('jornadas.index', compact('jornadas', 'torneo'));
    }

    public function create(Torneo $torneo)
    {
        $ultimaJornada = $torneo->jornadas()->orderBy('numero_jornada', 'desc')->first();
        $numeroSiguiente = $ultimaJornada ? $ultimaJornada->numero_jornada + 1 : 1;
        
        $fechaSugerida = $ultimaJornada ? 
            Carbon::parse($ultimaJornada->fecha_fin)->addDays(7) : 
            Carbon::parse($torneo->fecha_inicio);

        return view('jornadas.create', compact('torneo', 'numeroSiguiente', 'fechaSugerida'));
    }

    public function store(Request $request, Torneo $torneo)
    {
        $data = $request->validate([
            'numero_jornada' => 'required|integer|min:1',
            'nombre_jornada' => 'nullable|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'status' => 'required|string|in:Programada,En Curso,Finalizada'
        ]);

        // Generar nombre automáticamente si no se proporciona
        if (empty($data['nombre_jornada'])) {
            $data['nombre_jornada'] = "Jornada " . $data['numero_jornada'];
        }

        $torneo->jornadas()->create($data);

        return redirect()->route('torneos.jornadas.index', $torneo)
                        ->with('success', 'Jornada creada correctamente.');
    }

    public function show(Torneo $torneo, Jornada $jornada)
    {
        $jornada->load('partidos.equipoLocal', 'partidos.equipoVisitante', 'partidos.grupo');
        return view('jornadas.show', compact('jornada', 'torneo'));
    }

    public function edit(Torneo $torneo, Jornada $jornada)
    {
        return view('jornadas.edit', compact('jornada', 'torneo'));
    }

    public function update(Request $request, Torneo $torneo, Jornada $jornada)
    {
        $data = $request->validate([
            'numero_jornada' => 'required|integer|min:1',
            'nombre_jornada' => 'nullable|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'status' => 'required|string|in:Programada,En Curso,Finalizada'
        ]);

        if (empty($data['nombre_jornada'])) {
            $data['nombre_jornada'] = "Jornada " . $data['numero_jornada'];
        }

        $jornada->update($data);

        return redirect()->route('torneos.jornadas.index', $torneo)
                        ->with('success', 'Jornada actualizada correctamente.');
    }

    public function destroy(Torneo $torneo, Jornada $jornada)
    {
        $jornada->delete();

        return redirect()->route('torneos.jornadas.index', $torneo)
                        ->with('success', 'Jornada eliminada correctamente.');
    }

    public function exportpdf(Torneo $torneo)
    {
        $jornadas = $torneo->jornadas()->with('partidos.equipoLocal', 'partidos.equipoVisitante')->get();
        $pdf = Pdf::loadView('jornadas.exportpdf', compact('jornadas', 'torneo'));
        return $pdf->download("reporte_jornadas_equipo_{$torneo->id}.pdf");
    }

    public function exportJornadaPdf(Torneo $torneo, Jornada $jornada)
    {
        $jornada->load('partidos.equipoLocal', 'partidos.equipoVisitante', 'partidos.grupo');
        $pdf = Pdf::loadView('jornadas.exportjornada', compact('jornada', 'torneo'));
        return $pdf->download("reporte_jornada_{$jornada->numero_jornada}_{$torneo->id}.pdf");
    }

    public function exportTodasJornadas(Torneo $torneo)
    {
        $jornadas = $torneo->jornadas()
                            ->with(['partidos.equipoLocal', 'partidos.equipoVisitante', 'partidos.grupo'])
                            ->orderBy('numero_jornada')
                            ->get();
        
        $pdf = Pdf::loadView('jornadas.exportjornadastotales', compact('jornadas', 'torneo'));
        return $pdf->download("reporte_completo_jornadas_{$torneo->id}.pdf");
    }

}