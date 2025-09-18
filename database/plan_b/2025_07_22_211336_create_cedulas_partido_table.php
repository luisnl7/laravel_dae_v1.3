<?php
// database/migrations/2025_07_22_130611_create_cedulas_partido_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCedulasPartidoTable extends Migration
{
    public function up()
    {
        Schema::create('cedulas_partido', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partido_id')->constrained('partidos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cedulas_partido');
    }
}