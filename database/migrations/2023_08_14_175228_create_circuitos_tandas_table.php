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
        Schema::create('circuitos_tandas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('circuito_id');
            $table->foreign('circuito_id')->references('id')->on('circuitos');
            $table->unsignedBigInteger('competicion_id');
            $table->foreign('competicion_id')->references('id')->on('competiciones');
            $table->integer('tanda');
            $table->boolean('es_libre');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('circuitos_tandas');
    }
};
