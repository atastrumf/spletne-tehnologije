<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Author;

class AuthorController extends Controller
{
    public function index()
    {
        return Author::withCount('shows')->orderBy('last_name')->get();
    }

    public function show(Author $author)
    {
        return $author->load('shows');
    }

    /**
     * Vse predstave izbranega avtorja.
     */
    public function shows(Author $author)
    {
        return $author->shows()->orderBy('title')->get();
    }
}
