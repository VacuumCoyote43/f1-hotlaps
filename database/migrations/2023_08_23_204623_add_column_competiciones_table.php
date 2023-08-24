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
        Schema::table('competiciones', function (Blueprint $table) {
            $table->unsignedBigInteger('juego_id')->nullable();
            $table->foreign('juego_id')->references('id')->on('juegos');

            $table->unsignedBigInteger('vehiculo_id')->nullable();
            $table->foreign('vehiculo_id')->references('id')->on('vehiculos');
            // $table->dropColumn('plataforma');
            // $table->dropColumn('vehiculo');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('competiciones', function (Blueprint $table) {
            $table->dropForeign(['juego_id']);
            $table->dropForeign(['vehiculo_id']);
        });
    }
};
