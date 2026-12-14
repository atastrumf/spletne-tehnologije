<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Vzorčni podatki. Brez tovarn (Faker), da deluje tudi na strežniku,
     * kjer je nameščeno s composer install --no-dev.
     */
    public function run(): void
    {
        $cankar = Author::create(['first_name' => 'Ivan', 'last_name' => 'Cankar', 'birth_year' => 1876, 'nationality' => 'slovenska',
            'bio' => 'Najpomembnejši slovenski pisatelj in dramatik na prelomu 19. in 20. stoletja.']);
        $shakespeare = Author::create(['first_name' => 'William', 'last_name' => 'Shakespeare', 'birth_year' => 1564, 'nationality' => 'angleška',
            'bio' => 'Angleški dramatik in pesnik, avtor tragedij, komedij in zgodovinskih iger.']);
        $moliere = Author::create(['first_name' => 'Jean-Baptiste', 'last_name' => 'Molière', 'birth_year' => 1622, 'nationality' => 'francoska',
            'bio' => 'Francoski komediograf in igralec.']);
        $linhart = Author::create(['first_name' => 'Anton Tomaž', 'last_name' => 'Linhart', 'birth_year' => 1756, 'nationality' => 'slovenska',
            'bio' => 'Avtor prvih slovenskih posvetnih komedij.']);
        $cehov = Author::create(['first_name' => 'Anton Pavlovič', 'last_name' => 'Čehov', 'birth_year' => 1860, 'nationality' => 'ruska']);

        $cankar->shows()->create(['title' => 'Hlapci', 'director' => 'Janez Novak', 'genre' => 'drama', 'stage' => 'velik', 'duration' => 150, 'ticket_price' => 22, 'premiere_at' => '2026-10-03']);
        $cankar->shows()->create(['title' => 'Pohujšanje v dolini šentflorjanski', 'subtitle' => 'farsa v treh aktih', 'director' => 'Maja Kos', 'genre' => 'komedija', 'stage' => 'mali', 'duration' => 120, 'ticket_price' => 18, 'premiere_at' => '2026-11-14']);
        $shakespeare->shows()->create(['title' => 'Hamlet', 'subtitle' => 'danski kraljevič', 'director' => 'Luka Horvat', 'genre' => 'tragedija', 'stage' => 'velik', 'duration' => 195, 'ticket_price' => 28, 'premiere_at' => '2026-09-26']);
        $shakespeare->shows()->create(['title' => 'Sen kresne noči', 'director' => 'Nina Zupan', 'genre' => 'komedija', 'stage' => 'velik', 'duration' => 140, 'ticket_price' => 24, 'premiere_at' => '2027-02-06']);
        $moliere->shows()->create(['title' => 'Namišljeni bolnik', 'director' => 'Peter Kralj', 'genre' => 'komedija', 'stage' => 'mali', 'duration' => 110, 'ticket_price' => 18, 'premiere_at' => '2025-12-12', 'is_on_program' => false]);
        $moliere->shows()->create(['title' => 'Tartuffe', 'director' => 'Ana Golob', 'genre' => 'komedija', 'stage' => 'studio', 'duration' => 105, 'ticket_price' => 15, 'premiere_at' => '2026-12-19']);
        $linhart->shows()->create(['title' => 'Ta veseli dan ali Matiček se ženi', 'director' => 'Tina Vidmar', 'genre' => 'komedija', 'stage' => 'velik', 'duration' => 130, 'ticket_price' => 20, 'premiere_at' => '2026-03-21']);
        $cehov->shows()->create(['title' => 'Češnjev vrt', 'director' => 'Jure Kovač', 'genre' => 'drama', 'stage' => 'mali', 'duration' => 165, 'ticket_price' => 20, 'premiere_at' => '2027-01-23']);
        $cehov->shows()->create(['title' => 'Galeb', 'director' => 'Jure Kovač', 'genre' => 'drama', 'stage' => 'studio', 'duration' => 140, 'ticket_price' => 15, 'premiere_at' => '2025-10-10', 'is_on_program' => false]);
    }
}
