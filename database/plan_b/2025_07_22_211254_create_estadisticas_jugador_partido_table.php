<?php
// database/migrations/2025_07_22_130610_create_estadisticas_jugador_partido_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstadisticasJugadorPartidoTable extends Migration
{
    public function up()
    {
        Schema::create('estadisticas_jugador_partido', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jugador_id')->constrained('jugadores')->onDelete('cascade');
            $table->foreignId('partido_id')->constrained('partidos')->onDelete('cascade');
            $table->integer('goles')->default(0);
            $table->integer('asistencias')->default(0);
            $table->integer('puntos')->default(0);
            $table->integer('saques')->default(0);
            $table->integer('bloqueos')->default(0);
            $table->integer('rebotes')->default(0);
            $table->integer('tarjetas_amarillas')->default(0);
            $table->integer('tarjetas_rojas')->default(0);
            $table->integer('minutos_jugados')->default(0);
            $table->boolean('lesionado')->default(false);
            $table->boolean('titular')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('estadisticas_jugador_partido');
    }
}