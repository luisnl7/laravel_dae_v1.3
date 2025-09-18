<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// 6. MIGRACIÓN: create_cuartos_table.php (Para Básquetbol)
class CreateCuartosTable extends Migration
{
    public function up()
    {
        Schema::create('cuartos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partido_id')->constrained('partidos')->onDelete('cascade');
            $table->integer('numero_cuarto'); // 1, 2, 3, 4
            $table->integer('puntos_local')->default(0);
            $table->integer('puntos_visitante')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cuartos');
    }
}
