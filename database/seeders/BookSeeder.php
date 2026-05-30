<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{

    public function run(): void
    {
        Book::create([
            'title' => 'Bumi',
            'description' => 'Novel fantasi karya Tere Liye',
            'price' => 95000,
            'stock' => 12,
        ]);

        Book::create([
            'title' => 'Laskar Pelangi',
            'description' => 'Novel inspiratif tentang pendidikan',
            'price' => 85000,
            'stock' => 7,
        ]);

        Book::create([
            'title' => 'Perahu Kertas',
            'description' => 'Novel romantis karya Dee Lestari',
            'price' => 90000,
            'stock' => 9,
        ]);

        Book::create([
            'title' => 'Negeri 5 Menara',
            'description' => 'Novel motivasi tentang perjuangan santri',
            'price' => 88000,
            'stock' => 6,
        ]);

        Book::create([
            'title' => 'Dilan 1990',
            'description' => 'Novel remaja populer Indonesia',
            'price' => 78000,
            'stock' => 15,
        ]);
    }
}