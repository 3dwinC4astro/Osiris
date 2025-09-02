<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('seguimientos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_aspirante');
            $table->unsignedBigInteger('cod_usuario'); 
            $table->unsignedBigInteger('cod_estado'); 
            $table->text('observacion_seguimiento')->nullable(); 
            $table->dateTime('fecha_seguimiento')->default(now());
            $table->timestamp('fecha_registro')->useCurrent();

            // Claves foráneas
            $table->foreign('id_aspirante')->references('id_aspirante')->on('aspirantes')->onDelete('cascade');
            $table->foreign('cod_usuario')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('cod_estado')->references('id')->on('estados_aspirantes')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('seguimientos');
    }
};
