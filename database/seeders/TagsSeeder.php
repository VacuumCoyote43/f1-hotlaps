<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Haz un array de tags
        $tags = [
            'F1',
            'MotoGP',
            'F2',
            'F3',
            'F4',
            'GT3',
            'GT4',
            'WEC',
            'WRC',
            'WRX',
            'IndyCar',
            'Nascar',
            'FormulaE',
            'RallyCross',
            'Rally',
            'Endurance',
            'RallyRaid',
            'RallyDakar',
            'RallyAfrica',
            'RallyBaja',
            'RallyCrossCountry',
            'MonoPlazas',
            'Turismos',
            'Prototipos',
            'GT'
        ];

        //Recorre el array de tags
        foreach ($tags as $tag) {
            //Crea un tag
            Tag::factory()->create([
                'name' => $tag,
                'slug' => \Illuminate\Support\Str::slug($tag)
            ]);
        }
    }
}
