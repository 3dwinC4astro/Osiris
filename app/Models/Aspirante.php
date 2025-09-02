<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirante extends Model
{
    use HasFactory;

    // Nombre de la tabla en la base de datos
    protected $table = 'aspirantes';
    protected $primaryKey = 'id_aspirante';

    // Definir los atributos que se pueden asignar masivamente
    protected $fillable = [
        'cod_tipo',
        'numero_identificacion',
        'nombres_aspirante',
        'apellidos_aspirante',
        'fecha_nacimiento',
        'numero_celular',
        'email_aspirante',
        'cod_genero',
        'cod_departamento',
        'cod_municipio',
        'cod_campania',
        'cod_programa',
    ];

    // Definición de las relaciones
    public function tipoIdentificacion()
    {
        return $this->belongsTo(TipoIdentificacion::class, 'cod_tipo');
    }

    public function genero()
    {
        return $this->belongsTo(Genero::class, 'cod_genero');
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'cod_departamento');
    }

    public function municipio()
    {
        return $this->belongsTo(Municipio::class, 'cod_municipio');
    }

    public function campania()
    {
        return $this->belongsTo(Campania::class, 'cod_campania');
    }

    public function programa()
    {
        return $this->belongsTo(Programa::class, 'cod_programa');
    }
    
    public function seguimientos()
    {
        return $this->hasMany(Seguimiento::class, 'id_aspirante');
    }

  

    
}
