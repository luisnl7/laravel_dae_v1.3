<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('estadisticas_equipos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos')->onDelete('cascade');
            $table->foreignId('equipo_id')->constrained('equipos')->onDelete('cascade');
            $table->integer('pj')->default(0); // Partidos Jugados
            $table->integer('pg')->default(0); // Ganados
            $table->integer('pe')->default(0); // Empatados
            $table->integer('pp')->default(0); // Perdidos
            $table->integer('gf')->default(0); // Goles/Puntos a favor
            $table->integer('gc')->default(0); // Goles/Puntos en contra
            $table->integer('dg')->default(0); // Diferencia
            $table->integer('pts')->default(0); // Puntos
            $table->decimal('pv', 5, 2)->nullable(); // Porcentaje Victorias (Básquetbol)
            $table->integer('sf')->default(0); // Sets Favor (Vóley)
            $table->integer('sc')->default(0); // Sets Contra (Vóley)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('estadisticas_equipos');
    }
};
