<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('usuario_rol', function (Blueprint $table) {
    $table->id();
    $table->foreignId('usuario_id')->constrained('usuario')->onDelete('cascade');
    $table->foreignId('rol_id')->constrained('rol')->onDelete('cascade');
    $table->timestamps();
});
    }

    public function down()
    {
        Schema::dropIfExists('usuario_rol');
    }
};