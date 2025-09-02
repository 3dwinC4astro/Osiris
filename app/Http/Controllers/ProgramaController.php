<?php

namespace App\Http\Controllers;

use App\Models\Programa;
use App\Models\TipoPrograma;
use App\Models\Facultad;
use Illuminate\Http\Request;

class ProgramaController extends Controller
{
    // Mostrar la vista de programas
    public function index()
    {
        $tiposPrograma = TipoPrograma::all();
        $facultades = Facultad::all();
        return view('osiris.programas', compact('tiposPrograma', 'facultades'));
    }

    /**
     * API: Retrieve paginated programs for DataTables.
     */
    public function getProgramas(Request $request)
    {
        $query = Programa::with(['tipo_programa', 'facultad']);

        // Search filter
        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('nombre_programa', 'like', "%{$search}%")
                  ->orWhereHas('tipo_programa', fn($q) => $q->where('nombre_tipo_programa', 'like', "%{$search}%"))
                  ->orWhereHas('facultad', fn($q) => $q->where('nombre_facultad', 'like', "%{$search}%"));
            });
        }

        // Ordering
        if ($order = $request->input('order.0.column')) {
            $columns = [
                0 => 'nombre_programa',
                1 => 'tipo_programa.nombre_tipo_programa',
                2 => 'facultad.nombre_facultad',
                3 => 'estado'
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
        $programas = $query->paginate($perPage, ['*'], 'page', $page);

        $data = $programas->map(function ($programa) {
            return [
                'id' => $programa->cod_programa,
                'nombre_programa' => $programa->nombre_programa,
                'tipo_programa' => $programa->tipo_programa->nombre_tipo_programa ?? 'Sin tipo',
                'facultad' => $programa->facultad->nombre_facultad ?? 'Sin facultad',
                'estado' => $programa->estado ? 'Activo' : 'Inactivo',
            ];
        });

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => Programa::count(),
            'recordsFiltered' => $total,
            'data' => $data
        ]);
    }

    /**
     * API: Retrieve a single program for edit modal.
     */
    public function getPrograma($id)
    {
        $programa = Programa::with(['tipo_programa', 'facultad'])->findOrFail($id);
        return response()->json([
            'id' => $programa->cod_programa,
            'nombre_programa' => $programa->nombre_programa,
            'cod_tipo_programa' => $programa->cod_tipo_programa,
            'cod_facultad' => $programa->cod_facultad,
            'tipo_programa' => $programa->tipo_programa->nombre_tipo_programa ?? 'Sin tipo',
            'facultad' => $programa->facultad->nombre_facultad ?? 'Sin facultad',
        ]);
    }

    // Almacenar un nuevo programa
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nombre_programa' => 'required|string|max:255',
            'cod_tipo_programa' => 'required|exists:tipo_programa,cod_tipo_programa',
            'cod_facultad' => 'required|exists:facultad,cod_facultad',
        ]);

        Programa::create([
            'nombre_programa' => $validatedData['nombre_programa'],
            'cod_tipo_programa' => $validatedData['cod_tipo_programa'],
            'cod_facultad' => $validatedData['cod_facultad'],
            'estado' => true,
        ]);

        return redirect()->route('osiris.programas')->with('success', 'Programa creado correctamente.');
    }

    // Actualizar un programa
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nombre_programa' => 'required|string|max:255',
            'cod_tipo_programa' => 'required|exists:tipo_programa,cod_tipo_programa',
            'cod_facultad' => 'required|exists:facultad,cod_facultad',
        ]);

        $programa = Programa::findOrFail($id);
        $programa->update([
            'nombre_programa' => $validatedData['nombre_programa'],
            'cod_tipo_programa' => $validatedData['cod_tipo_programa'],
            'cod_facultad' => $validatedData['cod_facultad'],
        ]);

        return redirect()->route('osiris.programas')->with('success', 'Programa actualizado correctamente.');
    }

    // Activar un programa
    public function activar($id)
    {
        $programa = Programa::findOrFail($id);
        $programa->estado = true;
        $programa->save();

        return redirect()->route('osiris.programas')->with('success', 'Programa activado correctamente.');
    }

    // Inactivar un programa
    public function inactivar($id)
    {
        $programa = Programa::findOrFail($id);
        $programa->estado = false;
        $programa->save();

        return redirect()->route('osiris.programas')->with('success', 'Programa inactivado correctamente.');
    }
}