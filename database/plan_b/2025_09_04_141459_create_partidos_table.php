<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('partidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos')->onDelete('cascade');
            $table->foreignId('grupo_id')->nullable()->constrained('grupos')->onDelete('set null');
            $table->foreignId('jornada_id')->nullable()->constrained('jornadas')->onDelete('set null');
            $table->foreignId('equipo_local')->constrained('equipos')->onDelete('cascade');
            $table->foreignId('equipo_visitante')->constrained('equipos')->onDelete('cascade');
            $table->dateTime('fecha')->nullable();
            $table->time('hora')->nullable();
            $table->integer('goles_local')->nullable();
            $table->integer('goles_visitante')->nullable();
            $table->integer('sets_local')->nullable();
            $table->integer('sets_visitante')->nullable();
            $table->integer('puntos_local')->nullable();
            $table->integer('puntos_visitante')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('partidos');
    }
};
