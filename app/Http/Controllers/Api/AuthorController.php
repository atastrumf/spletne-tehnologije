<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    /**
 * Display a listing of the resource.
 */
public function index()
{
    return Author::withCount('books')->orderBy('last_name')->get();
}

/**
 * Display the specified resource.
 */
public function show(Author $author)
{
    return $author->load('books');
}

/**
 * Display all books of the specified author.
 */
public function books(Author $author)
{
    return $author->books()->orderBy('title')->get();
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Author $author)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
    {
        //
    }
}
