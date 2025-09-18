<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;

class AdminCoordiController extends AdminController
{
    public function __construct()
    {
        $this->model = Usuario::class;
        $this->viewPrefix = 'admincoordi';
        $this->routePrefix = 'admincoordi';
        $this->exportView = 'admincoordi.exportpdf';
        
        parent::__construct();
    }

    /**
     * Reglas de validación para crear/editar coordinadores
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
            'genero' => 'nullable|string|in:Masculino,Femenino,Otro',
            'rol' => 'required|string|in:Coordinador',
        ];

        // Solo requerir password para creación, no para edición
        if (!$usuarioId) {
            $rules['password'] = 'required|min:8|confirmed';
        } else {
            $rules['password'] = 'nullable|min:8|confirmed';
        }

        return $rules;
    }

    /**
     * Mostrar lista de coordinadores
     */
    public function index()
    {
        $items = Usuario::where('rol', 'Coordinador')
                    ->orWhereHas('roles', function($query) {
                        $query->where('nombre_rol', 'Coordinador');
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
     * Guardar nuevo coordinador
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());
        
        // Hashear la contraseña y establecer rol fijo
        $validated['password'] = Hash::make($validated['password']);
        $validated['rol'] = 'Coordinador';
        $validated['fecharegistro'] = now();
        
        $usuario = $this->model::create($validated);
        
        return redirect()->route("admin.{$this->routePrefix}.index")->with('success', 'Coordinador creado exitosamente');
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
     * Actualizar coordinador existente
     */
    public function update(Request $request, $id)
    {
        $usuario = $this->model::findOrFail($id);
        
        $validated = $request->validate($this->validationRules($id));
        
        // Si no se proporcionó nueva contraseña, mantener la actual
        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }
        
        // Forzar rol de coordinador
        $validated['rol'] = 'Coordinador';
        
        $usuario->update($validated);
        
        return redirect()->route("admin.{$this->routePrefix}.index")->with('success', 'Coordinador actualizado exitosamente');
    }

    /**
     * Eliminar coordinador
     */
    public function destroy($id)
    {
        $usuario = $this->model::findOrFail($id);
        $usuario->delete();
        
        return redirect()->route("admin.{$this->routePrefix}.index")->with('success', 'Coordinador eliminado exitosamente');
    }

    /**
     * Obtener query para exportación de coordinadores
     */
    protected function getExportDataQuery()
    {
        return Usuario::where('rol', 'Coordinador')
                    ->orWhereHas('roles', function($query) {
                        $query->where('nombre_rol', 'Coordinador');
                    })
                    ->orderBy('apellido_paterno');
    }

    /**
     * Obtener datos para exportación
     */
    protected function getExportData()
    {
        return $this->getExportDataQuery()->get();
    }

    /**
     * Generar nombre del archivo de exportación
     */
    protected function getExportFilename()
    {
        return 'coordinadores_' . date('Ymd_His') . '.pdf';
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