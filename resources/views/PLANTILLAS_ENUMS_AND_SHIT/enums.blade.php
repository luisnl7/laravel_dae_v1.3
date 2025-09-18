<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*  //Migraciones ENUMS




    php artisan make:migration create_deportes_table


    class CreateDeportesTable extends Migration
    {
        public function up()
        {
            Schema::create('deportes', function (Blueprint $table) {
                $table->id();
                $table->enum('nombre', ['Fútbol', 'Básquetbol', 'Voleibol'])->default('Fútbol');
                $table->timestamps();
            });
        }

        public function down()
        {
            Schema::dropIfExists('deportes');
        }
    }




    php artisan make:migration create_categorias_table

    class CreateCategoriasTable extends Migration
    {
        public function up()
        {
            Schema::create('categorias', function (Blueprint $table) {
                $table->id();
                $table->enum('nombre', ['Varonil', 'Femenil', 'Mixto'])->default('Varonil');
                $table->timestamps();
            });
        }

        public function down()
        {
            Schema::dropIfExists('categorias');
        }
    }


    php artisan make:migration create_generos_table

        class CreateGenerosTable extends Migration
    {
        public function up()
        {
            Schema::create('generos', function (Blueprint $table) {
                $table->id();
                $table->enum('nombre', ['Masculino', 'Femenino'])->default('Masculino');
                $table->timestamps();
            });
        }

        public function down()
        {
            Schema::dropIfExists('generos');
        }
    }


        php artisan make:migration create_turnos_table


        class CreateTurnosTable extends Migration
        {
            public function up()
            {
                Schema::create('turnos', function (Blueprint $table) {
                    $table->id();
                    $table->enum('nombre', ['Matutino', 'Vespertino'])->default('Matutino');
                    $table->timestamps();
                });
            }

            public function down()
            {
                Schema::dropIfExists('turnos');
            }
        }




        php artisan make:migration create_lateralidades_table


        class CreateLateralidadesTable extends Migration
        {
        public function up()
        {
            Schema::create('lateralidades', function (Blueprint $table) {
                $table->id();
                $table->enum('nombre', ['Diestro', 'Zurdo', 'Ambas'])->default('Diestro');
                $table->timestamps();
            });
        }

        public function down()
        {
            Schema::dropIfExists('lateralidades');
        }
        }



        php artisan make:migration create_lesiones_table


        class CreateLesionesTable extends Migration
        {
        public function up()
        {
            Schema::create('lesiones', function (Blueprint $table) {
                $table->id();
                $table->enum('nombre', [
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
                $table->timestamps();
            });
        }
        }

        
        php artisan make:migration create_incidencias_table
        

        class CreateIncidenciasTable extends Migration
        {
            public function up()
            {
                Schema::create('incidencias', function (Blueprint $table) {
                    $table->id();
                    $table->enum('nombre', [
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
                    $table->timestamps();
                });
            }

            public function down()
            {
                Schema::dropIfExists('incidencias');
            }
        }



        php artisan make:migration create_estados_table
        

        class CreateEstadosTable extends Migration
        {
            public function up()
            {
                Schema::create('estados', function (Blueprint $table) {
                    $table->id();
                    $table->enum('nombre', ['Programado', 'Jugando', 'Finalizado', 'Pospuesto', 'Suspendido'])->default('Programado');
                    $table->timestamps();
                });
            }

            public function down()
            {
                Schema::dropIfExists('estados');
            }
        }


        php artisan make:migration create_statuses_table
        

        class CreateStatusesTable extends Migration
        {
            public function up()
            {
                Schema::create('statuses', function (Blueprint $table) {
                    $table->id();
                    $table->enum('nombre', ['Activo', 'Jugando', 'Finalizado', 'Pospuesto', 'Suspendido'])->default('Activo');
                    $table->timestamps();
                });
            }

            public function down()
            {
                Schema::dropIfExists('statuses');
            }
        }


        php artisan make:migration create_periodos_table


        class CreatePeriodosTable extends Migration
        {
            public function up()
            {
                Schema::create('periodos', function (Blueprint $table) {
                    $table->id();
                    $table->enum('nombre', ['Primavera', 'Verano', 'Otoño', 'Invierno'])->default('Primavera');
                    $table->timestamps();
                });
            }

            public function down()
            {
                Schema::dropIfExists('periodos');
            }
        }



*/