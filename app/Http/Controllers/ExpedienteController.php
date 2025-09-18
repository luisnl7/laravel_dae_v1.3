<?php

namespace App\Http\Controllers;

use App\Models\Expediente;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExpedienteController extends Controller
{
    public function index(Request $request)
    {
        // Página del buscador + filtros
        $periodos = Expediente::query()->select('periodo')->distinct()
                     ->whereNotNull('periodo')->orderBy('periodo')->pluck('periodo');

        $matricula = strtoupper((string)$request->get('matricula',''));
        $incluidos = (array)$request->get('periodos', []);   // periodos incluidos
        $excluir   = (array)$request->get('excluir', []);    // periodos excluidos

        $alumno   = null;
        $talleres = collect();

        if ($matricula) {
            $base = Expediente::where('matricula', $matricula);

            if (!empty($incluidos)) {
                $base->whereIn('periodo', $incluidos);
            }
            if (!empty($excluir)) {
                $base->whereNotIn('periodo', $excluir);
            }

            // Datos del alumno (toma la fila "más completa")
            $alumno = (clone $base)->orderByRaw("correo is null, carrera is null")->first();

            // Todos los talleres/periodos
            $talleres = $base->orderBy('periodo')->get();
        }

        return view('expedientes.search', compact('periodos','matricula','alumno','talleres'));
    }

    public function pdf(Request $request)
    {
        $matricula = strtoupper($request->get('matricula'));
        abort_if(!$matricula, 404);

        $incluidos = (array)$request->get('periodos', []);
        $excluir   = (array)$request->get('excluir', []);

        $base = Expediente::where('matricula', $matricula);
        if (!empty($incluidos)) $base->whereIn('periodo', $incluidos);
        if (!empty($excluir))   $base->whereNotIn('periodo', $excluir);

        $alumno   = (clone $base)->orderByRaw("correo is null, carrera is null")->firstOrFail();
        $talleres = $base->orderBy('periodo')->get();

        $pdf = Pdf::loadView('expedientes.pdf', compact('matricula','alumno','talleres'))
                  ->setPaper('letter', 'portrait');

        return $pdf->download("expediente_{$matricula}.pdf");
    }
}