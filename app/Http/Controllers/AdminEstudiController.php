<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminEstudiController extends AdminController
{
    public function __construct()
    {
        $this->model = Usuario::class;
        $this->viewPrefix = 'adminestudi';
        $this->routePrefix = 'adminestudi';
        $this->exportView = 'adminestudi.exportpdf';
        
        parent::__construct();
    }

    /**
     * Reglas de validación para estudiantes
     */
    protected function validationRules($usuarioId = null)
    {
        $rules = [
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'nullable|string|max:255',
            'telefono' => 'required|string|max:15',
            'matricula' => 'required|string|unique:usuario,matricula,' . $usuarioId,
            'email' => 'required|email|unique:usuario,email,' . $usuarioId,
            'usuario' => 'required|string|unique:usuario,usuario,' . $usuarioId,
            'cuatrimestre' => 'required|string|max:2',
            'turno' => 'required|string|in:Matutino,Vespertino',
            'grupo' => 'required|string|max:1',
            'genero' => 'nullable|string|in:Masculino,Femenino,Otro',
            'nacionalidad' => 'nullable|string|max:100',
            'rol' => 'required|string|in:Estudiante',
        ];

        // Solo requerir password para creación
        if (!$usuarioId) {
            $rules['password'] = 'required|min:8|confirmed';
        } else {
            $rules['password'] = 'nullable|min:8|confirmed';
        }

        return $rules;
    }

    /**
     * Mostrar lista de estudiantes
     */
    public function index()
    {
        $items = Usuario::where('rol', 'Estudiante')
                    ->orWhereHas('roles', function($query) {
                        $query->where('nombre_rol', 'Estudiante');
                    })
                    ->orderBy('apellido_paterno')
                    ->paginate(10);
                    
        return view("{$this->viewPrefix}.index", compact('items'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view("{$this->viewPrefix}.create");
    }

    /**
     * Guardar nuevo estudiante
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());
        
        // Hashear la contraseña y establecer rol
        $validated['password'] = Hash::make($validated['password']);
        $validated['rol'] = 'Estudiante';
        $validated['fecharegistro'] = now();
        
        $usuario = $this->model::create($validated);
        
        return redirect()->route("admin.{$this->routePrefix}.index")->with('success', 'Estudiante creado exitosamente');
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
    {
        $usuario = $this->model::findOrFail($id);
        return view("{$this->viewPrefix}.edit", compact('usuario'));
    }

    /**
     * Actualizar estudiante existente
     */
    public function update(Request $request, $id)
    {
        $usuario = $this->model::findOrFail($id);
        
        $validated = $request->validate($this->validationRules($id));
        
        // Mantener rol como Estudiante
        $validated['rol'] = 'Estudiante';
        
        // Manejar contraseña
        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }
        
        $usuario->update($validated);
        
        return redirect()->route("admin.{$this->routePrefix}.index")->with('success', 'Estudiante actualizado exitosamente');
    }

    /**
     * Eliminar estudiante
     */
    public function destroy($id)
    {
        $usuario = $this->model::findOrFail($id);
        $usuario->delete();
        
        return redirect()->route("admin.{$this->routePrefix}.index")->with('success', 'Estudiante eliminado exitosamente');
    }

    /**
     * Obtener datos para exportación
     */
    protected function getExportData()
    {
        return Usuario::where('rol', 'Estudiante')
                    ->orWhereHas('roles', function($query) {
                        $query->where('nombre_rol', 'Estudiante');
                    })
                    ->orderBy('apellido_paterno')
                    ->get();
    }

    /**
     * Generar nombre del archivo de exportación
     */
    protected function getExportFilename()
    {
        return 'estudiantes_' . date('Ymd_His') . '.pdf';
    }

    /**
     * Exportar a PDF
     */
    public function exportPdf()
    {
        $items = $this->getExportData();

        $pdf = Pdf::loadView($this->exportView, compact('items'))
                 ->setPaper('a4', 'portrait');

        $filename = $this->getExportFilename();

        return $pdf->download($filename);
    }

}