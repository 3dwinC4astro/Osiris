<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seguimiento;
use App\Models\EstadoAspirante;
use App\Models\Aspirante;

class SeguimientoController extends Controller
{
    // Muestra la lista de seguimientos en la vista osiris/seguimientos.blade.php
    public function index()
    {
        $seguimientos = Seguimiento::with(['estado', 'usuario', 'aspirante'])->get();
        $estados = EstadoAspirante::all(); 
        $aspirantes = Aspirante::all();
    
       $ultimoSeguimiento = Seguimiento::select('aspirante_id', 'estado_id', 'usuario_id', 'created_at')
    ->with(['estado', 'usuario'])
    ->orderBy('created_at', 'asc')
    ->get()
    ->unique('aspirante_id');

    
        return view('osiris.seguimientos', compact('seguimientos', 'estados', 'aspirantes', 'ultimoSeguimiento'));
    }
    
    
 

  

    public function store(Request $request)
    {

        $request->validate([
            'id_aspirante' => 'required|exists:aspirantes,id_aspirante',
            'cod_usuario' => 'required|exists:users,id',
            'observacion_seguimiento' => 'required|string',
            'cod_estado' => 'required|exists:estados_aspirantes,id',
            'fecha_seguimiento' => 'required|date',
        ]);
    
        Seguimiento::create([
            'id_aspirante' => $request->id_aspirante,
            'cod_usuario' => $request->cod_usuario,
            'observacion_seguimiento' => $request->observacion_seguimiento,
            'cod_estado' => $request->cod_estado,
            'fecha_seguimiento' => $request->fecha_seguimiento,
            'fecha_registro' => now(), 
        ]);
    
        return redirect()->back()->with('success', 'Seguimiento agregado correctamente.');
    }
    
    


   
  
  



}
