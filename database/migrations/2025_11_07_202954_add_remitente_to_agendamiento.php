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
        Schema::table('agendamiento', function (Blueprint $table) {
            $table->string('nombre_destinatario')->nullable(); 
            $table->string('telefono_detinatario')->nullable();
            $table->string('documento_detinatario')->nullable();
            $table->string('ciudad_detinatario')->nullable();
            $table->string('barrio_detinatario')->nullable();
            $table->string('direccion_detinatario')->nullable();
            $table->string('lat_detinatario')->nullable();
            $table->string('lng_detinatario')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agendamiento', function (Blueprint $table) {
            //
        });
    }
};
