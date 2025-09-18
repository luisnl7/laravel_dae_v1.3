<?php
// database/migrations/2025_07_22_130607_create_partidos_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartidosTable extends Migration
{
    public function up()
    {
        Schema::create('partidos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->time('hora');
            $table->string('lugar', 100);
            $table->foreignId('jornada_id')->constrained('jornadas')->onDelete('cascade');
            $table->foreignId('torneo_id')->constrained('torneos')->onDelete('cascade');
            $table->enum('estado', ['programado', 'en_juego', 'finalizado', 'aplazado', 'cancelado'])->default('programado');
            $table->string('arbitro_principal', 100)->nullable();
            $table->timestamps();
        });
    }
}