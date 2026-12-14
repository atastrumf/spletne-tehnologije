<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Show;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_shows_index_returns_shows_with_author(): void
    {
        Show::factory()->create(['title' => 'Hamlet', 'genre' => 'tragedija']);
        Show::factory()->create(['title' => 'Tartuffe', 'genre' => 'komedija']);

        $this->getJson('/api/shows')->assertOk()->assertJsonCount(2)->assertJsonPath('0.title', 'Hamlet')
            ->assertJsonStructure([['id', 'title', 'author' => ['first_name', 'last_name']]]);
        $this->getJson('/api/shows?genre=komedija')->assertOk()->assertJsonCount(1)->assertJsonPath('0.title', 'Tartuffe');
    }

    public function test_show_returns_404_json_for_missing_show(): void
    {
        $this->getJson('/api/shows/999')->assertNotFound()->assertJsonStructure(['message']);
    }

    public function test_store_creates_show_with_defaults(): void
    {
        $author = Author::factory()->create();

        $this->postJson('/api/shows', [
            'author_id' => $author->id,
            'title' => 'Galeb',
            'genre' => 'drama',
            'duration' => 140,
            'ticket_price' => 15,
        ])->assertCreated()->assertJsonPath('title', 'Galeb')->assertJsonPath('author.id', $author->id)
            ->assertJsonPath('stage', 'velik')->assertJsonPath('is_on_program', true);
    }

    public function test_store_returns_validation_errors(): void
    {
        $this->postJson('/api/shows', [])->assertUnprocessable()->assertJsonValidationErrors(['author_id', 'title']);
    }

    public function test_author_shows(): void
    {
        $author = Author::factory()->has(Show::factory()->count(3))->create();
        Show::factory()->create();

        $this->getJson("/api/authors/{$author->id}/shows")->assertOk()->assertJsonCount(3);
        $this->getJson('/api/authors')->assertOk()->assertJsonCount(2)->assertJsonStructure([['shows_count']]);
    }
}
