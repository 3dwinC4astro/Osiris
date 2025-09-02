<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipio extends Model
{
    use HasFactory;

    // Definimos la tabla asociada
    protected $table = 'municipio';
    protected $primaryKey = 'cod_municipio';

    // Definimos los atributos que son asignables
    protected $fillable = [
        'nombre_municipio',
        'cod_departamento',
    ];

    // Definimos la relación con el modelo Aspirante
    public function aspirantes()
    {
        return $this->hasMany(Aspirante::class, 'cod_municipio');
    }

    // Definimos la relación con el modelo Departamento
    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'cod_departamento');
    }
}
