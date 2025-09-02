<?php

namespace App\Http\Controllers;

use App\Models\Aspirante;
use App\Models\Programa;
use App\Models\Departamento;
use App\Models\Genero;
use App\Models\Municipio;
use App\Models\Campania;
use App\Models\TipoIdentificacion;
use App\Models\EstadoAspirante;
use Illuminate\Http\Request;
use App\Imports\AspirantesImport;
use Symfony\Component\HttpFoundation\StreamedResponse;


class AspiranteController extends Controller
{
    // Método para mostrar la vista de aspirantes
    public function index(Request $request)
    {
        $user = auth()->user();

        $tiposIdentificacion = TipoIdentificacion::all();
        $generos = Genero::all();
        $programas = Programa::where('estado', 1)->get();
        $campanias = Campania::where('estado', 1)->get();
        $programasFiltro = Programa::all();
        $campaniasFiltro = Campania::all();
        $departamentos = Departamento::all();
        $municipios = Municipio::all();
        $estados = EstadoAspirante::all();


    
   

        $filtroCampania = $request->input('filtro_campania');
        $filtroPrograma = $request->input('filtro_programa');
        $filtroEstado = $request->input('filtro_estado');
        $filtroGenero = $request->input('filtro_genero');


        
        return view('osiris.index', compact(
            'tiposIdentificacion',
            'generos',
            'programas',
            'campaniasFiltro',
            'programasFiltro',
            'campanias',
            'departamentos',
            'municipios',
            'estados',
            'filtroCampania',
            'filtroPrograma',
            'filtroEstado',
            'filtroGenero'
        ));
    }

    // Método para obtener municipios según el departamento
    public function obtenerMunicipios($cod_departamento)
    {
        $municipios = Municipio::where('cod_departamento', $cod_departamento)->get();
        return response()->json($municipios);
    }

    // Método para almacenar un nuevo aspirante
    public function store(Request $request)
    {
        try {
            // Validación de los campos
            $request->validate([
                'cod_tipo' => 'required|exists:tipo_identificacion,cod_tipo',
                'numero_identificacion' => 'required|string|max:255|unique:aspirantes,numero_identificacion',
                'nombres_aspirante' => 'required|string|max:255',
                'apellidos_aspirante' => 'required|string|max:255',
                'fecha_nacimiento' => 'required|date',
                'numero_celular' => 'required|numeric',
                'email_aspirante' => 'required|email|unique:aspirantes,email_aspirante',
                'cod_genero' => 'required|exists:genero,cod_genero',
                'cod_departamento' => 'required|exists:departamento,cod_departamento',
                'cod_municipio' => 'required|exists:municipio,cod_municipio',
                'cod_campania' => 'required|exists:campanias,cod_campania',
                'cod_programa' => 'required|exists:programa,cod_programa',
            ]);

            // Crear un nuevo aspirante
            Aspirante::create([
                'cod_tipo' => $request->cod_tipo,
                'numero_identificacion' => $request->numero_identificacion,
                'nombres_aspirante' => $request->nombres_aspirante,
                'apellidos_aspirante' => $request->apellidos_aspirante,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'numero_celular' => $request->numero_celular,
                'email_aspirante' => $request->email_aspirante,
                'cod_genero' => $request->cod_genero,
                'cod_departamento' => $request->cod_departamento,
                'cod_municipio' => $request->cod_municipio,
                'cod_campania' => $request->cod_campania,
                'cod_programa' => $request->cod_programa,
                'estado' => 'activo',
            ]);

            return redirect()->route('aspirantes.index')->with('success', 'Aspirante agregado correctamente');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ocurrió un error al agregar el aspirante: ' . $e->getMessage());
        }
    }

    // Método para mostrar el formulario de edición
    public function edit($id)
    {
        $aspirante = Aspirante::findOrFail($id);
        $tiposIdentificacion = TipoIdentificacion::all();
        $generos = Genero::all();
        $departamentos = Departamento::all();
        $municipios = Municipio::where('cod_departamento', $aspirante->cod_departamento)->get();
        $campanias = Campania::where('estado', 1)->get();
        $programas = Programa::where('estado', 1)->get();

        return view('osiris.edit', compact(
            'aspirante',
            'tiposIdentificacion',
            'generos',
            'departamentos',
            'municipios',
            'campanias',
            'programas'
        ));
    }

