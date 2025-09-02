<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('campanias', function (Blueprint $table) {
            $table->id('cod_campania'); 
            $table->unsignedBigInteger('id'); 
            $table->string('nombre_campania'); 
            $table->date('fecha_inicio'); 
            $table->date('fecha_fin'); 
            $table->boolean('estado')->default(true); 
            $table->timestamps(); 
    
            
            $table->foreign('id')->references('id')->on('users')->onDelete('cascade');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('campanias');
    }
    
};
