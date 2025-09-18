<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAsistenciasTable extends Migration
{
    public function up()
    {
        Schema::table('asistencias', function (Blueprint $table) {
            // Eliminar columnas antiguas (de presencia)
            $table->dropColumn(['presente', 'minutos_jugados', 'observaciones']);
            
            // Agregar nuevas columnas para asistencias (pases)
            $table->foreignId('gol_id')->nullable()->constrained('goles')->onDelete('cascade');
            $table->foreignId('punto_id')->nullable()->constrained('puntos_anotados')->onDelete('cascade');
            $table->string('tipo_asistencia'); // Tipo de asistencia/pase
        });
    }

    public function down()
    {
        Schema::table('asistencias', function (Blueprint $table) {
            // Restaurar columnas antiguas
            $table->boolean('presente')->default(true);
            $table->integer('minutos_jugados')->nullable();
            $table->text('observaciones')->nullable();
            
            // Eliminar nuevas columnas
            $table->dropForeign(['gol_id']);
            $table->dropForeign(['punto_id']);
            $table->dropColumn(['gol_id', 'punto_id', 'tipo_asistencia']);
        });
    }
}
