<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConvocatoriasTable extends Migration
{
    public function up()
    {
        Schema::create('convocatorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partido_id')->constrained('partidos')->onDelete('cascade');
            $table->foreignId('equipo_id')->constrained('equipos')->onDelete('cascade');
            $table->foreignId('jugador_id')->constrained('jugadores')->onDelete('cascade');
            $table->boolean('es_titular')->default(false);
            $table->integer('numero_dorsal');
            $table->timestamps();
            
            // Un jugador no puede estar convocado dos veces para el mismo partido del mismo equipo
            $table->unique(['partido_id', 'equipo_id', 'jugador_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('convocatorias');
    }
}
