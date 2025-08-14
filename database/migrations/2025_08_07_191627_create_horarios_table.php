<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id('id_horario');
            $table->unsignedBigInteger('id_materia')->nullable();
            $table->unsignedBigInteger('id_aula')->nullable();
            $table->string('dia_semana', 15);
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->timestamps();

            $table->foreign('id_materia')->references('id_materia')->on('materias')->onDelete('cascade');
            $table->foreign('id_aula')->references('id_aula')->on('aulas')->onDelete('set null');
        });

        // Restricciones CHECK
        DB::statement('ALTER TABLE horarios ADD CONSTRAINT horario_check CHECK (hora_inicio < hora_fin)');
        DB::statement("ALTER TABLE horarios ADD CONSTRAINT horario_dia_semana_check CHECK (dia_semana IN ('Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'))");
    }

    public function down()
    {
        Schema::dropIfExists('horarios');
    }
};