<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class DatabaseController extends Controller
{
    protected $backupPath;
    
    public function __construct()
    {
        $this->backupPath = storage_path('app/backups/');
        if (!file_exists($this->backupPath)) {
            mkdir($this->backupPath, 0755, true);
        }
    }

    public function backup()
    {
        try {
            $filename = 'backup-' . date('Y-m-d-His') . '.sql';
            $filepath = $this->backupPath . $filename;
            
            // Conexión directa sin usar mysqldump
            $tables = \DB::select('SHOW TABLES');
            $dbName = config('database.connections.mysql.database');
            $output = "";
            
            foreach ($tables as $table) {
                $tableName = $table->{'Tables_in_'.$dbName};
                
                // Obtener estructura de la tabla
                $createTable = \DB::select('SHOW CREATE TABLE '.$tableName);
                $output .= "\n\n".$createTable[0]->{'Create Table'}.";\n\n";
                
                // Obtener datos de la tabla
                $rows = \DB::table($tableName)->get();
                foreach ($rows as $row) {
                    $columns = array_map(function($value) {
                        return is_null($value) ? 'NULL' : "'".addslashes($value)."'";
                    }, (array)$row);
                    $output .= 'INSERT INTO '.$tableName.' VALUES('.implode(',', $columns).");\n";
                }
            }
            
            \Storage::put('backups/'.$filename, $output);
            
            return back()->with('success', "Respaldo completado correctamente. Archivo: $filename");

        } catch (\Exception $e) {
            return back()->with('error', 'Error al generar respaldo: ' . $e->getMessage());
        }
    }


public function restore(Request $request)
{
    $request->validate([
        'sql_file' => 'required|file|mimes:sql,txt|max:102400'
    ]);
    
    try {
        $file = $request->file('sql_file');
        $tempPath = $file->storeAs('temp', $file->getClientOriginalName());
        $tempFullPath = storage_path('app/' . $tempPath);
        
        // Leer el contenido del archivo SQL
        $sqlContent = file_get_contents($tempFullPath);
        
        // Deshabilitar verificaciones temporales
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        \DB::statement('SET UNIQUE_CHECKS=0;');
        
        // Dividir el SQL en consultas individuales
        $queries = array_filter(
            explode(';', $sqlContent),
            function($query) { return !empty(trim($query)); }
        );
        
        foreach ($queries as $query) {
            try {
                // Modificar consultas CREATE TABLE para incluir IF NOT EXISTS
                if (strpos(strtoupper(trim($query)), 'CREATE TABLE') === 0) {
                    $query = str_replace('CREATE TABLE', 'CREATE TABLE IF NOT EXISTS', $query);
                }
                
                // Ejecutar consulta modificada
                \DB::statement($query);
            } catch (\Exception $e) {
                // Continuar con las siguientes consultas aunque falle una
                \Log::error("Error ejecutando consulta: " . $e->getMessage());
                continue;
            }
        }
        
        // Restaurar verificaciones
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        \DB::statement('SET UNIQUE_CHECKS=1;');
        
        // Eliminar archivo temporal
        Storage::delete($tempPath);
        
        return back()->with('success', 'Base de datos restaurada correctamente');
        
    } catch (\Exception $e) {
        if (isset($tempPath) && Storage::exists($tempPath)) {
            Storage::delete($tempPath);
        }
        return back()->with('error', 'Error al restaurar: ' . $e->getMessage());
    }
}

}