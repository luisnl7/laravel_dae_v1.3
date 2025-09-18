<?php
// database/migrations/2025_07_22_130603_create_torneos_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTorneosTable extends Migration
{
    public function up()
    {
        Schema::create('torneos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('logo', 255)->nullable();
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->foreignId('deporte_id')->constrained('deportes')->onDelete('cascade');
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            $table->enum('estado', ['planificado', 'en_progreso', 'finalizado', 'cancelado'])->default('planificado');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('torneos');
    }
}