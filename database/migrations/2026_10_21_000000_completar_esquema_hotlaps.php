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
        // "participantes" chocaba con la relación del mismo nombre del modelo
        Schema::table('competiciones', function (Blueprint $table) {
            $table->renameColumn('participantes', 'max_participantes');
        });

        Schema::table('competiciones', function (Blueprint $table) {
            $table->text('descripcion')->nullable()->after('nombre');
            $table->boolean('publica')->default(true)->change();
        });

        Schema::table('competiciones_has_users', function (Blueprint $table) {
            $table->unique(['competicion_id', 'user_id']);
        });

        Schema::table('circuitos', function (Blueprint $table) {
            $table->string('mapa')->nullable()->change();
            $table->string('codigo', 2)->nullable()->after('pais');
            $table->unsignedSmallInteger('orden')->default(0)->after('codigo');
            $table->date('fecha')->nullable()->after('orden');
            $table->boolean('finalizado')->default(false)->after('fecha');
        });

        Schema::table('vueltas', function (Blueprint $table) {
            $table->unsignedInteger('tiempo')->nullable()->change();
            $table->boolean('dnf')->default(false)->change();
            $table->boolean('offtrack')->default(false)->change();
        });

        Schema::table('resultados', function (Blueprint $table) {
            $table->unsignedSmallInteger('posicion')->nullable()->after('circuito_id');
            $table->unsignedInteger('puntos')->default(0)->change();
            $table->unsignedInteger('tiempo')->nullable()->change();
            $table->unique(['circuito_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resultados', function (Blueprint $table) {
            $table->dropUnique(['circuito_id', 'user_id']);
            $table->dropColumn('posicion');
            $table->longText('puntos')->change();
            $table->text('tiempo')->change();
        });

        Schema::table('vueltas', function (Blueprint $table) {
            $table->integer('tiempo')->change();
        });

        Schema::table('circuitos', function (Blueprint $table) {
            $table->dropColumn(['codigo', 'orden', 'fecha', 'finalizado']);
        });

        Schema::table('competiciones_has_users', function (Blueprint $table) {
            $table->dropUnique(['competicion_id', 'user_id']);
        });

        Schema::table('competiciones', function (Blueprint $table) {
            $table->dropColumn('descripcion');
            $table->renameColumn('max_participantes', 'participantes');
        });
    }
};
