@extends('layouts.app')

@section('title', 'Knjige – Knjižnica')

@php
    $languages = [
        'sl' => 'slovenščina',
        'hr' => 'hrvaščina',
        'en' => 'angleščina',
        'de' => 'nemščina',
        'it' => 'italijanščina',
    ];
@endphp

@section('content')
    <h1>Knjige</h1>

    <p><a href="{{ route('books.create') }}" role="button">Nova knjiga</a></p>

    <form method="GET" action="{{ route('books.index') }}" role="search">
        <input type="search" name="search" value="{{ request('search') }}"
               placeholder="Iskanje po naslovu" aria-label="Iskanje po naslovu">
        <button type="submit">Išči</button>
    </form>

    @if (request()->filled('search'))
        <p>
            Rezultati iskanja za »{{ request('search') }}«.
            <a href="{{ route('books.index') }}">Počisti iskanje</a>
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Naslov</th>
                <th>Avtor</th>
                <th>Jezik</th>
                <th>Strani</th>
                <th>Izvodi</th>
                <th>Na voljo</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                    <td>
                        @if ($book->author)
                            {{ $book->author->first_name }} {{ $book->author->last_name }}
                        @else
                            –
                        @endif
                    </td>
                    <td>{{ $languages[$book->language] ?? $book->language }}</td>
                    <td>{{ $book->pages }}</td>
                    <td>{{ $book->copies }}</td>
                    <td>{{ $book->is_available ? 'da' : 'ne' }}</td>
                    <td><a href="{{ route('books.edit', $book) }}">Uredi</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        @if (request()->filled('search'))
                            Nobena knjiga ne ustreza iskanju.
                        @else
                            Ni še nobene knjige.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($books->total() > 0)
        <nav>
            <ul>
                <li>
                    @if ($books->previousPageUrl())
                        <a href="{{ $books->previousPageUrl() }}">« Prejšnja</a>
                    @else
                        <span>« Prejšnja</span>
                    @endif
                </li>
            </ul>
            <ul>
                <li>Stran {{ $books->currentPage() }} od {{ $books->lastPage() }}</li>
            </ul>
            <ul>
                <li>
                    @if ($books->nextPageUrl())
                        <a href="{{ $books->nextPageUrl() }}">Naslednja »</a>
                    @else
                        <span>Naslednja »</span>
                    @endif
                </li>
            </ul>
        </nav>
    @endif
@endsection
