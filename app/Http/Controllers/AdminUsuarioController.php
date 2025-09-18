<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;

class AdminUsuarioController extends AdminController
{
    public function __construct()
    {
        $this->model = Usuario::class;
        $this->viewPrefix = 'adminusuarios';
        $this->routePrefix = 'adminusuarios';
        $this->exportView = 'adminusuarios.exportpdf';
        
        parent::__construct();
    }

    /**
     * Reglas de validación para crear/editar administradores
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
            'rol' => 'required|string|in:Administrador,Coordinador,Estudiante',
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
     * Mostrar lista de administradores
     */
    public function index()
    {
        $items = Usuario::where('rol', 'Administrador')
                    ->orWhereHas('roles', function($query) {
                        $query->where('nombre_rol', 'Administrador');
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
     * Guardar nuevo administrador
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());
        
        // Hashear la contraseña antes de crear
        $validated['password'] = Hash::make($validated['password']);
        
        $usuario = $this->model::create($validated);
        
        return redirect()->route("admin.{$this->routePrefix}.index")->with('success', 'Administrador creado exitosamente');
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
     * Actualizar administrador existente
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
        
        $usuario->update($validated);
        
        return redirect()->route("admin.{$this->routePrefix}.index")->with('success', 'Administrador actualizado exitosamente');
    }

    /**
     * Eliminar administrador
     */
    public function destroy($id)
    {
        $usuario = $this->model::findOrFail($id);
        $usuario->delete();
        
        return redirect()->route("admin.{$this->routePrefix}.index")->with('success', 'Administrador eliminado exitosamente');
    }

    /**
     * Obtener query para exportación de administradores
     */
    protected function getExportDataQuery()
    {
        return Usuario::where('rol', 'Administrador')
                    ->orWhereHas('roles', function($query) {
                        $query->where('nombre_rol', 'Administrador');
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
        return 'administradores_' . date('Ymd_His') . '.pdf';
    }

    /**
     * Exportar a PDF
     */
    public function exportPdf()
    {
        $items = $this->getExportData();

        $pdf = Pdf::loadView($this->exportView, compact('items'))
                 ->setPaper('a4', 'portrait'); // Cambiado a vertical

        $filename = $this->getExportFilename();

        return $pdf->download($filename);
    }

}