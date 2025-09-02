<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    // Si la tabla no usa la convención plural de Laravel, especifica el nombre de la tabla
    protected $table = 'roles';

    // Definir los atributos que pueden ser asignados masivamente
    protected $fillable = ['name'];

    // Si necesitas relaciones, por ejemplo, con el modelo User
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
