<?php
// database/migrations/2025_07_22_130608_create_resultados_partido_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultadosPartidoTable extends Migration
{
    public function up()
    {
        Schema::create('resultados_partido', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partido_id')->constrained('partidos')->onDelete('cascade');
            $table->foreignId('equipo_local_id')->constrained('equipos')->onDelete('cascade');
            $table->foreignId('equipo_visitante_id')->constrained('equipos')->onDelete('cascade');
            $table->integer('goles_local')->default(0);
            $table->integer('goles_visitante')->default(0);
            $table->integer('puntos_local')->default(0);
            $table->integer('puntos_visitante')->default(0);
            $table->integer('sets_local')->default(0);
            $table->integer('sets_visitante')->default(0);
            $table->integer('tarjetas_amarillas_local')->default(0);
            $table->integer('tarjetas_amarillas_visitante')->default(0);
            $table->integer('tarjetas_rojas_local')->default(0);
            $table->integer('tarjetas_rojas_visitante')->default(0);
            $table->text('incidentes')->nullable();
            $table->foreignId('ganador_id')->nullable()->constrained('equipos')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('resultados_partido');
    }
}