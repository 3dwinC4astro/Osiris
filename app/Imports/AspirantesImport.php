<?php

namespace App\Imports;

use App\Models\Aspirante;
use Maatwebsite\Excel\Concerns\ToModel;

class AspirantesImport implements ToModel
{
    public function model(array $row)
    {
        return new Aspirante([
            'cod_tipo' => $row[1],
            'numero_identificacion' => $row[2],
            'nombres_aspirante' => $row[3],
            'apellidos_aspirante' => $row[4],
            'fecha_nacimiento' => $row[5],
            'numero_celular' => $row[6],
            'email_aspirante' => $row[7],
            'cod_genero' => $row[8],
            'cod_departamento' => $row[9],
            'cod_municipio' => $row[10],
            'cod_campania' => $row[11],
            'cod_programa' => $row[12],
            'estado' => $row[13],
        ]);
    }
}
