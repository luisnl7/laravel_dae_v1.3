<?php
// database/migrations/2025_07_22_130609_create_jugadores_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJugadoresTable extends Migration
{
    public function up()
    {
        Schema::create('jugadores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->string('apellidos', 100);
            $table->date('fecha_nacimiento')->nullable();
            $table->string('posicion', 50)->nullable();
            $table->integer('dorsal')->nullable();
            $table->decimal('altura', 3, 2)->nullable();
            $table->integer('peso')->nullable();
            $table->foreignId('equipo_id')->constrained('equipos')->onDelete('cascade');
            $table->string('foto', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jugadores');
    }
}