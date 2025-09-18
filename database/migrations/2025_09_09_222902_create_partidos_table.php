<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartidosTable extends Migration
{
    public function up()
    {
        Schema::create('partidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos')->onDelete('cascade');
            $table->foreignId('jornada_id')->constrained('jornadas')->onDelete('cascade');
            $table->foreignId('equipo_local_id')->constrained('equipos')->onDelete('cascade');
            $table->foreignId('equipo_visitante_id')->constrained('equipos')->onDelete('cascade');
            $table->foreignId('grupo_id')->nullable()->constrained('grupos')->onDelete('set null');
            
            // Fecha y hora
            $table->date('fecha_partido');
            $table->time('hora_partido');
            $table->string('cancha')->nullable();
            
            // Status del partido
            $table->enum('status', ['Programado', 'En Curso', 'Finalizado', 'Suspendido', 'Aplazado'])->default('Programado');
            
            // Resultados Fútbol
            $table->integer('goles_local')->nullable()->default(0);
            $table->integer('goles_visitante')->nullable()->default(0);
            $table->boolean('ganador_penales')->nullable()->default(false);
            
            // Resultados Básquetbol/Voleibol
            $table->integer('puntos_local')->nullable()->default(0);
            $table->integer('puntos_visitante')->nullable()->default(0);
            
            // Resultados Voleibol
            $table->integer('sets_local')->nullable()->default(0);
            $table->integer('sets_visitante')->nullable()->default(0);
            
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('partidos');
    }
}
