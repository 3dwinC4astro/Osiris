<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Genero;
use App\Models\TipoIdentificacion;
use App\Models\Programa;
use App\Models\Departamento;
use App\Models\Municipio;
use App\Models\Campania;
use Illuminate\Http\Request;  


class CatalogoController extends Controller
{
    public function generos()
    {
        return response()->json(Genero::all());
    }

    public function tiposDocumento()
    {
        return response()->json(TipoIdentificacion::all());
    }

    public function programas()
    {
        return response()->json(Programa::where('estado', '1')->get());
    }
    
    public function campanias()
    {
        return response()->json(Campania::where('estado', '1')->get());
    }
    

    public function departamentos()
    {
        return response()->json(Departamento::all());
    }

    public function municipios()
    {
        return response()->json(Municipio::all());
    }

    public function municipio(Request $request)
    {
        // Obtiene el parámetro cod_departamento desde la URL
        $codDepartamento = $request->query('cod_departamento');
        
        // Si no se recibe el cod_departamento, devuelve un error
        if (!$codDepartamento) {
            return response()->json(['error' => 'Departamento no especificado'], 400);
        }
    
        // Consulta los municipios filtrados por cod_departamento
        $municipios = Municipio::where('cod_departamento', $codDepartamento)->get();
    
        // Devuelve los municipios encontrados en formato JSON
        return response()->json($municipios);
    }
    

    
}
