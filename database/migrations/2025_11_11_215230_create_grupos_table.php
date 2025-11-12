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
        Schema::create('grupos', function (Blueprint $t) {
            $t->id();
            $t->string('codigo')->unique(); // Ej: 1, 2, 3, 4, E
            $t->string('nombre');           // Ej: Grupo 1, Especial – Solo contado
            $t->unsignedSmallInteger('orden')->default(0);
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grupos');
    }
};
