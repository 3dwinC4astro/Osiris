<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoIdentificacion extends Model
{
    use HasFactory;

    // Definimos la tabla asociada
    protected $table = 'tipo_identificacion';

    // Definimos los atributos que son asignables
    protected $fillable = [
        'nombre_identificacion',
    ];

    // Definimos la relación con el modelo Aspirante
    public function aspirantes()
    {
        return $this->hasMany(Aspirante::class, 'cod_tipo');
    }
}
