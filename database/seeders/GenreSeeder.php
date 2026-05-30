<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{

    public function run(): void
    {
        Genre::create([
            'name' => 'Fantasy',
            'description' => 'Genre fantasi dengan dunia dan karakter imajinatif'
        ]);

        Genre::create([
            'name' => 'Horror',
            'description' => 'Genre yang menghadirkan suasana menegangkan dan menyeramkan'
        ]);

        Genre::create([
            'name' => 'Romance',
            'description' => 'Genre yang berfokus pada kisah percintaan'
        ]);

        Genre::create([
            'name' => 'Science Fiction',
            'description' => 'Genre yang mengangkat tema ilmu pengetahuan dan teknologi masa depan'
        ]);

        Genre::create([
            'name' => 'Adventure',
            'description' => 'Genre yang berisi petualangan dan perjalanan penuh tantangan'
        ]);
    }
}