<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoIdentificacion;
use App\Models\Genero;
use App\Models\Departamento;
use App\Models\Municipio;
use App\Models\Programa;
use App\Models\Campania;

class TablasParametricasSeeder extends Seeder
{
    public function run()
    {
        // Datos para la tabla TipoIdentificacion
        TipoIdentificacion::insert([
            ['nombre_identificacion' => 'Cédula de ciudadanía'],
            ['nombre_identificacion' => 'Cédula de extranjería'],
            ['nombre_identificacion' => 'Pasaporte'],
            ['nombre_identificacion' => 'Tarjeta de identidad'],
        ]);

        // Datos para la tabla Genero
        Genero::insert([
            ['nombre_genero' => 'Masculino'],
            ['nombre_genero' => 'Femenino'],
            ['nombre_genero' => 'No binario'],
            ['nombre_genero' => 'Prefiero no decir'],
        ]);

        // Datos para la tabla Departamento
        Departamento::insert([
            ['nombre_departamento' => 'Antioquia'],
            ['nombre_departamento' => 'Cundinamarca'],
            ['nombre_departamento' => 'Valle del Cauca'],
            ['nombre_departamento' => 'Bogotá D.C.'],
        ]);

        // Datos para la tabla Municipio
        Municipio::insert([
            ['nombre_municipio' => 'Medellín', 'cod_departamento' => 1],
            ['nombre_municipio' => 'Bogotá', 'cod_departamento' => 2],
            ['nombre_municipio' => 'Cali', 'cod_departamento' => 3],
            ['nombre_municipio' => 'Chocontá', 'cod_departamento' => 2],
        ]);

        // Datos para la tabla Programa
        Programa::insert([
            ['nombre_programa' => 'Ingeniería de Sistemas'],
            ['nombre_programa' => 'Administración de Empresas'],
            ['nombre_programa' => 'Psicología'],
            ['nombre_programa' => 'Derecho'],
        ]);

        // Datos para la tabla Campania
        Campania::insert([
            ['nombre_campaña' => 'Campaña de inscripción 2024-1'],
            ['nombre_campaña' => 'Campaña de sensibilización ambiental'],
            ['nombre_campaña' => 'Campaña de salud mental'],
            ['nombre_campaña' => 'Campaña de prevención de violencia'],
        ]);
    }
}
