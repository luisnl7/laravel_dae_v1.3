<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::create('jugadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipo_id')->constrained('equipos')->onDelete('cascade');
            $table->string('nombre_jugador');
            $table->string('apellido_paterno');
            $table->string('apellido_materno')->nullable()->default(null);;
            $table->string('ciudad_jugador')->nullable();
            $table->string('posicion_jugador')->nullable();
            $table->string('telefono')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('matricula')->unique()->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->decimal('peso_jugador', 5, 2)->nullable();
            $table->decimal('altura_jugador', 5, 2)->nullable();
            $table->enum('lateralidad_jugador', ['Diestro', 'Zurdo', 'Ambas'])->default('Diestro');
            $table->integer('dorsal_jugador')->nullable();
            $table->enum('genero', ['Masculino', 'Femenino'])->default('Masculino');
            $table->enum('carrera', [
                'Licenciatura en Administración ( LAD )',
                'Ingeniería Ambiental y Sustentabilidad ( IAS )',
                'Ingeniería en Tecnologías de la Información ( IID )',
                'Ingeniería Financiera ( IFI )',
                'Ingeniería Industrial ( IIN )',
                'Ingeniería en Biotecnología ( IBT )',
                'Ingeniería en Sistemas Electrónicos ( ISE )'
            ])->default('Ingeniería en Tecnologías de la Información ( IID )');
            $table->enum('turno', ['Matutino', 'Vespertino'])->default('Matutino');
            $table->string('foto_perfil')->nullable();
            $table->timestamps();
        });

    }

    public function down()
    {
        Schema::dropIfExists('jugadores');
    }
};
