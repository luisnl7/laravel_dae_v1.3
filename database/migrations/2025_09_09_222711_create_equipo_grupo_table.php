<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEquipoGrupoTable extends Migration
{
    public function up()
    {
        Schema::create('equipo_grupo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipo_id')->constrained('equipos')->onDelete('cascade');
            $table->foreignId('grupo_id')->constrained('grupos')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['equipo_id', 'grupo_id']); // Evitar duplicados
        });
    }

    public function down()
    {
        Schema::dropIfExists('equipo_grupo');
    }
}
