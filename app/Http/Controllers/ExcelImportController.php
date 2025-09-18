<?php

namespace App\Http\Controllers;

use App\Imports\ExpedientesImport;
use App\Models\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Expediente;
use App\Models\Importacion;


    class ExcelImportController extends Controller
    {
    public function create()
    {
        return view('expedientes.upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'files.*' => 'required|file|mimes:xlsx,xls',
        ]);

        foreach ($request->file('files') as $file) {
            $original = $file->getClientOriginalName();
            $periodo = $this->extraerPeriodo($original);

            $path = $file->store('excels');
            $fullPath = \Storage::path($path);

            Excel::import(new ExpedientesImport($periodo ?? 'SIN_PERIODO', $original), $fullPath);

            $count = \App\Models\Expediente::where('periodo', $periodo)->count();

            Importacion::updateOrCreate(
                ['archivo' => $original],
                ['periodo' => $periodo, 'total_registros' => $count]
            );
        }

        return redirect()->back()->with('success', 'Archivos importados correctamente.');
    }

    private function extraerPeriodo(string $filename): string
    {
        if (preg_match('/P\d{4}/i', $filename, $matches)) {
            return strtoupper($matches[0]);
        }
        return 'SIN_PERIODO';
    }


    public function reimportar($id)
    {
        $imp = Importacion::findOrFail($id);

        $path = storage_path("app/excels/{$imp->archivo}");
        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'El archivo ya no existe en el servidor.');
        }

        Excel::import(new ExpedientesImport($imp->periodo, $imp->archivo), $path);

        $count = \App\Models\Expediente::where('periodo', $imp->periodo)->count();
        $imp->update(['total_registros' => $count]);

        return redirect()->back()->with('success', 'Archivo re-importado correctamente.');
    }


    public function index()
    {
        $importaciones = Importacion::all();

        // Conteo por periodo
        $registrosPorPeriodo = Expediente::selectRaw('periodo, COUNT(*) as total')
            ->groupBy('periodo')
            ->pluck('total','periodo');

        // Conteo por disciplina y sexo
        $sexoPorDisciplina = Expediente::selectRaw('disciplina, sexo, COUNT(*) as total')
            ->groupBy('disciplina','sexo')
            ->get()
            ->groupBy('disciplina')
            ->map(function($rows){
                return $rows->pluck('total','sexo');
            });

        // Top disciplinas (ranking)
        $disciplinasTop = Expediente::selectRaw('disciplina, COUNT(*) as total')
            ->groupBy('disciplina')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('total','disciplina');

        return view('importaciones.index', compact(
            'importaciones',
            'registrosPorPeriodo',
            'sexoPorDisciplina',
            'disciplinasTop'
        ));
    }

}