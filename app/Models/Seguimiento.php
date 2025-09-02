<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seguimiento extends Model
{
    

    protected $dates = ['fecha_seguimiento'];

    protected $table = 'seguimientos';
    protected $fillable = [
        'id_aspirante',
        'cod_usuario',
        'cod_estado',
        'observacion_seguimiento',
        'tipo_seguimiento',
        'fecha_seguimiento'
    ];
    public $timestamps = false;

    // Relaciones
    public function aspirante()
    {
        return $this->belongsTo(Aspirante::class, 'id_aspirante');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'cod_usuario');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoAspirante::class, 'cod_estado');
    }
    
}
