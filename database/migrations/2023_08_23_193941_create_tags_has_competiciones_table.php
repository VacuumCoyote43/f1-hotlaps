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
        Schema::create('tags_has_competiciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tag_id')->constrained()->on('tags')->onDelete('cascade');
            $table->foreignId('competicion_id')->constrained()->on('competiciones')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tags_has_competiciones');
    }
};
