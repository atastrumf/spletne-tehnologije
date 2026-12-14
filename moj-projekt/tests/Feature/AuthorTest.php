<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Show;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_authors_with_show_count(): void
    {
        $author = Author::factory()->has(Show::factory()->count(2))->create(['last_name' => 'Cankar']);

        $this->get('/authors')->assertOk()->assertSee('Cankar');
        $this->assertSame(2, Author::withCount('shows')->find($author->id)->shows_count);
    }

    public function test_show_page_lists_shows(): void
    {
        $show = Show::factory()->create(['title' => 'Hlapci']);

        $this->get(route('authors.show', $show->author))->assertOk()->assertSee('Hlapci');
    }

    public function test_store_creates_author(): void
    {
        $response = $this->post('/authors', [
            'first_name' => 'Ivan',
            'last_name' => 'Cankar',
            'birth_year' => 1876,
            'is_active' => '1',
        ]);

        $author = Author::firstWhere('last_name', 'Cankar');
        $response->assertRedirect(route('authors.show', $author));
    }

    public function test_store_rejects_duplicate_email(): void
    {
        Author::factory()->create(['email' => 'ivan@example.com']);

        $this->post('/authors', [
            'first_name' => 'Ivan',
            'last_name' => 'Cankar',
            'email' => 'ivan@example.com',
            'is_active' => '1',
        ])->assertSessionHasErrors(['email' => 'Avtor s tem e-poštnim naslovom že obstaja.']);
    }

    public function test_update_keeps_own_email(): void
    {
        $author = Author::factory()->create(['email' => 'ivan@example.com']);

        $this->put(route('authors.update', $author), [
            'first_name' => 'Ivan',
            'last_name' => 'Cankar',
            'email' => 'ivan@example.com',
            'is_active' => '0',
        ])->assertSessionHasNoErrors();

        $this->assertFalse($author->refresh()->is_active);
    }

    public function test_destroy_soft_deletes_author(): void
    {
        $author = Author::factory()->create();

        $this->delete(route('authors.destroy', $author))->assertRedirect(route('authors.index'));
        $this->assertSoftDeleted($author);
    }
}
