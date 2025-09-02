<?php

namespace App\Http\Controllers;

use App\Models\Municipio;
use App\Models\Departamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;

class MunicipioController extends Controller
{
    public function cargarMunicipios(Request $request)
    {
        try {
            $request->validate([
                'archivo_csv' => 'required|mimes:csv,txt|max:10240', // 10MB
            ]);

            $archivo = $request->file('archivo_csv');
            
            DB::beginTransaction();

            $resultado = $this->procesarCSV($archivo->getPathname());
            
            DB::commit();

            return redirect()->back()->with([
                'success' => $resultado['success'] . ' municipios procesados',
                'errors' => $resultado['errors'],
                'warnings' => $resultado['warnings']
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error: ' . $e->getMessage())
                ->withInput();
        }
    }

    private function procesarCSV($path)
    {
        $file = fopen($path, 'r');
        fgetcsv($file); // Saltar encabezado

        $errors = [];
        $warnings = [];
        $successCount = 0;
        $batchSize = 5000; // Chunk size para inserciones
        $codDepartamento = null;
        $lineNumber = 1;
        $totalLines = $this->countCSVLines($path);

        LazyCollection::make(function () use ($file) {
            while (($row = fgetcsv($file)) !== false) {
                yield $row;
            }
            fclose($file);
        })->chunk($batchSize)->each(function ($chunk) use (&$successCount, &$codDepartamento, &$errors, &$warnings, &$lineNumber, $totalLines) {
            try {
                $batchData = [];
                $existingMunicipios = collect();
                
                foreach ($chunk as $row) {
                    $lineNumber++;
                    
                    // Validación básica de fila
                    if (count($row) < 2) {
                        $errors[] = "Línea $lineNumber/$totalLines: Formato inválido";
                        continue;
                    }

                    // Limpiar datos
                    $nombre = mb_convert_encoding(trim($row[0]), 'UTF-8');
                    $codigo = trim($row[1]);

                    // Validar código de departamento
                    if (!is_numeric($codigo)) {
                        $errors[] = "Línea $lineNumber/$totalLines: Código no numérico: $codigo";
                        continue;
                    }

                    // Validar existencia de departamento (solo una vez)
                    if ($codDepartamento === null) {
                        $codDepartamento = $codigo;
                        if (!Departamento::where('cod_departamento', $codDepartamento)->exists()) {
                            $errors[] = "Línea $lineNumber/$totalLines: Departamento $codDepartamento no existe";
                            continue;
                        }
                    } elseif ($codigo != $codDepartamento) {
                        $warnings[] = "Línea $lineNumber/$totalLines: Municipio omitido - Código diferente al departamento base";
                        continue;
                    }

                    // Prevenir duplicados en batch
                    if (isset($batchData[$nombre])) {
                        $warnings[] = "Línea $lineNumber/$totalLines: Duplicado en CSV - $nombre";
                        continue;
                    }

                    $batchData[$nombre] = [
                        'nombre_municipio' => $nombre,
                        'cod_departamento' => $codDepartamento,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                // Validar duplicados en DB
                if (!empty($batchData)) {
                    $existingMunicipios = Municipio::where('cod_departamento', $codDepartamento)
                        ->whereIn('nombre_municipio', array_keys($batchData))
                        ->pluck('nombre_municipio');
                    
                    $filteredData = array_filter($batchData, function ($item) use ($existingMunicipios) {
                        return !$existingMunicipios->contains($item['nombre_municipio']);
                    });

                    // Insertar chunk
                    if (!empty($filteredData)) {
                        Municipio::insert(array_values($filteredData));
                        $successCount += count($filteredData);
                    }
                }

            } catch (\Exception $e) {
                $errors[] = "Error procesando chunk: " . $e->getMessage();
            }
        });

        return [
            'success' => $successCount,
            'errors' => $errors,
            'warnings' => $warnings
        ];
    }

    private function countCSVLines($path)
    {
        $file = new \SplFileObject($path, 'r');
        $file->seek(PHP_INT_MAX);
        return $file->key() - 1; // Restar encabezado
    }
}