<?php

namespace Database\Factories;

use App\Models\Artist;
use App\Models\Genre;
use App\Models\Song;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Song>
 */
class SongFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'artist_id' => Artist::factory(),
            'genre_id' => Genre::factory(),
            'difficulty' => fake()->randomElement(array_keys(Song::DIFFICULTIES)),
            'key' => fake()->randomElement(['C', 'G', 'D', 'Am', 'Em']),
            'capo' => 0,
            'tempo' => fake()->numberBetween(70, 140),
            'sheet' => "[Verse]\nC        G\nla la la la",
            'strumming' => 'D DU UDU',
        ];
    }
}
