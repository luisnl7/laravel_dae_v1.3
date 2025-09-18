<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    protected $model;
    protected $viewPrefix;
    protected $routePrefix;
    protected $exportView;

    public function index()
    {
        $items = $this->model::paginate(10);
        return view("{$this->viewPrefix}.index", compact('items'));
    }

    public function create()
    {
        return view("{$this->viewPrefix}.create");
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());
        $this->model::create($validated);
        return redirect()->route("admin.{$this->routePrefix}.index")->with('success', 'Registro creado');
    }

    public function edit($id)
    {
        $item = $this->model::findOrFail($id);
        return view("{$this->viewPrefix}.edit", compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = $this->model::findOrFail($id);
        $validated = $request->validate($this->validationRules());
        $item->update($validated);
        return redirect()->route("admin.{$this->routePrefix}.index")->with('success', 'Registro actualizado');
    }

    public function destroy($id)
    {
        $item = $this->model::findOrFail($id);
        $item->delete();
        return redirect()->route("admin.{$this->routePrefix}.index")->with('success', 'Registro eliminado');
    }

    public function exportPdf()
    {
    $items = $this->getExportData();

    $pdf = Pdf::loadView($this->exportView, compact('items'))
             ->setPaper('a4', 'landscape');

    $filename = $this->getExportFilename();

    return $pdf->download($filename);
    }

    protected function getExportData()
    {
        return $this->model::orderBy('created_at', 'desc')->get();
    }

    protected function getExportFilename()
    {
        $prefix = str_replace('admin', '', $this->routePrefix);
        return $prefix . '_' . date('Ymd_His') . '.pdf';
    }

    protected function validationRules()
    {
        return [
            'nombre' => 'required|string|max:255',
        ];
    }

    public function __construct()
    {
        $this->middleware('auth');
        
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->hasRole('Administrador')) {
                abort(403, 'No tienes permiso para acceder a esta sección');
            }
            return $next($request);
        })->except(['index', 'show']);
    }
}