<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Show;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_shows(): void
    {
        $this->get('/')->assertRedirect('/shows');
    }

    public function test_index_lists_shows(): void
    {
        Show::factory()->create(['title' => 'Hlapci']);

        $this->get('/shows')->assertOk()->assertSee('Hlapci');
    }

    public function test_index_searches_by_title(): void
    {
        Show::factory()->create(['title' => 'Hamlet']);
        Show::factory()->create(['title' => 'Galeb']);

        $this->get('/shows?search=ham')->assertOk()->assertSee('Hamlet')->assertDontSee('Galeb');
    }

    public function test_index_filters_by_genre(): void
    {
        Show::factory()->create(['title' => 'Tartuffe', 'genre' => 'komedija']);
        Show::factory()->create(['title' => 'Hamlet', 'genre' => 'tragedija']);

        $this->get('/shows?genre=komedija')->assertOk()->assertSee('Tartuffe')->assertDontSee('Hamlet');
    }

    public function test_index_ignores_invalid_query_values(): void
    {
        Show::factory()->create(['title' => 'Hamlet']);

        $this->get('/shows?genre[]=x&sort=password&direction=sideways')->assertOk()->assertSee('Hamlet');
    }

    public function test_index_sorts_by_author(): void
    {
        Show::factory()->for(Author::factory()->state(['last_name' => 'Zupan']))->create(['title' => 'Prva']);
        Show::factory()->for(Author::factory()->state(['last_name' => 'Abram']))->create(['title' => 'Druga']);

        $this->get('/shows?sort=author&direction=asc')->assertOk()->assertSeeInOrder(['Druga', 'Prva']);
        $this->get('/shows?sort=author&direction=desc')->assertOk()->assertSeeInOrder(['Prva', 'Druga']);
    }

    public function test_store_creates_show(): void
    {
        $author = Author::factory()->create();

        $response = $this->post('/shows', [
            'author_id' => $author->id,
            'title' => 'Hlapci',
            'genre' => 'drama',
            'stage' => 'mali',
            'duration' => 135,
            'ticket_price' => '19.50',
            'is_on_program' => '1',
            'premiere_at' => '2027-01-15',
        ]);

        $show = Show::firstWhere('title', 'Hlapci');
        $response->assertRedirect(route('shows.show', $show));
        $this->assertSame(135, $show->duration);
        $this->assertSame('2027-01-15', $show->premiere_at->format('Y-m-d'));
        $this->get(route('shows.show', $show))->assertSee('2 h 15 min')->assertSee('19,50 €');
    }

    public function test_store_validates_input(): void
    {
        $this->post('/shows', ['title' => '', 'genre' => 'cirkus', 'duration' => 0])
            ->assertSessionHasErrors([
                'author_id' => 'Polje avtor je obvezno.',
                'title' => 'Polje naslov je obvezno.',
                'genre' => 'Izbrana vrednost za zvrst ni dovoljena.',
                'duration',
                'ticket_price',
            ]);
        $this->assertDatabaseCount('shows', 0);
    }

    public function test_store_rejects_deleted_author(): void
    {
        $author = Author::factory()->create();
        $author->delete();

        $this->post('/shows', ['author_id' => $author->id])->assertSessionHasErrors('author_id');
    }

    public function test_update_changes_show(): void
    {
        $show = Show::factory()->create(['is_on_program' => true]);

        $this->put(route('shows.update', $show), [
            ...$show->only(['author_id', 'title', 'genre', 'stage', 'duration', 'ticket_price']),
            'title' => 'Nov naslov',
            'is_on_program' => '0',
        ])->assertRedirect(route('shows.show', $show));

        $show->refresh();
        $this->assertSame('Nov naslov', $show->title);
        $this->assertFalse($show->is_on_program);
    }

    public function test_destroy_soft_deletes_show(): void
    {
        $show = Show::factory()->create();

        $this->delete(route('shows.destroy', $show))->assertRedirect(route('shows.index'));
        $this->assertSoftDeleted($show);
    }

    public function test_create_and_edit_forms_render(): void
    {
        $show = Show::factory()->create();

        $this->get(route('shows.create'))->assertOk();
        $this->get(route('shows.edit', $show))->assertOk()->assertSee($show->title);
    }
}
