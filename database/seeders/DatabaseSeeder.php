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
        // $this->call([
        //     PilotosSeeder::class,
        // ]);

        // User::factory()->create([
        //     'name' => 'admin',
        //     'email' => 'admin@admin.es',
        //     'password' => bcrypt('admin'),
        //     'es_admin' => true,
        //     'dorsal' => 0,
        // ]);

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

//         User::factory(20)->create();
//
//         Competicion::factory(3)->create();
//
//         //competiciones_has_users
//         $competiciones = Competicion::all();
//         $users = User::all();
//         foreach ($competiciones as $competicion) {
//             $competicion->participantes()->attach($users->random(5));
//         }
    }
}
