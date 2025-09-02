<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Programa;
use App\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Mostrar la vista de usuarios
    public function index()
    {
        $programas = Programa::where('estado', 1)->get();
        $roles = Role::all();
        return view('osiris.usuarios', compact('programas', 'roles'));
    }

    /**
     * API: Retrieve paginated users for DataTables.
     */
    public function getUsers(Request $request)
    {
        $query = User::with(['programa', 'roles']);

        // Search filter
        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('nombres', 'like', "%{$search}%")
                  ->orWhere('correo', 'like', "%{$search}%");
            });
        }

        // Ordering
        if ($order = $request->input('order.0.column')) {
            $columns = [
                0 => 'nombres',
                1 => 'correo',
                2 => 'cod_programa',
                3 => 'roles.name',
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
        $users = $query->paginate($perPage, ['*'], 'page', $page);

        $data = $users->map(function ($user) {
            return [
                'id' => $user->id,
                'nombres' => $user->nombres,
                'correo' => $user->correo,
                'programa' => $user->programa->nombre_programa ?? 'Sin programa',
                'rol' => $user->roles->first()->name ?? 'Sin rol',
                'estado' => $user->estado ? 'Activo' : 'Inactivo',
                'ultimo_acceso' => $user->ultimo_acceso ? $user->ultimo_acceso->format('Y-m-d H:i:s') : 'Nunca',
            ];
        });

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => User::count(),
            'recordsFiltered' => $total,
            'data' => $data
        ]);
    }

    /**
     * API: Retrieve a single user for edit modal.
     */
    public function getUser($id)
    {
        $user = User::with('programa')->findOrFail($id);
        return response()->json([
            'id' => $user->id,
            'nombres' => $user->nombres,
            'correo' => $user->correo,
            'cod_programa' => $user->cod_programa,
            'programa' => $user->programa->nombre_programa ?? 'Sin programa',
            'ultimo_acceso' => $user->ultimo_acceso ? $user->ultimo_acceso->format('Y-m-d H:i:s') : 'Nunca',
        ]);
    }

    // Almacenar un nuevo usuario

    //maneja errores por ejemplo que el correo ya existe el error hazlo en español
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'nombres' => 'required|string|max:255',
                'correo' => 'required|email|unique:users,correo',
                'cod_programa' => 'nullable|integer|exists:programa,cod_programa',
            ]);

            User::create([
                'nombres' => $validatedData['nombres'],
                'correo' => $validatedData['correo'],
                'cod_programa' => $validatedData['cod_programa'] ?? null,
                'estado' => true,
            ]);

            return redirect()->route('osiris.usuarios')->with('success', 'Usuario creado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('osiris.usuarios')->with('error', 'Error al crear el usuario: ' . $e->getMessage());
        }
    }

    // Actualizar un usuario
    public function update(Request $request, $userId)
    {
        $validatedData = $request->validate([
            'nombres' => 'required|string|max:255',
            'correo' => 'required|email|unique:users,correo,' . $userId,
            'cod_programa' => 'nullable|integer|exists:programa,cod_programa',
        ]);

        $user = User::findOrFail($userId);
        $user->update([
            'nombres' => $validatedData['nombres'],
            'correo' => $validatedData['correo'],
            'cod_programa' => $validatedData['cod_programa'] ?? null,
        ]);

        return redirect()->route('osiris.usuarios')->with('success', 'Usuario actualizado correctamente.');
    }

    // Activar un usuario
    public function activar($id)
    {
        $user = User::findOrFail($id);
        $user->estado = true;
        $user->save();

        return redirect()->route('osiris.usuarios')->with('success', 'Usuario activado correctamente.');
    }

    // Inactivar un usuario
    public function inactivar($id)
    {
        $user = User::findOrFail($id);
        $user->estado = false;
        $user->save();

        return redirect()->route('osiris.usuarios')->with('success', 'Usuario inactivado correctamente.');
    }

    // Asignar rol a un usuario
    public function asignarRol(Request $request, $userId)
    {
        $request->validate([
            'rol' => 'required|exists:roles,id',
        ]);

        $user = User::findOrFail($userId);
        $mensaje = $user->roles()->exists() ? 'Rol actualizado correctamente.' : 'Rol asignado correctamente.';
        $user->roles()->sync([$request->input('rol')]);

        return redirect()->route('osiris.usuarios')->with('success', $mensaje);
    }
}