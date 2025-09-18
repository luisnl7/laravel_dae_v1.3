<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncidentesTable extends Migration
{
    public function up()
    {
        Schema::create('incidentes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partido_id')->constrained('partidos')->onDelete('cascade');
            $table->foreignId('jugador_id')->constrained('jugadores')->onDelete('cascade');
            $table->enum('tipo_incidente', ['tarjeta_amarilla', 'tarjeta_roja', 'lesion', 'incidente_disciplinario']);
            
            // Para incidentes disciplinarios (peleas, groserías, etc.)
            $table->enum('nombre_incidente', [
                'N/A',
                'Insultos menores',
                'Comportamiento inadecuado',
                'Comportamiento disruptivo',
                'Comportamiento provocador',
                'Uso de lenguaje inapropiado',
                'Agresiones verbales',
                'Agresiones físicas',
                'Provocación a una pelea',
                'Protagonista de una pelea'
            ])->default('N/A');
            
            // Para lesiones
            $table->enum('nombre_lesion', [
                'N/A',
                'Muscular',
                'Desagarre',
                'Esguince',
                'Sobrecarga',
                'De rodilla',
                'De hombro',
                'De cuello',
                'De espalda',
                'De Abdomen',
                'Contusión',
                'Fractura'
            ])->default('N/A');
            
            $table->integer('minuto_incidente');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('incidentes');
    }
}
