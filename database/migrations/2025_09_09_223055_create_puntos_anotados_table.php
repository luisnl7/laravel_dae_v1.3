<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePuntosAnotadosTable extends Migration
{
    public function up()
    {
        Schema::create('puntos_anotados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partido_id')->constrained('partidos')->onDelete('cascade');
            $table->foreignId('jugador_id')->constrained('jugadores')->onDelete('cascade');
            $table->foreignId('equipo_id')->constrained('equipos')->onDelete('cascade');
            $table->integer('puntos');
            $table->integer('set_numero')->nullable(); // Solo para voley, null para básquet
            $table->integer('cuarto_numero')->nullable(); // Solo para básquet, null para voley
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('puntos_anotados');
    }
}
