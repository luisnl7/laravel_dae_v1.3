<?php
// database/migrations/2025_07_22_130618_create_actividades_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActividadesTable extends Migration
{
    public function up()
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->enum('tipo', ['taller', 'curso', 'club', 'equipo']);
            $table->text('descripcion')->nullable();
            $table->string('responsable', 100)->nullable();
            $table->string('horario', 100)->nullable();
            $table->tinyInteger('creditos')->nullable();
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('actividades');
    }
}