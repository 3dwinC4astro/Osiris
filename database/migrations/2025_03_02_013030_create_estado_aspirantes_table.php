<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up()
    {
        Schema::create('estados_aspirantes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50)->unique();
        });

        // Insertar valores iniciales
        DB::table('estados_aspirantes')->insert([
            ['nombre' => 'Sin contactar'],
            ['nombre' => 'Contactado'],
            ['nombre' => 'Interesado'],
            ['nombre' => 'En proceso de inscripción'],
            ['nombre' => 'Inscrito'],
            ['nombre' => 'No interesado'],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('estados_aspirantes');
    }
};