    // Método para actualizar los datos de un aspirante
    public function update(Request $request, $id_aspirante)
    {
        try {
            $request->validate([
                'cod_tipo' => 'required|exists:tipo_identificacion,cod_tipo',
                'numero_identificacion' => 'required|string|max:255|unique:aspirantes,numero_identificacion,' . $id_aspirante . ',id_aspirante',
                'nombres_aspirante' => 'required|string|max:255',
                'apellidos_aspirante' => 'required|string|max:255',
                'fecha_nacimiento' => 'required|date',
                'numero_celular' => 'required|numeric',
                'email_aspirante' => 'required|email|unique:aspirantes,email_aspirante,' . $id_aspirante . ',id_aspirante',
                'cod_genero' => 'required|exists:genero,cod_genero',
                'cod_departamento' => 'required|exists:departamento,cod_departamento',
                'cod_municipio' => 'required|exists:municipio,cod_municipio',
                'cod_campania' => 'required|exists:campanias,cod_campania',
                'cod_programa' => 'required|exists:programa,cod_programa',
            ]);

            $aspirante = Aspirante::findOrFail($id_aspirante);
            $aspirante->update([
                'cod_tipo' => $request->cod_tipo,
                'numero_identificacion' => $request->numero_identificacion,
                'nombres_aspirante' => $request->nombres_aspirante,
                'apellidos_aspirante' => $request->apellidos_aspirante,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'numero_celular' => $request->numero_celular,
                'email_aspirante' => $request->email_aspirante,
                'cod_genero' => $request->cod_genero,
                'cod_departamento' => $request->cod_departamento,
                'cod_municipio' => $request->cod_municipio,
                'cod_campania' => $request->cod_campania,
                'cod_programa' => $request->cod_programa,
            ]);

            return redirect()->back()->with('success', 'Aspirante actualizado correctamente');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al actualizar el aspirante: ' . $e->getMessage());
        }
    }

    // Método para eliminar un aspirante
    public function destroy($id)
    {
        try {
            // Find the aspirante or throw 404
            $aspirante = Aspirante::findOrFail($id);

            // Check if user has permission to delete
            if (!auth()->user()->hasAnyRole(['administrador', 'mercadeo'])) {
                return redirect()->back()->with('error', 'No tienes permiso para eliminar aspirantes.');
            }

            // Delete related seguimientos first (if any)
            $aspirante->seguimientos()->delete();

            // Delete the aspirante
            $aspirante->delete();

            return redirect()->route('aspirantes.index')->with('success', 'Aspirante eliminado correctamente');
        } catch (\Exception $e) {
            \Log::error('Error al eliminar aspirante: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al eliminar el aspirante: ' . $e->getMessage());
        }
    }

    // Método para mostrar los detalles de un aspirante
    public function show($id)
    {
        $user = auth()->user();

        $aspirante = Aspirante::with('seguimientos')->findOrFail($id);

        if (($user->hasRole('docente') || $user->hasRole('director')) && $aspirante->cod_programa != $user->cod_programa) {
            return redirect()->back()->with('error', 'No tienes permiso para ver este aspirante.');
        }

        $estados = EstadoAspirante::all();
        $tiposIdentificacion = TipoIdentificacion::all();
        $generos = Genero::all();
        $programas = Programa::where('estado', 1)->get();
        $campanias = Campania::where('estado', 1)->get();
        $departamentos = Departamento::all();
        $municipios = Municipio::all();

        return view('osiris.seguimientos', compact(
            'aspirante',
            'estados',
            'tiposIdentificacion',
            'generos',
            'programas',
            'campanias',
            'departamentos',
            'municipios'
        ));
    }

    // Método para activar un aspirante
    public function activar($id)
    {
        try {
            $aspirante = Aspirante::findOrFail($id);
            $aspirante->estado = 'activo';
            $aspirante->save();
            return redirect()->back()->with('success', 'Aspirante activado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al activar el aspirante: ' . $e->getMessage());
        }
    }

