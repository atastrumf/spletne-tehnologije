<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $cankar = Author::create(['first_name' => 'Ivan', 'last_name' => 'Cankar', 'birth_year' => 1876]);
        $preseren = Author::create(['first_name' => 'France', 'last_name' => 'Prešeren', 'birth_year' => 1800]);
        $jurcic = Author::create(['first_name' => 'Josip', 'last_name' => 'Jurčič', 'birth_year' => 1844]);

        $cankar->books()->create(['title' => 'Na klancu', 'isbn' => '9789610000001', 'pages' => 240, 'published_at' => '1902-01-01']);
        $cankar->books()->create(['title' => 'Martin Kačur', 'isbn' => '9789610000002', 'pages' => 180, 'published_at' => '1906-01-01']);
        $preseren->books()->create(['title' => 'Poezije', 'isbn' => '9789610000003', 'pages' => 220, 'published_at' => '1847-01-01']);
        $jurcic->books()->create(['title' => 'Deseti brat', 'isbn' => '9789610000004', 'pages' => 300, 'published_at' => '1866-01-01']);
        $jurcic->books()->create(['title' => 'Jurij Kozjak', 'isbn' => '9789610000005', 'pages' => 150, 'published_at' => '1864-01-01']);
    }
}