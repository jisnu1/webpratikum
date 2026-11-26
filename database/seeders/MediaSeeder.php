<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'title' => 'One Piece',
                'type' => 'Anime',
                'genre' => 'Action/Adventure',
                'rating' => 8.9,
                'status' => 'Ongoing',
                'episodes_or_chapters' => 1100,
            ],
            [
                'title' => 'Frieren',
                'type' => 'Anime',
                'genre' => 'Adventure/Fantasy',
                'rating' => 9.3,
                'status' => 'Completed',
                'episodes_or_chapters' => 28,
            ],
            [
                'title' => 'Solo Leveling',
                'type' => 'Manga',
                'genre' => 'Action/Fantasy',
                'rating' => 8.7,
                'status' => 'Completed',
                'episodes_or_chapters' => 200,
            ],
            [
                'title' => 'Jujutsu Kaisen',
                'type' => 'Anime',
                'genre' => 'Supernatural/Action',
                'rating' => 8.6,
                'status' => 'Ongoing',
                'episodes_or_chapters' => 47,
            ],
            [
                'title' => 'Chainsaw Man',
                'type' => 'Manga',
                'genre' => 'Dark Fantasy/Action',
                'rating' => 8.5,
                'status' => 'Ongoing',
                'episodes_or_chapters' => 170,
            ],
        ];

        foreach ($items as $item) {
            Media::firstOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
