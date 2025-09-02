<?php

namespace App\Http\Controllers;

use App\Models\Campania;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CampaniaController extends Controller
{
    // Mostrar todas las campañas
    public function index()
    {
        return view('osiris.campanias');
    }

    /**
     * API: Retrieve paginated campaigns for DataTables.
     */
    public function getCampanias(Request $request)
    {
        try {
            // Update expired campaigns
            Campania::where('fecha_fin', '<', now())
                ->where('estado', true)
                ->update(['estado' => false]);

            $query = Campania::query();

            // Search filter
            if ($search = $request->input('search.value')) {
                $query->where('nombre_campania', 'like', "%{$search}%");
            }

            // Ordering
            if ($order = $request->input('order.0.column')) {
                $columns = [
                    0 => 'nombre_campania',
                    1 => 'fecha_inicio',
                    2 => 'fecha_fin',
                    // La columna 'dias' se calculará en la transformación
                    3 => 'total_aspirantes',
                    4 => 'estado'
                ];
                $direction = $request->input('order.0.dir', 'asc');
                $query->orderBy($columns[$order] ?? 'created_at', $direction);
            } else {
                $query->orderBy('created_at', 'desc');
            }

            // Pagination
            $perPage = $request->input('length', 25);
            $page = $request->input('start', 0) / $perPage + 1;
            $total = $query->count();
            $campanias = $query->paginate($perPage, ['*'], 'page', $page);

            // Get aspirants count per campaign
            $aspirantesPorCampania = DB::table('aspirantes')
                ->select('cod_campania', DB::raw('count(*) as total'))
                ->groupBy('cod_campania')
                ->pluck('total', 'cod_campania')
                ->toArray();

            $data = $campanias->map(function ($campania) use ($aspirantesPorCampania) {
                $fechaInicio = Carbon::parse($campania->fecha_inicio);
                $fechaFin = Carbon::parse($campania->fecha_fin);
                $dias = $fechaInicio->diffInDays($fechaFin);

                return [
                    'cod_campania' => $campania->cod_campania,
                    'nombre_campania' => $campania->nombre_campania,
                    'fecha_inicio' => $fechaInicio->format('Y-m-d'),
                    'fecha_fin' => $fechaFin->format('Y-m-d'),
                    'dias' => $dias, // Nueva columna con el cálculo de días
                    'total_aspirantes' => $aspirantesPorCampania[$campania->cod_campania] ?? 0,
                    'estado' => $campania->estado ? 'Activo' : 'Inactivo',
                ];
            });

            return response()->json([
                'draw' => (int) $request->input('draw'),
                'recordsTotal' => Campania::count(),
                'recordsFiltered' => $total,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching campaigns: ' . $e->getMessage());
            return response()->json(['error' => 'Error fetching data'], 500);
        }
    }



    // Almacenar una nueva campaña
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'cod_usuario' => 'required',
                'nombre_campania' => 'required|max:255',
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'required|date|after:fecha_inicio',
            ]);

            Campania::create([
                'id' => $request->cod_usuario,
                'nombre_campania' => $validatedData['nombre_campania'],
                'fecha_inicio' => $validatedData['fecha_inicio'],
                'fecha_fin' => $validatedData['fecha_fin'],
                'estado' => now() > $validatedData['fecha_fin'] ? false : true, // estado inicial según fecha fin
            ]);

            return redirect()->route('osiris.campanias')->with('success', 'Campaña creada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('osiris.campanias')->with('error', 'Hubo un error al crear la campaña: ' . $e->getMessage());
        }
    }

    // Actualizar una campaña
    public function update(Request $request, $cod_campania)
    {
        try {
            $validatedData = $request->validate([
                'nombre_campania' => 'required|max:255',
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'required|date|after:fecha_inicio',
            ]);

            $campania = Campania::findOrFail($cod_campania);
            $campania->update([
                'nombre_campania' => $validatedData['nombre_campania'],
                'fecha_inicio' => $validatedData['fecha_inicio'],
                'fecha_fin' => $validatedData['fecha_fin'],
                // Si la nueva fecha fin ya venció, forzamos a estado inactivo
                'estado' => $validatedData['fecha_fin'] < now() ? false : $campania->estado,
            ]);

            return redirect()->route('osiris.campanias')->with('success', 'Campaña actualizada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('osiris.campanias')->with('error', 'Hubo un error al actualizar la campaña: ' . $e->getMessage());
        }
    }

    // Activar una campaña
    public function activar($cod_campania)
    {
        $campania = Campania::findOrFail($cod_campania);

        if ($campania->fecha_fin < now()) {
            return redirect()->route('osiris.campanias')->with('error', 'No se puede activar la campaña, actualice la fecha final.');
        }

        $campania->estado = true;
        $campania->save();

        return redirect()->route('osiris.campanias')->with('success', 'Campaña activada.');
    }

    // Inactivar una campaña
    public function inactivar($cod_campania)
    {
        $campania = Campania::findOrFail($cod_campania);
        $campania->estado = false;
        $campania->save();

        return redirect()->route('osiris.campanias')->with('success', 'Campaña inactivada.');
    }
}
