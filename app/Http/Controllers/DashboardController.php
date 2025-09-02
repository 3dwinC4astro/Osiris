<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirante;
use App\Models\User;
use App\Models\Programa;
use App\Models\Campania;
use App\Models\Municipio;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $codCampania = $request->input('cod_campania'); // Se obtiene el filtro de campaña

       // 🔹 Top 5 municipios con más aspirantes (incluyendo nombre del departamento)
$query = Aspirante::select(
    'municipio.nombre_municipio',
    'departamento.nombre_departamento',
    DB::raw('count(*) as total')
)
->join('municipio', 'aspirantes.cod_municipio', '=', 'municipio.cod_municipio')
->join('departamento', 'municipio.cod_departamento', '=', 'departamento.cod_departamento')
->groupBy('municipio.nombre_municipio', 'departamento.nombre_departamento')
->orderByDesc('total')
->limit(5);

// Filtro por campaña si se proporciona
if (!empty($codCampania)) {
$query->where('aspirantes.cod_campania', $codCampania);
}

$topMunicipios = $query->get();


        // 🔹 **Consulta de aspirantes por programa**
        $aspirantesPorPrograma = DB::table('programa as p')
            ->leftJoin('aspirantes as a', 'p.cod_programa', '=', 'a.cod_programa')
            ->select('p.nombre_programa', DB::raw('COUNT(a.id_aspirante) as total_aspirantes'))
            ->groupBy('p.nombre_programa')
            ->orderByDesc('total_aspirantes')
            ->get();

        $programas = $aspirantesPorPrograma->pluck('nombre_programa');
        $totalAspirantesPorPrograma = $aspirantesPorPrograma->pluck('total_aspirantes');

        // 🔹 **Consulta de aspirantes por género** (ya estaba en tu código)
        $aspirantesPorGenero = DB::table('genero as g')
            ->leftJoin('aspirantes as a', 'g.cod_genero', '=', 'a.cod_genero')
            ->select('g.nombre_genero', DB::raw('COUNT(a.id_aspirante) as total_aspirantes'))
            ->groupBy('g.nombre_genero')
            ->orderByDesc('total_aspirantes')
            ->get();

        $generos = $aspirantesPorGenero->pluck('nombre_genero');
        $totalAspirantesPorGenero = $aspirantesPorGenero->pluck('total_aspirantes');

        // 🔹 **Nueva consulta: Top 5 usuarios con más seguimientos y su programa**
        $topUsuarios = DB::table('seguimientos as s')
            ->join('users as u', 's.cod_usuario', '=', 'u.id')
            ->leftJoin('programa as p', 'u.cod_programa', '=', 'p.cod_programa')
            ->select(
                'u.nombres as usuario',
                DB::raw("COALESCE(p.nombre_programa, 'Sin programa') as programa"),
                DB::raw('COUNT(s.id) as total_seguimientos')
            )
            ->groupBy('u.id', 'u.nombres', 'p.nombre_programa')
            ->orderByDesc('total_seguimientos')
            ->limit(5)
            ->get();

        // 🔹 **Nueva consulta: Total de aspirantes por estado (solo el último seguimiento)**
        $aspirantesPorEstado = DB::table('aspirantes as a')
            ->leftJoin(DB::raw("
                (SELECT s1.id_aspirante, s1.cod_estado
                 FROM seguimientos s1
                 WHERE s1.fecha_seguimiento = (
                     SELECT MAX(s2.fecha_seguimiento) 
                     FROM seguimientos s2 
                     WHERE s2.id_aspirante = s1.id_aspirante
                 )
                ) as ultimos_seguimientos"), 'a.id_aspirante', '=', 'ultimos_seguimientos.id_aspirante')
            ->leftJoin('estados_aspirantes as ea', 'ultimos_seguimientos.cod_estado', '=', 'ea.id')
            ->select(DB::raw("COALESCE(ea.nombre, 'Sin seguimiento') as estado"), DB::raw('COUNT(DISTINCT a.id_aspirante) as total_aspirantes'))
            ->groupBy('ea.nombre')
            ->orderByDesc('total_aspirantes')
            ->get();

        // 🔹 **Contadores generales** (ya estaban en tu código)
        $totalAspirantes = Aspirante::count();
        $totalUsuarios = User::count();
        $totalProgramas = Programa::count();
        $totalCampanias = Campania::count();

        // 🔹 **Listado de campañas para el filtro** (ya estaba en tu código)
        $campanias = Campania::all();

        return view('osiris.dashboard', compact(
            'totalAspirantes',
            'totalUsuarios',
            'totalProgramas',
            'totalCampanias',
            'topMunicipios',
            'campanias',
            'codCampania',
            'programas',
            'totalAspirantesPorPrograma',
            'generos',
            'totalAspirantesPorGenero',
            'topUsuarios',
            'aspirantesPorEstado'
        ));
    }
}
