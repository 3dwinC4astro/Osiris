<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Programa extends Model
{
    use HasFactory;

    // Definimos la tabla asociada
    protected $table = 'programa';
    protected $primaryKey = 'cod_programa'; 

    // Definimos los atributos que son asignables
    protected $fillable = [
        'nombre_programa',
        'cod_tipo_programa',
        'cod_facultad',
        'estado'
    ];

    // Definimos la relación con el modelo Aspirante
    public function aspirantes()
    {
        return $this->hasMany(Aspirante::class, 'cod_programa');
    }

    // Definimos la relación con el modelo TipoPrograma
public function tipo_programa()
{
    return $this->belongsTo(TipoPrograma::class, 'cod_tipo_programa', 'cod_tipo_programa');
}


    // Definimos la relación con el modelo Facultad
    public function facultad()
    {
        return $this->belongsTo(Facultad::class, 'cod_facultad');
    }
}
