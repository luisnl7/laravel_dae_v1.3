<?php
// database/migrations/2025_07_22_130601_create_deportes_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeportesTable extends Migration
{
    public function up()
    {
        Schema::create('deportes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->text('reglas')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('deportes');
    }
}