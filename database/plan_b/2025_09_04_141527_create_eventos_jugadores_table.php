<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('eventos_jugadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partido_id')->constrained('partidos')->onDelete('cascade');
            $table->foreignId('jugador_id')->constrained('jugadores')->onDelete('cascade');
            $table->enum('tipo_evento', [
                'Gol', 'Punto', 'Asistencia', 'Tarjeta Amarilla', 'Tarjeta Roja'
            ]);
            $table->integer('minuto')->nullable(); // aplica solo en fútbol
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('eventos_jugadores');
    }
};
