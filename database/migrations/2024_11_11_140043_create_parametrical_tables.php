<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateParametricalTables extends Migration
{
    public function up()
    {
        // Tabla TipoIdentificacion
        Schema::create('tipo_identificacion', function (Blueprint $table) {
            $table->id('cod_tipo');
            $table->string('nombre_identificacion');
            $table->timestamps();
        });

        // Tabla Genero
        Schema::create('genero', function (Blueprint $table) {
            $table->id('cod_genero');
            $table->string('nombre_genero');
            $table->timestamps();
        });

        // Tabla Departamento
        Schema::create('departamento', function (Blueprint $table) {
            $table->id('cod_departamento');
            $table->string('nombre_departamento');
            $table->timestamps();
        });

        // Tabla Municipio
        Schema::create('municipio', function (Blueprint $table) {
            $table->id('cod_municipio');
            $table->string('nombre_municipio');
            $table->unsignedBigInteger('cod_departamento'); // Usar el tipo correcto para la clave foránea
            $table->foreign('cod_departamento')
                  ->references('cod_departamento')->on('departamento')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            $table->timestamps();
        });


         // Tabla TipoPrograma
         Schema::create('tipo_programa', function (Blueprint $table) {
            $table->id('cod_tipo_programa');
            $table->string('nombre_tipo_programa');
            $table->timestamps();
        });

        // Tabla Facultad
        Schema::create('facultad', function (Blueprint $table) {
            $table->id('cod_facultad');
            $table->string('nombre_facultad');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('municipio');
        Schema::dropIfExists('departamento');
        Schema::dropIfExists('genero');
        Schema::dropIfExists('tipo_identificacion');
        Schema::dropIfExists('facultad');
        Schema::dropIfExists('tipo_programa');
    }
}
