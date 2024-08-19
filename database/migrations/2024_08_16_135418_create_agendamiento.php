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
        Schema::create('agendamiento', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('nombre');
            $table->string('telefono');
            $table->string('ciudad');
            $table->string('barrio');
            $table->string('direccion');
            $table->String('referencia');
            $table->string('lat');
            $table->string('lng');
            $table->string('volumen');
            $table->string('descripcion');
            $table->string('remitente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendamiento');
    }
};
