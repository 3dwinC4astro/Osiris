<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProgramasTable extends Migration
{
    public function up()
    {
        Schema::create('programa', function (Blueprint $table) {
            $table->id('cod_programa');
            $table->string('nombre_programa');
            $table->unsignedBigInteger('cod_tipo_programa');
            $table->unsignedBigInteger('cod_facultad');
            $table->boolean('estado')->default(true);
            $table->timestamps();
            $table->foreign('cod_tipo_programa')->references('cod_tipo_programa')->on('tipo_programa')->onDelete('cascade');
            $table->foreign('cod_facultad')->references('cod_facultad')->on('facultad')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('programa');
    }
}
