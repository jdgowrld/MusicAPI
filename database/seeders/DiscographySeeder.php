<?php

namespace Database\Seeders;

use App\Models\Artist;
use Illuminate\Database\Seeder;

class DiscographySeeder extends Seeder
{
    public function run(): void
    {
        $suicideboys = Artist::create([
            'name' => '$uicideboy$',
            'country' => 'USA',
        ]);
        $suicideboys->albums()->createMany([
            ['title' => 'I Want to Die in New Orleans', 'genre' => 'Hip-Hop / Rap', 'release_year' => 2018],
            ['title' => 'Sing Me a Lullaby, My Sweet Temptation', 'genre' => 'Hip-Hop / Rap', 'release_year' => 2022],
        ]);

        $drake = Artist::create([
            'name' => 'Drake',
            'country' => 'Canada',
        ]);
        $drake->albums()->createMany([
            ['title' => 'Take Care', 'genre' => 'Hip-Hop / R&B', 'release_year' => 2011],
            ['title' => 'Dark Lane Demo Tapes', 'genre' => 'Hip-Hop / Rap', 'release_year' => 2020],
        ]);

        $chino = Artist::create([
            'name' => 'Chino Pacas',
            'country' => 'Mexico',
        ]);
        $chino->albums()->createMany([
            ['title' => 'Que Sigan Llegando Las Pacas', 'genre' => 'Regional Mexicano', 'release_year' => 2024],
        ]);

        $dosTamaulipas = Artist::create([
            'name' => 'Los Dos de Tamaulipas',
            'country' => 'Mexico',
        ]);
        $dosTamaulipas->albums()->createMany([
            ['title' => 'El Arbol', 'genre' => 'Norteño / Corridos', 'release_year' => 2023],
        ]);
    }
}