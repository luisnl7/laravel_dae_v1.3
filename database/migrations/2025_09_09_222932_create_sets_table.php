<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// 5. MIGRACIÓN: create_sets_table.php (Para Voleibol)
class CreateSetsTable extends Migration
{
    public function up()
    {
        Schema::create('sets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partido_id')->constrained('partidos')->onDelete('cascade');
            $table->integer('numero_set'); // 1, 2, 3, 4, 5
            $table->integer('puntos_local')->default(0);
            $table->integer('puntos_visitante')->default(0);
            $table->enum('ganador', ['local', 'visitante'])->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sets');
    }
}
