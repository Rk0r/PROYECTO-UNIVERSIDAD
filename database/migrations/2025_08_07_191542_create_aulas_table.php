<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('aulas', function (Blueprint $table) {
            $table->id('id_aula');
            $table->string('codigo', 10)->unique();
            $table->integer('capacidad');
            $table->timestamps();
        });

        // Restricción CHECK para capacidad
        DB::statement('ALTER TABLE aulas ADD CONSTRAINT aula_capacidad_check CHECK (capacidad > 0)');
    }

    public function down()
    {
        Schema::dropIfExists('aulas');
    }
};