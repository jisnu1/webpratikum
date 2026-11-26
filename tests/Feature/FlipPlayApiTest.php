<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlipPlayApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_page_renders_flipplay_view(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('FLIP PLAY');
    }

    public function test_can_list_search_and_filter_media(): void
    {
        $this->getJson('/api/media')
            ->assertStatus(200)
            ->assertJsonCount(5, 'data');

        $this->getJson('/api/media?search=Frieren')
            ->assertStatus(200)
            ->assertJsonPath('data.0.title', 'Frieren');

        $this->getJson('/api/media?type=Manga')
            ->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    public function test_can_crud_media_and_validate_input(): void
    {
        $createResponse = $this->postJson('/api/media', [
            'title' => 'Bleach: Thousand-Year Blood War',
            'type' => 'Anime',
            'genre' => 'Action/Supernatural',
            'rating' => 9.0,
            'status' => 'Ongoing',
            'episodes_or_chapters' => 26,
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.title', 'Bleach: Thousand-Year Blood War');

        $mediaId = $createResponse->json('data.id');

        $this->postJson('/api/media', ['title' => ''])
            ->assertStatus(422);

        $this->getJson("/api/media/{$mediaId}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $mediaId);

        $this->putJson("/api/media/{$mediaId}", ['rating' => 9.5])
            ->assertStatus(200)
            ->assertJsonPath('data.rating', 9.5);

        $this->deleteJson("/api/media/{$mediaId}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('media', ['id' => $mediaId]);
    }

    public function test_user_collection_add_duplicate_conflict_and_remove(): void
    {
        $user = User::where('email', 'wisnu@flipplay.test')->firstOrFail();
        $frieren = Media::where('title', 'Frieren')->firstOrFail();

        $this->getJson("/api/users/{$user->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'Wisnu')
            ->assertJsonCount(2, 'data.media');

        $this->postJson("/api/users/{$user->id}/collection", ['media_id' => $frieren->id])
            ->assertStatus(201);

        $this->postJson("/api/users/{$user->id}/collection", ['media_id' => $frieren->id])
            ->assertStatus(409);

        $this->deleteJson("/api/users/{$user->id}/collection/{$frieren->id}")
            ->assertStatus(200);

        $this->deleteJson("/api/users/{$user->id}/collection/{$frieren->id}")
            ->assertStatus(404);
    }
}
