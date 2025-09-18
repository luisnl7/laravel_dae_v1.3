<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('importaciones', function (Blueprint $table) {
            $table->id();
            $table->string('archivo');
            $table->string('periodo');
            $table->integer('total_registros')->default(0);
            $table->timestamps();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('importaciones');
    }
};
