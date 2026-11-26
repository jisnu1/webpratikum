<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Media
        $this->call(MediaSeeder::class);

        // 2. Seed Users
        $wisnu = User::firstOrCreate(
            ['email' => 'wisnu@flipplay.test'],
            [
                'name' => 'Wisnu',
                'password' => Hash::make('password'),
            ]
        );

        $budi = User::firstOrCreate(
            ['email' => 'budi@flipplay.test'],
            [
                'name' => 'Budi',
                'password' => Hash::make('password'),
            ]
        );

        // 3. Attach initial watchlist for Wisnu (One Piece & Solo Leveling)
        $onePiece = Media::where('title', 'One Piece')->first();
        $soloLeveling = Media::where('title', 'Solo Leveling')->first();

        if ($onePiece && !$wisnu->media()->where('media_id', $onePiece->id)->exists()) {
            $wisnu->media()->attach($onePiece->id);
        }

        if ($soloLeveling && !$wisnu->media()->where('media_id', $soloLeveling->id)->exists()) {
            $wisnu->media()->attach($soloLeveling->id);
        }
    }
}
