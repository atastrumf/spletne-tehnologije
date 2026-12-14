<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Domača stran preusmeri na seznam knjig.
     */
    public function test_home_redirects_to_books(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/books');
    }
}
