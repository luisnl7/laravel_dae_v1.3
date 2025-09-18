<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('expedientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('matricula')->index();
            $table->string('sexo')->nullable()->index();
            $table->string('carrera')->nullable();
            $table->string('correo')->nullable();
            $table->string('disciplina')->nullable()->index();
            $table->string('libera')->nullable();
            $table->string('periodo')->nullable()->index();         // P2025, P2026...
            $table->string('fuente_archivo')->nullable()->index();  // nombre del Excel
            $table->timestamps();
            $table->unique(['matricula','periodo','disciplina']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('expedientes');
    }
};
