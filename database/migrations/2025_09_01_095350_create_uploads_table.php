<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('uploads', function (Blueprint $table) {
            $table->id();
            $table->string('original_name');
            $table->string('stored_path');
            $table->string('periodo')->nullable(); // extraído del nombre del archivo
            $table->integer('rows_imported')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('uploads');
    }
};
