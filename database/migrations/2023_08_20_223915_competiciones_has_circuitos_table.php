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
        Schema::create('competiciones_has_circuitos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('competicion_id');
            $table->unsignedBigInteger('circuito_id');
            $table->foreign('competicion_id')->references('id')->on('competiciones')->onDelete('cascade');
            $table->foreign('circuito_id')->references('id')->on('circuitos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competiciones_has_circuitos');
    }
};
