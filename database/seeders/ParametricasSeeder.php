<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParametricasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insertar Tipos de Identificación
        $tipos_identificacion = [
            ['cod_tipo' => 1, 'nombre_identificacion' => 'Cédula de ciudadanía'],
            ['cod_tipo' => 2, 'nombre_identificacion' => 'Cédula de extranjería'],
            ['cod_tipo' => 3, 'nombre_identificacion' => 'Tarjeta de identidad'],
            ['cod_tipo' => 4, 'nombre_identificacion' => 'Pasaporte'],
        ];

        DB::table('tipo_identificacion')->insert($tipos_identificacion);

        // Insertar Géneros
        $generos = [
            ['cod_genero' => 1, 'nombre_genero' => 'Masculino'],
            ['cod_genero' => 2, 'nombre_genero' => 'Femenino'],
            ['cod_genero' => 3, 'nombre_genero' => 'Otro'],
        ];

        DB::table('genero')->insert($generos);

        // Insertar Departamentos
        $departamentos = [
            ['cod_departamento' => 1, 'nombre_departamento' => 'AMAZONAS'],
            ['cod_departamento' => 2, 'nombre_departamento' => 'ANTIOQUIA'],
            ['cod_departamento' => 3, 'nombre_departamento' => 'ARAUCA'],
            ['cod_departamento' => 4, 'nombre_departamento' => 'ATLÁNTICO'],
            ['cod_departamento' => 5, 'nombre_departamento' => 'BOLÍVAR'],
            ['cod_departamento' => 6, 'nombre_departamento' => 'BOYACÁ'],
            ['cod_departamento' => 7, 'nombre_departamento' => 'CALDAS'],
            ['cod_departamento' => 8, 'nombre_departamento' => 'CASANARE'],
            ['cod_departamento' => 9, 'nombre_departamento' => 'CAUCA'],
            ['cod_departamento' => 10, 'nombre_departamento' => 'CAQUETÁ'],
            ['cod_departamento' => 11, 'nombre_departamento' => 'CESAR'],
            ['cod_departamento' => 12, 'nombre_departamento' => 'CHOCÓ'],
            ['cod_departamento' => 13, 'nombre_departamento' => 'CÓRDOBA'],
            ['cod_departamento' => 14, 'nombre_departamento' => 'CUNDINAMARCA'],
            ['cod_departamento' => 15, 'nombre_departamento' => 'GUAINÍA'],
            ['cod_departamento' => 16, 'nombre_departamento' => 'GUAVIARE'],
            ['cod_departamento' => 17, 'nombre_departamento' => 'HUILA'],
            ['cod_departamento' => 18, 'nombre_departamento' => 'LA GUAJIRA'],
            ['cod_departamento' => 19, 'nombre_departamento' => 'MAGDALENA'],
            ['cod_departamento' => 20, 'nombre_departamento' => 'META'],
            ['cod_departamento' => 21, 'nombre_departamento' => 'NARIÑO'],
            ['cod_departamento' => 22, 'nombre_departamento' => 'NORTE DE SANTANDER'],
            ['cod_departamento' => 23, 'nombre_departamento' => 'PUTUMAYO'],
            ['cod_departamento' => 24, 'nombre_departamento' => 'QUINDÍO'],
            ['cod_departamento' => 25, 'nombre_departamento' => 'RISARALDA'],
            ['cod_departamento' => 26, 'nombre_departamento' => 'SANTANDER'],
            ['cod_departamento' => 27, 'nombre_departamento' => 'SUCRE'],
            ['cod_departamento' => 28, 'nombre_departamento' => 'TOLIMA'],
            ['cod_departamento' => 29, 'nombre_departamento' => 'VALLE DEL CAUCA'],
            ['cod_departamento' => 30, 'nombre_departamento' => 'VAUPÉS'],
            ['cod_departamento' => 31, 'nombre_departamento' => 'VICHADA'],
        ];

        DB::table('departamento')->insert($departamentos);

        // Insertar datos en la tabla tipo_programa
        DB::table('tipo_programa')->insert([
            ['nombre_tipo_programa' => 'Programas de Pregrado'],
            ['nombre_tipo_programa' => 'Programas Tecnológicos'],
            ['nombre_tipo_programa' => 'Especializaciones'],
            ['nombre_tipo_programa' => 'Maestrías'],
            ['nombre_tipo_programa' => 'Doctorados'],
            ['nombre_tipo_programa' => 'Educación Virtual'],
            ['nombre_tipo_programa' => 'Educación para el Trabajo'],
            ['nombre_tipo_programa' => 'Cursos'],
        ]);

         // Insertar facultades en la tabla facultad
         DB::table('facultad')->insert([
            ['nombre_facultad' => 'Facultad de Humanidades y Ciencias Sociales'],
            ['nombre_facultad' => 'Facultad de Ciencias Contables, Económicas y Administrativas'],
            ['nombre_facultad' => 'Facultad de Educación'],
            ['nombre_facultad' => 'Facultad de Ciencias de la Salud'],
            ['nombre_facultad' => 'Facultad de Ingeniería'],
        ]);
    }
}
