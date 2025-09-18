<?php
// database/migrations/2025_07_22_130612_create_convocatorias_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConvocatoriasTable extends Migration
{
    public function up()
    {
        Schema::create('convocatorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cedula_id')->constrained('cedulas_partido')->onDelete('cascade');
            $table->foreignId('jugador_id')->constrained('jugadores')->onDelete('cascade');
            $table->boolean('presente')->default(true);
            $table->boolean('capitán')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('convocatorias');
    }
}