    // Método para inactivar un aspirante
    public function inactivar($id)
    {
        try {
            $aspirante = Aspirante::findOrFail($id);
            $aspirante->estado = 'inactivo';
            $aspirante->save();
            return redirect()->back()->with('success', 'Aspirante inactivado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al inactivar el aspirante: ' . $e->getMessage());
        }
    }



public function apiIndex(Request $request)
{
    try {
        $user = auth()->user();

        $query = Aspirante::query()
            ->with(['departamento', 'municipio', 'genero', 'programa', 'campania', 'seguimientos.estado'])
            ->select([
                'aspirantes.id_aspirante',
                'aspirantes.numero_identificacion',
                'aspirantes.nombres_aspirante',
                'aspirantes.apellidos_aspirante',
                'aspirantes.fecha_nacimiento',
                'aspirantes.numero_celular',
                'aspirantes.email_aspirante',
                'aspirantes.cod_departamento',
                'aspirantes.cod_municipio',
                'aspirantes.cod_genero',
                'aspirantes.cod_programa',
                'aspirantes.cod_campania',
                'aspirantes.created_at',
                'aspirantes.estado'
            ]);

        // Filtro por rol
        if ($user->hasRole('docente') || $user->hasRole('director')) {
            $query->where('cod_programa', $user->cod_programa);
        }

        // Filtros comunes
        if ($filtroCampania = $request->input('filtro_campania')) {
            $query->where('cod_campania', $filtroCampania);
        }

        if ($filtroPrograma = $request->input('filtro_programa')) {
            $query->where('cod_programa', $filtroPrograma);
        }

        if ($filtroGenero = $request->input('filtro_genero')) {
            $query->where('cod_genero', $filtroGenero);
        }

        // ✅ FILTRO POR ESTADO DE SEGUIMIENTO CORREGIDO
        if ($filtroEstado = $request->input('filtro_estado')) {
            \Log::info('Filtro estado recibido: ' . $filtroEstado);
            
            if ($filtroEstado === 'sin-seguimiento') {
                // Aspirantes sin seguimientos
                $query->whereDoesntHave('seguimientos');
            } else {
                // Aspirantes con último seguimiento en el estado específico
                $query->whereHas('seguimientos', function ($subquery) use ($filtroEstado) {
                    $subquery->where('cod_estado', $filtroEstado)
                        ->whereRaw('seguimientos.id = (
                            SELECT MAX(s2.id)
                            FROM seguimientos s2
                            WHERE s2.id_aspirante = seguimientos.id_aspirante
                        )');
                });
            }
        }

        // Búsqueda general
        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('nombres_aspirante', 'like', "%{$search}%")
                  ->orWhere('apellidos_aspirante', 'like', "%{$search}%")
                  ->orWhere('numero_identificacion', 'like', "%{$search}%")
                  ->orWhere('email_aspirante', 'like', "%{$search}%")
                  ->orWhere('numero_celular', 'like', "%{$search}%");
            });
        }

        // Ordenamiento
        if ($order = $request->input('order.0.column')) {
            $columns = [
                0 => 'numero_identificacion',
                1 => 'nombres_aspirante',
                2 => 'apellidos_aspirante',
                3 => 'fecha_nacimiento',
                4 => 'numero_celular',
                5 => 'email_aspirante',
                10 => 'created_at',
                12 => 'estado'
            ];
            $direction = $request->input('order.0.dir', 'asc');
            $query->orderBy($columns[$order] ?? 'created_at', $direction);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Debug: Log de la consulta SQL
        \Log::info('Query SQL: ' . $query->toSql());
        \Log::info('Query bindings: ' . json_encode($query->getBindings()));

        // Paginación
        $perPage = $request->input('length', 25);
        $page = $request->input('start', 0) / $perPage + 1;

        $aspirantes = $query->paginate($perPage, ['*'], 'page', $page);

        // Log del resultado
        \Log::info('Total aspirantes encontrados: ' . $aspirantes->total());

        // Transformación de los datos
        $data = $aspirantes->map(function ($aspirante) {
            $ultimoSeguimiento = $aspirante->seguimientos->sortByDesc('id')->first();
            
            return [
                'id_aspirante' => $aspirante->id_aspirante,
                'numero_identificacion' => $aspirante->numero_identificacion,
                'nombres_aspirante' => $aspirante->nombres_aspirante,
                'apellidos_aspirante' => $aspirante->apellidos_aspirante,
                'edad' => \Carbon\Carbon::parse($aspirante->fecha_nacimiento)->age,
                'fecha_nacimiento' => $aspirante->fecha_nacimiento,
                'numero_celular' => $aspirante->numero_celular,
                'email_aspirante' => $aspirante->email_aspirante,
                'departamento' => $aspirante->departamento->nombre_departamento ?? 'N/A',
                'municipio' => $aspirante->municipio->nombre_municipio ?? 'N/A',
                'genero' => $aspirante->genero->nombre_genero ?? 'N/A',
                'programa' => $aspirante->programa->nombre_programa ?? 'N/A',
                'created_at' => $aspirante->created_at ? $aspirante->created_at->format('Y-m-d') : 'N/A',
                'campania' => $aspirante->campania->nombre_campania ?? 'N/A',
                'estado' => $aspirante->estado === 'activo' ? 'Activo' : 'Inactivo',
                'contacto' => $ultimoSeguimiento && $ultimoSeguimiento->estado 
                    ? $ultimoSeguimiento->estado->nombre 
                    : 'Sin seguimiento',
                'acciones' => $this->getAccionesHtml($aspirante)
            ];
        });

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => Aspirante::count(),
            'recordsFiltered' => $aspirantes->total(),
            'data' => $data
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error en apiIndex: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        return response()->json(['error' => 'Error en el servidor: ' . $e->getMessage()], 500);
    }
}


   

    // Método privado para generar el HTML de las acciones
    private function getAccionesHtml($aspirante)
    {
        $html = '<div style="display: flex; gap: 10px; align-items: center;">';

        if (auth()->user()->hasRole('administrador') || auth()->user()->hasRole('mercadeo')) {
            $html .= '<button class="action-btn boton_editar" title="Modificar" data-bs-toggle="modal" data-bs-target="#modificarModal' . $aspirante->id_aspirante . '"><i class="fas fa-edit"></i></button>';

            // Add delete button and form
            $html .= '<form id="deleteForm' . $aspirante->id_aspirante . '" action="' . route('aspirantes.destroy', $aspirante->id_aspirante) . '" method="POST" style="display:inline;">' .
                     csrf_field() .
                     method_field('DELETE') .
                     '<button type="button" class="action-btn boton_eliminar" title="Eliminar Interesado" data-bs-toggle="modal" data-bs-target="#eliminarModal' . $aspirante->id_aspirante . '"><i class="fas fa-trash-alt"></i></button>' .
                     '</form>';

            // Delete confirmation modal
            $html .= '
            <div class="modal fade" id="eliminarModal' . $aspirante->id_aspirante . '" tabindex="-1" aria-labelledby="eliminarModalLabel' . $aspirante->id_aspirante . '" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="eliminarModalLabel' . $aspirante->id_aspirante . '">Confirmar Eliminación</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            ¿Estás seguro de que deseas eliminar a ' . htmlspecialchars($aspirante->nombres_aspirante . ' ' . $aspirante->apellidos_aspirante) . '? Esta acción no se puede deshacer.
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-danger" onclick="document.getElementById(\'deleteForm' . $aspirante->id_aspirante . '\').submit();">Confirmar</button>
                        </div>
                    </div>
                </div>
            </div>';

            // Generar las opciones de Tipo de Identificación
            $tiposIdentificacion = \App\Models\TipoIdentificacion::all();
            $tipoOptions = '';
            foreach ($tiposIdentificacion as $tipo) {
                $selected = $aspirante->cod_tipo == $tipo->cod_tipo ? 'selected' : '';
                $tipoOptions .= '<option value="' . $tipo->cod_tipo . '" ' . $selected . '>' . htmlspecialchars($tipo->nombre_identificacion) . '</option>';
            }

            // Generar las opciones de Género
            $generos = \App\Models\Genero::all();
            $generoOptions = '';
            foreach ($generos as $genero) {
                $selected = $aspirante->cod_genero == $genero->cod_genero ? 'selected' : '';
                $generoOptions .= '<option value="' . $genero->cod_genero . '" ' . $selected . '>' . htmlspecialchars($genero->nombre_genero) . '</option>';
            }

            // Generar las opciones de Departamento
            $departamentos = \App\Models\Departamento::all();
            $departamentoOptions = '<option value="">Selecciona un Departamento</option>';
            foreach ($departamentos as $departamento) {
                $selected = $aspirante->cod_departamento == $departamento->cod_departamento ? 'selected' : '';
                $departamentoOptions .= '<option value="' . $departamento->cod_departamento . '" ' . $selected . '>' . htmlspecialchars($departamento->nombre_departamento) . '</option>';
            }

            // Generar las opciones de Campaña
            $campanias = \App\Models\Campania::where('estado', 1)->get();
            $campaniaOptions = '';
            foreach ($campanias as $campania) {
                $selected = $aspirante->cod_campania == $campania->cod_campania ? 'selected' : '';
                $campaniaOptions .= '<option value="' . $campania->cod_campania . '" ' . $selected . '>' . htmlspecialchars($campania->nombre_campania) . '</option>';
            }

            // Generar las opciones de Programa
            $programas = \App\Models\Programa::where('estado', 1)->get();
            $programaOptions = '';
            foreach ($programas as $programa) {
                $selected = $aspirante->cod_programa == $programa->cod_programa ? 'selected' : '';
                $programaOptions .= '<option value="' . $programa->cod_programa . '" ' . $selected . '>' . htmlspecialchars($programa->nombre_programa) . '</option>';
            }

            // Construir el modal de edición
            $html .= '
            <div class="modal fade" id="modificarModal' . $aspirante->id_aspirante . '" tabindex="-1" aria-labelledby="modificarModalLabel' . $aspirante->id_aspirante . '" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modificarModalLabel' . $aspirante->id_aspirante . '">Modificar Aspirante</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="formModificarAspirante' . $aspirante->id_aspirante . '" method="POST" action="' . route('aspirantes.update', $aspirante->id_aspirante) . '">
                                ' . csrf_field() . '
                                ' . method_field('PUT') . '
                                <div class="mb-3">
                                    <label for="edit_cod_tipo' . $aspirante->id_aspirante . '" class="form-label">Tipo de Identificación</label>
                                    <select class="form-control" id="edit_cod_tipo' . $aspirante->id_aspirante . '" name="cod_tipo" required>
                                        ' . $tipoOptions . '
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_numero_identificacion' . $aspirante->id_aspirante . '" class="form-label">Número de Identificación</label>
                                    <input type="text" class="form-control" id="edit_numero_identificacion' . $aspirante->id_aspirante . '" name="numero_identificacion" value="' . htmlspecialchars($aspirante->numero_identificacion) . '" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_nombres_aspirante' . $aspirante->id_aspirante . '" class="form-label">Nombres</label>
                                    <input type="text" class="form-control" id="edit_nombres_aspirante' . $aspirante->id_aspirante . '" name="nombres_aspirante" value="' . htmlspecialchars($aspirante->nombres_aspirante) . '" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_apellidos_aspirante' . $aspirante->id_aspirante . '" class="form-label">Apellidos</label>
                                    <input type="text" class="form-control" id="edit_apellidos_aspirante' . $aspirante->id_aspirante . '" name="apellidos_aspirante" value="' . htmlspecialchars($aspirante->apellidos_aspirante) . '" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_fecha_nacimiento' . $aspirante->id_aspirante . '" class="form-label">Fecha de Nacimiento</label>
                                    <input type="date" class="form-control" id="edit_fecha_nacimiento' . $aspirante->id_aspirante . '" name="fecha_nacimiento" value="' . htmlspecialchars($aspirante->fecha_nacimiento) . '" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_numero_celular' . $aspirante->id_aspirante . '" class="form-label">Número de Celular</label>
                                    <input type="text" class="form-control" id="edit_numero_celular' . $aspirante->id_aspirante . '" name="numero_celular" value="' . htmlspecialchars($aspirante->numero_celular) . '" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_email_aspirante' . $aspirante->id_aspirante . '" class="form-label">Correo Electrónico</label>
                                    <input type="email" class="form-control" id="edit_email_aspirante' . $aspirante->id_aspirante . '" name="email_aspirante" value="' . htmlspecialchars($aspirante->email_aspirante) . '" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_cod_genero' . $aspirante->id_aspirante . '" class="form-label">Género</label>
                                    <select class="form-control" id="edit_cod_genero' . $aspirante->id_aspirante . '" name="cod_genero" required>
                                        ' . $generoOptions . '
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_cod_departamento' . $aspirante->id_aspirante . '" class="form-label">Departamento</label>
                                    <select class="form-control edit_departamento" id="edit_cod_departamento' . $aspirante->id_aspirante . '" name="cod_departamento" data-aspirante-id="' . $aspirante->id_aspirante . '" required>
                                        ' . $departamentoOptions . '
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_cod_municipio' . $aspirante->id_aspirante . '" class="form-label">Municipio</label>
                                    <select class="form-control edit_municipio" id="edit_cod_municipio' . $aspirante->id_aspirante . '" name="cod_municipio" data-selected-municipio="' . $aspirante->cod_municipio . '" required>
                                        <option value="">Selecciona un Municipio</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_cod_campania' . $aspirante->id_aspirante . '" class="form-label">Campaña</label>
                                    <select class="form-control" id="edit_cod_campania' . $aspirante->id_aspirante . '" name="cod_campania" required>
                                        ' . $campaniaOptions . '
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_cod_programa' . $aspirante->id_aspirante . '" class="form-label">Programa</label>
                                    <select class="form-control" id="edit_cod_programa' . $aspirante->id_aspirante . '" name="cod_programa" required>
                                        ' . $programaOptions . '
                                    </select>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>';
        }

        if ($aspirante->estado == "activo") {
            $html .= '<form action="' . route('osiris.aspirantes.inactivar', $aspirante->id_aspirante) . '" method="POST" style="display:inline;">' .
                     csrf_field() .
                     '<button type="submit" class="action-btn boton_inactivar_icon" title="Inactivar"><i class="fas fa-user-xmark"></i></button>' .
                     '</form>';
        } else {
            $html .= '<form action="' . route('osiris.aspirantes.activar', $aspirante->id_aspirante) . '" method="POST" style="display:inline;">' .
                     csrf_field() .
                     '<button type="submit" class="action-btn boton_activar_icon" title="Activar"><i class="fas fa-user-check"></i></button>' .
                     '</form>';
        }

        $html .= '<button class="action-btn boton_ver" title="Ver aspirante" onclick="window.location.href=\'' . route('aspirantes.show', $aspirante->id_aspirante) . '\'"><i class="fas fa-eye"></i></button>';
        $html .= '</div>';

        return $html;
    }


public function exportarCSV(Request $request)
{
    $request->validate([
        'fecha_inicio' => 'required|date',
        'fecha_fin'    => 'required|date|after_or_equal:fecha_inicio',
    ]);

    $fileName = 'aspirantes_' . now()->format('Ymd_His') . '.csv';

    $response = new \Symfony\Component\HttpFoundation\StreamedResponse(function () use ($request) {
        $handle = fopen('php://output', 'w');

        // Encabezados CSV
        fputcsv($handle, [
            'ID',
            'Tipo Identificación',
            'Número Identificación',
            'Nombres',
            'Apellidos',
            'Fecha Nacimiento',
            'Número Celular',
            'Email',
            'Género',
            'Departamento',
            'Municipio',
            'Campaña',
            'Programa',
            'Fecha Registro'
        ]);

        // Determinar columna de fecha a usar (si no existe created_at)
        $fechaColumna = \Schema::hasColumn('aspirantes', 'created_at') ? 'created_at' : 'fecha_registro';

        Aspirante::with(['tipoIdentificacion', 'genero', 'departamento', 'municipio', 'campania', 'programa'])
            ->when($request->filled('fecha_inicio') && $request->filled('fecha_fin'), function ($query) use ($request, $fechaColumna) {
                return $query->whereBetween($fechaColumna, [
                    $request->fecha_inicio . ' 00:00:00',
                    $request->fecha_fin . ' 23:59:59'
                ]);
            })
            ->orderBy($fechaColumna, 'asc')
            ->chunk(500, function ($aspirantes) use ($handle, $fechaColumna) {
                foreach ($aspirantes as $asp) {
                    fputcsv($handle, [
                        $asp->id_aspirante ?? '',
                        optional($asp->tipoIdentificacion)->nombre_tipo ?? '',
                        $asp->numero_identificacion ?? '',
                        $asp->nombres_aspirante ?? '',
                        $asp->apellidos_aspirante ?? '',
                        $asp->fecha_nacimiento ?? '',
                        $asp->numero_celular ?? '',
                        $asp->email_aspirante ?? '',
                        optional($asp->genero)->nombre_genero ?? '',
                        optional($asp->departamento)->nombre_departamento ?? '',
                        optional($asp->municipio)->nombre_municipio ?? '',
                        optional($asp->campania)->nombre_campania ?? '',
                        optional($asp->programa)->nombre_programa ?? '',
                        optional($asp->$fechaColumna)->format('Y-m-d H:i') ?? ''
                    ]);
                }
            });

        fclose($handle);
    });

    $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
    $response->headers->set('Content-Disposition', "attachment; filename=\"$fileName\"");

    return $response;
}



}