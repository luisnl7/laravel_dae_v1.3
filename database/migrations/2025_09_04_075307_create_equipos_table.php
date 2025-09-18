<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos')->onDelete('cascade');
            $table->string('nombre_equipo');
            $table->string('logo_equipo')->nullable();
            $table->string('fundacion_equipo')->nullable();
            $table->string('uniforme_equipo')->nullable();
            $table->timestamps();
        });

    }
    public function down()
    {
        Schema::dropIfExists('equipos');
    }
};
