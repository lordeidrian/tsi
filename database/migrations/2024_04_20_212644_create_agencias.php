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
        Schema::create('agencias', function (Blueprint $table) {
            $table->id();
            $table->string('ciudad_id');
            $table->string('nombre');
            $table->string('direccion');
            $table->string('barrio')->nullable();
            $table->string('forma');
            $table->string('dia_de_entrega')->nullable();
            $table->string('lunes_viernes')->nullable();
            $table->string('sabado')->nullable();
            $table->string('telefono')->nullable();
            $table->text('mapa')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agencias');
    }
};
