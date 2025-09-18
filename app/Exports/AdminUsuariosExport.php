<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Exports\AdminUsuariosExport;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PDF;

class AdminUsuariosController extends Controller
{
    public function export(Request $request)
    {
        $format = $request->input('format', 'xls');

        switch ($format) {
            case 'xls':
            case 'csv':
                return Excel::download(new AdminUsuariosExport, 'usuarios_administradores.' . $format);

            case 'pdf':
                $usuarios = Usuario::where('rol', 'Administrador')->get();
                $pdf = PDF::loadView('adminusuarios.reportepdf', compact('usuarios'));
                return $pdf->download('usuarios_administradores.pdf');

            case 'docx':
                $usuarios = Usuario::where('rol', 'Administrador')->get();
                $phpWord = new PhpWord();
                $section = $phpWord->addSection();

                $section->addText("Lista de Usuarios Administradores", ['bold' => true, 'size' => 16]);
                foreach ($usuarios as $usuario) {
                    $section->addText("{$usuario->nombre} {$usuario->apellido_paterno} {$usuario->apellido_materno} | {$usuario->email} | {$usuario->matricula}");
                }

                $tempPath = storage_path('app/temp.docx');
                IOFactory::createWriter($phpWord, 'Word2007')->save($tempPath);
                return response()->download($tempPath)->deleteFileAfterSend(true);

            default:
                return back()->with('error', 'Formato no válido');
        }
    }
}
