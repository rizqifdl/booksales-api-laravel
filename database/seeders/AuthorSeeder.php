<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::create([
            'name' => 'Tere Liye'
        ]);

        Author::create([
            'name' => 'Andrea Hirata'
        ]);

        Author::create([
            'name' => 'Dee Lestari'
        ]); 
        Author::create([
            'name' => 'Pramoedya Ananta Toer'
        ]); 
        Author::create([
            'name' => 'Raditya Dika'
        ]); 
    }
}
