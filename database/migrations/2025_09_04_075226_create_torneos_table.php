<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('torneos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_torneo');
            $table->enum('deporte_torneo', ['Fútbol', 'Básquetbol', 'Voleibol'])->default('Fútbol');
            $table->enum('categoria_torneo', ['Varonil', 'Femenil', 'Mixto'])->default('Varonil');
            $table->string('logo_torneo')->nullable();
            $table->text('descripcion_torneo')->nullable();
            $table->enum('status_torneo', ['Programado', 'Jugando', 'Finalizado', 'Pospuesto', 'Suspendido'])->default('Programado');
            $table->date('fecha_inicio');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('torneos');
    }
};
