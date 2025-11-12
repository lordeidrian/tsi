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
        Schema::create('users_direcciones', function (Blueprint $table) {
            $table->id();
            $table->integer('id_users');
            $table->string('ciudad');
            $table->string('barrio');
            $table->string('direccion');
            $table->String('referencia')->nullable();
            $table->string('lat');
            $table->string('lng');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_direcciones');
    }
};
