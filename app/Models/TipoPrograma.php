<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoPrograma extends Model
{
    protected $table = 'tipo_programa';
    protected $primaryKey = 'cod_tipo_programa';
    protected $fillable = ['nombre_tipo_programa'];
}
