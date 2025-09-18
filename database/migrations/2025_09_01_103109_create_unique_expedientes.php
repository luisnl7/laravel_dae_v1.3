<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
       
         Schema::table('expedientes', function (Blueprint $table) {
            if (!Schema::hasColumn('expedientes','disciplina')) return;
            $table->unique(['matricula','periodo','disciplina'],'exp_unq_mat_per_dis');
        });
    }
    public function down(): void {
        Schema::table('expedientes', function (Blueprint $table) {
            $table->dropUnique('exp_unq_mat_per_dis');
        });
    }
};