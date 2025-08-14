<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('materias', function (Blueprint $table) {
            $table->id('id_materia');
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->unsignedBigInteger('id_carrera')->nullable();
            $table->integer('semestre');
            $table->timestamps();

            $table->foreign('id_carrera')->references('id_carrera')->on('carreras')->onDelete('set null');
        });

        // Restricción CHECK para semestre
        DB::statement('ALTER TABLE materias ADD CONSTRAINT materia_semestre_check CHECK ((semestre > 0) AND (semestre <= 10))');
    }

    public function down()
    {
        Schema::dropIfExists('materias');
    }
};