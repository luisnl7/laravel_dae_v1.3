<?php

namespace App\Imports;

use App\Models\Expediente;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class ExpedientesImport implements ToModel, WithHeadingRow, SkipsEmptyRows, WithChunkReading
{
    private ?string $periodo;
    private string $archivo;

    public function __construct(?string $periodo, string $archivo)
    {
        $this->periodo = $periodo;
        $this->archivo = $archivo;
    }

    // Encabezados empiezan en la fila 5 (según tu Excel)
    public function headingRow(): int
    {
        return 5;
    }

    // Para procesar en chunks grandes
    public function chunkSize(): int
    {
        return 1000;
    }

    // Función auxiliar para extraer valores
    private function v(array $row, string ...$keys): ?string
    {
        foreach ($keys as $k) {
            if (array_key_exists($k, $row)) {
                $val = is_string($row[$k]) ? trim($row[$k]) : $row[$k];
                if ($val !== null && $val !== '') {
                    return (string) $val;
                }
            }
        }
        return null;
    }

    public function model(array $row)
    {
        // Usamos encabezados en minúsculas (ej: matricula, sexo, nombre...)
        $matricula  = $this->v($row, 'matrícula', 'matricula'); // por si viene con tilde
        if (!$matricula) return null; // ignorar filas vacías

        $nombre     = $this->v($row, 'nombre');
        $sexo       = $this->v($row, 'sexo');
        $carrera    = $this->v($row, 'carrera');
        $correo     = $this->v($row, 'correo');
        $disciplina = $this->v($row, 'disciplina');
        $libera     = $this->v($row, 'libera');

        // Normalizar
        $matricula = strtoupper($matricula);
        if ($sexo) $sexo = strtoupper($sexo);

        // Evita duplicados: clave (matricula, periodo, disciplina)
        return Expediente::updateOrCreate(
            [
                'matricula'  => $matricula,
                'periodo'    => $this->periodo ?? 'SIN_PERIODO',
                'disciplina' => $disciplina,
            ],
            [
                'nombre'         => $nombre,
                'sexo'           => $sexo,
                'carrera'        => $carrera,
                'correo'         => $correo,
                'libera'         => $libera,
                'fuente_archivo' => $this->archivo,
            ]
        );
    }
}
