<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    private $genres = [
        [
            'id' => 1,
            'name' => 'Fantasy',
        ],
        [
            'id' => 2,
            'name' => 'Horror',
        ],
        [
            'id' => 3,
            'name' => 'Romance',
        ],
        [
            'id' => 4,
            'name' => 'Science Fiction',
        ],
        [
            'id' => 5,
            'name' => 'Adventure',
        ]
    ];

    public function getGenres()
    {
        return $this->genres;
    }
}