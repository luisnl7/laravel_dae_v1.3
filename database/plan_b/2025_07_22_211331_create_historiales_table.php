<?php
// database/migrations/2025_07_22_130619_create_historiales_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistorialesTable extends Migration
{
    public function up()
    {
        Schema::create('historiales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matricula_id')->constrained()->onDelete('cascade');
            $table->foreignId('cuatrimestre_id')->constrained()->onDelete('cascade');
            $table->foreignId('actividad_id')->constrained()->onDelete('cascade');
            $table->enum('tipo', ['deportivo', 'cultural', 'academico']);
            $table->decimal('calificacion', 3, 1)->nullable();
            $table->string('profesor', 100)->nullable();
            $table->string('periodo', 50)->nullable();
            $table->string('grupo', 50)->nullable();
            $table->integer('horas_completadas')->nullable();
            $table->text('reconocimientos')->nullable();
            $table->text('evidencias')->nullable();
            $table->timestamps();
        });
    }
}