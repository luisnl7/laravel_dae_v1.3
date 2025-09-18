<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGolesTable extends Migration
{
    public function up()
    {
        Schema::create('goles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partido_id')->constrained('partidos')->onDelete('cascade');
            $table->foreignId('jugador_id')->constrained('jugadores')->onDelete('cascade');
            $table->foreignId('equipo_id')->constrained('equipos')->onDelete('cascade');
            $table->integer('minuto_gol');
            $table->enum('tipo_gol', ['Normal', 'Penal', 'Autogol', 'Tiro Libre'])->default('Normal');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('goles');
    }
}