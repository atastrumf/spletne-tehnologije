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
                @foreach ([
                    'title' => 'Naslov',
                    'author' => 'Avtor',
                    'language' => 'Jezik',
                    'pages' => 'Strani',
                    'copies' => 'Izvodi',
                    'is_available' => 'Na voljo',
                ] as $column => $label)
                    @php
                        $active = $sort === $column;
                        $next = $active && $direction === 'asc' ? 'desc' : 'asc';
                    @endphp
                    <th @if ($active) aria-sort="{{ $direction === 'asc' ? 'ascending' : 'descending' }}" @endif>
                        <a href="{{ route('books.index', array_merge(request()->except('page'), ['sort' => $column, 'direction' => $next])) }}"
                           class="sort-link">
                            {{ $label }}
                            @if ($active)
                                <span aria-hidden="true">{{ $direction === 'asc' ? '▲' : '▼' }}</span>
                            @endif
                        </a>
                    </th>
                @endforeach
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
                    <td>
                        @if ($book->is_available)
                            <svg class="status-icon status-yes" viewBox="0 0 24 24" width="22" height="22" role="img" aria-label="Na voljo">
                                <title>Na voljo</title>
                                <path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        @else
                            <svg class="status-icon status-no" viewBox="0 0 24 24" width="22" height="22" role="img" aria-label="Ni na voljo">
                                <title>Ni na voljo</title>
                                <path d="M7 7l10 10M17 7L7 17" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                            </svg>
                        @endif
                    </td>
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
