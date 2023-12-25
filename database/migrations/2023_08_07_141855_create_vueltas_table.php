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
        Schema::create('vueltas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('competicion_id');
            $table->foreign('competicion_id')->references('id')->on('competiciones');
            $table->unsignedBigInteger('circuito_id');
            $table->foreign('circuito_id')->references('id')->on('circuitos');
            $table->integer('tanda');
            $table->integer('vuelta');
            $table->string('tiempo');
            $table->boolean('dnf');
            $table->boolean('offtrack');
            $table->boolean('es_libre');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vueltas');
    }
};
