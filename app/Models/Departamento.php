<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory;

    // Definimos la tabla asociada
    protected $table = 'departamento';
    protected $primaryKey = 'cod_departamento';

    // Definimos los atributos que son asignables
    protected $fillable = [
        'nombre_departamento',
    ];

    // Definimos la relación con el modelo Aspirante
    public function aspirantes()
    {
        return $this->hasMany(Aspirante::class, 'cod_departamento');
    }

    // Definimos la relación con los municipios
    public function municipios()
    {
        return $this->hasMany(Municipio::class, 'cod_departamento');
    }
}
