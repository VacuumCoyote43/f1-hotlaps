<?php

namespace Database\Seeders;

use App\Models\Competicion;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Competicion::factory(300)->create();
        $this->call([
            VehiculoSeeder::class,
            JuegoSeeder::class,
            PilotosSeeder::class,
        ]);
    }

    //iniciar

    public function iniciar()
    {
        $this->call([
            VueltasSeeder::class
        ]);
        return;

        $this->call([
            PilotosSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@admin.es',
            'password' => bcrypt('admin'),
            'es_admin' => true,
            'dorsal' => 0,
        ]);

//         Mejores tiempos de los circuitos hechos con el excel
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (1, 4, 23, 1, '2', '1:14:496', '2023-08-11 17:30:16', '2023-08-11 17:30:18');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (2, 4, 23, 2, '3', '1:34:947', '2023-08-11 17:30:17', '2023-08-11 17:30:18');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (3, 4, 23, 3, '3', '1:36:256', '2023-08-11 17:30:17', '2023-08-11 17:30:19');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (4, 4, 23, 4, '1', '1:26:512', '2023-08-11 17:30:43', '2023-08-11 17:30:45');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (5, 4, 23, 5, '3', '1:23:806', '2023-08-11 17:31:21', '2023-08-11 17:31:22');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (6, 4, 24, 1, '3', '1:13:669', '2023-08-11 17:31:51', '2023-08-11 17:31:52');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (7, 4, 24, 2, '1', '1:38:775', '2023-08-11 17:32:18', '2023-08-11 17:32:19');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (8, 4, 24, 3, '2', '1:38:099', '2023-08-11 17:32:45', '2023-08-11 17:32:46');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (9, 4, 24, 4, '3', '1:25:279', '2023-08-11 17:33:12', '2023-08-11 17:33:13');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (10, 4, 24, 5, '2', '1:24:905', '2023-08-11 17:33:34', '2023-08-11 17:33:36');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (11, 4, 25, 1, '1', '1:15:886', '2023-08-11 17:34:19', '2023-08-11 17:34:21');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (12, 4, 25, 2, '2', '1:37:537', '2023-08-11 17:34:46', '2023-08-11 17:34:48');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (13, 4, 25, 3, '1', '1:41:374', '2023-08-11 17:35:11', '2023-08-11 17:35:13');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (14, 4, 25, 4, '2', '1:26:503', '2023-08-11 17:35:43', '2023-08-11 17:35:44');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (15, 4, 25, 5, '1', '1:25:817', '2023-08-11 17:36:33', '2023-08-11 17:36:34');
//         INSERT INTO `resultados` (`id`, `competicion_id`, `user_id`, `circuito_id`, `puntos`, `tiempo`, `created_at`, `updated_at`) VALUES (16, 4, 26, 1, '0', '1:17:143', '2023-08-11 17:38:34', '2023-08-11 17:38:35');
//
//         INSERT INTO `circuitos` (`id`, `nombre`, `mapa`, `pais`, `competicion_id`, `created_at`, `updated_at`) VALUES (1, 'Interlagos', 'interlagos.avif', 'Brasil', 4, '2023-08-11 16:56:27', '2023-08-11 16:56:27');
//         INSERT INTO `circuitos` (`id`, `nombre`, `mapa`, `pais`, `competicion_id`, `created_at`, `updated_at`) VALUES (2, 'Barhein', 'barhein.avif', 'Barhein', 4, '2023-08-11 17:16:56', '2023-08-11 17:16:56');
//         INSERT INTO `circuitos` (`id`, `nombre`, `mapa`, `pais`, `competicion_id`, `created_at`, `updated_at`) VALUES (3, 'Silverstone', 'silverstone.avif', 'Reino Unido', 4, '2023-08-11 17:17:24', '2023-08-11 17:17:24');
//         INSERT INTO `circuitos` (`id`, `nombre`, `mapa`, `pais`, `competicion_id`, `created_at`, `updated_at`) VALUES (4, 'Hungaroring', 'hungaroring.avif', 'Hungria', 4, '2023-08-11 17:17:51', '2023-08-11 17:17:52');
//         INSERT INTO `circuitos` (`id`, `nombre`, `mapa`, `pais`, `competicion_id`, `created_at`, `updated_at`) VALUES (5, 'Autodromo Hnos Rodriguez', 'mexico.avif', 'Mexico', 4, '2023-08-11 17:21:24', '2023-08-11 17:21:25');
//         INSERT INTO `circuitos` (`id`, `nombre`, `mapa`, `pais`, `competicion_id`, `created_at`, `updated_at`) VALUES (6, 'Autodromo Hnos Rodriguez', 'mexico.avif', 'Mexico', 4, '2023-08-11 17:21:24', '2023-08-11 17:21:25');

        User::factory(20)->create();

        $competiciones = Competicion::all();
        $users = User::all();
        foreach ($competiciones as $competicion) {
            $competicion->users()->attach($users->random(5));
        }

        User::factory()->create([
            'name' => 'sidney',
            'email' => 'sidancacar@gmail.com',
            'password' => bcrypt('admin'),
            'es_admin' => true,
            'dorsal' => 95,
            'piloto_id' => 1,
        ]);

        //Adrian
        User::factory()->create([
            'name' => 'adrian',
            'email' => 'adrian@hotlaps.es',
            'password' => bcrypt('admin'),
            'es_admin' => false,
            'dorsal' => 33,
            'piloto_id' => 2,
        ]);

        //Marcos
        User::factory()->create([
            'name' => 'marcos',
            'email' => 'marcos@hotlaps.es',
            'password' => bcrypt('admin'),
            'es_admin' => false,
            'dorsal' => 14,
            'piloto_id' => 5,
        ]);

        //Fabio
        User::factory()->create([
            'name' => 'fabio',
            'email' => 'fabio@hotlaps.es',
            'password' => bcrypt('admin'),
            'es_admin' => false,
            'dorsal' => 55,
            'piloto_id' => '6',
        ]);


        Competicion::factory(3)->create();

        //competiciones_has_users

    }

}
