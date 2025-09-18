<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJornadasTable extends Migration
{
    public function up()
    {
        Schema::create('jornadas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos')->onDelete('cascade');
            $table->integer('numero_jornada');
            $table->string('nombre_jornada')->nullable(); // 'Jornada 1', 'Fecha 1', etc.
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->enum('status', ['Programada', 'En Curso', 'Finalizada'])->default('Programada');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jornadas');
    }
}
