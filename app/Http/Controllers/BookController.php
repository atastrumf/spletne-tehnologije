<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('author');

        if ($request->filled('search')) {
            $books->where('title', 'like', '%' . $request->search . '%');
        }

        // Razvrščanje: samo po dovoljenih stolpcih, privzeto po naslovu naraščajoče.
        $sortable = ['title', 'author', 'language', 'pages', 'copies', 'is_available'];
        $sort = in_array($request->query('sort'), $sortable, true) ? $request->query('sort') : 'title';
        $direction = $request->query('direction') === 'desc' ? 'desc' : 'asc';

        match ($sort) {
            // po priimku in imenu avtorja (podpoizvedba, da ne potrebujemo join)
            'author' => $books
                ->orderBy(Author::select('last_name')->whereColumn('authors.id', 'books.author_id'), $direction)
                ->orderBy(Author::select('first_name')->whereColumn('authors.id', 'books.author_id'), $direction),
            // po slovenskem imenu jezika, kot je izpisan v tabeli, in ne po kodi
            'language' => $books->orderByRaw(
                "CASE language WHEN 'en' THEN 1 WHEN 'hr' THEN 2 WHEN 'it' THEN 3 WHEN 'de' THEN 4 WHEN 'sl' THEN 5 END $direction"
            ),
            default => $books->orderBy($sort, $direction),
        };

        // ob enakih vrednostih ohrani stalen vrstni red
        $books->orderBy('title')->orderBy('id');

        $books = $books->paginate(10)->withQueryString();

        return view('books.index', compact('books', 'sort', 'direction'));
    }

    public function create()
    {
        $book = new Book(['language' => 'sl', 'copies' => 1, 'is_available' => true]);
        $authors = Author::orderBy('last_name')->get();

        return view('books.create', compact('book', 'authors'));
    }

    public function store(BookRequest $request)
    {
        $book = Book::create($request->validated());

        return redirect()->route('books.show', $book)
            ->with('success', 'Knjiga je dodana.');
    }

    public function show(Book $book)
    {
        $book->load('author');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $authors = Author::orderBy('last_name')->get();

        return view('books.edit', compact('book', 'authors'));
    }

    public function update(BookRequest $request, Book $book)
    {
        $book->update($request->validated());

        return redirect()->route('books.show', $book)
            ->with('success', 'Spremembe so shranjene.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Knjiga je izbrisana.');
    }
}