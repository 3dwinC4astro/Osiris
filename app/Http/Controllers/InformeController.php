<?php

namespace App\Http\Controllers;

use App\Models\Aspirante;
use App\Models\Campania;
use App\Models\Programa;
use App\Models\Genero;
use App\Models\EstadoAspirante;
use App\Models\Seguimiento;
use App\Models\Facultad;
use App\Models\Municipio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InformeController extends Controller
{
    /**
     * Muestra el dashboard completo de aspirantes.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            // Usar caché para datos estáticos o que cambian poco (reducido a 1 hora)
            $campanias = Cache::remember('campanias', now()->addHour(), function () {
                return Campania::select('cod_campania', 'nombre_campania')->get();
            });

            $programas = Cache::remember('programas', now()->addHour(), function () {
                return Programa::select('cod_programa', 'nombre_programa', 'cod_facultad')->get();
            });

            return view('osiris.informes', compact('campanias', 'programas'));
        } catch (\Exception $e) {
            Log::error('Error en InformeController@index: ' . $e->getMessage());
            return response()->view('errors.500', [], 500);
        }
    }

    /**
     * Obtiene datos filtrados para todos los gráficos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getFilteredData(Request $request)
    {
        try {
            // Obtener parámetros de filtro y limpiar valores vacíos
            $campaniaIds = array_filter($request->input('campanias', []), function($value) {
                return !empty($value) && $value !== '';
            });
            
            $programaIds = array_filter($request->input('programas', []), function($value) {
                return !empty($value) && $value !== '';
            });

            // Validar que los parámetros sean arrays
            if (!is_array($campaniaIds) || !is_array($programaIds)) {
                return response()->json(['error' => 'Los parámetros campanias y programas deben ser arrays'], 400);
            }

            // Función auxiliar para aplicar filtros a las consultas
            $applyFilters = function($query) use ($campaniaIds, $programaIds) {
                if (!empty($campaniaIds)) {
                    $query->whereIn('aspirantes.cod_campania', $campaniaIds);
                }
                if (!empty($programaIds)) {
                    $query->whereIn('aspirantes.cod_programa', $programaIds);
                }
                return $query;
            };

            // 1. Programas
            $programQuery = DB::table('aspirantes')
                ->join('programa', 'aspirantes.cod_programa', '=', 'programa.cod_programa')
                ->select('programa.nombre_programa as nombre', DB::raw('count(*) as count'));
            
            $programCounts = $applyFilters($programQuery)
                ->groupBy('programa.nombre_programa')
                ->orderByDesc('count')
                ->get();

            // 2. Géneros
            $genderQuery = DB::table('aspirantes')
                ->join('genero', 'aspirantes.cod_genero', '=', 'genero.cod_genero')
                ->select('genero.nombre_genero as nombre', DB::raw('count(*) as count'));
            
            $genderCounts = $applyFilters($genderQuery)
                ->groupBy('genero.nombre_genero')
                ->get();

            // 3. Rangos de edad
           $ageQuery = DB::table('aspirantes')
                ->selectRaw("
                    CASE
                        WHEN aspirantes.fecha_nacimiento IS NULL OR aspirantes.fecha_nacimiento = '' OR aspirantes.fecha_nacimiento = '0000-00-00' THEN 'Sin fecha de nacimiento'
                        WHEN TIMESTAMPDIFF(YEAR, aspirantes.fecha_nacimiento, CURDATE()) IS NULL THEN 'Fecha inválida'
                        WHEN TIMESTAMPDIFF(YEAR, aspirantes.fecha_nacimiento, CURDATE()) <= 17 THEN '17 o menos'
                        WHEN TIMESTAMPDIFF(YEAR, aspirantes.fecha_nacimiento, CURDATE()) <= 20 THEN '18 a 20'
                        WHEN TIMESTAMPDIFF(YEAR, aspirantes.fecha_nacimiento, CURDATE()) <= 24 THEN '21 a 24'
                        WHEN TIMESTAMPDIFF(YEAR, aspirantes.fecha_nacimiento, CURDATE()) <= 30 THEN '25 a 30'
                        WHEN TIMESTAMPDIFF(YEAR, aspirantes.fecha_nacimiento, CURDATE()) <= 35 THEN '31 a 35'
                        ELSE '36 o más'
                    END as nombre,
                    COUNT(*) as count
                ");
            
            $ageCounts = $applyFilters($ageQuery)
                ->groupBy('nombre')
                ->orderByRaw("
                    CASE nombre
                        WHEN '17 o menos' THEN 1
                        WHEN '18 a 20' THEN 2
                        WHEN '21 a 24' THEN 3
                        WHEN '25 a 30' THEN 4
                        WHEN '31 a 35' THEN 5
                        WHEN '36 o más' THEN 6
                        WHEN 'Sin fecha de nacimiento' THEN 7
                        WHEN 'Fecha inválida' THEN 8
                    END
                ")
                ->get();

            // 4. Estados - Consulta corregida
            $stateQuery = DB::table('aspirantes as a')
                ->leftJoin(DB::raw('
                    (
                        SELECT s1.*
                        FROM seguimientos s1
                        INNER JOIN (
                            SELECT id_aspirante, MAX(id) AS max_id
                            FROM seguimientos
                            GROUP BY id_aspirante
                        ) s2 ON s1.id = s2.max_id
                    ) as s
                '), 'a.id_aspirante', '=', 's.id_aspirante')
                ->leftJoin('estados_aspirantes as ea', 's.cod_estado', '=', 'ea.id')
                ->selectRaw("
                    CASE 
                        WHEN s.id IS NULL THEN 'Sin seguimiento'
                        WHEN s.cod_estado IS NULL OR ea.nombre IS NULL THEN 'Sin contactar'
                        ELSE ea.nombre
                    END AS nombre,
                    COUNT(*) AS count
                ");

            // Aplicar filtros a la tabla aspirantes en la consulta de estados
            if (!empty($campaniaIds)) {
                $stateQuery->whereIn('a.cod_campania', $campaniaIds);
            }
            if (!empty($programaIds)) {
                $stateQuery->whereIn('a.cod_programa', $programaIds);
            }

            $stateCounts = $stateQuery
                ->groupBy('nombre')
                ->orderByDesc('count')
                ->get();

            // 5. Facultades
            $facultyQuery = DB::table('aspirantes')
                ->join('programa', 'aspirantes.cod_programa', '=', 'programa.cod_programa')
                ->join('facultad', 'programa.cod_facultad', '=', 'facultad.cod_facultad')
                ->select('facultad.nombre_facultad as nombre', DB::raw('count(*) as count'));
            
            $facultyCounts = $applyFilters($facultyQuery)
                ->groupBy('facultad.nombre_facultad')
                ->orderByDesc('count')
                ->get();

            // 6. Campañas
            $campaniaQuery = DB::table('aspirantes')
                ->join('campanias', 'aspirantes.cod_campania', '=', 'campanias.cod_campania')
                ->select('campanias.nombre_campania as nombre', DB::raw('count(*) as count'));
            
            $recentCampaniasCounts = $applyFilters($campaniaQuery)
                ->groupBy('campanias.nombre_campania')
                ->orderByDesc('count')
                ->take(10) // Aumentado para mostrar más campañas
                ->get();

            // 7. Municipios con Departamentos
            $municipioQuery = DB::table('aspirantes')
                ->join('municipio', 'aspirantes.cod_municipio', '=', 'municipio.cod_municipio')
                ->join('departamento', 'municipio.cod_departamento', '=', 'departamento.cod_departamento')
                ->select(
                    'municipio.nombre_municipio as nombre',
                    'departamento.nombre_departamento as departamento',
                    DB::raw('count(*) as count')
                );
            
            $municipiosCounts = $applyFilters($municipioQuery)
                ->groupBy('municipio.nombre_municipio', 'departamento.nombre_departamento')
                ->orderByDesc('count')
                ->take(20) // Limitar para mejor rendimiento
                ->get();

            // Calcular totales para contexto
            $totalAspirantesQuery = DB::table('aspirantes')->select(DB::raw('count(*) as total'));
            $totalAspirantes = $applyFilters($totalAspirantesQuery)->first()->total;

            // Preparar los datos para la respuesta
            $data = [
                'programas' => $programCounts,
                'generos' => $genderCounts,
                'edades' => $ageCounts,
                'estados' => $stateCounts,
                'facultades' => $facultyCounts,
                'campanias' => $recentCampaniasCounts,
                'municipios' => $municipiosCounts,
                'total_aspirantes' => $totalAspirantes,
                'filtros_aplicados' => [
                    'campanias' => !empty($campaniaIds) ? count($campaniaIds) : 0,
                    'programas' => !empty($programaIds) ? count($programaIds) : 0
                ]
            ];

            // Log para debug (opcional)
            Log::info('Filtros aplicados en InformeController', [
                'campanias' => $campaniaIds,
                'programas' => $programaIds,
                'total_resultados' => $totalAspirantes
            ]);

            // Devolver respuesta JSON
            return response()->json($data);
            
        } catch (\Exception $e) {
            Log::error('Error en InformeController@getFilteredData: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Error al procesar los datos: ' . $e->getMessage(),
                'debug' => config('app.debug') ? $e->getTraceAsString() : null
            ], 500);
        }
    }
}