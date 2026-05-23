<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    private $books = [
        [
            'title' => 'Bumi',
            'description' => 'Novel fantasi karya Tere Liye',
            'price' => 95000,
            'stock' => 12,
        ],

        [
            'title' => 'Laskar Pelangi',
            'description' => 'Novel inspiratif tentang pendidikan',
            'price' => 85000,
            'stock' => 7,
        ],

        [
            'title' => 'Perahu Kertas',
            'description' => 'Novel romantis karya Dee Lestari',
            'price' => 90000,
            'stock' => 9,
        ],

        [
            'title' => 'Negeri 5 Menara',
            'description' => 'Novel motivasi tentang perjuangan santri',
            'price' => 88000,
            'stock' => 6,
        ],

        [
            'title' => 'Dilan 1990',
            'description' => 'Novel remaja populer Indonesia',
            'price' => 78000,
            'stock' => 15,
        ],
    ];

    public function getBooks()
    {
        return $this->books;
    }
}