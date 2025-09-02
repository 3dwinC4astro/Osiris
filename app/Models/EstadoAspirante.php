<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoAspirante extends Model
{
    use HasFactory;

    protected $table = 'estados_aspirantes';
    protected $fillable = ['nombre'];
    public $timestamps = false;

    // Relación con aspirantes
    public function aspirantes()
    {
        return $this->hasMany(Aspirante::class, 'cod_estado');
    }
    public function estado_aspirante()
{
    return $this->belongsTo(EstadoAspirante::class, 'cod_estado');
}

}
