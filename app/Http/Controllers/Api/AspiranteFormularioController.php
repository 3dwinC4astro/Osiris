<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Aspirante;
use Illuminate\Support\Facades\Validator;
use Exception;

class AspiranteFormularioController extends Controller
{
    // Obtener todos los aspirantes
    public function index()
    {
        try {
            $aspirantes = Aspirante::all();
            return response()->json(['data' => $aspirantes], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Ocurrió un error al obtener los aspirantes.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Registrar nuevo aspirante
    public function store(Request $request)
{
    try {
        // Validación de datos
        $validator = Validator::make($request->all(), [
            'cod_tipo' => 'required|exists:tipo_identificacion,cod_tipo',
            'numero_identificacion' => 'required|unique:aspirantes,numero_identificacion',
            'nombres_aspirante' => 'required|string|max:255',
            'apellidos_aspirante' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|date',
            'numero_celular' => 'required|digits:10',
            'email_aspirante' => 'required|email|unique:aspirantes,email_aspirante',
            'cod_genero' => 'required|exists:genero,cod_genero',
            'cod_departamento' => 'required|exists:departamento,cod_departamento',
            'cod_municipio' => 'required|exists:municipio,cod_municipio',
            'cod_campania' => 'required|exists:campanias,cod_campania',
            'cod_programa' => 'required|exists:programa,cod_programa',
        ], [
            // Mensajes personalizados
            'email_aspirante.unique' => 'El correo ya está en uso. Por favor, ingrese un nuevo correo.',
            'numero_identificacion.unique' => 'Este número de identificación ya está registrado.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        // Crear aspirante
        $aspirante = Aspirante::create($request->all());

        return response()->json([
            'message' => 'Registrado Exitosamente',
            'data' => $aspirante
        ], 201);

    } catch (Exception $e) {
        return response()->json([
            'message' => 'Ocurrió un error al registrar el aspirante.',
            'error' => $e->getMessage()
        ], 500);
    }
}
}