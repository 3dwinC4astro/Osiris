<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genero extends Model
{
    use HasFactory; 

    // Definimos la tabla asociada
    protected $table = 'genero';
    protected $primaryKey = 'cod_genero';

    // Definimos los atributos que son asignables
    protected $fillable = [
        'nombre_genero',
    ];

    // Definimos la relación con el modelo Aspirante
    public function aspirantes()
    {
        return $this->hasMany(Aspirante::class, 'cod_genero');
    }
}
