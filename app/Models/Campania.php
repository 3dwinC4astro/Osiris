<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campania extends Model
{
    use HasFactory;

    protected $table = 'campanias';
    protected $primaryKey = 'cod_campania';
    public $incrementing = true; // Indica que la clave primaria es auto-incrementable
    public $timestamps = true; // Asegúrate de que esto esté presente si utilizas created_at y updated_at

    protected $fillable = [
        'nombre_campania',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'id', 
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id', 'cod_usuario');
        //                                 ^ tabla relacionada ^ clave local ^ clave foránea en esta tabla
    }
}