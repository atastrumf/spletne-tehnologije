<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShowRequest;
use App\Models\Author;
use App\Models\Show;
use Illuminate\Http\Request;

class ShowController extends Controller
{
    public function index(Request $request)
    {
        $shows = Show::with('author');

        if ($request->filled('search')) {
            $shows->where('title', 'like', '%'.$request->search.'%');
        }

        $genre = $request->query('genre');
        if (is_string($genre) && array_key_exists($genre, Show::GENRES)) {
            $shows->where('genre', $genre);
        }

        // Razvrščanje: samo po dovoljenih stolpcih, privzeto po naslovu naraščajoče.
        $sortable = ['title', 'author', 'genre', 'duration', 'premiere_at', 'is_on_program'];
        $sort = in_array($request->query('sort'), $sortable, true) ? $request->query('sort') : 'title';
        $direction = $request->query('direction') === 'desc' ? 'desc' : 'asc';

        match ($sort) {
            // po priimku in imenu avtorja (podpoizvedba, da ne potrebujemo join)
            'author' => $shows
                ->orderBy(Author::select('last_name')->whereColumn('authors.id', 'shows.author_id'), $direction)
                ->orderBy(Author::select('first_name')->whereColumn('authors.id', 'shows.author_id'), $direction),
            default => $shows->orderBy($sort, $direction),
        };

        // ob enakih vrednostih ohrani stalen vrstni red
        $shows->orderBy('title')->orderBy('id');

        $shows = $shows->paginate(10)->withQueryString();

        return view('shows.index', compact('shows', 'sort', 'direction'));
    }

    public function create()
    {
        $show = new Show(['genre' => 'drama', 'stage' => 'velik', 'is_on_program' => true]);
        $authors = Author::orderBy('last_name')->get();

        return view('shows.create', compact('show', 'authors'));
    }

    public function store(ShowRequest $request)
    {
        $show = Show::create($request->validated());

        return redirect()->route('shows.show', $show)
            ->with('success', 'Predstava je dodana.');
    }

    public function show(Show $show)
    {
        $show->load('author');

        return view('shows.show', compact('show'));
    }

    public function edit(Show $show)
    {
        $authors = Author::orderBy('last_name')->get();

        return view('shows.edit', compact('show', 'authors'));
    }

    public function update(ShowRequest $request, Show $show)
    {
        $show->update($request->validated());

        return redirect()->route('shows.show', $show)
            ->with('success', 'Spremembe so shranjene.');
    }

    public function destroy(Show $show)
    {
        $show->delete();

        return redirect()->route('shows.index')
            ->with('success', 'Predstava je izbrisana.');
    }
}
