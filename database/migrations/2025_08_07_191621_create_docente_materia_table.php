<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('docente_materia', function (Blueprint $table) {
            $table->unsignedBigInteger('id_docente');
            $table->unsignedBigInteger('id_materia');
            
            $table->foreign('id_docente')->references('id_docente')->on('docentes')->onDelete('cascade');
            $table->foreign('id_materia')->references('id_materia')->on('materias')->onDelete('cascade');
            
            $table->primary(['id_docente', 'id_materia']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('docente_materia');
    }
};