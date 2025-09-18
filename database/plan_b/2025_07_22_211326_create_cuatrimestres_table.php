<?php
// database/migrations/2025_07_22_130613_create_cuatrimestres_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCuatrimestresTable extends Migration
{
    public function up()
    {
        Schema::create('cuatrimestres', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('numero');
            $table->string('nombre', 50);
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->enum('estado', ['activo', 'inactivo', 'planificado'])->default('inactivo');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cuatrimestres');
    }
}