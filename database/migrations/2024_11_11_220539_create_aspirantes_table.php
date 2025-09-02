<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAspirantesTable extends Migration
{
    public function up()
    {
        Schema::create('aspirantes', function (Blueprint $table) {
            $table->id('id_aspirante');
            $table->unsignedBigInteger('cod_tipo');
            $table->string('numero_identificacion');
            $table->string('nombres_aspirante');
            $table->string('apellidos_aspirante');
            $table->date('fecha_nacimiento');
            $table->string('numero_celular');
            $table->string('email_aspirante');
            $table->unsignedBigInteger('cod_genero');
            $table->unsignedBigInteger('cod_departamento');
            $table->unsignedBigInteger('cod_municipio');
            $table->unsignedBigInteger('cod_campania');
            $table->unsignedBigInteger('cod_programa');
            $table->enum('estado', ['activo', 'inactivo'])->default('activo'); // Agregado campo de estado
            $table->timestamps();

            // Definir las claves foráneas
            $table->foreign('cod_tipo')->references('cod_tipo')->on('tipo_identificacion')->onDelete('cascade');
            $table->foreign('cod_genero')->references('cod_genero')->on('genero')->onDelete('cascade');
            $table->foreign('cod_departamento')->references('cod_departamento')->on('departamento')->onDelete('cascade');
            $table->foreign('cod_municipio')->references('cod_municipio')->on('municipio')->onDelete('cascade');
            $table->foreign('cod_campania')->references('cod_campania')->on('campanias')->onDelete('cascade');
            $table->foreign('cod_programa')->references('cod_programa')->on('programa')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('aspirantes');
    }
}
