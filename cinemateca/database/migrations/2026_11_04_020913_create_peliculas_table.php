<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('peliculas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo',50);
            $table->string('año');
            $table->string('nacionalidad',20);
            $table->string('cinematografia',20);
            $table->string('idioma',20);
            $table->string('clasificacion',50);
            $table->string('resumen',1000);
            $table->string('observacion',500);
            $table->integer('codigodirector');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peliculas');
    }
};
