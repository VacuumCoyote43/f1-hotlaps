<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('
            CREATE VIEW resultados_competicion AS
            SELECT  user_id, SUM(puntos) AS puntos, competicion_id, pilotos.team as team
            FROM resultados
            JOIN users ON users.id = user_id
            JOIN pilotos ON pilotos.id = users.piloto_id
            GROUP BY user_id, competicion_id, users.name, pilotos.team

            UNION ALL

            SELECT `users`.`id` AS `user_id`,0 AS `puntos`,`competiciones_has_users`.`competicion_id` AS `competicion_id`,`pilotos`.`team` AS `team`
            FROM users
            LEFT JOIN resultados r ON users.id = r.user_id
            JOIN competiciones_has_users ON users.id = competiciones_has_users.user_id
            JOIN pilotos  ON pilotos.id = users.piloto_id
            WHERE r.user_id IS NULL; '
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resultados_competicion');
    }
};
