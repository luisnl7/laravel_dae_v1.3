<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('usuario', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellido_paterno');
            $table->string('apellido_materno')->nullable();
            $table->string('telefono')->nullable();
            $table->string('matricula')->unique();
            $table->string('email')->unique();
            $table->string('usuario')->unique();
            $table->string('password');
            $table->string('rol');
            $table->string('cuatrimestre')->nullable();
            $table->string('turno')->nullable();
            $table->string('grupo')->nullable();
            $table->string('genero')->nullable();
            $table->string('nacionalidad')->nullable();
            $table->date('fecharegistro')->default(now());
            $table->string('foto_perfil')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('usuario');
    }
};